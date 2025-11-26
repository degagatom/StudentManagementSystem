<?php
require_once __DIR__ . '/../Database.php';

class Attendance {
    public static function mark($enrollment_id, $date, $status) {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare('INSERT INTO attendance (enrollment_id, date, status) VALUES (?,?,?) ON DUPLICATE KEY UPDATE status = VALUES(status)');
        $stmt->execute([$enrollment_id, $date, $status]);
        return true;
    }

    public static function getByEnrollment($enrollment_id) {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare('SELECT date, status FROM attendance WHERE enrollment_id = ? ORDER BY date DESC');
        $stmt->execute([$enrollment_id]);
        return $stmt->fetchAll();
    }
}

