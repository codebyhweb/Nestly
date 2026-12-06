<?php

/**
 * Migration: Add UUIDs to Agent Portal tables
 */
class m0006_add_uuids
{
    public function up()
    {
        $db = \core\Application::$app->db;
        
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN uuid VARCHAR(36) NOT NULL UNIQUE AFTER id");
        $db->pdo->exec("ALTER TABLE agent_verifications ADD COLUMN uuid VARCHAR(36) NOT NULL UNIQUE AFTER id");
        $db->pdo->exec("ALTER TABLE agent_payments ADD COLUMN uuid VARCHAR(36) NOT NULL UNIQUE AFTER id");
        $db->pdo->exec("ALTER TABLE chats ADD COLUMN uuid VARCHAR(36) NOT NULL UNIQUE AFTER id");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE chats DROP COLUMN uuid");
        $db->pdo->exec("ALTER TABLE agent_payments DROP COLUMN uuid");
        $db->pdo->exec("ALTER TABLE agent_verifications DROP COLUMN uuid");
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN uuid");
    }
}
