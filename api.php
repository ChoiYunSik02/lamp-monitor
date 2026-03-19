<?php
/**
 * api.php — JSON API
 * monitor.php의 AJAX 자동 갱신에서 호출
 *
 * GET /api.php?action=latest   최신 50건
 * GET /api.php?action=stats    항목별 통계
 * GET /api.php?action=devices  디바이스별 최신값
 */
require_once __DIR__ . '/config/db.php';
header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? 'latest';

switch ($action) {

    case 'latest':
        $res = $conn->query("
            SELECT id, device_id, temperature, humidity, pressure, illuminance,
                   is_alert, created_at
            FROM sensor_data
            ORDER BY id DESC
            LIMIT 50
        ");
        echo json_encode($res->fetch_all(MYSQLI_ASSOC));
        break;

    case 'stats':
        $row = $conn->query("
            SELECT
                COUNT(*)                           AS total_records,
                ROUND(AVG(temperature), 2)         AS avg_temp,
                ROUND(MAX(temperature), 2)         AS max_temp,
                ROUND(MIN(temperature), 2)         AS min_temp,
                ROUND(AVG(humidity), 2)            AS avg_hum,
                ROUND(MAX(humidity), 2)            AS max_hum,
                ROUND(MIN(humidity), 2)            AS min_hum,
                ROUND(AVG(pressure), 2)            AS avg_pres,
                ROUND(AVG(illuminance), 2)         AS avg_illum,
                SUM(is_alert)                      AS alert_count
            FROM sensor_data
        ")->fetch_assoc();
        echo json_encode($row);
        break;

    case 'devices':
        $res = $conn->query("
            SELECT s.device_id, s.temperature, s.humidity, s.pressure,
                   s.illuminance, s.is_alert, s.created_at
            FROM sensor_data s
            INNER JOIN (
                SELECT device_id, MAX(id) AS max_id
                FROM sensor_data
                GROUP BY device_id
            ) t ON s.device_id = t.device_id AND s.id = t.max_id
            ORDER BY s.device_id
        ");
        echo json_encode($res->fetch_all(MYSQLI_ASSOC));
        break;

    default:
        http_response_code(400);
        echo json_encode(['error' => 'unknown action']);
}
