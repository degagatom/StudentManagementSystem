<?php
// Redirect to login or dashboard based on session
require_once __DIR__ . '/../config/config.php';
$isLogged = !empty($_SESSION['user']);
if ($isLogged) {
    header('Location: /pages/dashboard.php');
} else {
    header('Location: /pages/login.php');
}
exit;

