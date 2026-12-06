<?php

/**
 * Migration: Adding Agent Reviews for Ratings Support
 */
class m0010_agent_reviews
{
    public function up()
    {
        $db = \core\Application::$app->db;
        
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS agent_reviews (
            id INT AUTO_INCREMENT PRIMARY KEY,
            agent_id INT NOT NULL,
            user_id INT NOT NULL,
            rating TINYINT NOT NULL CHECK (rating >= 1 AND rating <= 5),
            review TEXT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (agent_id) REFERENCES agents(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("DROP TABLE agent_reviews");
    }
}
