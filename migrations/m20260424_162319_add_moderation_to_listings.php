<?php

/**
 * Migration: Listing Moderation Fields
 */
class m20260424_162319_add_moderation_to_listings
{
    public function up()
    {
        $db = \core\Application::$app->db;
        
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN is_flagged TINYINT(1) DEFAULT 0");
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN rejection_reason TEXT NULL");
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN moderation_notes TEXT NULL");
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN reviewed_at TIMESTAMP NULL");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN reviewed_at");
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN moderation_notes");
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN rejection_reason");
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN is_flagged");
    }
}
