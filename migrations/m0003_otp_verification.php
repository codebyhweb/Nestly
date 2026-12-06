<?php

use core\Application;

class m0003_otp_verification
{
    public function up()
    {
        $db = Application::$app->db;

        // Add OTP fields to all user tables
        $tables = ['users', 'agents', 'admins'];
        
        foreach ($tables as $table) {
            $db->pdo->exec("ALTER TABLE $table ADD COLUMN otp_code VARCHAR(10) NULL");
            $db->pdo->exec("ALTER TABLE $table ADD COLUMN otp_expires_at DATETIME NULL");
        }
    }

    public function down()
    {
        // Alter table drop column is not supported in some SQLite versions, 
        // so we'll just leave them or handle if necessary.
    }
}
