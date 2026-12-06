<?php

use core\Application;

class m0002_auth_system
{
    public function up()
    {
        $db = Application::$app->db;

        // Ensure users table matches the requirements (it likely already exists from m0001)
        // We might want to add verification and reset fields to it
        $db->pdo->exec("ALTER TABLE users ADD COLUMN phone VARCHAR(20) NULL");
        $db->pdo->exec("ALTER TABLE users ADD COLUMN verification_token VARCHAR(100) NULL");
        $db->pdo->exec("ALTER TABLE users ADD COLUMN email_verified_at TIMESTAMP NULL");
        $db->pdo->exec("ALTER TABLE users ADD COLUMN reset_password_token VARCHAR(100) NULL");
        $db->pdo->exec("ALTER TABLE users ADD COLUMN reset_token_expires_at TIMESTAMP NULL");

        // Agents Table
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS agents (
            id {$db->pk()},
            uuid VARCHAR(36) NOT NULL UNIQUE,
            email VARCHAR(255) NOT NULL UNIQUE,
            username VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            first_name VARCHAR(255),
            last_name VARCHAR(255),
            phone VARCHAR(20),
            company_name VARCHAR(255),
            status INTEGER DEFAULT 1,
            verification_token VARCHAR(100) NULL,
            email_verified_at TIMESTAMP NULL,
            reset_password_token VARCHAR(100) NULL,
            reset_token_expires_at TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // Admins Table
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS admins (
            id {$db->pk()},
            uuid VARCHAR(36) NOT NULL UNIQUE,
            email VARCHAR(255) NOT NULL UNIQUE,
            username VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            first_name VARCHAR(255),
            last_name VARCHAR(255),
            phone VARCHAR(20),
            role VARCHAR(50) DEFAULT 'admin',
            status INTEGER DEFAULT 1,
            verification_token VARCHAR(100) NULL,
            email_verified_at TIMESTAMP NULL,
            reset_password_token VARCHAR(100) NULL,
            reset_token_expires_at TIMESTAMP NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE agents");
        $db->pdo->exec("DROP TABLE admins");
        
        // Note: Down migration for Alter Table is tricky in some SQL dialects, 
        // but for SQLite it's better to just leave them or reconstruct if critical.
    }
}
