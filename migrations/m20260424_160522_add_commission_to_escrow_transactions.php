<?php

/**
 * Migration: Add commission tracking to escrow transactions
 */
class m20260424_160522_add_commission_to_escrow_transactions
{
    public function up()
    {
        $db = \core\Application::$app->db;
        
        $db->pdo->exec("ALTER TABLE escrow_transactions ADD COLUMN commission_rate DECIMAL(5,2) DEFAULT 3.00 AFTER amount");
        $db->pdo->exec("ALTER TABLE escrow_transactions ADD COLUMN commission_amount DECIMAL(10,2) DEFAULT 0.00 AFTER commission_rate");
        $db->pdo->exec("ALTER TABLE escrow_transactions ADD COLUMN net_amount DECIMAL(10,2) DEFAULT 0.00 AFTER commission_amount");
        
        // Update existing transactions (if any)
        $db->pdo->exec("UPDATE escrow_transactions SET commission_amount = amount * 0.03, net_amount = amount - (amount * 0.03)");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE escrow_transactions DROP COLUMN net_amount");
        $db->pdo->exec("ALTER TABLE escrow_transactions DROP COLUMN commission_amount");
        $db->pdo->exec("ALTER TABLE escrow_transactions DROP COLUMN commission_rate");
    }
}
