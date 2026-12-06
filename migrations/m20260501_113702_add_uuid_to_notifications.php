<?php

use core\Application;

class m20260501_113702_add_uuid_to_notifications
{
    public function up()
    {
        $db = Application::$app->db;
        
        // 1. Add column as nullable first
        $db->pdo->exec("ALTER TABLE notifications ADD COLUMN uuid VARCHAR(36) NULL AFTER id");
        
        // 2. Generate UUIDs for existing records
        $stmt = $db->pdo->query("SELECT id FROM notifications WHERE uuid IS NULL");
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        foreach ($rows as $row) {
            $uuid = sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
                mt_rand(0, 0xffff), mt_rand(0, 0xffff),
                mt_rand(0, 0xffff),
                mt_rand(0, 0x0fff) | 0x4000,
                mt_rand(0, 0x3fff) | 0x8000,
                mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
            );
            $db->pdo->exec("UPDATE notifications SET uuid = '$uuid' WHERE id = {$row['id']}");
        }
        
        // 3. Make it NOT NULL and UNIQUE
        $db->pdo->exec("ALTER TABLE notifications MODIFY COLUMN uuid VARCHAR(36) NOT NULL");
        $db->pdo->exec("ALTER TABLE notifications ADD UNIQUE (uuid)");
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("ALTER TABLE notifications DROP COLUMN uuid");
    }
}
