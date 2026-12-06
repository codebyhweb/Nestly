<?php

class m20260518_100000_add_notification_preferences
{
    public function up()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE users ADD COLUMN notification_preferences JSON DEFAULT NULL");
        $db->pdo->exec("ALTER TABLE agents ADD COLUMN notification_preferences JSON DEFAULT NULL");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE users DROP COLUMN notification_preferences");
        $db->pdo->exec("ALTER TABLE agents DROP COLUMN notification_preferences");
    }
}
