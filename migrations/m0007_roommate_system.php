<?php

/**
 * Migration: Roommate System & Generic Chat Support
 */
class m0007_roommate_system
{
    public function up()
    {
        $db = \core\Application::$app->db;
        
        // 1. Drop existing chats and messages to recreate with new structure
        $db->pdo->exec("DROP TABLE IF EXISTS messages");
        $db->pdo->exec("DROP TABLE IF EXISTS chats");

        // 2. Recreate Chats table with generic support
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS chats (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            user_one_id INT NOT NULL,
            user_two_id INT NULL, -- Null if chatting with an agent
            agent_id INT NULL,    -- Null if chatting with a user
            listing_id INT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_one_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (user_two_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (agent_id) REFERENCES agents(id) ON DELETE CASCADE,
            FOREIGN KEY (listing_id) REFERENCES listings(id) ON DELETE SET NULL
        ) ENGINE=InnoDB;");

        // 3. Recreate Messages table
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            chat_id INT NOT NULL,
            sender_type ENUM('user','agent') NOT NULL,
            sender_id INT NOT NULL,
            message TEXT,
            is_read TINYINT(1) DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (chat_id) REFERENCES chats(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");

        // 4. Roommate Requests
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS roommate_requests (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            user_id INT NOT NULL,
            title VARCHAR(255),
            description TEXT,
            budget_min DECIMAL(12,2),
            budget_max DECIMAL(12,2),
            preferred_location VARCHAR(255),
            gender_preference ENUM('male','female','any') DEFAULT 'any',
            lifestyle ENUM('quiet','social','flexible') DEFAULT 'flexible',
            move_in_date DATE,
            status ENUM('active','matched','closed') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");

        // 5. Roommate Interests
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS roommate_interests (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            request_id INT NOT NULL,
            interested_user_id INT NOT NULL,
            message TEXT NULL,
            status ENUM('pending','accepted','rejected') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (request_id) REFERENCES roommate_requests(id) ON DELETE CASCADE,
            FOREIGN KEY (interested_user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");

        // 6. Roommate Matches
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS roommate_matches (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            request_id INT NOT NULL,
            user_one_id INT NOT NULL,
            user_two_id INT NOT NULL,
            matched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            status ENUM('active','cancelled') DEFAULT 'active',
            FOREIGN KEY (request_id) REFERENCES roommate_requests(id) ON DELETE CASCADE,
            FOREIGN KEY (user_one_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (user_two_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");

        // 7. User Payments
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS user_payments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            user_id INT NOT NULL,
            type ENUM('roommate_post','activation_fee') NOT NULL,
            amount DECIMAL(12,2) NOT NULL,
            reference VARCHAR(150) UNIQUE,
            status ENUM('pending','success','failed') DEFAULT 'pending',
            paid_at TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");

        // 8. User Reviews
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS user_reviews (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            reviewer_id INT NOT NULL,
            reviewed_user_id INT NOT NULL,
            rating INT CHECK (rating BETWEEN 1 AND 5),
            comment TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (reviewer_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (reviewed_user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("DROP TABLE user_reviews");
        $db->pdo->exec("DROP TABLE user_payments");
        $db->pdo->exec("DROP TABLE roommate_matches");
        $db->pdo->exec("DROP TABLE roommate_interests");
        $db->pdo->exec("DROP TABLE roommate_requests");
        $db->pdo->exec("DROP TABLE messages");
        $db->pdo->exec("DROP TABLE chats");
    }
}
