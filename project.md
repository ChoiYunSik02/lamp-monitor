# project.md
# 프로젝트명: IoT 센서 실시간 모니터링 시스템
# IoT Sensor Real-time Monitoring System

## 무엇을 하려고 하는가

VMware에 설치된 Zorin OS(Ubuntu 24.04 기반) 위에 LAMP Stack을 구성하고,
Python으로 가상 IoT 센서 데이터(온도·습도·압력·조도)를 생성하여 MySQL에 저장한 뒤,
PHP 동적 페이지(monitor.php)에서 실시간으로 시각화하는 웹 모니터링 시스템을 구현한다.

---

## 기술 스택

| 구성요소 | 기술 | 역할 |
|---|---|---|
| OS | Zorin OS (VMware) | 서버 운영체제 |
| Web Server | Apache2 | HTTP 요청 처리 / PHP 실행 |
| Database | MySQL 8.0 | 센서 데이터 저장 |
| Backend | PHP 8.3 | 동적 HTML 생성 |
| Data Injector | Python 3 | 가상 센서 데이터 생성 및 DB 주입 |
| Frontend | HTML / CSS / JS | 실시간 UI |

---

## 개발 환경

- **OS**: Zorin OS (VMware Workstation)
- **IDE**: VSCode (Windows) + Remote SSH
- **Web Root**: `/var/www/html/lamp-monitor/`
- **DB**: `lamp_monitor` (MySQL)
- **접속 URL**: `http://<VM_IP>/lamp-monitor/`

---

## 주요 기능

### 가상 센서 데이터 생성 (injector.py)
- 디바이스 5대 (device_01 ~ device_05) 의 센서값 랜덤 생성
- 항목: 온도(°C), 습도(%), 기압(hPa), 조도(lux)
- 이상값(알림) 자동 판별 및 DB 저장
- `--loop N` 옵션으로 N초 간격 반복 주입 지원

### 실시간 모니터링 대시보드 (monitor.php)
- 5초마다 자동 새로고침
- 디바이스별 최신 센서값 카드 표시
- 최근 50건 데이터 테이블
- 이상값 강조 표시 (온도 > 35°C, 습도 > 80%)
- 항목별 평균·최고·최저 통계

---

## 데이터베이스 설계

### sensor_data 테이블
```sql
CREATE TABLE sensor_data (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    device_id   VARCHAR(20) NOT NULL,
    temperature FLOAT,           -- 온도 (°C)
    humidity    FLOAT,           -- 습도 (%)
    pressure    FLOAT,           -- 기압 (hPa)
    illuminance FLOAT,           -- 조도 (lux)
    is_alert    TINYINT DEFAULT 0, -- 이상값 여부
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

## 프로젝트 디렉토리 구조
```
lamp-monitor/
├── project.md          # 프로젝트 명세서 (본 파일)
├── process.md          # 구축 과정 + Mermaid 시스템 블럭도
├── injector.py         # Python 가상 센서 데이터 생성기
├── monitor.php         # 실시간 모니터링 메인 페이지
├── api.php             # JSON API (최신 데이터 반환)
├── config/
│   ├── db.php          # DB 연결 설정
│   └── init.sql        # DB / 테이블 초기화 SQL
├── includes/
│   ├── header.php      # 공통 헤더
│   └── footer.php      # 공통 푸터
├── assets/
│   ├── css/style.css   # 다크 테마 스타일
│   └── js/realtime.js  # AJAX 자동 갱신
└── README.md           # 설치 및 실행 가이드
```

---

## 개발 계획

| 단계 | 내용 | 상태 |
|---|---|---|
| 1 | 폴더 구조 및 DB 설계 | 완료 |
| 2 | config/init.sql, db.php | 완료 |
| 3 | injector.py 가상 데이터 생성기 | 완료 |
| 4 | monitor.php 실시간 대시보드 | 완료 |
| 5 | api.php JSON 엔드포인트 | 완료 |
| 6 | 스타일 / JS | 완료 |
| 7 | process.md (Mermaid 블럭도) | 완료 |
| 8 | GitHub push | 진행 예정 |
