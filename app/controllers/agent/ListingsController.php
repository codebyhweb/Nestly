<?php

namespace app\controllers\agent;

use core\Controller;
use core\Request;
use core\Application;
use core\Auth;
use app\models\Listing;
use app\models\Wallet;
use app\models\UserPayment;
use app\models\Notification;
use app\models\LocationState;

class ListingsController extends Controller
{
    public string $layout = 'agent';

    public function index(Request $request)
    {
        if (Auth::isGuest() || Auth::type() !== 'agent') {
            return Application::$app->response->redirect('/auth/signin');
        }

        $agentId = Auth::user()->id;
        $db = Application::$app->db;
        
        $sql = "SELECT l.*, c.name AS city_name, ax.name AS axis_name
                FROM listings l
                LEFT JOIN locations_cities c ON c.id = l.city_id
                LEFT JOIN locations_axes ax ON ax.id = l.axis_id
                WHERE l.agent_id = :aid
                ORDER BY l.id DESC";
        $stmt = $db->pdo->prepare($sql);
        $stmt->bindValue(':aid', $agentId);
        $stmt->execute();
        $listings = $stmt->fetchAll(\PDO::FETCH_CLASS, Listing::class);

        Application::$app->router->title = 'My Listings';
        return $this->render('agent/listings/index', [
            'listings' => $listings
        ]);
    }

    public function create(Request $request)
    {
        if (Auth::isGuest() || Auth::type() !== 'agent') {
            return Application::$app->response->redirect('/auth/signin');
        }

        $listing = new Listing();
        if ($request->isPost()) {
            $data = $request->getBody();
            $data['lifestyle_prefs'] = json_encode($data['vibe'] ?? []);
            $listing->loadData($data);
            $listing->agent_id = Auth::user()->id;
            $listing->status = 'draft';
            
            if ($listing->validate() && $listing->save()) {
                // Save Gallery Images
                $gallery = $data['gallery'] ?? []; // Expecting array of objects: [['url' => '...', 'thumbnail' => '...'], ...]
                $db = Application::$app->db;
                
                $first = true;
                foreach ($gallery as $image) {
                    if (is_string($image) && (strpos($image, '{') === 0)) {
                        $image = json_decode($image, true) ?? $image;
                    }
                    
                    $imagePath = is_array($image) ? ($image['url'] ?? $image) : $image;
                    $thumbUrl = is_array($image) ? ($image['thumbnail'] ?? null) : null;
                    
                    $stmt = $db->pdo->prepare("INSERT INTO listing_images (listing_id, image_path, thumbnail_url) VALUES (?, ?, ?)");
                    $stmt->execute([$listing->id, $imagePath, $thumbUrl]);
                    
                    if ($first) {
                        $listing->featured_image = $imagePath;
                        $listing->featured_thumbnail = $thumbUrl;
                        $listing->save();
                        $first = false;
                    }
                }

                // After successful creation, redirect to payment
                return Application::$app->response->redirect('/agent/listings/pay/' . $listing->uuid);
            }
        }

        Application::$app->router->title = 'Create Listing';
        return $this->render('agent/listings/create', [
            'model' => $listing,
            'states' => LocationState::getAll()
        ]);
    }

    public function edit(Request $request)
    {
        if (Auth::isGuest() || Auth::type() !== 'agent') {
            return Application::$app->response->redirect('/auth/signin');
        }

        $uuid = $request->getParam(0);

        $listing = Listing::findOne(['uuid' => $uuid, 'agent_id' => Auth::user()->id]);
        
        if (!$listing) {
            return Application::$app->response->redirect('/agent/listings');
        }

        if ($request->isPost()) {
            $data = $request->getBody();
            $data['lifestyle_prefs'] = json_encode($data['vibe'] ?? []);
            $listing->loadData($data);
            if ($listing->validate() && $listing->save()) {
                // Update Gallery Images
                $gallery = $data['gallery'] ?? [];
                $db = Application::$app->db;
                
                // Clear existing or handle diff? For now, we'll append but let's clear if it's a full sync
                // If the user sends the full gallery list, we should clear and re-add or diff.
                // Assuming full list is sent:
                $db->pdo->prepare("DELETE FROM listing_images WHERE listing_id = ?")->execute([$listing->id]);
                
                foreach ($gallery as $image) {
                    if (is_string($image) && (strpos($image, '{') === 0)) {
                        $image = json_decode($image, true) ?? $image;
                    }

                    $imagePath = is_array($image) ? ($image['url'] ?? $image) : $image;
                    $thumbUrl = is_array($image) ? ($image['thumbnail'] ?? null) : null;

                    $stmt = $db->pdo->prepare("INSERT INTO listing_images (listing_id, image_path, thumbnail_url) VALUES (?, ?, ?)");
                    $stmt->execute([$listing->id, $imagePath, $thumbUrl]);
                }

                // Ensure featured image is set if not already
                if (!$listing->featured_image && !empty($gallery)) {
                    $first = $gallery[0];
                    $listing->featured_image = is_array($first) ? ($first['url'] ?? $first) : $first;
                    $listing->featured_thumbnail = is_array($first) ? ($first['thumbnail'] ?? null) : null;
                    $listing->save();
                }

                Application::$app->session->setFlash('success', 'Listing updated successfully.');
                return Application::$app->response->redirect('/agent/listings');
            }
        }

        Application::$app->router->title = 'Edit Listing';
        return $this->render('agent/listings/edit', [
            'listing' => $listing,
            'states' => LocationState::getAll()
        ]);
    }

