<?php

/**
 * Migration: Enhanced Listing Details
 */
class m0008_detailed_listings
{
    public function up()
    {
        $db = \core\Application::$app->db;
        
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN property_type ENUM('apartment', 'house', 'townhouse', 'condo') DEFAULT 'apartment'");
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN bathroom_type ENUM('private', 'dedicated', 'shared') DEFAULT 'private'");
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN is_furnished TINYINT(1) DEFAULT 0");
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN deposit DECIMAL(12,2) DEFAULT 0.00");
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN available_from DATE");
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN lease_length VARCHAR(50) DEFAULT '12 Months'");
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN utilities_included TINYINT(1) DEFAULT 0");
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN cleanliness ENUM('relaxed', 'standard', 'spotless') DEFAULT 'standard'");
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN lifestyle_prefs JSON");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN lifestyle_prefs");
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN cleanliness");
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN utilities_included");
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN lease_length");
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN available_from");
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN deposit");
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN is_furnished");
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN bathroom_type");
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN property_type");
    }
}
