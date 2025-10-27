<?php

namespace App\Models;

class Group extends Model
{
    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM groups ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    public function search(string $term): array
    {
        if ($term === '') {
            return [];
        }
        $stmt = $this->db->prepare('SELECT * FROM groups WHERE name LIKE :term LIMIT 10');
        $stmt->execute(['term' => "%{$term}%"]);
        return $stmt->fetchAll();
    }
}
