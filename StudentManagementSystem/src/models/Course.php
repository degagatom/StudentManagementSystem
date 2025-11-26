<?php
require_once __DIR__ . '/../Database.php';

class Course {
    public static function getAll() {
        $db = Database::getInstance()->pdo();
        return $db->query('SELECT * FROM courses ORDER BY id DESC')->fetchAll();
    }

    public static function getById($id) {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare('SELECT * FROM courses WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function create($payload) {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare('INSERT INTO courses (code, name, description, credits) VALUES (?,?,?,?)');
        $stmt->execute([
            $payload['code'],
            $payload['name'],
            $payload['description'] ?? null,
            $payload['credits'] ?? 3,
        ]);
        return $db->lastInsertId();
    }

    public static function update($id, $payload) {
        $db = Database::getInstance()->pdo();
        $course = self::getById($id);
        if (!$course) return false;
        $stmt = $db->prepare('UPDATE courses SET code = ?, name = ?, description = ?, credits = ? WHERE id = ?');
        return $stmt->execute([
            $payload['code'] ?? $course['code'],
            $payload['name'] ?? $course['name'],
            $payload['description'] ?? $course['description'],
            $payload['credits'] ?? $course['credits'],
            $id,
        ]);
    }

    public static function delete($id) {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare('DELETE FROM courses WHERE id = ?');
        return $stmt->execute([$id]);
    }
}

