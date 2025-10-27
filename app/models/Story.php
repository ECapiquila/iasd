<?php

namespace App\Models;

class Story extends Model
{
    public function latest(): array
    {
        $stmt = $this->db->prepare('SELECT s.*, u.name FROM stories s JOIN users u ON u.id = s.user_id WHERE expires_at > NOW() ORDER BY created_at DESC LIMIT 20');
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
