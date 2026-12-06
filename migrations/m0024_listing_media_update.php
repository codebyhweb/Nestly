<?php

/**
 * Migration: Listing Media Update
 */
class m0024_listing_media_update
{
    public function up()
    {
        $db = \core\Application::$app->db;
        
        // Add featured_image and video_path to listings
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN featured_image VARCHAR(255) DEFAULT NULL");
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN video_path VARCHAR(255) DEFAULT NULL");
        
        // Update listing_images to handle Drive IDs/URLs if needed (already VARCHAR(255))
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN video_path");
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN featured_image");
    }
}
