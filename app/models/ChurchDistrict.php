<?php

namespace App\Models;

class ChurchDistrict extends Model
{
    public function withChurches(): array
    {
        $stmt = $this->db->query('SELECT d.id as district_id, d.name as district_name, c.id as church_id, c.name as church_name, c.address FROM church_districts d LEFT JOIN churches c ON c.district_id = d.id ORDER BY d.name');
        $districts = [];
        while ($row = $stmt->fetch()) {
            $id = $row['district_id'];
            if (!isset($districts[$id])) {
                $districts[$id] = [
                    'id' => $row['district_id'],
                    'name' => $row['district_name'],
                    'churches' => [],
                ];
            }
            if ($row['church_id']) {
                $districts[$id]['churches'][] = [
                    'id' => $row['church_id'],
                    'name' => $row['church_name'],
                    'address' => $row['address'],
                ];
            }
        }
        return array_values($districts);
    }
}
