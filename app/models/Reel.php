<?php

namespace App\Models;

class Reel extends Model
{
    public function latest(): array
    {
        $stmt = $this->db->prepare('SELECT r.*, u.name FROM reels r JOIN users u ON u.id = r.user_id ORDER BY created_at DESC LIMIT 20');
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function ctrComparison(): array
    {
        $current = $this->db->query('SELECT IFNULL(SUM(clicks),0) as clicks, IFNULL(SUM(views),0) as views FROM reels WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)')->fetch();
        $previous = $this->db->query('SELECT IFNULL(SUM(clicks),0) as clicks, IFNULL(SUM(views),0) as views FROM reels WHERE created_at >= DATE_SUB(NOW(), INTERVAL 14 DAY) AND created_at < DATE_SUB(NOW(), INTERVAL 7 DAY)')->fetch();
        $currentCtr = $current['views'] > 0 ? $current['clicks'] / $current['views'] : 0;
        $previousCtr = $previous['views'] > 0 ? $previous['clicks'] / $previous['views'] : 0;
        return [
            'current' => $currentCtr,
            'previous' => $previousCtr,
            'variation' => $previousCtr > 0 ? (($currentCtr - $previousCtr) / $previousCtr) * 100 : null,
        ];
    }
}
