<?php

namespace app\controllers\me;

use core\Controller;
use core\Request;
use core\Application;
use core\Auth;
use app\models\RoommateRequest;
use app\models\RoommateInterest;
use app\models\UserPayment;
use app\models\Wallet;
use app\models\Chat;
use app\models\User;
use app\models\Notification;

class RoommateController extends Controller
{
    public string $layout = 'me';

    const POST_FEE = 1000.00; // ₦1,000 to post

    private function guard(): bool
    {
        if (Auth::isGuest() || Auth::type() !== 'user') {
            Application::$app->response->redirect('/auth/signin');
            return false;
        }
        return true;
    }

    // ─────────────────────────────────────────
    // GET /me/roommates  – Browse all requests
    // ─────────────────────────────────────────
    public function index(Request $request)
    {
        if (!$this->guard()) return;

        $db     = Application::$app->db;
        $userId = Auth::user()->id;

        $budget   = $request->getBody()['budget']   ?? '';
        $stateId  = $request->getBody()['state_id'] ?? '';
        $cityId   = $request->getBody()['city_id'] ?? '';
        $axisId   = $request->getBody()['axis_id'] ?? '';
        $gender   = $request->getBody()['gender']   ?? '';

        $conditions = ["rr.status = 'active'", "rr.user_id != :self"];
        $params = [':self' => $userId];

        if ($budget) {
            [$bMin, $bMax] = array_pad(explode('-', $budget, 2), 2, null);
            if ($bMin !== null && $bMin !== '') { $conditions[] = "rr.budget_max >= :bmin"; $params[':bmin'] = (float)$bMin; }
            if ($bMax !== null && $bMax !== '') { $conditions[] = "rr.budget_min <= :bmax"; $params[':bmax'] = (float)$bMax; }
        }
        if ($stateId) {
            $conditions[] = "rr.state_id = :state_id";
            $params[':state_id'] = $stateId;
        }
        if ($cityId) {
            $conditions[] = "rr.city_id = :city_id";
            $params[':city_id'] = $cityId;
        }
        if ($axisId) {
            $conditions[] = "rr.axis_id = :axis_id";
            $params[':axis_id'] = $axisId;
        }
        if ($gender && $gender !== 'any') {
            $conditions[] = "(rr.gender_preference = :gender OR rr.gender_preference = 'any')";
            $params[':gender'] = $gender;
        }

        $where = implode(' AND ', $conditions);
        $sql = "SELECT rr.*, u.first_name, u.last_name, u.profile_image,
                       s.name AS state_name, c.name AS city_name, ax.name AS axis_name
                FROM roommate_requests rr
                JOIN users u ON u.id = rr.user_id
                LEFT JOIN locations_states s ON s.id = rr.state_id
                LEFT JOIN locations_cities c ON c.id = rr.city_id
                LEFT JOIN locations_axes ax ON ax.id = rr.axis_id
                WHERE $where
                ORDER BY rr.is_featured DESC, rr.created_at DESC";

        $stmt = $db->pdo->prepare($sql);
        foreach ($params as $k => $v) $stmt->bindValue($k, $v);
        $stmt->execute();
        $requests = $stmt->fetchAll(\PDO::FETCH_OBJ);

        // My interest UUIDs
        $myInterestSql = "SELECT request_id FROM roommate_interests WHERE interested_user_id = :uid";
        $myStmt = $db->pdo->prepare($myInterestSql);
        $myStmt->bindValue(':uid', $userId);
        $myStmt->execute();
        $myInterests = array_flip($myStmt->fetchAll(\PDO::FETCH_COLUMN));

        return $this->render('me/roommates/index', [
            'requests'    => $requests,
            'myInterests' => $myInterests,
            'filters'     => compact('budget', 'stateId', 'cityId', 'axisId', 'gender'),
            'states'      => \app\models\LocationState::getAll(),
            'cities'      => $stateId ? \app\models\LocationCity::getAll(['state_id' => $stateId]) : [],
            'axes'        => $cityId ? \app\models\LocationAxis::getAll(['city_id' => $cityId]) : [],
        ]);
    }

