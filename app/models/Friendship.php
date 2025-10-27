<?php

namespace App\Models;

class Friendship extends Model
{
    public function isFriend(int $userId, int $otherId): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM friendships WHERE ((requester_id = :u AND addressee_id = :o) OR (requester_id = :o AND addressee_id = :u)) AND status = "accepted"');
        $stmt->execute(['u' => $userId, 'o' => $otherId]);
        return (bool)$stmt->fetch();
    }

    public function onlineFriends(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT u.id, u.name FROM friendships f JOIN users u ON u.id = IF(f.requester_id = :user, f.addressee_id, f.requester_id) WHERE (f.requester_id = :user OR f.addressee_id = :user) AND f.status = "accepted" LIMIT 10');
        $stmt->execute(['user' => $userId]);
        return $stmt->fetchAll();
    }
}
