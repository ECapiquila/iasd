<?php

namespace App\Models;

class User extends Model
{
    protected string $table = 'users';

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT u.*, ru.role FROM users u LEFT JOIN role_user ru ON ru.user_id = u.id WHERE u.id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT u.*, ru.role FROM users u LEFT JOIN role_user ru ON ru.user_id = u.id WHERE u.email = :email');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO users (name, email, password, birthday, created_at, updated_at) VALUES (:name, :email, :password, NULL, NOW(), NOW())');
        $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
        ]);
        $userId = (int)$this->db->lastInsertId();
        $this->db->prepare('INSERT INTO role_user (user_id, role) VALUES (:user, :role) ON DUPLICATE KEY UPDATE role = VALUES(role)')->execute([
            'user' => $userId,
            'role' => 'membro',
        ]);
        return $userId;
    }

    public function search(string $term): array
    {
        if ($term === '') {
            return [];
        }
        $stmt = $this->db->prepare('SELECT id, name, email FROM users WHERE name LIKE :term OR email LIKE :term LIMIT 10');
        $stmt->execute(['term' => "%{$term}%"]);
        return $stmt->fetchAll();
    }

    public function growthStats(): array
    {
        $stmt = $this->db->query("SELECT DATE(created_at) as dia, COUNT(*) as total FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY) GROUP BY DATE(created_at)");
        return $stmt->fetchAll();
    }
}
