<?php

namespace App\Models;

class Wallet extends Model
{
    public function forUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM wallet_accounts WHERE user_id = :user');
        $stmt->execute(['user' => $userId]);
        $wallet = $stmt->fetch();
        if (!$wallet) {
            $this->db->prepare('INSERT INTO wallet_accounts (user_id, balance, created_at, updated_at) VALUES (:user, 0, NOW(), NOW())')->execute(['user' => $userId]);
            $wallet = $this->forUser($userId);
        }
        return $wallet;
    }

    public function transfer(int $fromUser, int $toUser, float $amount, string $type): void
    {
        $this->db->beginTransaction();
        $fromWallet = $this->forUser($fromUser);
        $toWallet = $this->forUser($toUser);
        if ($fromWallet['balance'] < $amount) {
            $this->db->rollBack();
            throw new \RuntimeException('Saldo insuficiente.');
        }
        $this->db->prepare('UPDATE wallet_accounts SET balance = balance - :amount, updated_at = NOW() WHERE id = :id')->execute(['amount' => $amount, 'id' => $fromWallet['id']]);
        $this->db->prepare('UPDATE wallet_accounts SET balance = balance + :amount, updated_at = NOW() WHERE id = :id')->execute(['amount' => $amount, 'id' => $toWallet['id']]);
        $this->db->prepare('INSERT INTO wallet_transactions (wallet_id, type, amount, meta, created_at) VALUES (:wallet, :type, :amount, :meta, NOW())')->execute([
            'wallet' => $fromWallet['id'],
            'type' => 'debit',
            'amount' => $amount,
            'meta' => json_encode(['to' => $toUser, 'reason' => $type]),
        ]);
        $this->db->prepare('INSERT INTO wallet_transactions (wallet_id, type, amount, meta, created_at) VALUES (:wallet, :type, :amount, :meta, NOW())')->execute([
            'wallet' => $toWallet['id'],
            'type' => 'credit',
            'amount' => $amount,
            'meta' => json_encode(['from' => $fromUser, 'reason' => $type]),
        ]);
        $this->db->commit();
    }

    public function totalBalance(): float
    {
        return (float)$this->db->query('SELECT IFNULL(SUM(balance),0) FROM wallet_accounts')->fetchColumn();
    }
}
