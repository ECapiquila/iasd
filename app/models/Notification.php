<?php

namespace App\Models;

class Notification extends Model
{
    public function forUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM notifications WHERE user_id = :user ORDER BY created_at DESC LIMIT 20');
        $stmt->execute(['user' => $userId]);
        return $stmt->fetchAll();
    }

    public function create(int $userId, string $type, array $payload = []): void
    {
        $stmt = $this->db->prepare('INSERT INTO notifications (user_id, type, payload, created_at) VALUES (:user, :type, :payload, NOW())');
        $stmt->execute([
            'user' => $userId,
            'type' => $type,
            'payload' => json_encode($payload),
        ]);
    }
}
