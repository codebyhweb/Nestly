<?php

/**
 * Migration: Add Inspection Scheduling to Escrow
 */
class m0017_escrow_scheduling
{
    public function up()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE escrow_transactions 
            ADD COLUMN inspection_date DATE NULL AFTER status,
            ADD COLUMN inspection_time TIME NULL AFTER inspection_date,
            ADD COLUMN inspection_status ENUM('not_scheduled', 'scheduled', 'completed', 'missed') DEFAULT 'not_scheduled' AFTER inspection_time;
        ");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE escrow_transactions 
            DROP COLUMN inspection_date,
            DROP COLUMN inspection_time,
            DROP COLUMN inspection_status;
        ");
    }
}
