<?php

namespace app\controllers\me;

use core\Controller;
use core\Request;
use core\Application;
use core\Auth;

class DashboardController extends Controller
{
    public string $layout = 'me';

    public function index(Request $request)
    {
        if (Auth::isGuest() || Auth::type() !== 'user') {
            return Application::$app->response->redirect('/auth/signin');
        }

        if (!Auth::user()->email_verified_at) {
            Application::$app->session->set('verify_email', Auth::user()->email);
            Application::$app->session->set('verify_type', 'user');
            Application::$app->session->setFlash('warning', 'Please verify your email to access the dashboard.');
            Auth::logout();
            return Application::$app->response->redirect('/auth/verify');
        }

        $userId = Auth::user()->id;
        
        // Overview Data
        $wallet = \app\models\Wallet::getForOwner('user', $userId);
        $activeRoommatePosts = \app\models\RoommateRequest::countForUser($userId, 'active');
        
        // Message Count (Total unread messages across all chats)
        $unreadMessages = 0;
        $userChats = \app\models\Chat::getForUser($userId);
        foreach ($userChats as $chat) {
            $unreadMessages += $chat->getUnreadCount('user', $userId);
        }

        // Activity Data
        $recentChats = array_slice($userChats, 0, 5);
        $recentListings = \app\models\Listing::getAll(['status' => 'active'], 4); // Generic latest listings

        return $this->render('me/dashboard', [
            'wallet' => $wallet,
            'activePostsCount' => $activeRoommatePosts,
            'unreadMessages' => $unreadMessages,
            'recentChats' => $recentChats,
            'recentListings' => $recentListings
        ]);
    }
}