    // ─────────────────────────────────────────
    // GET /me/roommates/create
    // POST /me/roommates/create  (step 1: form; step 2: pay & publish)
    // ─────────────────────────────────────────
    public function create(Request $request)
    {
        if (!$this->guard()) return;

        $userId = Auth::user()->id;
        $wallet = Wallet::getForOwner('user', $userId);
        $model  = new RoommateRequest();

        if ($request->isPost()) {
            $data = $request->getBody();
            $model->loadData($data);
            $model->user_id = $userId;
            $model->status  = 'active';

            if (!$model->validate()) {
                return $this->render('me/roommates/create', [
                    'model' => $model,
                    'wallet' => $wallet,
                    'states' => \app\models\LocationState::getAll()
                ]);
            }

            // Payment gate – deduct from wallet
            if ($wallet->balance < self::POST_FEE) {
                Application::$app->session->setFlash('error',
                    'Insufficient wallet balance. Please fund your wallet (₦' . number_format(self::POST_FEE, 0) . ' required).');
                return $this->render('me/roommates/create', [
                    'model' => $model,
                    'wallet' => $wallet,
                    'states' => \app\models\LocationState::getAll()
                ]);
            }

            $paid = UserPayment::payViaWallet($userId, 'roommate_post', self::POST_FEE, 'Roommate post listing fee');
            if (!$paid) {
                Application::$app->session->setFlash('error', 'Payment failed. Please try again.');
                return $this->render('me/roommates/create', [
                    'model' => $model,
                    'wallet' => $wallet,
                    'states' => \app\models\LocationState::getAll()
                ]);
            }

            $model->is_paid = 1;
            $model->amount_paid = self::POST_FEE;
            $model->save();
            \app\models\Notification::notify('user', $userId, 'Post Published', 'Your roommate post is now live!', 'activities', $model->id);
            Application::$app->session->setFlash('success', 'Your roommate post is now live!');
            return Application::$app->response->redirect('/me/roommates/my-posts');
        }

        return $this->render('me/roommates/create', [
            'model' => $model,
            'wallet' => $wallet,
            'states' => \app\models\LocationState::getAll()
        ]);
    }

    // ─────────────────────────────────────────
    // GET /me/roommates/view/{uuid}
    // ─────────────────────────────────────────
    public function view(Request $request)
    {
        if (!$this->guard()) return;

        $uuid    = $request->getParam(0);
        $db      = Application::$app->db;
        $sql     = "SELECT rr.*, s.name AS state_name, c.name AS city_name, ax.name AS axis_name
                    FROM roommate_requests rr
                    LEFT JOIN locations_states s ON s.id = rr.state_id
                    LEFT JOIN locations_cities c ON c.id = rr.city_id
                    LEFT JOIN locations_axes ax ON ax.id = rr.axis_id
                    WHERE rr.uuid = :uuid LIMIT 1";
        $stmt = $db->pdo->prepare($sql);
        $stmt->bindValue(':uuid', $uuid);
        $stmt->execute();
        $request_ = $stmt->fetch(\PDO::FETCH_OBJ);

        if (!$request_) {
            Application::$app->session->setFlash('error', 'Request not found.');
            return Application::$app->response->redirect('/me/roommates');
        }

        $poster    = User::findOne(['id' => $request_->user_id]);
        $userId    = Auth::user()->id;
        $myInterest = RoommateInterest::findOne(['request_id' => $request_->id, 'interested_user_id' => $userId]);

        return $this->render('me/roommates/view', [
            'post'       => $request_,
            'poster'     => $poster,
            'myInterest' => $myInterest,
        ]);
    }

    // ─────────────────────────────────────────
    // POST /me/roommates/interest
    // ─────────────────────────────────────────
    public function interest(Request $request)
    {
        if (!$this->guard()) return;

        $uuid    = $request->getBody()['uuid'] ?? '';
        $message = trim($request->getBody()['message'] ?? '');
        $post    = RoommateRequest::findOne(['uuid' => $uuid]);
        $userId  = Auth::user()->id;

        if ($post && $post->user_id !== $userId) {
            $exists = RoommateInterest::findOne(['request_id' => $post->id, 'interested_user_id' => $userId]);
            if (!$exists) {
                $interest = new RoommateInterest();
                $interest->request_id         = $post->id;
                $interest->interested_user_id = $userId;
                $interest->message            = $message ?: null;
                $interest->status             = 'pending';
                $interest->save();
                
                // Notify Poster
                $senderName = Auth::user()->getDisplayName();
                Notification::notify('user', $post->user_id, 'New Roommate Interest', "$senderName is interested in your roommate request.", 'roommate', $post->id);
                
                Application::$app->session->setFlash('success', 'Your interest has been sent!');
            } else {
                Application::$app->session->setFlash('info', 'You already expressed interest.');
            }
        }

        return Application::$app->response->redirect('/me/roommates/view/' . $uuid);
    }

