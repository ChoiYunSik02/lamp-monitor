<?php
/**
 * monitor.php — IoT 센서 실시간 모니터링 메인 페이지
 * injector.py 가 주입하는 sensor_data 를 AJAX 로 실시간 표시
 */
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/header.php';

// 서버사이드 초기 통계 (첫 로드용)
$stats = $conn->query("
    SELECT
        COUNT(*)                      AS total_records,
        ROUND(AVG(temperature), 2)    AS avg_temp,
        ROUND(MAX(temperature), 2)    AS max_temp,
        ROUND(AVG(humidity), 2)       AS avg_hum,
        SUM(is_alert)                 AS alert_count
    FROM sensor_data
")->fetch_assoc();
?>

<div class="container">

    <!-- KPI 카드 -->
    <div class="stats-row">
        <div class="stat-card c-blue">
            <div class="val" id="stat-total"><?= $stats['total_records'] ?? 0 ?></div>
            <div class="lbl">총 수집 건수</div>
        </div>
        <div class="stat-card c-orange">
            <div class="val" id="stat-avg-t"><?= $stats['avg_temp'] ?? '-' ?></div>
            <div class="lbl">평균 온도 (°C)</div>
        </div>
        <div class="stat-card c-red">
            <div class="val" id="stat-max-t"><?= $stats['max_temp'] ?? '-' ?></div>
            <div class="lbl">최고 온도 (°C)</div>
        </div>
        <div class="stat-card c-teal">
            <div class="val" id="stat-avg-h"><?= $stats['avg_hum'] ?? '-' ?></div>
            <div class="lbl">평균 습도 (%)</div>
        </div>
        <div class="stat-card c-purple">
            <div class="val" id="stat-alerts"><?= $stats['alert_count'] ?? 0 ?></div>
            <div class="lbl">이상값 발생 건</div>
        </div>
    </div>

    <!-- 디바이스별 최신값 -->
    <div class="panel">
        <h2>&#x1F4F2; 디바이스별 최신 센서값</h2>
        <div class="device-grid" id="device-grid">
            <div style="color:var(--muted);padding:20px;">데이터 로딩 중...</div>
        </div>
    </div>

    <!-- 최근 데이터 테이블 -->
    <div class="panel">
        <h2>&#x1F4CB; 최근 수집 데이터 (최신 50건)</h2>
        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>디바이스</th>
                        <th>온도 (°C)</th>
                        <th>습도 (%)</th>
                        <th>기압 (hPa)</th>
                        <th>조도 (lux)</th>
                        <th>상태</th>
                        <th>수집 시각</th>
                    </tr>
                </thead>
                <tbody id="data-tbody">
                    <tr><td colspan="8" style="text-align:center;color:var(--muted);">로딩 중...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
