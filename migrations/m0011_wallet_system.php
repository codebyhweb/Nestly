<?php

/**
 * Migration: Wallet System implementation for Users and Agents
 */
class m0011_wallet_system
{
    public function up()
    {
        $db = \core\Application::$app->db;
        
        // 1. Wallets Table
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS wallets (
            id INT AUTO_INCREMENT PRIMARY KEY,
            owner_type ENUM('user','agent') NOT NULL,
            owner_id INT NOT NULL,
            balance DECIMAL(14,2) DEFAULT 0.00,
            currency VARCHAR(10) DEFAULT 'NGN',
            status ENUM('active','suspended') DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY owner_unique (owner_type, owner_id)
        ) ENGINE=InnoDB;");

        // 2. Wallet Transactions Table
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS wallet_transactions (
            id INT AUTO_INCREMENT PRIMARY KEY,
            wallet_id INT NOT NULL,
            type ENUM('credit', 'debit') NOT NULL,
            category ENUM('funding', 'listing_payment', 'roommate_payment', 'escrow_hold', 'escrow_release', 'refund') NOT NULL,
            amount DECIMAL(14,2) NOT NULL,
            reference VARCHAR(150) UNIQUE,
            description TEXT,
            status ENUM('pending','success','failed') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (wallet_id) REFERENCES wallets(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");

        // 3. Update Payments Tables
        $db->pdo->exec("ALTER TABLE agent_payments ADD COLUMN wallet_transaction_id INT NULL");
        
        // Check if user_payments exists, if not create a minimal one for the spec
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS user_payments (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            listing_id INT NULL,
            amount DECIMAL(12,2) NOT NULL,
            reference VARCHAR(150) UNIQUE,
            status ENUM('pending','success','failed') DEFAULT 'pending',
            wallet_transaction_id INT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("DROP TABLE wallet_transactions");
        $db->pdo->exec("DROP TABLE wallets");
        $db->pdo->exec("ALTER TABLE agent_payments DROP COLUMN wallet_transaction_id");
        $db->pdo->exec("DROP TABLE user_payments");
    }
}
