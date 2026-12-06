<?php

class m20260506_082413_add_attachments_to_messages
{
    public function up()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE messages ADD COLUMN file_path VARCHAR(255) DEFAULT NULL");
        $db->pdo->exec("ALTER TABLE messages ADD COLUMN file_type VARCHAR(50) DEFAULT NULL");
        $db->pdo->exec("ALTER TABLE messages ADD COLUMN file_name VARCHAR(255) DEFAULT NULL");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE messages DROP COLUMN file_path");
        $db->pdo->exec("ALTER TABLE messages DROP COLUMN file_type");
        $db->pdo->exec("ALTER TABLE messages DROP COLUMN file_name");
    }
}
