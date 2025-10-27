<?php

namespace App\Models;

class Donation extends Model
{
    public function totalAmount(): float
    {
        return (float)$this->db->query('SELECT IFNULL(SUM(amount),0) FROM donations')->fetchColumn();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO donations (user_id, amount, message, created_at) VALUES (:user_id, :amount, :message, NOW())');
        $stmt->execute([
            'user_id' => $data['user_id'] ?? null,
            'amount' => $data['amount'],
            'message' => $data['message'] ?? null,
        ]);
        return (int)$this->db->lastInsertId();
    }
}
