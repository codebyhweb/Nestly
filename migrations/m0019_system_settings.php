<?php

use core\Application;

class m0019_system_settings
{
    public function up()
    {
        $db = Application::$app->db;

        $db->pdo->exec("CREATE TABLE IF NOT EXISTS system_settings (
            id {$db->pk()},
            key_name VARCHAR(255) NOT NULL UNIQUE,
            key_value TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // Insert default currency symbol
        $db->pdo->exec("INSERT INTO system_settings (key_name, key_value) VALUES ('currency_symbol', '₦')");
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE system_settings");
    }
}
