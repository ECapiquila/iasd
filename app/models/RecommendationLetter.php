<?php

namespace App\Models;

class RecommendationLetter extends Model
{
    public function forUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT rl.*, c1.name as from_church, c2.name as to_church FROM recommendation_letters rl LEFT JOIN churches c1 ON c1.id = rl.from_church_id LEFT JOIN churches c2 ON c2.id = rl.to_church_id WHERE rl.user_id = :user ORDER BY rl.created_at DESC');
        $stmt->execute(['user' => $userId]);
        return $stmt->fetchAll();
    }

    public function create(int $userId, int $toChurchId): int
    {
        $stmt = $this->db->prepare('INSERT INTO recommendation_letters (user_id, from_church_id, to_church_id, status, pdf_path, created_at, updated_at) VALUES (:user, NULL, :to_church, "pendente", NULL, NOW(), NOW())');
        $stmt->execute([
            'user' => $userId,
            'to_church' => $toChurchId,
        ]);
        return (int)$this->db->lastInsertId();
    }
}
