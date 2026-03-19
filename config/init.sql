-- init.sql : lamp_monitor DB 초기화
-- 실행: sudo mysql < config/init.sql

CREATE DATABASE IF NOT EXISTS lamp_monitor
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;

CREATE USER IF NOT EXISTS 'monitor_user'@'localhost' IDENTIFIED BY 'monitor_pass123';
GRANT ALL PRIVILEGES ON lamp_monitor.* TO 'monitor_user'@'localhost';
FLUSH PRIVILEGES;

USE lamp_monitor;

DROP TABLE IF EXISTS sensor_data;

CREATE TABLE sensor_data (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    device_id   VARCHAR(20)  NOT NULL,
    temperature FLOAT        COMMENT '온도 (°C)',
    humidity    FLOAT        COMMENT '습도 (%)',
    pressure    FLOAT        COMMENT '기압 (hPa)',
    illuminance FLOAT        COMMENT '조도 (lux)',
    is_alert    TINYINT(1)   NOT NULL DEFAULT 0 COMMENT '이상값 여부',
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_device   (device_id),
    INDEX idx_created  (created_at),
    INDEX idx_alert    (is_alert)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
