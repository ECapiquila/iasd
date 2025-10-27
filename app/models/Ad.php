<?php

namespace App\Models;

class Ad extends Model
{
    public function activeAds(): array
    {
        $stmt = $this->db->prepare('SELECT * FROM ads WHERE (starts_at IS NULL OR starts_at <= NOW()) AND (ends_at IS NULL OR ends_at >= NOW()) ORDER BY RAND() LIMIT 5');
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
