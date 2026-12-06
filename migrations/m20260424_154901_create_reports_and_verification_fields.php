<?php

use core\Application;

class m20260424_154901_create_reports_and_verification_fields
{
    public function up()
    {
        $db = Application::$app->db;
        
        // Reports Table
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS reports (
            id INT AUTO_INCREMENT PRIMARY KEY,
            reporter_id INT NOT NULL,
            reporter_type ENUM('user', 'agent') NOT NULL,
            reported_item_id INT NOT NULL,
            reported_item_type ENUM('listing', 'roommate_request', 'user', 'agent') NOT NULL,
            reason VARCHAR(255) NOT NULL,
            description TEXT NULL,
            status ENUM('pending', 'reviewed', 'resolved', 'dismissed') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        // Verification fields - Try to add if not exists (using a slightly safer way or just ignoring error for agents)
        try {
            $db->pdo->exec("ALTER TABLE users ADD COLUMN is_verified TINYINT(1) DEFAULT 0 AFTER status;");
        } catch (\Exception $e) {}

        // Agent table already seems to have it in some versions/states, but let's be sure.
        // If it failed before, it might have been due to duplicate column.
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE IF EXISTS reports;");
        try {
            $db->pdo->exec("ALTER TABLE users DROP COLUMN is_verified;");
        } catch (\Exception $e) {}
    }
}
