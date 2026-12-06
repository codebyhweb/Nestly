<?php

/**
 * Migration: Escrow System (Inspection Fees)
 */
class m0016_escrow_system
{
    public function up()
    {
        $db = \core\Application::$app->db;

        $db->pdo->exec("CREATE TABLE IF NOT EXISTS escrow_transactions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(255) UNIQUE NOT NULL,
            user_id INT NOT NULL,
            agent_id INT NOT NULL,
            listing_id INT NOT NULL,
            amount DECIMAL(10,2) NOT NULL,
            status ENUM('pending', 'held', 'released', 'disputed', 'refunded') DEFAULT 'pending',
            payment_reference VARCHAR(255) NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (agent_id) REFERENCES agents(id) ON DELETE CASCADE,
            FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("DROP TABLE IF EXISTS escrow_transactions");
    }
}
