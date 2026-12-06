<?php

use core\Application;

class m0026_remove_admin_verification_fields
{
    public function up()
    {
        $db = Application::$app->db;

        try {
            $db->pdo->exec("ALTER TABLE admins DROP COLUMN otp_code");
            $db->pdo->exec("ALTER TABLE admins DROP COLUMN otp_expires_at");
            $db->pdo->exec("ALTER TABLE admins DROP COLUMN verification_token");
            $db->pdo->exec("ALTER TABLE admins DROP COLUMN email_verified_at");
        } catch (\Exception $e) {
            error_log("Could not drop columns (possibly unsupported in this SQLite version): " . $e->getMessage());
        }
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("ALTER TABLE admins ADD COLUMN otp_code VARCHAR(10) NULL");
        $db->pdo->exec("ALTER TABLE admins ADD COLUMN otp_expires_at DATETIME NULL");
        $db->pdo->exec("ALTER TABLE admins ADD COLUMN verification_token VARCHAR(100) NULL");
        $db->pdo->exec("ALTER TABLE admins ADD COLUMN email_verified_at TIMESTAMP NULL");
    }
}
