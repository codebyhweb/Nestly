<?php
/**
 * NexaPHP Framework Core - Global Helpers
 * ---
 * WARNING: DO NOT MODIFY THIS FILE.
 * Global helper functions for the NexaPHP framework.
 * ---
 */
use core\Application;
use core\Auth;

if (!function_exists('app')) {
    function app(): Application {
        return Application::$app;
    }
}

if (!function_exists('auth')) {
    function auth() {
        return Auth::class;
    }
}

if (!function_exists('session')) {
    function session() {
        return app()->session;
    }
}

if (!function_exists('db')) {
    function db() {
        return app()->db;
    }
}

if (!function_exists('mailer')) {
    function mailer() {
        return app()->mailer;
    }
}

if (!function_exists('view')) {
    function view($view, $params = []) {
        return app()->router->renderView($view, $params);
    }
}

if (!function_exists('redirect')) {
    function redirect($url) {
        app()->response->redirect($url);
        exit;
    }
}

if (!function_exists('response')) {
    function response() {
        return app()->response;
    }
}

if (!function_exists('json')) {
    function json($data, $code = 200) {
        app()->response->setStatusCode($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}

if (!function_exists('request')) {
    function request() {
        return app()->request;
    }
}

if (!function_exists('env')) {
    function env($key, $default = null) {
        $value = getenv($key);
        if ($value === false) {
            return $default;
        }
        return $value;
    }
}

if (!function_exists('url')) {
    function url($path = '') {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
        $host = $_SERVER['HTTP_HOST'];
        return rtrim($protocol . $host, '/') . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    function asset($path = '') {
        return url('assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token() {
        $token = session()->get('csrf_token');
        if (!$token) {
            $token = bin2hex(random_bytes(32));
            session()->set('csrf_token', $token);
        }
        return $token;
    }
}

if (!function_exists('store_upload')) {
    /**
     * Safely store an uploaded file.
     * Validates MIME type against an allowlist, generates a random server-side
     * filename with a safe extension (never derived from user input), and moves
     * the file into public/uploads/<subdir>/. Returns the generated basename, or
     * NULL if the upload is invalid/rejected.
     */
    function store_upload(array $file, string $subdir = '', array $allowedMimes = [], int $maxBytes = 5242880): ?string
    {
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }
        if ((int)($file['size'] ?? 0) > $maxBytes) {
            return null;
        }
        if (empty($allowedMimes)) {
            $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        if (!in_array($mime, $allowedMimes, true)) {
            return null;
        }

        $extMap = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif',
            'application/pdf' => 'pdf',
            'text/plain' => 'txt',
        ];
        $ext = $extMap[$mime] ?? 'bin';

        $safeName = bin2hex(random_bytes(16)) . '.' . $ext;
        $base = \core\Application::$ROOT_DIR . '/public/uploads/' . trim($subdir, '/');
        if (!is_dir($base)) {
            @mkdir($base, 0775, true);
        }
        if (!move_uploaded_file($file['tmp_name'], $base . '/' . $safeName)) {
            return null;
        }
        return $safeName;
    }
}

if (!function_exists('old')) {
    function old($key) {
        return app()->request->getBody()[$key] ?? '';
    }
}
