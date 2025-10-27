<?php

namespace App\Models;

class PlanPermission extends Model
{
    public function permissionsForPlan(int $planId): array
    {
        $stmt = $this->db->prepare('SELECT permission_key FROM plan_permissions WHERE plan_id = :plan');
        $stmt->execute(['plan' => $planId]);
        return array_column($stmt->fetchAll(), 'permission_key');
    }
}
