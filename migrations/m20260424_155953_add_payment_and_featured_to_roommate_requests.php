<?php

/**
 * Migration: Add payment and featured tracking to roommate requests
 */
class m20260424_155953_add_payment_and_featured_to_roommate_requests
{
    public function up()
    {
        $db = \core\Application::$app->db;
        
        // Add columns to roommate_requests
        $db->pdo->exec("ALTER TABLE roommate_requests ADD COLUMN is_paid TINYINT(1) DEFAULT 0 AFTER status");
        $db->pdo->exec("ALTER TABLE roommate_requests ADD COLUMN amount_paid DECIMAL(12,2) DEFAULT 0.00 AFTER is_paid");
        $db->pdo->exec("ALTER TABLE roommate_requests ADD COLUMN is_featured TINYINT(1) DEFAULT 0 AFTER amount_paid");
        $db->pdo->exec("ALTER TABLE roommate_requests ADD COLUMN featured_until TIMESTAMP NULL AFTER is_featured");
        
        // Ensure existing active posts are marked as paid (retroactive fix)
        $db->pdo->exec("UPDATE roommate_requests SET is_paid = 1, amount_paid = 1000.00 WHERE status = 'active'");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE roommate_requests DROP COLUMN featured_until");
        $db->pdo->exec("ALTER TABLE roommate_requests DROP COLUMN is_featured");
        $db->pdo->exec("ALTER TABLE roommate_requests DROP COLUMN amount_paid");
        $db->pdo->exec("ALTER TABLE roommate_requests DROP COLUMN is_paid");
    }
}
