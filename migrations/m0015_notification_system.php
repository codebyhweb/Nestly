<?php

/**
 * Migration: Notification System
 */
class m0015_notification_system
{
    public function up()
    {
        $db = \core\Application::$app->db;

        $db->pdo->exec("CREATE TABLE IF NOT EXISTS notifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            recipient_type ENUM('user','agent') NOT NULL,
            recipient_id INT NOT NULL,
            title VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            type VARCHAR(100), 
            reference_id INT NULL,
            is_read TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX (recipient_type, recipient_id)
        ) ENGINE=InnoDB;");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("DROP TABLE IF EXISTS notifications");
    }
}