    public function view(Request $request)
    {
        if (Auth::isGuest() || Auth::type() !== 'agent') {
            return Application::$app->response->redirect('/auth/signin');
        }

        $uuid = $request->getParam(0);

        $listing = Listing::findOne(['uuid' => $uuid, 'agent_id' => Auth::user()->id]);
        
        if (!$listing) {
            return Application::$app->response->redirect('/agent/listings');
        }

        // Fetch interests (leads)
        $db = Application::$app->db;
        $leadsStmt = $db->pdo->prepare("
            SELECT li.*, u.first_name, u.last_name, u.email, u.phone 
            FROM listing_interests li 
            JOIN users u ON li.user_id = u.id 
            WHERE li.listing_id = ?
        ");
        $leadsStmt->execute([$listing->id]);
        $leads = $leadsStmt->fetchAll(\PDO::FETCH_OBJ);

        Application::$app->router->title = $listing->title;
        return $this->render('agent/listings/view', [
            'listing' => $listing,
            'leads' => $leads
        ]);
    }

    public function pay(Request $request)
    {
        if (Auth::isGuest() || Auth::type() !== 'agent') {
            return Application::$app->response->redirect('/auth/signin');
        }

        $uuid = $request->getParam(0);

        $listing = Listing::findOne(['uuid' => $uuid, 'agent_id' => Auth::user()->id]);
        
        if (!$listing) {
            return Application::$app->response->redirect('/agent/listings');
        }

        Application::$app->router->title = 'Publish Listing';
        return $this->render('agent/listings/pay', [
            'listing' => $listing,
            'wallet' => Wallet::getForOwner('agent', Auth::user()->id)
        ]);
    }

    public function activate(Request $request)
    {
        if (Auth::isGuest() || Auth::type() !== 'agent') {
            return Application::$app->response->redirect('/auth/signin');
        }

        $uuid = $request->getBody()['uuid'] ?? null;
        $listing = Listing::findOne(['uuid' => $uuid, 'agent_id' => Auth::user()->id]);

        if (!$listing || $listing->status !== 'draft') {
            return Application::$app->response->redirect('/agent/listings');
        }

        $fee = 2000.00; // Phase 1: ₦2,000 per listing
        $userId = Auth::user()->id;
        $wallet = Wallet::getForOwner('agent', $userId);

        if ($wallet->balance < $fee) {
            Application::$app->session->setFlash('error', "Insufficient balance. Please fund your wallet (₦" . number_format($fee, 0) . " required).");
            return Application::$app->response->redirect('/agent/listings/pay/' . $uuid);
        }

        // Deduct fee
        $reference = 'LST-' . strtoupper(bin2hex(random_bytes(4)));
        // Agent payments use UserPayment model too (generic for platform fees)
        // Note: In a larger app, we might have AgentPayment, but UserPayment works if user_id refers to the actor.
        
        $paid = $wallet->debit($fee, 'listing_fee', $reference, "Listing Fee for {$listing->title}");
        
        if ($paid) {
            $listing->status = 'active';
            $listing->save();

            Application::$app->session->setFlash('success', 'Listing published successfully!');
            return Application::$app->response->redirect('/agent/listings');
        }

        Application::$app->session->setFlash('error', 'Payment failed. Please try again.');
        return Application::$app->response->redirect('/agent/listings/pay/' . $uuid);
    }

    public function delete(Request $request)
    {
        if (Auth::isGuest() || Auth::type() !== 'agent') {
            return Application::$app->response->redirect('/auth/signin');
        }

        $id = $request->getBody()['id'] ?? null;
        if ($id) {
            $listing = Listing::findOne(['id' => $id, 'agent_id' => Auth::user()->id]);
            if ($listing) {
                $listing->delete();
                Application::$app->session->setFlash('success', 'Listing deleted successfully.');
            }
        }
        return Application::$app->response->redirect('/agent/listings');
    }

    public function markAsOccupied(Request $request)
    {
        if (Auth::isGuest() || Auth::type() !== 'agent') {
            return Application::$app->response->redirect('/auth/signin');
        }

        $id = $request->getBody()['id'] ?? null;
        if ($id) {
            $listing = Listing::findOne(['id' => $id, 'agent_id' => Auth::user()->id]);
            if ($listing) {
                $listing->status = 'occupied';
                $listing->save();
                Application::$app->session->setFlash('success', 'Listing marked as occupied.');
            }
        }
        return Application::$app->response->redirect('/agent/listings');
    }
}
