<?php

/**
 * Migration: Saved Listings (User Bookmarks)
 */
class m0014_saved_listings
{
    public function up()
    {
        $db = \core\Application::$app->db;

        $db->pdo->exec("CREATE TABLE IF NOT EXISTS saved_listings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            listing_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY unique_save (user_id, listing_id),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("DROP TABLE IF EXISTS saved_listings");
    }
}
