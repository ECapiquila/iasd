<?php

namespace App\Models;

class PayoutRequest extends Model
{
    public function forUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM payout_requests WHERE user_id = :user ORDER BY created_at DESC');
        $stmt->execute(['user' => $userId]);
        return $stmt->fetchAll();
    }

    public function create(int $userId, float $amount, array $bankData): void
    {
        $stmt = $this->db->prepare('INSERT INTO payout_requests (user_id, amount, bank_data, status, created_at) VALUES (:user, :amount, :bank, "pendente", NOW())');
        $stmt->execute([
            'user' => $userId,
            'amount' => $amount,
            'bank' => json_encode($bankData),
        ]);
    }

    public function pendingCount(): int
    {
        return (int)$this->db->query('SELECT COUNT(*) FROM payout_requests WHERE status = "pendente"')->fetchColumn();
    }
}
