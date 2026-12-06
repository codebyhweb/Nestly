<?php

class m20260506_164500_add_thumbnail_url_to_messages
{
    public function up()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE messages ADD COLUMN thumbnail_url TEXT DEFAULT NULL");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE messages DROP COLUMN thumbnail_url");
    }
}
