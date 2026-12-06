<?php

/**
 * Migration: Expand ENUM values for Wallet Transactions and User Payments
 */
class m0020_expand_enums
{
    public function up()
    {
        $db = \core\Application::$app->db;

        // 1. Expand wallet_transactions.category
        // Current: 'funding', 'listing_payment', 'roommate_payment', 'escrow_hold', 'escrow_release', 'refund'
        // Adding: 'listing_fee' (to match some code) and ensuring others are present
        $db->pdo->exec("ALTER TABLE wallet_transactions MODIFY COLUMN category ENUM(
            'funding', 
            'listing_payment', 
            'listing_fee', 
            'roommate_payment', 
            'escrow_hold', 
            'escrow_inspection',
            'escrow_release', 
            'refund'
        ) NOT NULL");

        // 2. Expand user_payments.type
        // Current: 'roommate_post', 'activation_fee'
        // Adding: 'escrow_inspection', 'listing_fee'
        $db->pdo->exec("ALTER TABLE user_payments MODIFY COLUMN type ENUM(
            'roommate_post', 
            'activation_fee', 
            'escrow_inspection', 
            'listing_fee'
        ) NOT NULL");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        
        // Revert to original ENUMs (Careful: this might fail if new values are already in use)
        // We'll just leave them expanded in down() or revert to a safe subset.
    }
}
