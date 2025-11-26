<?php
require_once __DIR__ . '/../Database.php';

class User {
    public static function create($name, $email, $role, $password) {
        $db = Database::getInstance()->pdo();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare('INSERT INTO users (name, email, role, password_hash) VALUES (?,?,?,?)');
        $stmt->execute([$name, $email, $role, $hash]);
        return $db->lastInsertId();
    }

    public static function findByEmail($email) {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public static function getById($id) {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare('SELECT id, name, email, role, created_at FROM users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}

