<?php

namespace app\controllers\manage;

use core\Request;
use core\Response;
use core\Application;
use core\Auth;
use app\models\Listing;
use app\models\Agent;
use app\models\AdminLog;
use app\models\Notification;

class ListingController extends ManageController
{
    public function index(Request $request)
    {
        $status = $request->getBody()['status'] ?? null;
        $where = [];
        if ($status) $where['status'] = $status;

        $listings = Listing::getAll($where);

        return $this->render('manage/listings/index', [
            'listings' => $listings,
            'status' => $status
        ]);
    }

    public function view(Request $request, string $uuid)
    {
        $listing = Listing::findByUuid($uuid);
        if (!$listing) {
            Application::$app->session->setFlash('error', 'Listing not found.');
            return Application::$app->response->redirect('/manage/listings');
        }

        $agent = Agent::findOne(['id' => $listing->agent_id]);

        return $this->render('manage/listings/view', [
            'listing' => $listing,
            'agent' => $agent
        ]);
    }

    public function approve(Request $request, string $uuid)
    {
        $listing = Listing::findByUuid($uuid);
        if (!$listing) {
            Application::$app->session->setFlash('error', 'Listing not found.');
            return Application::$app->response->redirect('/manage/listings');
        }

        $listing->status = 'active';
        $listing->reviewed_at = date('Y-m-d H:i:s');
        $listing->rejection_reason = null;
        
        if ($listing->save()) {
            AdminLog::log('LISTING_APPROVED', "Approved property listing: {$listing->title} (UUID: {$listing->uuid})");
            Notification::notify('agent', $listing->agent_id, 'Listing Approved', "Your listing '{$listing->title}' has been approved.", 'listing', $listing->id);
            Application::$app->session->setFlash('success', 'Listing has been approved and is now live.');
        } else {
            Application::$app->session->setFlash('error', 'Failed to approve listing.');
        }

        return Application::$app->response->redirect("/manage/listings/$uuid");
    }

    public function reject(Request $request, string $uuid)
    {
        $listing = Listing::findByUuid($uuid);
        if (!$listing) {
            Application::$app->session->setFlash('error', 'Listing not found.');
            return Application::$app->response->redirect('/manage/listings');
        }

        if ($request->isPost()) {
            $reason = $request->getBody()['rejection_reason'] ?? '';
            if (empty($reason)) {
                Application::$app->session->setFlash('error', 'Please provide a reason for rejection.');
                return Application::$app->response->redirect("/manage/listings/$uuid");
            }

            $listing->status = 'rejected';
            $listing->rejection_reason = $reason;
            $listing->reviewed_at = date('Y-m-d H:i:s');
            
            if ($listing->save()) {
                AdminLog::log('LISTING_REJECTED', "Rejected property listing: {$listing->title}. Reason: {$reason}");
                Notification::notify('agent', $listing->agent_id, 'Listing Rejected', "Your listing '{$listing->title}' was rejected: {$reason}", 'listing', $listing->id);
                Application::$app->session->setFlash('success', 'Listing has been rejected.');
            } else {
                Application::$app->session->setFlash('error', 'Failed to reject listing.');
            }
        }

        return Application::$app->response->redirect("/manage/listings/$uuid");
    }

    public function flag(Request $request, string $uuid)
    {
        $listing = Listing::findByUuid($uuid);
        if (!$listing) {
            Application::$app->session->setFlash('error', 'Listing not found.');
            return Application::$app->response->redirect('/manage/listings');
        }

        $listing->is_flagged = $listing->is_flagged ? 0 : 1;
        $statusText = $listing->is_flagged ? 'flagged' : 'unflagged';
        
        if ($listing->save()) {
            Application::$app->session->setFlash('success', "Listing has been $statusText.");
        }

        return Application::$app->response->redirect("/manage/listings/$uuid");
    }

    public function delete(Request $request, string $uuid)
    {
        $listing = Listing::findByUuid($uuid);
        if (!$listing) {
            Application::$app->session->setFlash('error', 'Listing not found.');
            return Application::$app->response->redirect('/manage/listings');
        }

        if ($listing->delete()) {
            Application::$app->session->setFlash('success', 'Listing has been permanently removed.');
        } else {
            Application::$app->session->setFlash('error', 'Failed to remove listing.');
        }

        return Application::$app->response->redirect('/manage/listings');
    }

    public function runFraudCheck(Request $request, string $uuid)
    {
        $listing = Listing::findByUuid($uuid);
        if (!$listing) return Application::$app->response->redirect('/manage/listings');

        $riskScore = 0;
        $reasons = [];

        // Heuristic 1: Low Price for High Demand Areas
        if ($listing->recurring_payment < 50000) {
            $riskScore += 40;
            $reasons[] = "Price significantly below market average (₦{$listing->recurring_payment}).";
        }

        // Heuristic 2: Suspicious Keywords in Description
        $suspiciousKeywords = ['whatsapp', 'payment before inspection', 'urgent', 'strictly', 'bank transfer'];
        foreach ($suspiciousKeywords as $keyword) {
            if (stripos($listing->description, $keyword) !== false) {
                $riskScore += 15;
                $reasons[] = "Suspicious keyword detected: '$keyword'.";
            }
        }

        // Heuristic 3: Redundant Content
        if (strlen($listing->description) < 50) {
            $riskScore += 20;
            $reasons[] = "Insufficient description length.";
        }

        if ($riskScore >= 50) {
            $listing->is_flagged = 1;
            $listing->moderation_notes = "AI Fraud Score: $riskScore. Reasons: " . implode(' ', $reasons);
            $listing->save();
            Application::$app->session->setFlash('warning', "High Risk Detected ($riskScore%). Listing has been automatically flagged.");
        } else {
            Application::$app->session->setFlash('success', "Fraud check completed. Low Risk Detected ($riskScore%).");
        }

        return Application::$app->response->redirect("/manage/listings/$uuid");
    }
}
