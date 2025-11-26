<?php
// Global configuration for database and sessions

// Adjust these credentials to match your local MySQL setup
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'student_management');
define('DB_USER', 'root');
define('DB_PASS', ''); // XAMPP default is empty; change if needed

// Start session for authentication tracking
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Basic helper to respond JSON consistently
function json_response($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Simple auth guard
function require_login() {
    if (empty($_SESSION['user'])) {
        json_response(['error' => 'Unauthorized'], 401);
    }
}

function require_role($role) {
    require_login();
    $user = $_SESSION['user'];
    if ($user['role'] !== $role) {
        json_response(['error' => 'Forbidden'], 403);
    }
}

