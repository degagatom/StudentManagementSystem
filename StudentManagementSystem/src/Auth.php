<?php
require_once __DIR__ . '/Database.php';

class Auth {
    public static function login($email, $password) {
        $db = Database::getInstance()->pdo();
        $stmt = $db->prepare('SELECT id, name, email, role, password_hash FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if (!$user) {
            return [false, 'User not found'];
        }
        if (!password_verify($password, $user['password_hash'])) {
            return [false, 'Invalid credentials'];
        }
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
        return [true, $_SESSION['user']];
    }

    public static function logout() {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }
        session_destroy();
        return true;
    }

    public static function me() {
        return $_SESSION['user'] ?? null;
    }
}

