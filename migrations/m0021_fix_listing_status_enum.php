<?php

/**
 * Migration: Add 'active' status to Listings ENUM
 */
class m0021_fix_listing_status_enum
{
    public function up()
    {
        $db = \core\Application::$app->db;

        // Add 'active' to listings.status
        // Current: 'draft','pending','approved','rejected','occupied'
        $db->pdo->exec("ALTER TABLE listings MODIFY COLUMN status ENUM(
            'draft',
            'pending',
            'approved',
            'active',
            'rejected',
            'occupied'
        ) DEFAULT 'draft'");
    }

    public function down()
    {
        // Not easily reversible without data loss if 'active' is used
    }
}