    // ─────────────────────────────────────────
    // POST /me/roommates/chat – start chat with poster
    // ─────────────────────────────────────────
    public function startChat(Request $request)
    {
        if (!$this->guard()) return;

        $uuid   = $request->getBody()['uuid'] ?? '';
        $post   = RoommateRequest::findOne(['uuid' => $uuid]);
        $userId = Auth::user()->id;

        if (!$post || $post->user_id === $userId) {
            return Application::$app->response->redirect('/me/roommates');
        }

        $db  = Application::$app->db;
        $sql = "SELECT uuid FROM chats WHERE user_one_id = :a AND user_two_id = :b
                UNION
                SELECT uuid FROM chats WHERE user_one_id = :b2 AND user_two_id = :a2 LIMIT 1";
        $stmt = $db->pdo->prepare($sql);
        $stmt->bindValue(':a',  $userId);
        $stmt->bindValue(':b',  $post->user_id);
        $stmt->bindValue(':b2', $post->user_id);
        $stmt->bindValue(':a2', $userId);
        $stmt->execute();
        $row = $stmt->fetch(\PDO::FETCH_OBJ);

        if ($row) {
            return Application::$app->response->redirect('/me/messages/' . $row->uuid);
        }

        $chat = new Chat();
        $chat->user_one_id = $userId;
        $chat->user_two_id = $post->user_id;
        $chat->save();

        return Application::$app->response->redirect('/me/messages/' . $chat->uuid);
    }

    // ─────────────────────────────────────────
    // GET /me/roommates/my-posts
    // ─────────────────────────────────────────
    public function myPosts(Request $request)
    {
        if (!$this->guard()) return;

        $userId   = Auth::user()->id;
        $posts    = RoommateRequest::getAll(['user_id' => $userId]);

        // Attach interest count per post
        $db  = Application::$app->db;
        $postIds = array_map(fn($p) => $p->id, $posts);
        $interestCounts = [];
        if ($postIds) {
            $ids  = implode(',', array_map('intval', $postIds));
            $rows = $db->pdo->query("SELECT request_id, COUNT(*) as cnt FROM roommate_interests WHERE request_id IN ($ids) GROUP BY request_id")->fetchAll(\PDO::FETCH_OBJ);
            foreach ($rows as $r) $interestCounts[$r->request_id] = $r->cnt;
        }

        return $this->render('me/roommates/my-posts', [
            'posts'          => $posts,
            'interestCounts' => $interestCounts,
        ]);
    }

    // ─────────────────────────────────────────
    // POST /me/roommates/close
    // ─────────────────────────────────────────
    public function close(Request $request)
    {
        if (!$this->guard()) return;

        $uuid = $request->getBody()['uuid'] ?? '';
        $post = RoommateRequest::findOne(['uuid' => $uuid, 'user_id' => Auth::user()->id]);
        if ($post) {
            $post->status = 'closed';
            $post->save();
            Application::$app->session->setFlash('success', 'Post closed successfully.');
        }
        return Application::$app->response->redirect('/me/roommates/my-posts');
    }

    // ─────────────────────────────────────────
    // GET /me/roommates/interests
    // ─────────────────────────────────────────
    public function interests(Request $request)
    {
        if (!$this->guard()) return;

        $userId  = Auth::user()->id;
        $inbound = RoommateInterest::getIncomingForUser($userId);

        return $this->render('me/roommates/interests', [
            'interests' => $inbound,
        ]);
    }

