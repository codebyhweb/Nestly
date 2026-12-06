<?php

use core\Application;

class m0025_admin_rbac {
    public function up()
    {
        $db = Application::$app->db;
        
        $db->pdo->exec("CREATE TABLE IF NOT EXISTS admin_roles (
            id {$db->pk()},
            name VARCHAR(50) NOT NULL UNIQUE,
            display_name VARCHAR(100) NOT NULL,
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        $db->pdo->exec("CREATE TABLE IF NOT EXISTS admin_permissions (
            id {$db->pk()},
            name VARCHAR(50) NOT NULL UNIQUE,
            display_name VARCHAR(100) NOT NULL,
            description TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        $db->pdo->exec("CREATE TABLE IF NOT EXISTS admin_role_permissions (
            role_id INTEGER NOT NULL,
            permission_id INTEGER NOT NULL,
            PRIMARY KEY (role_id, permission_id)
        )");

        $db->pdo->exec("CREATE TABLE IF NOT EXISTS admin_user_roles (
            admin_id INTEGER NOT NULL,
            role_id INTEGER NOT NULL,
            PRIMARY KEY (admin_id, role_id)
        )");

        // Seeding Data
        $roles = [
            ['super_admin', 'Super Admin', 'Has full access to all system features.'],
            ['moderator', 'Moderator', 'Can manage users, listings, and content.'],
            ['support', 'Support Staff', 'Can handle support tickets and view user info.'],
            ['finance', 'Finance Manager', 'Can manage transactions, wallets, and payouts.']
        ];

        $stmt = $db->pdo->prepare("INSERT INTO admin_roles (name, display_name, description) VALUES (?, ?, ?)");
        foreach ($roles as $r) {
            $stmt->execute($r);
        }

        $permissions = [
            ['manage_admins', 'Manage Admins', 'Can add, edit, or remove administrative users.'],
            ['manage_users', 'Manage Users', 'Can manage regular users and agents.'],
            ['manage_listings', 'Manage Listings', 'Can approve, reject, or delete listings.'],
            ['manage_finance', 'Manage Finance', 'Can view transactions, adjust wallets, and manage escrow.'],
            ['manage_disputes', 'Manage Disputes', 'Can resolve escrow and general disputes.'],
            ['manage_support', 'Manage Support', 'Can reply to and resolve support tickets.'],
            ['manage_system', 'Manage System', 'Can update platform-wide settings and send global notifications.']
        ];

        $stmt = $db->pdo->prepare("INSERT INTO admin_permissions (name, display_name, description) VALUES (?, ?, ?)");
        foreach ($permissions as $p) {
            $stmt->execute($p);
        }

        // Fetch roles and permissions to map them
        $roleMap = [];
        foreach ($db->pdo->query("SELECT id, name FROM admin_roles")->fetchAll(\PDO::FETCH_ASSOC) as $row) {
            $roleMap[$row['name']] = $row['id'];
        }

        $permMap = [];
        foreach ($db->pdo->query("SELECT id, name FROM admin_permissions")->fetchAll(\PDO::FETCH_ASSOC) as $row) {
            $permMap[$row['name']] = $row['id'];
        }

        $rolePermissions = [
            'super_admin' => array_keys($permMap),
            'moderator' => ['manage_users', 'manage_listings', 'manage_disputes'],
            'support' => ['manage_users', 'manage_support'],
            'finance' => ['manage_finance', 'manage_disputes']
        ];

        $stmt = $db->pdo->prepare("INSERT INTO admin_role_permissions (role_id, permission_id) VALUES (?, ?)");
        foreach ($rolePermissions as $roleName => $perms) {
            $roleId = $roleMap[$roleName] ?? null;
            if ($roleId) {
                foreach ($perms as $permName) {
                    $permId = $permMap[$permName] ?? null;
                    if ($permId) {
                        $stmt->execute([$roleId, $permId]);
                    }
                }
            }
        }

        // Map existing admins who have role='admin' to super_admin or we can just give super_admin to all existing admins for now
        $stmt = $db->pdo->prepare("INSERT INTO admin_user_roles (admin_id, role_id) SELECT id, ? FROM admins");
        if (isset($roleMap['super_admin'])) {
            $stmt->execute([$roleMap['super_admin']]);
        }
    }

    public function down()
    {
        $db = Application::$app->db;
        $db->pdo->exec("DROP TABLE IF EXISTS admin_user_roles");
        $db->pdo->exec("DROP TABLE IF EXISTS admin_role_permissions");
        $db->pdo->exec("DROP TABLE IF EXISTS admin_permissions");
        $db->pdo->exec("DROP TABLE IF EXISTS admin_roles");
    }
}
