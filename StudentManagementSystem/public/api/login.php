<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../src/Auth.php';

$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'POST') json_response(['error' => 'Method Not Allowed'], 405);

$input = json_decode(file_get_contents('php://input'), true);
$email = $input['email'] ?? '';
$password = $input['password'] ?? '';
list($ok, $res) = Auth::login($email, $password);
if (!$ok) json_response(['error' => $res], 401);
json_response($res, 200);