<?php
require_once __DIR__ . '/../Database.php';

class Grade {
    public static function set($enrollment_id, $grade_value, $remark = null) {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare('INSERT INTO grades (enrollment_id, grade_value, remark) VALUES (?,?,?)');
        $stmt->execute([$enrollment_id, $grade_value, $remark]);
        return $db->lastInsertId();
    }

    public static function getByEnrollment($enrollment_id) {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare('SELECT grade_value, remark FROM grades WHERE enrollment_id = ?');
        $stmt->execute([$enrollment_id]);
        return $stmt->fetchAll();
    }
}

