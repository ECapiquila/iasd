<?php

namespace App\Models;

class AuditLog extends Model
{
    public function log(int $userId, string $action, string $entity, int $entityId, array $meta = []): void
    {
        $stmt = $this->db->prepare('INSERT INTO audit_logs (user_id, action, entity, entity_id, meta, created_at) VALUES (:user, :action, :entity, :entity_id, :meta, NOW())');
        $stmt->execute([
            'user' => $userId,
            'action' => $action,
            'entity' => $entity,
            'entity_id' => $entityId,
            'meta' => json_encode($meta),
        ]);
    }

    public function latest(): array
    {
        $stmt = $this->db->query('SELECT al.*, u.name FROM audit_logs al LEFT JOIN users u ON u.id = al.user_id ORDER BY al.created_at DESC LIMIT 50');
        return $stmt->fetchAll();
    }
}
