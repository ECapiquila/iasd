<?php

namespace App\Models;

class Course extends Model
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM courses ORDER BY created_at DESC')->fetchAll();
    }
}
