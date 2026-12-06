<?php

use core\Application;

class m20260424_154311_add_location_to_roommate_requests
{
    public function up()
    {
        $db = Application::$app->db;
        $db->pdo->exec("ALTER TABLE roommate_requests ADD COLUMN state_id INT NULL AFTER user_id");
        $db->pdo->exec("ALTER TABLE roommate_requests ADD COLUMN city_id INT NULL AFTER state_id");
        $db->pdo->exec("ALTER TABLE roommate_requests ADD COLUMN axis_id INT NULL AFTER city_id");
        
        // Add foreign keys if possible, but let's stick to simple columns for now to match Listing migration
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("ALTER TABLE roommate_requests DROP COLUMN axis_id");
        $db->pdo->exec("ALTER TABLE roommate_requests DROP COLUMN city_id");
        $db->pdo->exec("ALTER TABLE roommate_requests DROP COLUMN state_id");
    }
}
