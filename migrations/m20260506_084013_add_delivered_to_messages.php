<?php

use core\Application;

class m20260506_084013_add_delivered_to_messages
{
    public function up()
    {
        $db = Application::$app->db;
        $db->pdo->exec("ALTER TABLE messages ADD COLUMN is_delivered TINYINT(1) DEFAULT 0 AFTER is_read");
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("ALTER TABLE messages DROP COLUMN is_delivered");
    }
}
