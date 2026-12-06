<?php

namespace core\middlewares;

use core\Application;
use core\BaseMiddleware;
use core\Auth;

class AdminPermissionMiddleware extends BaseMiddleware
{
    public array $permissions = [];
    public array $actions = [];

    public function __construct(array $permissions, array $actions = [])
    {
        $this->permissions = $permissions;
        $this->actions = $actions;
    }

    public function execute()
    {
        if (Application::isGuest()) {
            if (empty($this->actions) || in_array(Application::$app->controller->action, $this->actions)) {
                header("Location: /manage/signin");
                exit;
            }
        }

        if (Auth::type() !== 'admin') {
            if (empty($this->actions) || in_array(Application::$app->controller->action, $this->actions)) {
                Application::$app->session->setFlash('error', 'Unauthorized access.');
                header("Location: /");
                exit;
            }
        }

        $admin = Auth::user();
        if (!$admin) {
            if (empty($this->actions) || in_array(Application::$app->controller->action, $this->actions)) {
                header("Location: /manage/signin");
                exit;
            }
        }

        if (empty($this->actions) || in_array(Application::$app->controller->action, $this->actions)) {
            $hasAccess = false;
            foreach ($this->permissions as $permission) {
                if ($admin->hasPermission($permission)) {
                    $hasAccess = true;
                    break; // If they have at least one of the required permissions for this route
                }
            }

            // Alternatively, some routes might require ALL permissions, but usually it's "any".
            // We'll use "any of the required permissions" logic.
            if (!$hasAccess) {
                Application::$app->session->setFlash('error', 'You do not have permission to perform this action.');
                header("Location: /manage/dashboard");
                exit;
            }
        }
    }
}
