<?php

/**
 * Migration: Combine Agreement and Commission
 */
class m0023_combine_listing_fees
{
    public function up()
    {
        $db = \core\Application::$app->db;
        
        // Add the combined column
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN agreement_commission DECIMAL(12,2) DEFAULT 0.00 AFTER price");
        
        // Drop the old individual columns (if they exist from m0022)
        try {
            $db->pdo->exec("ALTER TABLE listings DROP COLUMN agreement");
            $db->pdo->exec("ALTER TABLE listings DROP COLUMN commission");
        } catch (\Throwable $e) {
            // Might not exist if m0022 failed or was different
        }
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN agreement_commission");
    }
}
