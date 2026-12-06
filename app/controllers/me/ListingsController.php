<?php

namespace app\controllers\me;

use core\Controller;
use core\Request;
use core\Application;
use core\Auth;
use app\models\Listing;
use app\models\Agent;
use app\models\ListingInterest;
use app\models\SavedListing;
use app\models\Chat;
use app\models\EscrowTransaction;
use app\models\LocationState;
use app\models\LocationCity;
use app\models\LocationAxis;

class ListingsController extends Controller
{
    public string $layout = 'me';

    private function guard(): bool
    {
        if (Auth::isGuest() || Auth::type() !== 'user') {
            Application::$app->response->redirect('/auth/signin');
            return false;
        }
        return true;
    }

    // ─────────────────────────────────────────
    // GET /me/listings  – Browse with filters
    // ─────────────────────────────────────────
    public function index(Request $request)
    {
        if (!$this->guard()) return;

        $db = Application::$app->db;

        $price    = $request->getBody()['price'] ?? '';
        $stateId  = $request->getBody()['state_id'] ?? '';
        $cityId   = $request->getBody()['city_id'] ?? '';
        $axisId   = $request->getBody()['axis_id'] ?? '';
        $slots    = $request->getBody()['slots'] ?? '';

        // Build dynamic query
        $conditions = ["l.status = 'active'"];
        $params = [];

        if ($price) {
            [$min, $max] = explode('-', $price . '-');
            if ($min !== '') { $conditions[] = "l.recurring_payment >= :price_min"; $params[':price_min'] = (float)$min; }
            if ($max !== '') { $conditions[] = "l.recurring_payment <= :price_max"; $params[':price_max'] = (float)$max; }
        }
        if ($stateId) {
            $conditions[] = "l.state_id = :state_id";
            $params[':state_id'] = $stateId;
        }
        if ($cityId) {
            $conditions[] = "l.city_id = :city_id";
            $params[':city_id'] = $cityId;
        }
        if ($axisId) {
            $conditions[] = "l.axis_id = :axis_id";
            $params[':axis_id'] = $axisId;
        }
        if ($slots) {
            $conditions[] = "l.roommate_slots >= :slots";
            $params[':slots'] = (int)$slots;
        }

        $where = implode(' AND ', $conditions);
        $sql = "SELECT l.*, a.first_name AS agent_first, a.last_name AS agent_last, a.company_name AS agent_company,
                       s.name AS state_name, c.name AS city_name, ax.name AS axis_name
                FROM listings l
                JOIN agents a ON a.id = l.agent_id
                LEFT JOIN locations_states s ON s.id = l.state_id
                LEFT JOIN locations_cities c ON c.id = l.city_id
                LEFT JOIN locations_axes ax ON ax.id = l.axis_id
                WHERE $where
                ORDER BY l.id DESC";

        $stmt = $db->pdo->prepare($sql);
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->execute();
        $listings = $stmt->fetchAll(\PDO::FETCH_CLASS, Listing::class);

        // Saved IDs for the current user
        $userId = Auth::user()->id;
        $savedIds = [];
        $savedRows = $db->pdo->query("SELECT listing_id FROM saved_listings WHERE user_id = $userId")->fetchAll(\PDO::FETCH_COLUMN);
        foreach ($savedRows as $lid) $savedIds[$lid] = true;

        return $this->render('me/listings/index', [
            'listings'  => $listings,
            'savedIds'  => $savedIds,
            'filters'   => compact('price', 'stateId', 'cityId', 'axisId', 'slots'),
            'states'    => LocationState::getAll(),
            'cities'    => $stateId ? LocationCity::getAll(['state_id' => $stateId]) : [],
            'axes'      => $cityId ? LocationAxis::getAll(['city_id' => $cityId]) : [],
        ]);
    }

