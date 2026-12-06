<?php

/**
 * Migration: Location System (States, Cities, Axes)
 */
class m0018_location_system
{
    public function up()
    {
        $db = \core\Application::$app->db;

        // 1. States Table
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS locations_states (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL
        ) ENGINE=InnoDB;");

        // 2. Cities Table
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS locations_cities (
            id INT AUTO_INCREMENT PRIMARY KEY,
            state_id INT NOT NULL,
            name VARCHAR(100) NOT NULL,
            FOREIGN KEY (state_id) REFERENCES locations_states(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");

        // 3. Axes Table
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS locations_axes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            city_id INT NOT NULL,
            name VARCHAR(100) NOT NULL,
            FOREIGN KEY (city_id) REFERENCES locations_cities(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;");

        // 4. Update Listings Table
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN state_id INT NULL");
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN city_id INT NULL");
        $db->pdo->exec("ALTER TABLE listings ADD COLUMN axis_id INT NULL");

        // 5. Seed Ogun State
        $db->pdo->exec("INSERT INTO locations_states (name) VALUES ('Ogun')");
        $stateId = $db->pdo->lastInsertId();

        $locations = [
            "Ago_Iwoye" => [
                "Mariam Axis", "Pepsi Axis", "Abusi Road", "Checking Point", "Fowoseje", 
                "Mini Campus Road", "Back of Mini Campus", "Akinz Area", "Pitman", "Iyan-Agba",
                "PS Gate Axis", "OOU Junction", "Ayetoro Road", "University Road", "Wosam Arena",
                "Dynamic Church Axis", "Fatima Castle", "Ibara", "Okesipin", "Permanent Site (PS)",
                "Ibipe Market", "Ibipe Road", "Isamuro Central", "Imoro Road", "Isamuro Clinic Axis",
                "Odenusi Street", "Ago Garage", "Station Road (Ago)", "High Street", "Oke-Odo",
                "Imosu Junction", "Imososi", "Igan Road", "Idode", "Ajina", 
                "Odosinusi", "Konigba Road", "Itamerin", "Fibigbade Road", "Awotele Street",
                "Idagolu", "Lavida Estate Area", "Lofun", "Abobi", "Erebe", 
                "Limelite Avenue", "Imere", "Imoro", "Odomagbo", "Quarry Road"
            ],
            "Ijebu_Igbo" => [
                "Atikori Central", "Station Road (Igbo)", "Mosalasi Central", "Police Station Axis", "Oke-Sopen Upper",
                "Oke-Sopen Lower", "Abekoko", "Oda-Komi", "Ibonwon", "Obada Market Area",
                "Ojowo Central", "Japara Central", "Abijaparako Palace Axis", "Molu Car Wash", "Itamerin (Igbo)",
                "Iperu Road", "Agbo-Malu", "Aparaki", "Asigidi", "Ome",
                "Agbejo", "Osunbudepo", "Oke-Agbo", "Ikanigbo", "Fowoseje (Igbo)"
            ],
            "Oru_Ijebu" => [
                "Oru Central", "Oru Refugee Camp Axis", "Be-Happy Filling Station", "Oru-Ago Road", "Sagun Street",
                "Oru Market", "Oru Junction", "Oru Estate", "New Site Oru", "Ibadan Road Axis"
            ],
            "Awa_Ijebu" => [
                "Awa Town", "OOU Faculty of Agric Axis", "Awa-Ibadan Road", "Awa-Ilaporu Road", "Awa Central",
                "Awa Market", "Awa New Site", "Agric Gate Area", "Ilaporu Central", "Ilaporu Outskirts"
            ],
            "Mamu" => [
                "Mamu Central", "Ehin-Etiri", "Dako", "Ibadan Border Axis", "Mamu Market",
                "Osun", "Ako", "Gelete", "Onigbagbo", "Mamu Junction"
            ]
        ];

        foreach ($locations as $cityName => $axes) {
            $cityNameDisplay = str_replace('_', ' ', $cityName);
            $stmt = $db->pdo->prepare("INSERT INTO locations_cities (state_id, name) VALUES (?, ?)");
            $stmt->execute([$stateId, $cityNameDisplay]);
            $cityId = $db->pdo->lastInsertId();

            foreach ($axes as $axisName) {
                $stmt = $db->pdo->prepare("INSERT INTO locations_axes (city_id, name) VALUES (?, ?)");
                $stmt->execute([$cityId, $axisName]);
            }
        }
    }

    public function down()
    {
        $db = \core\Application::$app->db;
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN axis_id");
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN city_id");
        $db->pdo->exec("ALTER TABLE listings DROP COLUMN state_id");
        $db->pdo->exec("DROP TABLE locations_axes");
        $db->pdo->exec("DROP TABLE locations_cities");
        $db->pdo->exec("DROP TABLE locations_states");
    }
}
