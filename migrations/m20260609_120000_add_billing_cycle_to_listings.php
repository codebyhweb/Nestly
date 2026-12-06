<?php

class m20260609_120000_add_billing_cycle_to_listings {
    public function up()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN billing_cycle ENUM('monthly', 'yearly') DEFAULT 'yearly' AFTER price;");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN billing_cycle;");
    }
}
