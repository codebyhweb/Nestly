<?php

namespace app\controllers\agent;

use core\Controller;
use core\Request;
use core\Application;
use core\Auth;

class DashboardController extends Controller
{
    public string $layout = 'agent';

    public function index(Request $request)

    {
        if (Auth::isGuest() || Auth::type() !== 'agent') {
            return Application::$app->response->redirect('/auth/signin');
        }

        if (!Auth::user()->email_verified_at) {
            Application::$app->session->set('verify_email', Auth::user()->email);
            Application::$app->session->set('verify_type', 'agent');
            Application::$app->session->setFlash('warning', 'Please verify your email to access the dashboard.');
            Auth::logout();
            return Application::$app->response->redirect('/auth/verify');
        }
        
        $agentId = Auth::user()->id;
        $db = Application::$app->db;

        // Fetch Stats
        $totalListings = $db->pdo->prepare("SELECT COUNT(*) FROM listings WHERE agent_id = ?");
        $totalListings->execute([$agentId]);
        $stats['total_listings'] = $totalListings->fetchColumn();

        $activeListings = $db->pdo->prepare("SELECT COUNT(*) FROM listings WHERE agent_id = ? AND status = 'approved'");
        $activeListings->execute([$agentId]);
        $stats['active_listings'] = $activeListings->fetchColumn();

        $totalLeads = $db->pdo->prepare("SELECT COUNT(*) FROM listing_interests li JOIN listings l ON li.listing_id = l.id WHERE l.agent_id = ?");
        $totalLeads->execute([$agentId]);
        $stats['total_leads'] = $totalLeads->fetchColumn();

        // Recent Inquiries (Leads)
        $recentInquiries = $db->pdo->prepare("
            SELECT li.*, l.title as listing_title, u.first_name, u.last_name 
            FROM listing_interests li 
            JOIN listings l ON li.listing_id = l.id 
            JOIN users u ON li.user_id = u.id 
            WHERE l.agent_id = ? 
            ORDER BY li.created_at DESC 
            LIMIT 5
        ");
        $recentInquiries->execute([$agentId]);
        $inquiries = $recentInquiries->fetchAll(\PDO::FETCH_OBJ);

        return $this->render('agent/dashboard', [
            'stats' => $stats,
            'recentInquiries' => $inquiries
        ]);

    }
}
