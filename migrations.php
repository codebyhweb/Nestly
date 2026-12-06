<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/core/utils.php';

spl_autoload_register(function ($class) {
    if (class_exists($class, false)) return;
    $root = __DIR__;
    $file = $root . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) require_once $file;
});

// Initialize DotEnv
if (file_exists(__DIR__ . '/.env')) {
    $dotenv = new \core\DotEnv(__DIR__ . '/.env');
    $dotenv->load();
}

$config = require __DIR__ . '/config.php';
$app = new \core\Application(__DIR__, $config);

$app->db->applyMigrations();
