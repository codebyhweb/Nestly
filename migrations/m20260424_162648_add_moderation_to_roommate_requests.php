<?php

/**
 * Migration: Roommate Request Moderation Fields
 */
class m20260424_162648_add_moderation_to_roommate_requests
{
    public function up()
    {
        $db = \core\Application::$app->db;
        
        $db->pdo->exec("ALTER TABLE roommate_requests ADD COLUMN is_flagged TINYINT(1) DEFAULT 0");
        $db->pdo->exec("ALTER TABLE roommate_requests ADD COLUMN moderation_notes TEXT NULL");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE roommate_requests DROP COLUMN moderation_notes");
        $db->pdo->exec("ALTER TABLE roommate_requests DROP COLUMN is_flagged");
    }
}
