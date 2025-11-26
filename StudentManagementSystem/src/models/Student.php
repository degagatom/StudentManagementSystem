<?php
require_once __DIR__ . '/../Database.php';
require_once __DIR__ . '/User.php';

class Student {
    public static function getAll() {
        $db = Database::getInstance()->pdo();
        $sql = 'SELECT s.id, u.name, u.email, s.roll_number, s.dob, s.address, s.phone
                FROM students s JOIN users u ON s.user_id = u.id ORDER BY s.id DESC';
        return $db->query($sql)->fetchAll();
    }

    public static function getById($id) {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare('SELECT s.id, u.name, u.email, s.roll_number, s.dob, s.address, s.phone
                              FROM students s JOIN users u ON s.user_id = u.id WHERE s.id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function create($payload) {
        $db = Database::getInstance()->pdo();
        $db->beginTransaction();
        try {
            $userId = User::create($payload['name'], $payload['email'], 'student', $payload['password']);
            $stmt = $db->prepare('INSERT INTO students (user_id, roll_number, dob, address, phone) VALUES (?,?,?,?,?)');
            $stmt->execute([
                $userId,
                $payload['roll_number'],
                $payload['dob'] ?? null,
                $payload['address'] ?? null,
                $payload['phone'] ?? null,
            ]);
            $db->commit();
            return $db->lastInsertId();
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }

    public static function update($id, $payload) {
        $db = Database::getInstance()->pdo();
        $student = self::getById($id);
        if (!$student) return false;
        // Update student table
        $stmt = $db->prepare('UPDATE students SET roll_number = ?, dob = ?, address = ?, phone = ? WHERE id = ?');
        return $stmt->execute([
            $payload['roll_number'] ?? $student['roll_number'],
            $payload['dob'] ?? $student['dob'],
            $payload['address'] ?? $student['address'],
            $payload['phone'] ?? $student['phone'],
            $id,
        ]);
    }

    public static function delete($id) {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare('DELETE FROM students WHERE id = ?');
        return $stmt->execute([$id]);
    }
}

