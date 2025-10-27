<?php

namespace App\Models;

class DonationReceipt extends Model
{
    public function attach(int $donationId, string $path): void
    {
        $stmt = $this->db->prepare('INSERT INTO donation_receipts (donation_id, file_path, created_at) VALUES (:donation, :path, NOW())');
        $stmt->execute(['donation' => $donationId, 'path' => $path]);
    }
}
