<?php

namespace App\Models;

class Plan extends Model
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM plans ORDER BY price ASC')->fetchAll();
    }

    public function create(string $name, float $price, array $features): void
    {
        $stmt = $this->db->prepare('INSERT INTO plans (name, price, features) VALUES (:name, :price, :features)');
        $stmt->execute([
            'name' => $name,
            'price' => $price,
            'features' => json_encode($features),
        ]);
    }
}
