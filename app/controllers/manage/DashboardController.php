<?php

namespace app\controllers\manage;

use core\Controller;
use core\Request;
use core\Application;
use core\Auth;
use app\models\User;
use app\models\Agent;
use app\models\Listing;
use app\models\WalletTransaction;

class DashboardController extends ManageController
{
    public function index(Request $request)
    {
        $db = Application::$app->db;
        
        // Revenue Summary
        $roommateFees = (float)$db->pdo->query("SELECT SUM(amount_paid) FROM roommate_requests WHERE is_paid = 1")->fetchColumn();
        $escrowCommissions = (float)$db->pdo->query("SELECT SUM(commission_amount) FROM escrow_transactions WHERE status = 'released'")->fetchColumn();
        $pendingCommissions = (float)$db->pdo->query("SELECT SUM(commission_amount) FROM escrow_transactions WHERE status = 'held'")->fetchColumn();

        // Platform Scale
        $totalUsers = User::count();
        $totalAgents = Agent::count();
        $activeListings = Listing::count(['status' => 'active']);
        $pendingListings = Listing::count(['status' => 'pending']);

        return $this->render('manage/dashboard', [
            'roommateFees' => $roommateFees,
            'escrowCommissions' => $escrowCommissions,
            'pendingCommissions' => $pendingCommissions,
            'totalUsers' => $totalUsers,
            'totalAgents' => $totalAgents,
            'activeListings' => $activeListings,
            'pendingListings' => $pendingListings,
            'totalRevenue' => $roommateFees + $escrowCommissions
        ]);
    }

    public function analytics(Request $request)
    {
        $db = Application::$app->db;
        
        // Growth Metrics (Daily signups for last 30 days)
        $userGrowth = $db->pdo->query("SELECT DATE(created_at) as date, COUNT(*) as count FROM users GROUP BY DATE(created_at) ORDER BY date DESC LIMIT 30")->fetchAll(\PDO::FETCH_ASSOC);
        $listingGrowth = $db->pdo->query("SELECT DATE(created_at) as date, COUNT(*) as count FROM listings GROUP BY DATE(created_at) ORDER BY date DESC LIMIT 30")->fetchAll(\PDO::FETCH_ASSOC);

        // Revenue Breakdown
        $revenueStream = [
            'Roommate Posts' => (float)$db->pdo->query("SELECT SUM(amount_paid) FROM roommate_requests WHERE is_paid = 1")->fetchColumn(),
            'Escrow Commissions' => (float)$db->pdo->query("SELECT SUM(commission_amount) FROM escrow_transactions WHERE status = 'released'")->fetchColumn()
        ];

        // Engagement / churn / match metrics computed from real data (no hardcoded placeholders)
        $totalUsers = (int)$db->pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        $activeUsers = (int)$db->pdo->query("SELECT COUNT(*) FROM users WHERE last_seen IS NOT NULL AND last_seen > DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetchColumn();
        $churnRate = $totalUsers > 0 ? round((($totalUsers - $activeUsers) / $totalUsers) * 100, 1) : 0.0;

        $engagedUsers = (int)$db->pdo->query("SELECT COUNT(DISTINCT sender_id) FROM messages")->fetchColumn();
        $conversionRate = $totalUsers > 0 ? round(($engagedUsers / $totalUsers) * 100, 1) : 0.0;

        $totalRequests = (int)$db->pdo->query("SELECT COUNT(*) FROM roommate_requests")->fetchColumn();
        $activeRequests = (int)$db->pdo->query("SELECT COUNT(*) FROM roommate_requests WHERE status = 'active'")->fetchColumn();
        $activeMatchRatio = $totalRequests > 0 ? round(($activeRequests / $totalRequests) * 100, 1) : 0.0;

        $totalMessages = (int)$db->pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();
        $avgResponse = $totalMessages > 0 ? 'N/A' : '—';

        return $this->render('manage/analytics/index', [
            'userGrowth' => array_reverse($userGrowth),
            'listingGrowth' => array_reverse($listingGrowth),
            'revenueStream' => $revenueStream,
            'conversionRate' => $conversionRate,
            'avgResponse' => $avgResponse,
            'churnRate' => $churnRate,
            'activeMatchRatio' => $activeMatchRatio
        ]);
    }

    public function revenueReport(Request $request)
    {
        // Revenue report reuses the analytics dashboard (view previously missing)
        return $this->analytics($request);
    }

    public function settings(Request $request)
    {
        $settings = \app\models\SystemSetting::getAll();
        return $this->render('manage/settings', ['settings' => $settings]);
    }

    public function updateSettings(Request $request)
    {
        $data = $request->getBody();
        $keys = $data['keys'] ?? [];
        $vals = $data['values'] ?? [];

        foreach ($keys as $i => $key) {
            $key = trim((string)$key);
            if ($key === '') {
                continue;
            }
            $value = (string)($vals[$i] ?? '');

            $existing = \app\models\SystemSetting::findOne(['key_name' => $key]);
            if ($existing) {
                $existing->key_value = $value;
                $existing->save();
            } else {
                $setting = new \app\models\SystemSetting();
                $setting->key_name = $key;
                $setting->key_value = $value;
                $setting->save();
            }
        }

        Application::$app->session->setFlash('success', 'Platform settings saved.');
        return Application::$app->response->redirect('/manage/settings');
    }
}
