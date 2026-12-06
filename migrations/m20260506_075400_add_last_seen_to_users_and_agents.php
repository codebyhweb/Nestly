<?php

class m20260506_075400_add_last_seen_to_users_and_agents
{
    public function up()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE users ADD COLUMN last_seen TIMESTAMP NULL");
        $db->pdo->exec("ALTER TABLE agents ADD COLUMN last_seen TIMESTAMP NULL");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE users DROP COLUMN last_seen");
        $db->pdo->exec("ALTER TABLE agents DROP COLUMN last_seen");
    }
}
