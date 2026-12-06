<?php

namespace app\controllers\agent;

use core\Controller;
use core\Request;
use app\services\CloudinaryService;

class UploadController extends Controller
{
    private CloudinaryService $cloudinaryService;

    public function __construct()
    {
        $this->cloudinaryService = new CloudinaryService();
    }

    public function upload(Request $request)
    {
        $files = $request->getBody(); // Nexa handles files in body usually? No, check Request.
        // Actually Nexa Request has getFiles() or similar.
        
        $uploadedFiles = $_FILES;
        if (empty($uploadedFiles)) {
            return json_encode(['error' => 'No files uploaded']);
        }

        $results = [];
        foreach ($uploadedFiles as $key => $file) {
            // Handle single or multiple
            if (is_array($file['name'])) {
                foreach ($file['name'] as $i => $name) {
                    $singleFile = [
                        'name' => $file['name'][$i],
                        'type' => $file['type'][$i],
                        'tmp_name' => $file['tmp_name'][$i],
                        'error' => $file['error'][$i],
                        'size' => $file['size'][$i],
                    ];
                    $result = $this->cloudinaryService->uploadFile($singleFile, null, 'listings');
                    if ($result) {
                        $results[] = $result;
                    }
                }
            } else {
                $result = $this->cloudinaryService->uploadFile($file, null, 'listings');
                if ($result) {
                    $results[] = $result;
                }
            }
        }

        return json_encode([
            'success' => true,
            'files' => $results
        ]);
    }
}
