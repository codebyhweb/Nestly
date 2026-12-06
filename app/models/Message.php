<?php

namespace app\models;

use core\DbModel;

/**
 * @property string|null $uuid
 * @property string|null $created_at
 */
class Message extends DbModel
{
    public ?string $uuid = null;
    public int $chat_id = 0;
    public string $sender_type = ''; // 'user' or 'agent'
    public int $sender_id = 0;
    public string $message = '';
    public int $is_read = 0;
    public int $is_delivered = 0;
    public ?string $file_path = null;
    public ?string $file_type = null;
    public ?string $file_name = null;
    public ?string $thumbnail_url = null;
    public ?string $created_at = null;
    public bool $is_uploading = false; // Temporary flag for validation

    public static function tableName(): string
    {
        return 'messages';
    }

    public function attributes(): array
    {
        return ['uuid', 'chat_id', 'sender_type', 'sender_id', 'message', 'is_read', 'is_delivered', 'file_path', 'file_type', 'file_name', 'thumbnail_url'];
    }

    public static function primaryKey(): string
    {
        return 'id';
    }

    public function rules(): array
    {
        return [];
    }

    public function validate()
    {
        $valid = parent::validate();
        // If there's no message, we must have a file path, a file name, or be in the process of uploading one
        if (empty(trim($this->message)) && empty($this->file_path) && empty($this->file_name) && !$this->is_uploading) {
            $this->addError('message', 'This field is required');
            return false;
        }
        return $valid;
    }

    public function getSender()
    {
        if ($this->sender_type === 'user') {
            return User::findOne(['id' => $this->sender_id]);
        }
        return Agent::findOne(['id' => $this->sender_id]);
    }

    public function getThumbnailUrl()
    {
        if ($this->thumbnail_url) return $this->thumbnail_url;
        if ($this->file_path && strpos($this->file_path, 'cloudinary.com') !== false) {
            return str_replace('/upload/', '/upload/c_fill,w_300,h_300,g_auto,f_auto,q_auto/', $this->file_path);
        }
        return $this->file_path;
    }

    public function getPreviewUrl()
    {
        if ($this->file_path && strpos($this->file_path, 'cloudinary.com') !== false) {
            return str_replace('/upload/', '/upload/f_auto,q_auto/', $this->file_path);
        }
        return $this->file_path;
    }

    public function getDownloadUrl()
    {
        if ($this->file_path && strpos($this->file_path, 'cloudinary.com') !== false) {
            // For downloads, we might want to keep original quality or still optimize
            return str_replace('/upload/', '/upload/f_auto,q_auto/', $this->file_path);
        }
        return $this->file_path;
    }

}
