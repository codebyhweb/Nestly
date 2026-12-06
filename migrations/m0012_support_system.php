<?php

/**
 * Migration: Support and Dispute System
 */
class m0012_support_system
{
    public function up()
    {
        $db = \core\Application::$app->db;
        
        // 1. support_tickets
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS support_tickets (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            user_type ENUM('user','agent') NOT NULL,
            user_id INT NOT NULL,
            subject VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            category ENUM('general','payment','listing','roommate','escrow','account') DEFAULT 'general',
            priority ENUM('low','medium','high') DEFAULT 'medium',
            status ENUM('open','in_progress','resolved','closed') DEFAULT 'open',
            assigned_admin_id INT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB;");

        // 2. ticket_messages
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS ticket_messages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            ticket_id INT NOT NULL,
            sender_type ENUM('user','agent','admin') NOT NULL,
            sender_id INT NOT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (ticket_id) REFERENCES support_tickets(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");

        // 3. ticket_attachments
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS ticket_attachments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            ticket_id INT NOT NULL,
            file_path VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (ticket_id) REFERENCES support_tickets(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");

        // 4. disputes (escrow-related)
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS disputes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            uuid VARCHAR(36) NOT NULL UNIQUE,
            transaction_id INT NOT NULL,
            raised_by_type ENUM('user','agent') NOT NULL,
            raised_by_id INT NOT NULL,
            reason TEXT,
            status ENUM('open','under_review','resolved','rejected') DEFAULT 'open',
            resolution TEXT NULL,
            resolved_by INT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            resolved_at TIMESTAMP NULL
        ) ENGINE=InnoDB;");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("DROP TABLE disputes");
        $db->pdo->exec("DROP TABLE ticket_attachments");
        $db->pdo->exec("DROP TABLE ticket_messages");
        $db->pdo->exec("DROP TABLE support_tickets");
    }
}
