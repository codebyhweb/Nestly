<?php

/**
 * Migration: Chat Moderation Fields
 */
class m20260424_162800_add_flag_to_chats
{
    public function up()
    {
        $db = \core\Application::$app->db;
        
        $db->pdo->exec("ALTER TABLE chats ADD COLUMN is_flagged TINYINT(1) DEFAULT 0");
        $db->pdo->exec("ALTER TABLE chats ADD COLUMN flag_reason TEXT NULL");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE chats DROP COLUMN flag_reason");
        $db->pdo->exec("ALTER TABLE chats DROP COLUMN is_flagged");
    }
}
