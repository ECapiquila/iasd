<?php

namespace App\Models;

class WalletTransaction extends Model
{
    public function forWallet(int $walletId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM wallet_transactions WHERE wallet_id = :wallet ORDER BY created_at DESC LIMIT 50');
        $stmt->execute(['wallet' => $walletId]);
        return $stmt->fetchAll();
    }

    public function logGift(int $fromUser, int $toUser, float $amount): void
    {
        $this->db->prepare('INSERT INTO notifications (user_id, type, payload, created_at) VALUES (:user, :type, :payload, NOW())')->execute([
            'user' => $toUser,
            'type' => 'gift_received',
            'payload' => json_encode(['from' => $fromUser, 'amount' => $amount]),
        ]);
    }
}
