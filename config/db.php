<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'monitor_user');
define('DB_PASS', 'monitor_pass123');
define('DB_NAME', 'lamp_monitor');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    http_response_code(500);
    die(json_encode(['error' => 'DB 연결 실패: ' . $conn->connect_error]));
}

$conn->set_charset('utf8mb4');
