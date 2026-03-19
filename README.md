# lamp-monitor

IoT 센서 실시간 모니터링 시스템 — LAMP Stack (3주차 캡스톤 과제)

## 빠른 시작

```bash
# 1. LAMP 설치 (이미 설치된 경우 생략)
sudo apt install apache2 mysql-server php php-mysqli libapache2-mod-php -y

# 2. DB 초기화
sudo mysql < config/init.sql

# 3. 웹 배포
sudo cp -r ~/lamp-monitor /var/www/html/
sudo chown -R www-data:www-data /var/www/html/lamp-monitor

# 4. Python 패키지
pip3 install mysql-connector-python

# 5. 데이터 주입 (5초 간격)
python3 injector.py --loop 5 --verbose
```

브라우저: `http://<VM_IP>/lamp-monitor/monitor.php`

## 구조
- `injector.py` — 가상 센서 데이터 생성기
- `monitor.php` — 실시간 모니터링 대시보드
- `api.php` — JSON API
- `process.md` — 시스템 구조 (Mermaid 블럭도 포함)
