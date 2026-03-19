#!/usr/bin/env python3
"""
injector.py — 가상 IoT 센서 데이터 생성 및 MySQL 주입 프로그램
3주차 캡스톤 디자인 & 임베디드 리눅스 과제

시뮬레이션 디바이스:
    device_01 ~ device_05  (온도·습도·기압·조도 센서)

Usage:
    python3 injector.py                  # 1회 실행 (5개 디바이스)
    python3 injector.py --loop 5         # 5초 간격 반복
    python3 injector.py --loop 3 --verbose
"""

import pymysql as mysql_connector
import pymysql.cursors
import random
import time
import argparse
from datetime import datetime

# ── DB 설정 ──────────────────────────────────────────────────────
DB_CONFIG = {
    'host':     'localhost',
    'user':     'monitor_user',
    'password': 'monitor_pass123',
    'database': 'lamp_monitor',
    'charset':  'utf8mb4',
}

# ── 디바이스 목록 ─────────────────────────────────────────────────
DEVICES = ['device_01', 'device_02', 'device_03', 'device_04', 'device_05']

# ── 센서 정상 범위 ────────────────────────────────────────────────
NORMAL = {
    'temperature': (18.0, 30.0),   # °C
    'humidity':    (30.0, 70.0),   # %
    'pressure':    (990.0, 1020.0),# hPa
    'illuminance': (100.0, 2000.0),# lux
}

# 이상값 범위 (10% 확률로 발생)
ALERT = {
    'temperature': (35.0, 45.0),
    'humidity':    (82.0, 95.0),
    'pressure':    (960.0, 985.0),
    'illuminance': (2500.0, 5000.0),
}


def gen_value(key: str, is_alert: bool) -> float:
    lo, hi = ALERT[key] if is_alert else NORMAL[key]
    return round(random.uniform(lo, hi), 2)


def inject_once(cursor, verbose: bool) -> int:
    rows = []
    for dev in DEVICES:
        alert = random.random() < 0.1   # 10% 확률 이상값
        temp  = gen_value('temperature', alert)
        hum   = gen_value('humidity',    alert)
        pres  = gen_value('pressure',    False)   # 기압은 항상 정상
        illum = gen_value('illuminance', alert)
        rows.append((dev, temp, hum, pres, illum, int(alert)))

        if verbose:
            flag = ' ⚠️  ALERT' if alert else ''
            print(f"  {dev}: 온도={temp:5.1f}°C  습도={hum:4.1f}%  "
                  f"기압={pres:.1f}hPa  조도={illum:6.1f}lux{flag}")

    cursor.executemany("""
        INSERT INTO sensor_data
            (device_id, temperature, humidity, pressure, illuminance, is_alert)
        VALUES (%s, %s, %s, %s, %s, %s)
    """, rows)

    alerts = sum(r[5] for r in rows)
    return alerts


def run_once(verbose: bool):
    conn   = mysql_connector.connect(**DB_CONFIG)
    cursor = conn.cursor()
    try:
        ts     = datetime.now().strftime('%Y-%m-%d %H:%M:%S')
        alerts = inject_once(cursor, verbose)
        conn.commit()
        alert_str = f'  ⚠️  이상값 {alerts}건' if alerts else ''
        print(f"  [{ts}] {len(DEVICES)}개 디바이스 데이터 주입 완료{alert_str}")
    finally:
        cursor.close()
        conn.close()


def main():
    parser = argparse.ArgumentParser(description='IoT 가상 센서 데이터 주입기')
    parser.add_argument('--loop',    type=int, default=0,
                        help='반복 간격(초), 0=1회 실행')
    parser.add_argument('--verbose', action='store_true',
                        help='각 디바이스 상세 출력')
    args = parser.parse_args()

    print('=' * 58)
    print('  IoT 가상 센서 데이터 주입기  (injector.py)')
    print('  DB: lamp_monitor  |  table: sensor_data')
    print('  디바이스:', ', '.join(DEVICES))
    print('=' * 58)

    if args.loop > 0:
        print(f'  반복 모드: {args.loop}초 간격 (Ctrl+C 로 중지)\n')
        try:
            while True:
                run_once(args.verbose)
                time.sleep(args.loop)
        except KeyboardInterrupt:
            print('\n  [종료]')
    else:
        run_once(args.verbose)


if __name__ == '__main__':
    main()
