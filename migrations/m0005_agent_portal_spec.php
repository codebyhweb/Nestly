<?php

/**
 * Migration: Agent Portal Specification Implementation
 */
class m0005_agent_portal_spec
{
    public function up()
    {
        $db = \core\Application::$app->db;
        
        // 1. Update Agents Table
        $db->pdo->exec("ALTER TABLE agents ADD COLUMN profile_image VARCHAR(255) DEFAULT NULL");
        $db->pdo->exec("ALTER TABLE agents ADD COLUMN bio TEXT DEFAULT NULL");
        $db->pdo->exec("ALTER TABLE agents ADD COLUMN business_name VARCHAR(150) DEFAULT NULL");
        $db->pdo->exec("ALTER TABLE agents ADD COLUMN is_verified TINYINT(1) DEFAULT 0");
        $db->pdo->exec("ALTER TABLE agents ADD COLUMN verification_status ENUM('pending','approved','rejected') DEFAULT 'pending'");
        
        // 2. Listings Table
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS listings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            agent_id INT NOT NULL,
            title VARCHAR(255) NOT NULL,
            description TEXT,
            price DECIMAL(12,2) NOT NULL,
            location VARCHAR(255),
            address TEXT,
            number_of_rooms INT DEFAULT 1,
            roommate_slots INT DEFAULT 0,
            slots_filled INT DEFAULT 0,
            status ENUM('draft','pending','approved','rejected','occupied') DEFAULT 'draft',
            is_paid TINYINT(1) DEFAULT 0,
            payment_id INT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (agent_id) REFERENCES agents(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");

        // 3. Listing Images
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS listing_images (
            id INT AUTO_INCREMENT PRIMARY KEY,
            listing_id INT NOT NULL,
            image_path VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");

        // 4. Agent Verifications
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS agent_verifications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            agent_id INT NOT NULL,
            id_type VARCHAR(50),
            id_number VARCHAR(100),
            id_document VARCHAR(255),
            submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            reviewed_at TIMESTAMP NULL,
            status ENUM('pending','approved','rejected') DEFAULT 'pending',
            admin_note TEXT NULL,
            FOREIGN KEY (agent_id) REFERENCES agents(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");

        // 5. Agent Payments
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS agent_payments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            agent_id INT NOT NULL,
            listing_id INT NULL,
            amount DECIMAL(12,2) NOT NULL,
            payment_method VARCHAR(50),
            reference VARCHAR(150) UNIQUE,
            status ENUM('pending','success','failed') DEFAULT 'pending',
            paid_at TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (agent_id) REFERENCES agents(id) ON DELETE CASCADE,
            FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE SET NULL
        ) ENGINE=InnoDB;");

        // 6. Chats
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS chats (
            id INT AUTO_INCREMENT PRIMARY KEY,
            agent_id INT NOT NULL,
            user_id INT NOT NULL,
            listing_id INT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (agent_id) REFERENCES agents(id) ON DELETE CASCADE,
            FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE SET NULL
        ) ENGINE=InnoDB;");

        // 7. Messages
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            chat_id INT NOT NULL,
            sender_type ENUM('agent','user') NOT NULL,
            sender_id INT NOT NULL,
            message TEXT,
            is_read TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (chat_id) REFERENCES chats(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");

        // 8. Listing Interests (Leads)
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS listing_interests (
            id INT AUTO_INCREMENT PRIMARY KEY,
            listing_id INT NOT NULL,
            user_id INT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("DROP TABLE listing_interests");
        $db->pdo->exec("DROP TABLE messages");
        $db->pdo->exec("DROP TABLE chats");
        $db->pdo->exec("DROP TABLE agent_payments");
        $db->pdo->exec("DROP TABLE agent_verifications");
        $db->pdo->exec("DROP TABLE listing_images");
        $db->pdo->exec("DROP TABLE listings");
    }
}
