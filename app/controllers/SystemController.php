<?php

namespace app\controllers;

use core\Application;
use core\Controller;
use core\Request;

class SystemController extends Controller
{
    public function migrate()
    {
        // Simple security check (optional but recommended)
        // If you want to add a key, use /system/migrate?key=your_secret_key
        $key = $_GET['key'] ?? '';
        $secret = env('MIGRATION_KEY', '');
        
        if ($secret && $key !== $secret) {
            return "Unauthorized access.";
        }

        try {
            $db = Application::$app->db;
            
            // Get state before
            $before = $this->getAppliedCount();
            
            // Run migrations
            $db->applyMigrations();
            
            // Get state after
            $after = $this->getAppliedCount();
            $count = $after - $before;

            if ($count === 0) {
                return "Database is up to date. No new migrations applied.";
            }

            return "Success: Applied $count new migration(s).";

        } catch (\Exception $e) {
            return "Migration Error: " . $e->getMessage();
        }
    }

    private function getAppliedCount(): int
    {
        $db = Application::$app->db;
        try {
            return (int)$db->pdo->query("SELECT COUNT(*) FROM migrations")->fetchColumn();
        } catch (\Exception $e) {
            return 0;
        }
    }
}
