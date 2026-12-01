-- Northnet website schema (MySQL 8 / MariaDB 10.6+)
-- Safe to re-run: every statement uses IF NOT EXISTS.

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS admin_users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(120) NOT NULL,
  email         VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  last_login_at DATETIME NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Every form entry (contact / modernization conversation requests, etc.)
CREATE TABLE IF NOT EXISTS submissions (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  form            VARCHAR(40)  NOT NULL DEFAULT 'contact',
  name            VARCHAR(150) NOT NULL,
  email           VARCHAR(190) NOT NULL,
  phone           VARCHAR(60)  NULL,
  organization    VARCHAR(190) NULL,
  role_title      VARCHAR(150) NULL,
  website         VARCHAR(255) NULL,
  org_size        VARCHAR(40)  NULL,
  interests       VARCHAR(500) NULL,
  timeline        VARCHAR(60)  NULL,
  investment      VARCHAR(60)  NULL,
  message         TEXT         NULL,
  marketing_consent TINYINT(1) NOT NULL DEFAULT 0,
  source_page     VARCHAR(255) NULL,
  referrer        VARCHAR(500) NULL,
  utm             VARCHAR(500) NULL,
  ip_address      VARCHAR(45)  NULL,
  user_agent      VARCHAR(255) NULL,
  status          ENUM('new','contacted','qualified','not_a_fit','closed','spam') NOT NULL DEFAULT 'new',
  notes           TEXT NULL,
  email_sent      TINYINT(1) NOT NULL DEFAULT 0,
  created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_status (status),
  INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Newsletter / Insights subscribers (CASL: record consent wording, source and time)
CREATE TABLE IF NOT EXISTS subscribers (
  id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email            VARCHAR(190) NOT NULL UNIQUE,
  name             VARCHAR(150) NULL,
  consent_text     VARCHAR(500) NOT NULL,
  source_page      VARCHAR(255) NULL,
  ip_address       VARCHAR(45)  NULL,
  unsubscribe_token CHAR(32) NOT NULL,
  unsubscribed_at  DATETIME NULL,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insights (blog) articles
CREATE TABLE IF NOT EXISTS posts (
  id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug             VARCHAR(190) NOT NULL UNIQUE,
  title            VARCHAR(255) NOT NULL,
  excerpt          TEXT NULL,
  body             LONGTEXT NULL,
  topic            VARCHAR(60) NOT NULL DEFAULT 'modernization',
  author           VARCHAR(120) NULL,
  featured_image   VARCHAR(500) NULL,
  image_alt        VARCHAR(255) NULL,
  meta_title       VARCHAR(255) NULL,
  meta_description VARCHAR(320) NULL,
  status           ENUM('draft','published') NOT NULL DEFAULT 'draft',
  published_at     DATETIME NULL,
  wp_id            INT UNSIGNED NULL UNIQUE,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME NULL ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_pub (status, published_at),
  INDEX idx_topic (topic)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Work / case studies (structure follows the Website Design Brief, section 19)
CREATE TABLE IF NOT EXISTS case_studies (
  id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug             VARCHAR(190) NOT NULL UNIQUE,
  client_name      VARCHAR(190) NOT NULL,
  title            VARCHAR(255) NOT NULL,
  sector           VARCHAR(120) NULL,
  summary          TEXT NULL,
  context          TEXT NULL,
  challenge        TEXT NULL,
  approach         TEXT NULL,
  solutions        TEXT NULL,
  results          TEXT NULL,
  relationship     TEXT NULL,
  services         VARCHAR(500) NULL,
  quote            TEXT NULL,
  quote_author     VARCHAR(190) NULL,
  featured_image   VARCHAR(500) NULL,
  website_url      VARCHAR(255) NULL,
  meta_description VARCHAR(320) NULL,
  status           ENUM('draft','published') NOT NULL DEFAULT 'draft',
  sort_order       INT NOT NULL DEFAULT 0,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS testimonials (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  headline     VARCHAR(190) NULL,
  quote        TEXT NOT NULL,
  author       VARCHAR(150) NULL,
  organization VARCHAR(190) NULL,
  sector       VARCHAR(120) NULL,
  featured     TINYINT(1) NOT NULL DEFAULT 0,
  status       ENUM('draft','published') NOT NULL DEFAULT 'published',
  sort_order   INT NOT NULL DEFAULT 0,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 301 redirects (legacy WordPress URLs -> new structure)
CREATE TABLE IF NOT EXISTS redirects (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  source_path VARCHAR(255) NOT NULL UNIQUE,
  target      VARCHAR(500) NOT NULL,
  status_code SMALLINT NOT NULL DEFAULT 301,
  hits        INT UNSIGNED NOT NULL DEFAULT 0,
  last_hit_at DATETIME NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Simple sliding-window rate limiting (forms + admin login)
CREATE TABLE IF NOT EXISTS rate_limits (
  id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  bucket     VARCHAR(120) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_bucket (bucket, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
