# process.md — 시스템 구축 과정 및 구조 설명
# IoT 센서 실시간 모니터링 시스템 (LAMP Stack)

> 3주차 캡스톤 디자인 & 임베디드 리눅스 과제

---

## 전체 시스템 블럭도

```mermaid
graph TB
    subgraph HOST["Windows Host"]
        VMware["VMware Workstation"]
        Browser["사용자 브라우저"]
    end

    subgraph VM["Zorin OS (VMware Guest)"]
        subgraph LAMP["LAMP Stack"]
            A["Apache2\nWeb Server :80"]
            P["PHP 8.3\nDynamic HTML"]
            M["MySQL 8.0\nDB: lamp_monitor"]
        end
        PY["injector.py\n(Python 가상 센서 생성기)"]
    end

    subgraph SENSOR["가상 IoT 센서 (device_01~05)"]
        S1["온도 센서 (°C)"]
        S2["습도 센서 (%)"]
        S3["기압 센서 (hPa)"]
        S4["조도 센서 (lux)"]
    end

    subgraph DB["lamp_monitor Database"]
        T["sensor_data 테이블\n(id, device_id, temp, hum,\npressure, illuminance, is_alert)"]
    end

    subgraph WEB["웹 레이어"]
        W1["monitor.php\n실시간 대시보드"]
        W2["api.php\nJSON API"]
        W3["realtime.js\nAJAX 5초 갱신"]
    end

    VMware --> VM
    SENSOR -->|"랜덤값 생성"| PY
    PY -->|"pymysql\nINSERT INTO sensor_data"| M
    M --- T
    Browser -->|"HTTP GET"| A
    A -->|"실행"| P
    P --> W1
    W1 --> W3
    W3 -->|"fetch('/api.php')"| W2
    W2 -->|"mysqli SELECT"| M
    M -->|"JSON 응답"| W2
    W2 -->|"JSON"| W3
    W3 -->|"DOM 업데이트"| Browser
```

---

## 데이터 흐름 시퀀스

```mermaid
sequenceDiagram
    participant PY  as injector.py (Python)
    participant DB  as MySQL (sensor_data)
    participant PHP as monitor.php / api.php
    participant JS  as realtime.js
    participant BR  as 브라우저

    Note over PY: python3 injector.py --loop 5

    loop 5초마다 (injector)
        PY->>PY: device_01~05 센서값 랜덤 생성
        PY->>PY: 이상값 판별 (is_alert)
        PY->>DB: INSERT INTO sensor_data (5행)
        DB-->>PY: OK
    end

    BR->>PHP: GET /lamp-monitor/monitor.php
    PHP->>DB: SELECT 통계 (초기값)
    DB-->>PHP: 결과
    PHP-->>BR: HTML 렌더링

    loop 5초마다 (AJAX)
        JS->>PHP: GET /api.php?action=devices
        PHP->>DB: SELECT 디바이스별 최신값
        DB-->>PHP: JSON
        PHP-->>JS: JSON 응답
        JS->>BR: 디바이스 카드 DOM 갱신

        JS->>PHP: GET /api.php?action=stats
        PHP->>DB: SELECT 통계
        DB-->>PHP: JSON
        PHP-->>JS: JSON 응답
        JS->>BR: KPI 카드 갱신

        JS->>PHP: GET /api.php?action=latest
        PHP->>DB: SELECT 최근 50건
        DB-->>PHP: JSON
        PHP-->>JS: JSON 응답
        JS->>BR: 테이블 갱신
    end
```

---

## 구축 과정 (Step by Step)

### Step 1 — VMware + Zorin OS 설정
- VMware Workstation → 새 VM 생성 → Zorin OS ISO 설치
- NAT 네트워크 설정, VMware Tools 설치
- Windows에서 VSCode Remote SSH로 연결

### Step 2 — LAMP Stack 설치
```bash
sudo apt update && sudo apt upgrade -y
sudo apt install apache2 mysql-server php php-mysqli libapache2-mod-php -y
sudo systemctl enable --now apache2 mysql
```

### Step 3 — DB 초기화
```bash
sudo mysql < ~/lamp-monitor/config/init.sql
```
- DB `lamp_monitor` 생성
- 사용자 `monitor_user` / `monitor_pass123` 생성
- `sensor_data` 테이블 생성

### Step 4 — 프로젝트 배포
```bash
sudo cp -r ~/lamp-monitor /var/www/html/
sudo chown -R www-data:www-data /var/www/html/lamp-monitor
```

### Step 5 — Python 패키지 설치 및 injector.py 실행
```bash
# Ubuntu 24.04에서는 pymysql 사용 (ssl 호환 문제로 mysql-connector 대체)
pip3 install pymysql --break-system-packages

# 1회 실행
python3 ~/lamp-monitor/injector.py

# 5초 간격 반복 실행 (상세 출력)
python3 ~/lamp-monitor/injector.py --loop 5 --verbose
```

### Step 6 — 실시간 모니터링 확인
```
http://<VM_IP>/lamp-monitor/monitor.php
```
- injector.py 실행 → 5초 내로 페이지에 새 데이터 반영 확인
- 이상값 발생 시 디바이스 카드 빨간색 강조

### Step 7 — GitHub 업로드
```bash
cd ~/lamp-monitor
git init
git add .
git commit -m "feat: IoT 센서 실시간 모니터링 LAMP Stack 프로젝트"
git remote add origin git@github.com:ChoiYunSik02/lamp-monitor.git
git push -u origin main
```
- GitHub Repository: https://github.com/ChoiYunSik02/lamp-monitor

---

## 파일 설명

| 파일 | 역할 |
|---|---|
| `injector.py` | 가상 IoT 센서 데이터 생성 → MySQL INSERT |
| `monitor.php` | 실시간 모니터링 메인 페이지 (PHP 서버사이드 초기 렌더링) |
| `api.php` | JSON API — AJAX 갱신용 데이터 엔드포인트 |
| `assets/js/realtime.js` | 5초마다 api.php 호출 → DOM 자동 갱신 |
| `config/db.php` | MySQL 연결 설정 |
| `config/init.sql` | DB/테이블 초기화 SQL |
| `project.md` | 프로젝트 명세서 (무엇을 왜 만드는가) |
| `process.md` | 구축 과정 + Mermaid 블럭도 (본 파일) |
