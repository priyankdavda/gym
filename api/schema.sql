-- Gym Plan: MySQL schema (MySQL 5.7+ / MariaDB 10.3+, InnoDB, utf8mb4)
-- phpMyAdmin mein apna database chunein, "Import" par jaakar ye file upload karein.
-- (Agar tables pehle ban chuki hain, to is file ki jagah migrate_pin.sql chalayein.)

CREATE TABLE IF NOT EXISTS users (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  email       VARCHAR(190) NOT NULL,
  pass_hash   VARCHAR(255) NOT NULL,
  pin_hash    VARCHAR(255) NULL,
  pin_fails   SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  created_at  INT UNSIGNED NOT NULL,
  last_login  INT UNSIGNED NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS sessions (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id     INT UNSIGNED NOT NULL,
  token_hash  CHAR(64) NOT NULL,
  created_at  INT UNSIGNED NOT NULL,
  expires_at  INT UNSIGNED NOT NULL,
  ua          VARCHAR(255) NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_sessions_token (token_hash),
  KEY ix_sessions_user (user_id),
  KEY ix_sessions_exp (expires_at),
  CONSTRAINT fk_sessions_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Har user ka app data: key -> value (browser ke "gp-..." keys).
--   ts  = jab client ne badla (ms)   srv = jab server ne likha (ms, hamesha badhta hai, sync cursor)
CREATE TABLE IF NOT EXISTS user_kv (
  user_id  INT UNSIGNED NOT NULL,
  k        VARCHAR(120) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  v        MEDIUMTEXT NULL,
  ts       BIGINT UNSIGNED NOT NULL,
  srv      BIGINT UNSIGNED NOT NULL,
  deleted  TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (user_id, k),
  KEY ix_kv_user_srv (user_id, srv),
  CONSTRAINT fk_kv_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Login/register ki koshishon ka hisaab (brute-force rokne ke liye)
CREATE TABLE IF NOT EXISTS login_attempts (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  ip          VARCHAR(45) NOT NULL,
  email_hash  CHAR(64) NOT NULL,
  ts          INT UNSIGNED NOT NULL,
  PRIMARY KEY (id),
  KEY ix_attempts_ip (ip, ts),
  KEY ix_attempts_email (email_hash, ts)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
