<?php

namespace app\services;

use core\Application;
use app\models\User;
use app\models\Agent;
use app\models\Chat;
use app\models\Listing;
use app\models\RoommateRequest;
use app\models\SupportTicket;

class EmailNotificationService
{
    /**
     * Send an email notification based on user preferences
     */
    public static function send(string $recipientType, int $recipientId, string $title, string $message, string $type = 'system', int $referenceId = null): bool
    {
        // 1. Fetch recipient
        $recipient = null;
        if ($recipientType === 'user') {
            $recipient = User::findOne(['id' => $recipientId]);
        } elseif ($recipientType === 'agent') {
            $recipient = Agent::findOne(['id' => $recipientId]);
        }

        if (!$recipient) {
            return false;
        }

        // 2. Check preferences
        // If notification_preferences is NULL, we assume opt-out (all on)
        if (!empty($recipient->notification_preferences)) {
            $prefs = json_decode($recipient->notification_preferences, true);
            
            // If the specific type is set to false, skip sending
            if (isset($prefs[$type]) && $prefs[$type] === false) {
                // Return true because it's not a failure, just a preference
                return true;
            }
        }

        // 3. Send email
        $email = $recipient->email ?? '';
        if (empty($email)) {
            return false;
        }

        $subject = "Nestly: " . $title;
        $actionUrl = self::getActionUrl($recipientType, $type, $referenceId);
        
        return Application::$app->mailer->sendBranded(
            $email,
            $subject,
            $title,
            $message,
            "View on Nestly",
            $actionUrl
        );
    }

    /**
     * Get redirection URL based on type and reference_id
     * Mimics Notification::getUrl()
     */
    private static function getActionUrl(string $recipientType, string $type, ?int $referenceId): string
    {
        $prefix = ($recipientType === 'agent') ? '/agent' : '/me';
        $baseUrl = "https://nestly.example"; // Or use APP_URL from env if available
        
        if (isset($_ENV['APP_URL'])) {
            $baseUrl = rtrim($_ENV['APP_URL'], '/');
        }

        switch ($type) {
            case 'chat':
                if ($referenceId) {
                    $chat = Chat::findOne(['id' => $referenceId]);
                    if ($chat) {
                        if ($recipientType === 'agent') {
                            return $baseUrl . "/agent/chat/" . $chat->uuid;
                        }
                        return $baseUrl . "/me/messages/" . $chat->uuid;
                    }
                }
                return $baseUrl . $prefix . "/messages";
                
            case 'listing':
                if ($referenceId) {
                    $listing = Listing::findOne(['id' => $referenceId]);
                    if ($listing) {
                        return $baseUrl . $prefix . "/listings/view/" . $listing->uuid;
                    }
                }
                return $baseUrl . $prefix . "/listings";
                
            case 'roommate':
                if ($referenceId) {
                    $request = RoommateRequest::findOne(['id' => $referenceId]);
                    if ($request) {
                        return $baseUrl . $prefix . "/roommates/view/" . $request->uuid;
                    }
                }
                return $baseUrl . $prefix . "/roommates";
                
            case 'payment':
            case 'wallet':
            case 'escrow':
                return $baseUrl . $prefix . "/wallet/history";
                
            case 'support':
                if ($referenceId) {
                    $ticket = SupportTicket::findOne(['id' => $referenceId]);
                    if ($ticket) {
                        return $baseUrl . $prefix . "/support/" . $ticket->uuid;
                    }
                }
                return $baseUrl . $prefix . "/support";
                
            default:
                return $baseUrl . $prefix . "/dashboard";
        }
    }
}
