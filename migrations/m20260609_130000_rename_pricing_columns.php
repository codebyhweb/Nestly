<?php

/**
 * Migration to rename price to recurring_payment and agreement_commission to first_payment
 */
class m20260609_130000_rename_pricing_columns
{
    public function up()
    {
        $pdo = \core\Application::$app->db->pdo;
        // Check if the old columns exist before renaming
        $stmt = $pdo->query("SHOW COLUMNS FROM listings LIKE 'price'");
        if ($stmt->rowCount() > 0) {
            $pdo->exec("ALTER TABLE listings CHANGE price recurring_payment DECIMAL(15,2) NOT NULL DEFAULT 0");
        }

        $stmt = $pdo->query("SHOW COLUMNS FROM listings LIKE 'agreement_commission'");
        if ($stmt->rowCount() > 0) {
            $pdo->exec("ALTER TABLE listings CHANGE agreement_commission first_payment DECIMAL(15,2) DEFAULT 0");
        }
    }

    public function down()
    {
        $pdo = \core\Application::$app->db->pdo;
        $stmt = $pdo->query("SHOW COLUMNS FROM listings LIKE 'recurring_payment'");
        if ($stmt->rowCount() > 0) {
            $pdo->exec("ALTER TABLE listings CHANGE recurring_payment price DECIMAL(15,2) NOT NULL DEFAULT 0");
        }

        $stmt = $pdo->query("SHOW COLUMNS FROM listings LIKE 'first_payment'");
        if ($stmt->rowCount() > 0) {
            $pdo->exec("ALTER TABLE listings CHANGE first_payment agreement_commission DECIMAL(15,2) DEFAULT 0");
        }
    }
}
