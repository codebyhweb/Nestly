<?php

use core\Application;

class m20260609_140000_add_balances_to_wallet_transactions
{
    public function up()
    {
        $db = Application::$app->db;
        $sql = "
            ALTER TABLE wallet_transactions 
            ADD COLUMN balance_before DECIMAL(15, 2) NOT NULL DEFAULT 0.00 AFTER amount,
            ADD COLUMN balance_after DECIMAL(15, 2) NOT NULL DEFAULT 0.00 AFTER balance_before;
        ";
        $db->pdo->exec($sql);
    }

    public function down()
    {
        $db = Application::$app->db;
        $sql = "
            ALTER TABLE wallet_transactions 
            DROP COLUMN balance_before,
            DROP COLUMN balance_after;
        ";
        $db->pdo->exec($sql);
    }
}
