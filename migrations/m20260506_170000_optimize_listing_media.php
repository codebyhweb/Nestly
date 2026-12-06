<?php

class m20260506_170000_optimize_listing_media
{
    public function up()
    {
        $db = \core\Application::$app->db;
        
        // Add thumbnail_url to listing_images
        $db->pdo->exec("ALTER TABLE listing_images ADD COLUMN thumbnail_url TEXT DEFAULT NULL");
        
        // Update featured_image to TEXT and add its thumbnail
        $db->pdo->exec("ALTER TABLE listings MODIFY COLUMN featured_image TEXT DEFAULT NULL");
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN featured_thumbnail TEXT DEFAULT NULL");
        
        // Update image_path in listing_images to TEXT for longer URLs
        $db->pdo->exec("ALTER TABLE listing_images MODIFY COLUMN image_path TEXT NOT NULL");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE listing_images DROP COLUMN thumbnail_url");
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN featured_thumbnail");
        // Reverting MODIFY columns back to VARCHAR(255) might lose data if it was > 255, 
        // but for down() it's generally expected.
        $db->pdo->exec("ALTER TABLE listings MODIFY COLUMN featured_image VARCHAR(255) DEFAULT NULL");
        $db->pdo->exec("ALTER TABLE listing_images MODIFY COLUMN image_path VARCHAR(255) NOT NULL");
    }
}
