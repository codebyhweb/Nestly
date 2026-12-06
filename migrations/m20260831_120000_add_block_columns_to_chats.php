<?php

class m20260831_120000_add_block_columns_to_chats
{
    public function up()
    {
        $db = \core\Application::$app->db;
        $pdo = $db->pdo;
        $existing = $pdo->query("SHOW COLUMNS FROM chats")->fetchAll(\PDO::FETCH_COLUMN);

        if (!in_array('is_blocked', $existing)) {
            $pdo->exec("ALTER TABLE chats ADD COLUMN is_blocked TINYINT(1) DEFAULT 0");
        }

        if (!in_array('blocked_by', $existing)) {
            $pdo->exec("ALTER TABLE chats ADD COLUMN blocked_by INT DEFAULT NULL");
        }
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $pdo = $db->pdo;
        $existing = $pdo->query("SHOW COLUMNS FROM chats")->fetchAll(\PDO::FETCH_COLUMN);

        if (in_array('is_blocked', $existing)) {
            $pdo->exec("ALTER TABLE chats DROP COLUMN is_blocked");
        }

        if (in_array('blocked_by', $existing)) {
            $pdo->exec("ALTER TABLE chats DROP COLUMN blocked_by");
        }
    }
}
