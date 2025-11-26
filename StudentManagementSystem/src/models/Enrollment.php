<?php
require_once __DIR__ . '/../Database.php';

class Enrollment {
    public static function enroll($student_id, $course_id) {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare('INSERT INTO enrollments (student_id, course_id) VALUES (?,?)');
        $stmt->execute([$student_id, $course_id]);
        return $db->lastInsertId();
    }

    public static function getByStudent($student_id) {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare('SELECT e.id, c.code, c.name, e.enrollment_date FROM enrollments e JOIN courses c ON e.course_id = c.id WHERE e.student_id = ?');
        $stmt->execute([$student_id]);
        return $stmt->fetchAll();
    }

    public static function delete($id) {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare('DELETE FROM enrollments WHERE id = ?');
        return $stmt->execute([$id]);
    }
}

