-- =====================================================================
-- Atefeh Autism Center — MySQL / MariaDB schema (production)
-- مرکز آموزشی توانبخشی اتیسم عاطفه رفسنجان
-- Version: 1
-- =====================================================================
-- Requires: MySQL 5.7+ / MariaDB 10.1+, InnoDB, utf8mb4
-- =====================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- -------------------------------------------------- users (admin accounts)
CREATE TABLE IF NOT EXISTS users (
  id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name          VARCHAR(120)    NOT NULL,
  username      VARCHAR(60)     NOT NULL,
  email         VARCHAR(190)    NULL,
  password_hash VARCHAR(255)    NOT NULL,
  role          ENUM('admin','editor') NOT NULL DEFAULT 'editor',
  active        TINYINT(1)      NOT NULL DEFAULT 1,
  last_login    DATETIME        NULL,
  created_at    DATETIME        NOT NULL,
  updated_at    DATETIME        NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_users_username (username),
  KEY idx_users_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------- settings (key/value)
CREATE TABLE IF NOT EXISTS settings (
  skey       VARCHAR(120) NOT NULL,
  svalue     MEDIUMTEXT   NULL,
  updated_at DATETIME     NOT NULL,
  PRIMARY KEY (skey)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------- custom pages
CREATE TABLE IF NOT EXISTS pages (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title       VARCHAR(255)    NOT NULL,
  slug        VARCHAR(190)    NOT NULL,
  excerpt     VARCHAR(500)    NULL,
  body        MEDIUMTEXT      NULL,
  status      ENUM('published','draft') NOT NULL DEFAULT 'draft',
  seo_title   VARCHAR(255)    NULL,
  seo_desc    VARCHAR(320)    NULL,
  created_at  DATETIME        NOT NULL,
  updated_at  DATETIME        NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_pages_slug (slug),
  KEY idx_pages_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------- rehabilitation services
CREATE TABLE IF NOT EXISTS services (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title       VARCHAR(190)    NOT NULL,
  slug        VARCHAR(190)    NOT NULL,
  summary     VARCHAR(500)    NULL,
  body        MEDIUMTEXT      NULL,
  methods     VARCHAR(500)    NULL,
  image       VARCHAR(255)    NULL,
  icon        VARCHAR(60)     NULL,
  sort_order  INT             NOT NULL DEFAULT 0,
  status      ENUM('published','draft') NOT NULL DEFAULT 'published',
  seo_title   VARCHAR(255)    NULL,
  seo_desc    VARCHAR(320)    NULL,
  created_at  DATETIME        NOT NULL,
  updated_at  DATETIME        NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_services_slug (slug),
  KEY idx_services_status (status, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------- product categories
CREATE TABLE IF NOT EXISTS categories (
  id          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title       VARCHAR(120)    NOT NULL,
  slug        VARCHAR(190)    NOT NULL,
  description VARCHAR(500)    NULL,
  sort_order  INT             NOT NULL DEFAULT 0,
  status      ENUM('published','draft') NOT NULL DEFAULT 'published',
  created_at  DATETIME        NOT NULL,
  updated_at  DATETIME        NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_categories_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------- businesses (profiles)
CREATE TABLE IF NOT EXISTS businesses (
  id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title        VARCHAR(190)    NOT NULL,
  slug         VARCHAR(190)    NOT NULL,
  summary      VARCHAR(500)    NULL,
  body         MEDIUMTEXT      NULL,
  image        VARCHAR(255)    NULL,
  logo         VARCHAR(255)    NULL,
  contact_name VARCHAR(120)    NULL,
  contact_phone VARCHAR(40)    NULL,
  contact_info VARCHAR(500)    NULL,
  instagram    VARCHAR(120)    NULL,
  featured     TINYINT(1)      NOT NULL DEFAULT 0,
  status       ENUM('published','draft') NOT NULL DEFAULT 'draft',
  seo_title    VARCHAR(255)    NULL,
  seo_desc     VARCHAR(320)    NULL,
  created_at   DATETIME        NOT NULL,
  updated_at   DATETIME        NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_businesses_slug (slug),
  KEY idx_businesses_status (status, featured)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------- products (showcase)
CREATE TABLE IF NOT EXISTS products (
  id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title        VARCHAR(190)    NOT NULL,
  slug         VARCHAR(190)    NOT NULL,
  category_id  BIGINT UNSIGNED NULL,
  business_id  BIGINT UNSIGNED NULL,
  price        VARCHAR(40)     NULL,       -- display string e.g. "۳٬۵۰۰٬۰۰۰" or "توافقی"
  price_value  DECIMAL(15,0)   NULL,       -- numeric value for sorting/filtering (optional)
  currency     VARCHAR(20)     NOT NULL DEFAULT 'IRR',
  summary      VARCHAR(500)    NULL,
  body         MEDIUMTEXT      NULL,
  images       TEXT            NULL,       -- JSON array of image paths
  main_image   VARCHAR(255)    NULL,
  availability ENUM('available','sold_out','preorder','unavailable') NOT NULL DEFAULT 'available',
  order_instructions VARCHAR(1000) NULL,
  contact_method VARCHAR(300)  NULL,
  featured     TINYINT(1)      NOT NULL DEFAULT 0,
  views        INT             NOT NULL DEFAULT 0,
  status       ENUM('published','draft') NOT NULL DEFAULT 'draft',
  seo_title    VARCHAR(255)    NULL,
  seo_desc     VARCHAR(320)    NULL,
  created_at   DATETIME        NOT NULL,
  updated_at   DATETIME        NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_products_slug (slug),
  KEY idx_products_status (status, featured),
  KEY idx_products_category (category_id),
  KEY idx_products_business (business_id),
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE SET NULL,
  CONSTRAINT fk_products_business FOREIGN KEY (business_id) REFERENCES businesses (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------- news categories
CREATE TABLE IF NOT EXISTS news_categories (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title      VARCHAR(120)    NOT NULL,
  slug       VARCHAR(190)    NOT NULL,
  sort_order INT             NOT NULL DEFAULT 0,
  status     ENUM('published','draft') NOT NULL DEFAULT 'published',
  created_at DATETIME        NOT NULL,
  updated_at DATETIME        NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_news_categories_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------- news
CREATE TABLE IF NOT EXISTS news (
  id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title        VARCHAR(255)    NOT NULL,
  slug         VARCHAR(190)    NOT NULL,
  excerpt      VARCHAR(600)    NULL,
  body         MEDIUMTEXT      NULL,
  image        VARCHAR(255)    NULL,
  category_id  BIGINT UNSIGNED NULL,
  published_at DATETIME        NULL,
  featured     TINYINT(1)      NOT NULL DEFAULT 0,
  status       ENUM('published','draft') NOT NULL DEFAULT 'draft',
  seo_title    VARCHAR(255)    NULL,
  seo_desc     VARCHAR(320)    NULL,
  created_at   DATETIME        NOT NULL,
  updated_at   DATETIME        NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_news_slug (slug),
  KEY idx_news_status (status, published_at),
  KEY idx_news_category (category_id),
  CONSTRAINT fk_news_category FOREIGN KEY (category_id) REFERENCES news_categories (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------- events
CREATE TABLE IF NOT EXISTS events (
  id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title        VARCHAR(255)    NOT NULL,
  slug         VARCHAR(190)    NOT NULL,
  excerpt      VARCHAR(600)    NULL,
  body         MEDIUMTEXT      NULL,
  image        VARCHAR(255)    NULL,
  event_date   DATE            NULL,
  event_time   VARCHAR(40)     NULL,
  location     VARCHAR(255)    NULL,
  published_at DATETIME        NULL,
  featured     TINYINT(1)      NOT NULL DEFAULT 0,
  status       ENUM('published','draft') NOT NULL DEFAULT 'draft',
  seo_title    VARCHAR(255)    NULL,
  seo_desc     VARCHAR(320)    NULL,
  created_at   DATETIME        NOT NULL,
  updated_at   DATETIME        NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_events_slug (slug),
  KEY idx_events_status (status, published_at),
  KEY idx_events_date (event_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------- educational articles
CREATE TABLE IF NOT EXISTS articles (
  id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  title        VARCHAR(255)    NOT NULL,
  slug         VARCHAR(190)    NOT NULL,
  excerpt      VARCHAR(600)    NULL,
  body         MEDIUMTEXT      NULL,
  image        VARCHAR(255)    NULL,
  author       VARCHAR(120)    NULL,
  sources      TEXT            NULL,       -- JSON array of {title,url}
  published_at DATETIME        NULL,
  status       ENUM('published','draft') NOT NULL DEFAULT 'draft',
  seo_title    VARCHAR(255)    NULL,
  seo_desc     VARCHAR(320)    NULL,
  created_at   DATETIME        NOT NULL,
  updated_at   DATETIME        NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_articles_slug (slug),
  KEY idx_articles_status (status, published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------- gallery (photos/videos)
CREATE TABLE IF NOT EXISTS gallery_items (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  type       ENUM('image','video') NOT NULL DEFAULT 'image',
  title      VARCHAR(190)    NOT NULL,
  caption    VARCHAR(500)    NULL,
  media_url  VARCHAR(500)    NULL,      -- uploaded file path OR external/video URL
  thumb_url  VARCHAR(500)    NULL,
  category   VARCHAR(60)     NOT NULL DEFAULT 'center', -- center|activities|sessions|workshops|events|video
  sort_order INT             NOT NULL DEFAULT 0,
  status     ENUM('published','draft') NOT NULL DEFAULT 'draft',
  created_at DATETIME        NOT NULL,
  updated_at DATETIME        NOT NULL,
  PRIMARY KEY (id),
  KEY idx_gallery_status (status, category, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------- membership applications
CREATE TABLE IF NOT EXISTS membership_applications (
  id           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  full_name    VARCHAR(120)    NOT NULL,
  phone        VARCHAR(30)     NOT NULL,
  email        VARCHAR(190)    NULL,
  city         VARCHAR(80)     NULL,
  member_type  VARCHAR(60)     NOT NULL,
  interests    VARCHAR(500)    NULL,
  skills       VARCHAR(500)    NULL,
  notes        TEXT            NULL,
  consent      TINYINT(1)      NOT NULL DEFAULT 0,
  status       ENUM('new','reviewing','approved','rejected') NOT NULL DEFAULT 'new',
  admin_note   TEXT            NULL,
  ip           VARCHAR(45)     NULL,
  created_at   DATETIME        NOT NULL,
  updated_at   DATETIME        NOT NULL,
  PRIMARY KEY (id),
  KEY idx_membership_status (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------- contact messages
CREATE TABLE IF NOT EXISTS contact_messages (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name       VARCHAR(120)    NOT NULL,
  phone      VARCHAR(30)     NULL,
  email      VARCHAR(190)    NULL,
  subject    VARCHAR(255)    NULL,
  body       TEXT            NOT NULL,
  status     ENUM('new','read','archived') NOT NULL DEFAULT 'new',
  ip         VARCHAR(45)     NULL,
  created_at DATETIME        NOT NULL,
  updated_at DATETIME        NOT NULL,
  PRIMARY KEY (id),
  KEY idx_messages_status (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------- media library
CREATE TABLE IF NOT EXISTS media (
  id         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  file_path  VARCHAR(500)    NOT NULL,
  file_name  VARCHAR(255)    NOT NULL,
  mime       VARCHAR(100)    NULL,
  size_bytes INT             NULL,
  alt_text   VARCHAR(255)    NULL,
  created_at DATETIME        NOT NULL,
  PRIMARY KEY (id),
  KEY idx_media_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------- migrations (versioning)
CREATE TABLE IF NOT EXISTS migrations (
  version    VARCHAR(64)     NOT NULL,
  applied_at DATETIME        NOT NULL,
  PRIMARY KEY (version)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
