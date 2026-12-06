<?php

namespace app\models;

use core\DbModel;

class RoommateInterest extends DbModel
{
    public ?string $uuid = null;
    public int $request_id = 0;
    public int $interested_user_id = 0;
    public ?string $message = null;
    public string $status = 'pending'; // pending | accepted | rejected
    public ?string $created_at = null;

    public static function tableName(): string
    {
        return 'roommate_interests';
    }

    public function attributes(): array
    {
        return ['uuid', 'request_id', 'interested_user_id', 'message', 'status'];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [];
    }

    public function save()
    {
        if (empty($this->uuid)) {
            $this->uuid = $this->generateUuid();
        }
        return parent::save();
    }

    public function getInterestedUser(): ?User
    {
        return User::findOne(['id' => $this->interested_user_id]);
    }

    public function getRequest(): ?RoommateRequest
    {
        return RoommateRequest::findOne(['id' => $this->request_id]);
    }

    /**
     * Get all interests on a given request with user data joined
     */
    public static function getForRequest(int $requestId): array
    {
        $sql = "SELECT ri.*, u.first_name, u.last_name, u.email, u.profile_image
                FROM roommate_interests ri
                JOIN users u ON u.id = ri.interested_user_id
                WHERE ri.request_id = :rid
                ORDER BY ri.created_at DESC";
        $stmt = self::prepare($sql);
        $stmt->bindValue(':rid', $requestId);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_OBJ);
    }

    /**
     * All interests where other users expressed interest in the current user's requests
     */
    public static function getIncomingForUser(int $userId): array
    {
        $sql = "SELECT ri.*, u.first_name, u.last_name, u.email, u.profile_image,
                       rr.title AS request_title, rr.uuid AS request_uuid
                FROM roommate_interests ri
                JOIN roommate_requests rr ON rr.id = ri.request_id
                JOIN users u ON u.id = ri.interested_user_id
                WHERE rr.user_id = :uid
                ORDER BY ri.created_at DESC";
        $stmt = self::prepare($sql);
        $stmt->bindValue(':uid', $userId);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_OBJ);
    }
}
