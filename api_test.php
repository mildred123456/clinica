<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

echo json_encode([
    "success" => true,
    "message" => "API funcionando correctamente",
    "timestamp" => date('Y-m-d H:i:s'),
    "server_ip" => $_SERVER['SERVER_ADDR'] ?? 'unknown',
    "client_ip" => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
]);