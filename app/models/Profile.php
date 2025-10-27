<?php

namespace App\Models;

class Profile extends Model
{
    public function createDefault(int $userId): void
    {
        $stmt = $this->db->prepare('INSERT INTO profiles (user_id, avatar, cover, bio, ecclesiastical_status, is_sabbath_school_member, mural_visibility, region, district, church_id, created_at, updated_at) VALUES (:user_id, NULL, NULL, NULL, "membro", 0, "publico", NULL, NULL, NULL, NOW(), NOW())');
        $stmt->execute(['user_id' => $userId]);
    }

    public function findFullByUser(int $userId): ?array
    {
        $stmt = $this->db->prepare('SELECT u.*, p.bio, p.ecclesiastical_status, p.is_sabbath_school_member, p.mural_visibility, p.region, p.district, p.church_id FROM users u LEFT JOIN profiles p ON p.user_id = u.id WHERE u.id = :id');
        $stmt->execute(['id' => $userId]);
        return $stmt->fetch() ?: null;
    }
}