    // ─────────────────────────────────────────
    // GET /me/listings/view/{uuid}
    // ─────────────────────────────────────────
    public function view(Request $request)
    {
        if (!$this->guard()) return;

        $uuid    = $request->getParam(0);
        $db      = Application::$app->db;
        $sql     = "SELECT l.*, s.name AS state_name, c.name AS city_name, ax.name AS axis_name
                    FROM listings l
                    LEFT JOIN locations_states s ON s.id = l.state_id
                    LEFT JOIN locations_cities c ON c.id = l.city_id
                    LEFT JOIN locations_axes ax ON ax.id = l.axis_id
                    WHERE l.uuid = :uuid AND l.status = 'active'
                    LIMIT 1";
        $stmt = $db->pdo->prepare($sql);
        $stmt->bindValue(':uuid', $uuid);
        $stmt->execute();
        $stmt->setFetchMode(\PDO::FETCH_CLASS, Listing::class);
        $listing = $stmt->fetch();

        if (!$listing) {
            Application::$app->session->setFlash('error', 'Listing not found.');
            return Application::$app->response->redirect('/me/listings');
        }

        $agent   = Agent::findOne(['id' => $listing->agent_id]);
        $userId  = Auth::user()->id;
        $isSaved = SavedListing::isSaved($userId, $listing->id);
        $hasInterest = ListingInterest::findOne(['listing_id' => $listing->id, 'user_id' => $userId]);
        $escrow = EscrowTransaction::findOne(['listing_id' => $listing->id, 'user_id' => $userId]);

        return $this->render('me/listings/view', [
            'listing'     => $listing,
            'agent'       => $agent,
            'isSaved'     => $isSaved,
            'hasInterest' => (bool)$hasInterest,
            'escrow'      => $escrow,
        ]);
    }

    // ─────────────────────────────────────────
    // POST /me/listings/save  – Toggle bookmark
    // ─────────────────────────────────────────
    public function save(Request $request)
    {
        if (!$this->guard()) return;

        $uuid    = $request->getBody()['uuid'] ?? '';
        $listing = Listing::findOne(['uuid' => $uuid]);

        if ($listing) {
            $nowSaved = SavedListing::toggle(Auth::user()->id, $listing->id);
            Application::$app->session->setFlash('success', $nowSaved ? 'Listing saved!' : 'Listing removed from saved.');
        }

        $ref = $_SERVER['HTTP_REFERER'] ?? '/me/listings';
        return Application::$app->response->redirect($ref);
    }

    // ─────────────────────────────────────────
    // POST /me/listings/interest  – Express interest
    // ─────────────────────────────────────────
    public function interest(Request $request)
    {
        if (!$this->guard()) return;

        $uuid    = $request->getBody()['uuid'] ?? '';
        $listing = Listing::findOne(['uuid' => $uuid]);
        $userId  = Auth::user()->id;

        if ($listing && !ListingInterest::findOne(['listing_id' => $listing->id, 'user_id' => $userId])) {
            $interest = new ListingInterest();
            $interest->listing_id = $listing->id;
            $interest->user_id    = $userId;
            $interest->save();
            
            // Notify Agent
            $userName = Auth::user()->getDisplayName();
            \app\models\Notification::notify('agent', $listing->agent_id, 'New Interest', "$userName is interested in your listing: {$listing->title}", 'listing', $listing->id);
            
            Application::$app->session->setFlash('success', 'Your interest has been sent to the agent!');
        } else {
            Application::$app->session->setFlash('info', 'You already expressed interest in this listing.');
        }

        return Application::$app->response->redirect('/me/listings/view/' . $uuid);
    }

    // ─────────────────────────────────────────
    // POST /me/listings/chat  – Start chat with agent
    // ─────────────────────────────────────────
    public function chat(Request $request)
    {
        if (!$this->guard()) return;

        $uuid    = $request->getBody()['uuid'] ?? '';
        $listing = Listing::findOne(['uuid' => $uuid]);
        $userId  = Auth::user()->id;

        if (!$listing) {
            return Application::$app->response->redirect('/me/listings');
        }

        // Find or create chat
        $db  = Application::$app->db;
        $sql = "SELECT uuid FROM chats WHERE user_one_id = :uid AND agent_id = :aid LIMIT 1";
        $stmt = $db->pdo->prepare($sql);
        $stmt->bindValue(':uid', $userId);
        $stmt->bindValue(':aid', $listing->agent_id);
        $stmt->execute();
        $chatRow = $stmt->fetch(\PDO::FETCH_OBJ);

        if ($chatRow) {
            return Application::$app->response->redirect('/me/messages/' . $chatRow->uuid);
        }

        $chat = new Chat();
        $chat->user_one_id = $userId;
        $chat->agent_id    = $listing->agent_id;
        $chat->listing_id  = $listing->id;
        $chat->save();

        return Application::$app->response->redirect('/me/messages/' . $chat->uuid);
    }

    // ─────────────────────────────────────────
    // GET /me/saved-listings
    // ─────────────────────────────────────────
    public function savedListings(Request $request)
    {
        if (!$this->guard()) return;

        $userId  = Auth::user()->id;
        $listings = SavedListing::getForUser($userId);

        return $this->render('me/listings/saved', [
            'listings' => $listings,
        ]);
    }
}
