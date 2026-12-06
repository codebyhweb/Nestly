<?php

declare(strict_types=1);

/**
 * Nestly — simple smoke test.
 *
 * Verifies:
 *   1. All application PHP files pass `php -l`.
 *   2. Key public routes return HTTP 200.
 *   3. robots.txt / sitemap.xml return expected content.
 *   4. A non-existent route returns 404.
 *   5. The login flow works end-to-end (CSRF token + POST) and lands on the dashboard.
 *
 * Requirements: PHP CLI + cURL, and the dev server running (default http://localhost:7272).
 *
 * Usage:
 *   BASE_URL=http://localhost:7272 TEST_EMAIL=user@nestly.test TEST_PASSWORD='...' php tests/smoke.php
 */

const BASE_URL    = 'http://localhost:7272';
const TEST_EMAIL  = 'user@nestly.test';
const TEST_PASS   = 'NestlyTest123!';

$base    = getenv('BASE_URL')    ?: BASE_URL;
$email   = getenv('TEST_EMAIL')  ?: TEST_EMAIL;
$pass    = getenv('TEST_PASSWORD') ?: TEST_PASS;

$results = []; // ['name' => ['ok' => bool, 'detail' => string]]
function check(string $name, bool $ok, string $detail = ''): void {
    global $results;
    $results[$name] = ['ok' => $ok, 'detail' => $detail];
    echo ($ok ? '[PASS] ' : '[FAIL] ') . $name . ($detail ? ' — ' . $detail : '') . PHP_EOL;
}

/** HTTP request via cURL. Returns [status, body, effectiveUrl, error]. */
function req(string $method, string $url, array $post = [], ?string $cookieFile = null, bool $follow = true): array {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, $follow);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);
    curl_setopt($ch, CURLOPT_USERAGENT, 'nestly-smoke/1.0');

    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
    }

    if ($cookieFile) {
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieFile);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieFile);
    }

    $body    = (string)curl_exec($ch);
    $status  = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $effUrl  = (string)curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
    $error   = curl_error($ch);
    curl_close($ch);

    return [$status, $body, $effUrl, $error];
}

function csrf_from(string $html): string {
    if (preg_match('/name="_csrf" value="([^"]+)"/', $html, $m)) {
        return html_entity_decode($m[1], ENT_QUOTES, 'UTF-8');
    }
    return '';
}

// ---- 1. Lint all PHP files ----
$failures = [];
$dirs = [__DIR__ . '/../core', __DIR__ . '/../app', __DIR__ . '/../routes', __DIR__ . '/../migrations'];
foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        continue;
    }
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, RecursiveDirectoryIterator::SKIP_DOTS));
    foreach ($it as $file) {
        if ($file->isFile() && strtolower($file->getExtension()) === 'php') {
            $out = shell_exec('php -l ' . escapeshellarg($file->getPathname()) . ' 2>&1');
            if (stripos((string)$out, 'No syntax errors') === false) {
                $failures[] = basename($file->getPathname()) . ': ' . trim((string)$out);
            }
        }
    }
}
check('PHP lint (core/app/routes/migrations)', empty($failures), empty($failures) ? 'all files clean' : implode('; ', array_slice($failures, 0, 3)));

// ---- 2. Server reachability ----
[$ok, ] = req('GET', $base . '/');
if (!$ok) {
    echo PHP_EOL . "ERROR: dev server not reachable at {$base}. Start it with: php nexa serve" . PHP_EOL;
    exit(1);
}
check('Server reachable', true, $base);

// ---- 3. Public routes return 200 ----
$publicRoutes = [
    '/', '/about', '/find-room', '/find-roommate', '/list-property', '/pricing',
    '/contact', '/trust-safety', '/help-center', '/privacy-policy', '/terms-of-service',
    '/cookie-policy', '/security', '/robots.txt', '/sitemap.xml',
];
foreach ($publicRoutes as $route) {
    [$status, , , $err] = req('GET', $base . $route);
    check('GET ' . $route, $status === 200, $err ?: "status={$status}");
}

// ---- 4. robots/sitemap content ----
[, $robotBody] = req('GET', $base . '/robots.txt');
check('robots.txt content', str_contains($robotBody, 'User-agent: *') && str_contains($robotBody, 'Sitemap:'), 'contains User-agent & Sitemap');

[, $sitemapBody] = req('GET', $base . '/sitemap.xml');
check('sitemap.xml content', str_contains($sitemapBody, '<urlset'), 'contains <urlset>');

// ---- 5. 404 for a missing route ----
[$status] = req('GET', $base . '/definitely-not-a-real-page-9f3a');
check('Unknown route returns 404', $status === 404, "status={$status}");

// ---- 6. Login flow (CSRF -> POST -> dashboard) ----
$cookie = tempnam(sys_get_temp_dir(), 'nestly_') ?: false;
[$s, $signin] = req('GET', $base . '/auth/signin', [], $cookie);
$token = csrf_from($signin);
check('Login page loads & has CSRF token', $s === 200 && $token !== '', "status={$s}, token=" . ($token !== '' ? 'present' : 'missing'));

if ($token !== '') {
    [$postStatus, , $effUrl] = req('POST', $base . '/auth/signin', [
        'type'     => 'user',
        'email'    => $email,
        'password' => $pass,
        '_csrf'    => $token,
    ], $cookie);

    check('Login POST succeeds', $postStatus === 200 && str_contains($effUrl, '/me/dashboard'), "status={$postStatus}, url={$effUrl}");

    [$dashStatus, $dashBody] = req('GET', $base . '/me/dashboard', [], $cookie);
    check('Dashboard loads after login', $dashStatus === 200 && str_contains($dashBody, 'Dashboard'), "status={$dashStatus}");
}

if ($cookie) {
    @unlink($cookie);
}

// ---- Summary ----
$fails = array_filter($results, fn($r) => !$r['ok']);
$total = count($results);
$passed = $total - count($fails);
echo PHP_EOL . "---------------------------------------------------";
echo PHP_EOL . "SMOKE TEST: {$passed}/{$total} passed";
echo PHP_EOL . "---------------------------------------------------" . PHP_EOL;
exit(count($fails) === 0 ? 0 : 1);
