<?php

namespace app\services;

class CloudinaryService
{
    private string $cloudName;
    private string $apiKey;
    private string $apiSecret;

    public function __construct()
    {
        $this->cloudName = $_ENV['CLOUDINARY_CLOUD_NAME'] ?? '';
        $this->apiKey = $_ENV['CLOUDINARY_API_KEY'] ?? '';
        $this->apiSecret = $_ENV['CLOUDINARY_API_SECRET'] ?? '';
    }

    /**
     * Upload a file to Cloudinary
     */
    public function uploadFile(array $file, string $customName = null, string $folder = null): ?array
    {
        if (empty($this->cloudName) || empty($this->apiKey) || empty($this->apiSecret)) {
            error_log("Cloudinary Error: Missing credentials");
            return ['error' => 'Cloudinary credentials not set in .env'];
        }

        $timestamp = time();
        $params = [
            'timestamp' => $timestamp,
        ];
        
        // Detect if we can transform (only images and videos)
        $mime = $file['type'] ?? '';
        $isImage = strpos($mime, 'image/') !== false;
        $isVideo = strpos($mime, 'video/') !== false;
        
        if ($isImage || $isVideo) {
            $params['transformation'] = 'c_limit,w_2000,h_2000,q_auto';
        }
        
        if ($folder) {
            $params['folder'] = $folder;
        }

        if ($customName) {
            $params['public_id'] = pathinfo($customName, PATHINFO_FILENAME);
        }

        ksort($params);
        $paramString = "";
        foreach ($params as $key => $value) {
            $paramString .= $key . "=" . $value . "&";
        }
        $paramString = rtrim($paramString, "&");
        $signature = sha1($paramString . $this->apiSecret);

        $postData = [
            'file' => new \CURLFile($file['tmp_name'], $file['type'], $file['name']),
            'api_key' => $this->apiKey,
            'timestamp' => $timestamp,
            'signature' => $signature,
        ];
        
        if (isset($params['transformation'])) {
            $postData['transformation'] = $params['transformation'];
        }

        if ($folder) {
            $postData['folder'] = $folder;
        }

        if ($customName) {
            $postData['public_id'] = $params['public_id'];
        }

        $url = "https://api.cloudinary.com/v1_1/{$this->cloudName}/auto/upload";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        
        if (getenv('APP_ENV') === 'local') {
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        }

        $response = curl_exec($ch);
        if (curl_errno($ch)) {
            error_log("Cloudinary Curl Error: " . curl_error($ch));
        }
        $data = json_decode($response, true);
        curl_close($ch);

        if (isset($data['secure_url'])) {
            return [
                'id' => $data['public_id'],
                'name' => $data['original_filename'] ?? ($customName ?: $file['name']),
                'webViewLink' => $data['secure_url'],
                'thumbnailLink' => $this->getThumbnailUrl($data),
                'secure_url' => $data['secure_url'],
                'format' => $data['format'] ?? null,
                'resource_type' => $data['resource_type'] ?? 'image'
            ];
        }

        if (isset($data['error'])) {
            error_log("Cloudinary API Error: " . ($data['error']['message'] ?? 'Unknown error'));
        }

        return $data;
    }

    /**
     * Delete a file from Cloudinary
     */
    public function deleteFile(string $publicId, string $resourceType = 'image'): bool
    {
        $timestamp = time();
        $params = [
            'public_id' => $publicId,
            'timestamp' => $timestamp,
        ];
        
        ksort($params);
        $paramString = http_build_query($params);
        $signature = sha1($paramString . $this->apiSecret);

        $url = "https://api.cloudinary.com/v1_1/{$this->cloudName}/{$resourceType}/destroy";

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, [
            'public_id' => $publicId,
            'api_key' => $this->apiKey,
            'timestamp' => $timestamp,
            'signature' => $signature,
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        if (getenv('APP_ENV') === 'local') {
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        }

        $response = curl_exec($ch);
        $data = json_decode($response, true);
        curl_close($ch);

        return isset($data['result']) && $data['result'] === 'ok';
    }

    /**
     * Generate a thumbnail URL from Cloudinary data
     */
    private function getThumbnailUrl(array $data): string
    {
        if ($data['resource_type'] === 'video') {
            // For videos, change extension to jpg for thumbnail
            // Also add optimization
            return str_replace('/upload/', '/upload/c_fill,w_300,h_300,g_auto,f_auto,q_auto,so_auto/', $data['secure_url'] . '.jpg');
        }
        
        // For images, add transformation
        $url = $data['secure_url'];
        $transformation = 'c_fill,w_300,h_300,g_auto,f_auto,q_auto';
        
        // Insert transformation after /upload/
        return str_replace('/upload/', "/upload/{$transformation}/", $url);
    }
}
