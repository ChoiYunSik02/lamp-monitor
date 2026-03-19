/**
 * realtime.js — AJAX 자동 갱신 (5초)
 * api.php 에서 JSON 데이터를 받아 DOM 업데이트
 */
const REFRESH_MS = 5000;

function fetchAndUpdate() {
    // 디바이스 최신값
    fetch('api.php?action=devices')
        .then(r => r.json())
        .then(data => updateDeviceCards(data))
        .catch(() => {});

    // 통계
    fetch('api.php?action=stats')
        .then(r => r.json())
        .then(data => updateStats(data))
        .catch(() => {});

    // 최근 50건 테이블
    fetch('api.php?action=latest')
        .then(r => r.json())
        .then(data => updateTable(data))
        .catch(() => {});

    document.getElementById('last-update').textContent =
        new Date().toLocaleString('ko-KR');
}

function updateDeviceCards(devices) {
    const grid = document.getElementById('device-grid');
    if (!grid) return;
    grid.innerHTML = '';
    devices.forEach(d => {
        const alert = d.is_alert == 1;
        const tempWarn = d.temperature > 35;
        const humWarn  = d.humidity > 80;
        grid.innerHTML += `
        <div class="device-card ${alert ? 'alert' : ''}">
            <div class="dev-id">
                ${d.device_id}
                ${alert ? '<span class="alert-tag">⚠ ALERT</span>' : ''}
            </div>
            <div class="sensor-row">
                <span class="sk">온도</span>
                <span class="sv ${tempWarn ? 'warn' : ''}">${d.temperature} °C</span>
            </div>
            <div class="sensor-row">
                <span class="sk">습도</span>
                <span class="sv ${humWarn ? 'warn' : ''}">${d.humidity} %</span>
            </div>
            <div class="sensor-row">
                <span class="sk">기압</span>
                <span class="sv">${d.pressure} hPa</span>
            </div>
            <div class="sensor-row">
                <span class="sk">조도</span>
                <span class="sv">${d.illuminance} lux</span>
            </div>
            <div class="sensor-row">
                <span class="sk">갱신</span>
                <span class="sv" style="font-size:.75rem;color:var(--muted)">${d.created_at}</span>
            </div>
        </div>`;
    });
}

function updateStats(s) {
    if (!s) return;
    setText('stat-total',  s.total_records ?? '-');
    setText('stat-avg-t',  s.avg_temp ?? '-');
    setText('stat-max-t',  s.max_temp ?? '-');
    setText('stat-avg-h',  s.avg_hum  ?? '-');
    setText('stat-alerts', s.alert_count ?? '0');
}

function updateTable(rows) {
    const tbody = document.getElementById('data-tbody');
    if (!tbody) return;
    tbody.innerHTML = '';
    rows.forEach(r => {
        const alert = r.is_alert == 1;
        tbody.innerHTML += `
        <tr>
            <td>${r.id}</td>
            <td style="color:var(--blue)">${r.device_id}</td>
            <td class="${r.temperature > 35 ? 'alert-row' : ''}">${r.temperature}</td>
            <td class="${r.humidity > 80 ? 'alert-row' : ''}">${r.humidity}</td>
            <td>${r.pressure}</td>
            <td>${r.illuminance}</td>
            <td>${alert ? '<span class="badge-alert">⚠ ALERT</span>' : '<span class="badge-ok">정상</span>'}</td>
            <td style="color:var(--muted);font-size:.78rem">${r.created_at}</td>
        </tr>`;
    });
}

function setText(id, val) {
    const el = document.getElementById(id);
    if (el) el.textContent = val;
}

// 초기 실행 + 주기 갱신
fetchAndUpdate();
setInterval(fetchAndUpdate, REFRESH_MS);
