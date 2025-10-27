<?php

namespace App\Models;

class Post extends Model
{
    public function latestPublic(int $limit = 5): array
    {
        $stmt = $this->db->prepare('SELECT p.*, u.name FROM posts p JOIN users u ON u.id = p.user_id WHERE visibility = "publico" ORDER BY p.created_at DESC LIMIT :limit');
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function feedForUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT p.*, u.name FROM posts p JOIN users u ON u.id = p.user_id WHERE p.visibility = "publico" OR p.user_id = :user ORDER BY p.created_at DESC LIMIT 50');
        $stmt->execute(['user' => $userId]);
        return $stmt->fetchAll();
    }

    public function byUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM posts WHERE user_id = :user ORDER BY created_at DESC LIMIT 20');
        $stmt->execute(['user' => $userId]);
        return $stmt->fetchAll();
    }

    public function createPost(int $userId, string $body, string $visibility = 'publico'): int
    {
        $stmt = $this->db->prepare('INSERT INTO posts (user_id, body, visibility, created_at) VALUES (:user, :body, :visibility, NOW())');
        $stmt->execute([
            'user' => $userId,
            'body' => $body,
            'visibility' => $visibility,
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function addComment(int $postId, int $userId, string $body): void
    {
        $stmt = $this->db->prepare('INSERT INTO comments (post_id, user_id, body, created_at) VALUES (:post, :user, :body, NOW())');
        $stmt->execute([
            'post' => $postId,
            'user' => $userId,
            'body' => $body,
        ]);
    }

    public function react(int $postId, int $userId, string $type): void
    {
        $stmt = $this->db->prepare('INSERT INTO reactions (post_id, user_id, type) VALUES (:post, :user, :type) ON DUPLICATE KEY UPDATE type = VALUES(type)');
        $stmt->execute([
            'post' => $postId,
            'user' => $userId,
            'type' => $type,
        ]);
    }
}
