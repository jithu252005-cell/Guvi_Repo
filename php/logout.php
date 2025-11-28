<?php
require_once 'helpers.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$headers = getallheaders();
$authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : '';
if (strpos($authHeader, 'Bearer ') === 0) {
    $token = substr($authHeader, 7);
} else {
    http_response_code(400);
    echo json_encode(['error' => 'Token required']);
    exit;
}

$user = getUserFromToken($token);
if (!$user) {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid token']);
    exit;
}

global $redis;
$ttl = $user['exp'] - time();
if ($ttl > 0) {
    $redis->setex('blacklist:' . $token, $ttl, '1');
}

echo json_encode(['message' => 'Logged out successfully']);
?>