    public function startChatFromInterest(Request $request)
    {
        if (!$this->guard()) return;

        $interestUuid = $request->getParam(0);
        $interest = RoommateInterest::findOne(['uuid' => $interestUuid]);

        if (!$interest) {
            return Application::$app->response->redirect('/me/roommates/interests');
        }

        $userId = Auth::user()->id;
        $otherId = ($interest->interested_user_id === $userId) ? $interest->getRequest()->user_id : $interest->interested_user_id;

        $db  = Application::$app->db;
        $sql = "SELECT uuid FROM chats WHERE user_one_id = :a AND user_two_id = :b
                UNION
                SELECT uuid FROM chats WHERE user_one_id = :b2 AND user_two_id = :a2 LIMIT 1";
        $stmt = $db->pdo->prepare($sql);
        $stmt->bindValue(':a',  $userId);
        $stmt->bindValue(':b',  $otherId);
        $stmt->bindValue(':b2', $otherId);
        $stmt->bindValue(':a2', $userId);
        $stmt->execute();
        $row = $stmt->fetch(\PDO::FETCH_OBJ);

        if ($row) {
            return Application::$app->response->redirect('/me/messages/' . $row->uuid);
        }

        $chat = new Chat();
        $chat->user_one_id = $userId;
        $chat->user_two_id = $otherId;
        $chat->save();

        return Application::$app->response->redirect('/me/messages/' . $chat->uuid);
    }

    // ─────────────────────────────────────────
    // POST /me/roommates/interest/respond
    // ─────────────────────────────────────────
    public function respond(Request $request)
    {
        if (!$this->guard()) return;

        $uuid   = $request->getBody()['uuid']   ?? '';
        $action = $request->getBody()['action']  ?? ''; // accept | reject
        $userId = Auth::user()->id;

        // Find interest that belongs to one of our posts
        $sql = "SELECT ri.* FROM roommate_interests ri
                JOIN roommate_requests rr ON rr.id = ri.request_id
                WHERE ri.uuid = :uuid AND rr.user_id = :uid LIMIT 1";
        $stmt = RoommateInterest::prepare($sql);
        $stmt->bindValue(':uuid', $uuid);
        $stmt->bindValue(':uid',  $userId);
        $stmt->execute();
        $row = $stmt->fetchObject(RoommateInterest::class);

        if ($row && in_array($action, ['accepted', 'rejected'])) {
            $row->status = $action;
            $row->save();
            
            // Notify interested user
            $posterName = Auth::user()->getDisplayName();
            Notification::notify('user', $row->interested_user_id, 'Roommate Interest Updated', "Your interest in $posterName's post has been $action.", 'roommate', $row->request_id);
            
            Application::$app->session->setFlash('success', 'Response sent.');
        }

        return Application::$app->response->redirect('/me/roommates/interests');
    }

    // ─────────────────────────────────────────
    // POST /me/roommates/boost
    // ─────────────────────────────────────────
    public function boost(Request $request)
    {
        if (!$this->guard()) return;

        $uuid = $request->getBody()['uuid'] ?? '';
        $post = RoommateRequest::findOne(['uuid' => $uuid, 'user_id' => Auth::user()->id]);
        
        if (!$post) {
            return Application::$app->response->redirect('/me/roommates/my-posts');
        }

        $boostFee = 500.00; // ₦500 to boost
        $userId   = Auth::user()->id;
        $wallet   = Wallet::getForOwner('user', $userId);

        if ($wallet->balance < $boostFee) {
            Application::$app->session->setFlash('error', 'Insufficient balance to boost this post.');
            return Application::$app->response->redirect('/me/roommates/my-posts');
        }

        $paid = UserPayment::payViaWallet($userId, 'roommate_boost', $boostFee, "Boosted post: {$post->title}");
        if ($paid) {
            $post->is_featured = 1;
            $post->featured_until = date('Y-m-d H:i:s', strtotime('+7 days'));
            $post->save();
            \app\models\Notification::notify('user', $userId, 'Post Boosted', 'Your post is now featured for 7 days!', 'activities', $post->id);
            Application::$app->session->setFlash('success', 'Your post is now featured for 7 days!');
        } else {
            Application::$app->session->setFlash('error', 'Payment failed.');
        }

        return Application::$app->response->redirect('/me/roommates/my-posts');
    }
}
