<?php

/**
 * Migration: Add profile_image to users table
 */
class m0009_user_profile_image
{
    public function up()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE users ADD COLUMN profile_image VARCHAR(255) DEFAULT NULL");
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        // ALTER TABLE DROP COLUMN is not supported in SQLite, but we are using MySQL/InnoDB as per engine tags in other migrations
        $db->pdo->exec("ALTER TABLE users DROP COLUMN profile_image");
    }
}
