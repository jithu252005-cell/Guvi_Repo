<?php
require_once 'config.php';

// JWT Helper Functions

function base64UrlEncode($data) {
    return str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($data));
}

function base64UrlDecode($data) {
    return base64_decode(str_replace(['-', '_'], ['+', '/'], $data));
}

function generateJWT($payload) {
    $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
    $payloadEncoded = base64UrlEncode($header);
    $dataEncoded = base64UrlEncode(json_encode($payload));
    $signature = hash_hmac('sha256', $payloadEncoded . "." . $dataEncoded, JWT_SECRET, true);
    $signatureEncoded = base64UrlEncode($signature);
    return $payloadEncoded . "." . $dataEncoded . "." . $signatureEncoded;
}

function validateJWT($token) {
    $parts = explode('.', $token);
    if (count($parts) !== 3) return false;

    $header = $parts[0];
    $payload = $parts[1];
    $signature = $parts[2];

    $expectedSignature = base64UrlEncode(hash_hmac('sha256', $header . "." . $payload, JWT_SECRET, true));
    if (!hash_equals($signature, $expectedSignature)) return false;

    $payloadDecoded = json_decode(base64UrlDecode($payload), true);
    if (!$payloadDecoded || !isset($payloadDecoded['exp']) || $payloadDecoded['exp'] < time()) return false;

    return $payloadDecoded;
}

function getUserFromToken($token) {
    global $redis;
    // Check if token is blacklisted
    if ($redis->exists('blacklist:' . $token)) return false;
    return validateJWT($token);
}
?>