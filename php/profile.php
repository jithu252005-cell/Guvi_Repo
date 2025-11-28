<?php
require_once 'helpers.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

$method = $_SERVER['REQUEST_METHOD'];
$headers = getallheaders();
$authHeader = isset($headers['Authorization']) ? $headers['Authorization'] : '';
if (strpos($authHeader, 'Bearer ') === 0) {
    $token = substr($authHeader, 7);
} else {
    $token = null;
}

$user = $token ? getUserFromToken($token) : null;
if (!$user) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$userId = $user['id'];
global $mongoClient, $mongoDB;

if ($method === 'GET') {
    $filter = ['user_id' => $userId];
    $query = new MongoDB\Driver\Query($filter);
    $cursor = $mongoClient->executeQuery($mongoDB . '.profiles', $query);
    $documents = $cursor->toArray();
    $profile = count($documents) > 0 ? (array) $documents[0] : ['bio' => '', 'email' => ''];
    unset($profile['_id']); // Remove MongoDB _id
    echo json_encode($profile);
} elseif ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input || !isset($input['bio']) || !isset($input['email'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }

    $bio = trim($input['bio']);
    $email = trim($input['email']);

    $bulk = new MongoDB\Driver\BulkWrite();
    $bulk->update(
        ['user_id' => $userId],
        ['$set' => ['bio' => $bio, 'email' => $email, 'updated_at' => date('c')]],
        ['upsert' => true]
    );
    $mongoClient->executeBulkWrite($mongoDB . '.profiles', $bulk);
    echo json_encode(['message' => 'Profile updated successfully']);
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>