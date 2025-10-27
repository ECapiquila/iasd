<?php

namespace App\Models;

class Church extends Model
{
    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM churches ORDER BY name');
        return $stmt->fetchAll();
    }

    public function search(string $term): array
    {
        if ($term === '') {
            return [];
        }
        $stmt = $this->db->prepare('SELECT c.*, d.name as district_name FROM churches c JOIN church_districts d ON d.id = c.district_id WHERE c.name LIKE :term OR d.name LIKE :term LIMIT 10');
        $stmt->execute(['term' => "%{$term}%"]);
        return $stmt->fetchAll();
    }

    public function create(int $districtId, string $name, string $address): void
    {
        $stmt = $this->db->prepare('INSERT INTO churches (district_id, name, address) VALUES (:district, :name, :address)');
        $stmt->execute([
            'district' => $districtId,
            'name' => $name,
            'address' => $address,
        ]);
    }
}
