<?php

namespace App\Models;

class Message extends Model
{
    public function latestForUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM messages WHERE sender_id = :user OR receiver_id = :user ORDER BY created_at DESC LIMIT 50');
        $stmt->execute(['user' => $userId]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO messages (sender_id, receiver_id, body, media_path, status, typing_flag, created_at) VALUES (:sender, :receiver, :body, :media, :status, :typing, NOW())');
        $stmt->execute([
            'sender' => $data['sender_id'],
            'receiver' => $data['receiver_id'],
            'body' => $data['body'],
            'media' => $data['media_path'] ?? null,
            'status' => $data['status'] ?? 'sent',
            'typing' => $data['typing_flag'] ?? 0,
        ]);
        return (int)$this->db->lastInsertId();
    }
}
