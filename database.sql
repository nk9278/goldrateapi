-- GoldRateAPI.in database schema (MySQL 5.7+ / MariaDB 10.3+)
-- Import once in phpMyAdmin or: mysql -u USER -p DBNAME < database.sql

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS plans (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  code          VARCHAR(20)  NOT NULL UNIQUE,
  name          VARCHAR(50)  NOT NULL,
  monthly_hits  INT UNSIGNED NOT NULL,
  per_minute    INT UNSIGNED NOT NULL,
  price_month   INT UNSIGNED NOT NULL DEFAULT 0,   -- in rupees
  price_year    INT UNSIGNED NOT NULL DEFAULT 0,   -- in rupees
  max_keys      TINYINT UNSIGNED NOT NULL DEFAULT 1,
  sort_order    TINYINT UNSIGNED NOT NULL DEFAULT 0,
  is_featured   TINYINT(1) NOT NULL DEFAULT 0,
  is_active     TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO plans (code,name,monthly_hits,per_minute,price_month,price_year,max_keys,sort_order,is_featured) VALUES
('free',     'Free',      1000,    10,     0,     0, 1, 1, 0),
('basic',    'Basic',    10000,    30,   299,  2990, 2, 2, 0),
('pro',      'Pro',      50000,    60,   799,  7990, 3, 3, 1),
('business', 'Business',200000,   120,  1999, 19990, 10, 4, 0);

CREATE TABLE IF NOT EXISTS users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  mobile        VARCHAR(15)  NOT NULL UNIQUE,
  name          VARCHAR(100) NULL,
  email         VARCHAR(150) NULL,
  company       VARCHAR(150) NULL,
  website       VARCHAR(200) NULL,
  plan_code     VARCHAR(20)  NOT NULL DEFAULT 'free',
  plan_expires  DATETIME     NULL,
  status        ENUM('active','blocked') NOT NULL DEFAULT 'active',
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  last_login    DATETIME NULL,
  INDEX (plan_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS api_keys (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id       INT UNSIGNED NOT NULL,
  label         VARCHAR(60)  NOT NULL DEFAULT 'Default',
  api_key       CHAR(40)     NOT NULL UNIQUE,
  allowed_domains VARCHAR(500) NULL,     -- comma list, used for browser (Origin) calls
  allowed_ips VARCHAR(500) NULL,         -- comma list, used for server calls (required)
  status        ENUM('active','revoked') NOT NULL DEFAULT 'active',
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  last_used     DATETIME NULL,
  INDEX (user_id),
  CONSTRAINT fk_keys_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Hits per user per day (monthly total = SUM over the month)
CREATE TABLE IF NOT EXISTS usage_daily (
  user_id   INT UNSIGNED NOT NULL,
  day       DATE NOT NULL,
  hits      INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (user_id, day)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Hits per user per month (fast limit check)
CREATE TABLE IF NOT EXISTS usage_monthly (
  user_id   INT UNSIGNED NOT NULL,
  ym        CHAR(7) NOT NULL,          -- 2026-12
  hits      INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (user_id, ym)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Per-minute burst limit
CREATE TABLE IF NOT EXISTS rate_minute (
  user_id   INT UNSIGNED NOT NULL,
  bucket    INT UNSIGNED NOT NULL,     -- unix time / 60
  hits      INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (user_id, bucket)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS otp_codes (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  mobile      VARCHAR(15) NOT NULL,
  code_hash   VARCHAR(255) NOT NULL,
  attempts    TINYINT UNSIGNED NOT NULL DEFAULT 0,
  ip          VARCHAR(45) NOT NULL,
  expires_at  DATETIME NOT NULL,
  used        TINYINT(1) NOT NULL DEFAULT 0,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX (mobile), INDEX (ip, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS payments (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id       INT UNSIGNED NOT NULL,
  plan_code     VARCHAR(20) NOT NULL,
  cycle         ENUM('month','year') NOT NULL DEFAULT 'month',
  amount        INT UNSIGNED NOT NULL,           -- in paise
  rzp_order_id  VARCHAR(60) NULL UNIQUE,
  rzp_payment_id VARCHAR(60) NULL,
  status        ENUM('created','paid','failed') NOT NULL DEFAULT 'created',
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  paid_at       DATETIME NULL,
  INDEX (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS contact_messages (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL,
  email       VARCHAR(150) NOT NULL,
  mobile      VARCHAR(20)  NULL,
  message     TEXT NOT NULL,
  ip          VARCHAR(45) NOT NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Anti-scraping monitor (also created automatically by the app)
CREATE TABLE IF NOT EXISTS ip_watch (
  ip VARCHAR(45) NOT NULL PRIMARY KEY,
  streak_start INT UNSIGNED NOT NULL, last_seen INT UNSIGNED NOT NULL,
  active_minutes INT UNSIGNED NOT NULL DEFAULT 1, last_minute INT UNSIGNED NOT NULL,
  events INT UNSIGNED NOT NULL DEFAULT 1, copies INT UNSIGNED NOT NULL DEFAULT 0,
  prints INT UNSIGNED NOT NULL DEFAULT 0, bot TINYINT(1) NOT NULL DEFAULT 0,
  ua VARCHAR(255) NULL, last_path VARCHAR(200) NULL,
  INDEX (last_seen)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS ip_blocks (
  ip VARCHAR(45) NOT NULL PRIMARY KEY,
  reason VARCHAR(255) NOT NULL, ua VARCHAR(255) NULL,
  auto TINYINT(1) NOT NULL DEFAULT 1, created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
