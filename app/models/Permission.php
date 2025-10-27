<?php

namespace App\Models;

class Permission extends Model
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM permissions ORDER BY key')->fetchAll();
    }
}
