<?php

/**
 * Migration: Admin Audit Logs
 */
class m20260424_163840_create_admin_logs
{
    public function up()
    {
        $db = \core\Application::$app->db;
        
        $db->pdo->exec("CREATE TABLE admin_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            admin_id INT NOT NULL,
            action VARCHAR(255),
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE CASCADE
        )");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("DROP TABLE admin_logs");
    }
}
