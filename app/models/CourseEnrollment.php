<?php

namespace App\Models;

class CourseEnrollment extends Model
{
    public function forUser(int $userId): array
    {
        $stmt = $this->db->prepare('SELECT ce.*, c.title FROM course_enrollments ce JOIN courses c ON c.id = ce.course_id WHERE ce.user_id = :user');
        $stmt->execute(['user' => $userId]);
        return $stmt->fetchAll();
    }
}
