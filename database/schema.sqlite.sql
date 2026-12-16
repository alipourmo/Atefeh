-- =====================================================================
-- Atefeh Autism Center — SQLite schema (development / zero-config hosting)
-- Version: 1
-- =====================================================================

PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS users (
  id            INTEGER PRIMARY KEY AUTOINCREMENT,
  name          TEXT NOT NULL,
  username      TEXT NOT NULL UNIQUE,
  email         TEXT NULL,
  password_hash TEXT NOT NULL,
  role          TEXT NOT NULL DEFAULT 'editor' CHECK (role IN ('admin','editor')),
  active        INTEGER NOT NULL DEFAULT 1,
  last_login    TEXT NULL,
  created_at    TEXT NOT NULL,
  updated_at    TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS settings (
  skey       TEXT PRIMARY KEY,
  svalue     TEXT NULL,
  updated_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS pages (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  title      TEXT NOT NULL,
  slug       TEXT NOT NULL UNIQUE,
  excerpt    TEXT NULL,
  body       TEXT NULL,
  status     TEXT NOT NULL DEFAULT 'draft' CHECK (status IN ('published','draft')),
  seo_title  TEXT NULL,
  seo_desc   TEXT NULL,
  created_at TEXT NOT NULL,
  updated_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS services (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  title      TEXT NOT NULL,
  slug       TEXT NOT NULL UNIQUE,
  summary    TEXT NULL,
  body       TEXT NULL,
  methods    TEXT NULL,
  image      TEXT NULL,
  icon       TEXT NULL,
  sort_order INTEGER NOT NULL DEFAULT 0,
  status     TEXT NOT NULL DEFAULT 'published' CHECK (status IN ('published','draft')),
  seo_title  TEXT NULL,
  seo_desc   TEXT NULL,
  created_at TEXT NOT NULL,
  updated_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS categories (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  title       TEXT NOT NULL,
  slug        TEXT NOT NULL UNIQUE,
  description TEXT NULL,
  sort_order  INTEGER NOT NULL DEFAULT 0,
  status      TEXT NOT NULL DEFAULT 'published' CHECK (status IN ('published','draft')),
  created_at  TEXT NOT NULL,
  updated_at  TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS businesses (
  id            INTEGER PRIMARY KEY AUTOINCREMENT,
  title         TEXT NOT NULL,
  slug          TEXT NOT NULL UNIQUE,
  summary       TEXT NULL,
  body          TEXT NULL,
  image         TEXT NULL,
  logo          TEXT NULL,
  contact_name  TEXT NULL,
  contact_phone TEXT NULL,
  contact_info  TEXT NULL,
  instagram     TEXT NULL,
  featured      INTEGER NOT NULL DEFAULT 0,
  status        TEXT NOT NULL DEFAULT 'draft' CHECK (status IN ('published','draft')),
  seo_title     TEXT NULL,
  seo_desc      TEXT NULL,
  created_at    TEXT NOT NULL,
  updated_at    TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS products (
  id                 INTEGER PRIMARY KEY AUTOINCREMENT,
  title              TEXT NOT NULL,
  slug               TEXT NOT NULL UNIQUE,
  category_id        INTEGER NULL REFERENCES categories (id) ON DELETE SET NULL,
  business_id        INTEGER NULL REFERENCES businesses (id) ON DELETE SET NULL,
  price              TEXT NULL,
  price_value        REAL NULL,
  currency           TEXT NOT NULL DEFAULT 'IRR',
  summary            TEXT NULL,
  body               TEXT NULL,
  images             TEXT NULL,
  main_image         TEXT NULL,
  availability       TEXT NOT NULL DEFAULT 'available' CHECK (availability IN ('available','sold_out','preorder','unavailable')),
  order_instructions TEXT NULL,
  contact_method     TEXT NULL,
  featured           INTEGER NOT NULL DEFAULT 0,
  views              INTEGER NOT NULL DEFAULT 0,
  status             TEXT NOT NULL DEFAULT 'draft' CHECK (status IN ('published','draft')),
  seo_title          TEXT NULL,
  seo_desc           TEXT NULL,
  created_at         TEXT NOT NULL,
  updated_at         TEXT NOT NULL
);
CREATE INDEX IF NOT EXISTS idx_products_status ON products (status, featured);
CREATE INDEX IF NOT EXISTS idx_products_category ON products (category_id);
CREATE INDEX IF NOT EXISTS idx_products_business ON products (business_id);

CREATE TABLE IF NOT EXISTS news_categories (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  title      TEXT NOT NULL,
  slug       TEXT NOT NULL UNIQUE,
  sort_order INTEGER NOT NULL DEFAULT 0,
  status     TEXT NOT NULL DEFAULT 'published' CHECK (status IN ('published','draft')),
  created_at TEXT NOT NULL,
  updated_at TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS news (
  id           INTEGER PRIMARY KEY AUTOINCREMENT,
  title        TEXT NOT NULL,
  slug         TEXT NOT NULL UNIQUE,
  excerpt      TEXT NULL,
  body         TEXT NULL,
  image        TEXT NULL,
  category_id  INTEGER NULL REFERENCES news_categories (id) ON DELETE SET NULL,
  published_at TEXT NULL,
  featured     INTEGER NOT NULL DEFAULT 0,
  status       TEXT NOT NULL DEFAULT 'draft' CHECK (status IN ('published','draft')),
  seo_title    TEXT NULL,
  seo_desc     TEXT NULL,
  created_at   TEXT NOT NULL,
  updated_at   TEXT NOT NULL
);
CREATE INDEX IF NOT EXISTS idx_news_status ON news (status, published_at);

CREATE TABLE IF NOT EXISTS events (
  id           INTEGER PRIMARY KEY AUTOINCREMENT,
  title        TEXT NOT NULL,
  slug         TEXT NOT NULL UNIQUE,
  excerpt      TEXT NULL,
  body         TEXT NULL,
  image        TEXT NULL,
  event_date   TEXT NULL,
  event_time   TEXT NULL,
  location     TEXT NULL,
  published_at TEXT NULL,
  featured     INTEGER NOT NULL DEFAULT 0,
  status       TEXT NOT NULL DEFAULT 'draft' CHECK (status IN ('published','draft')),
  seo_title    TEXT NULL,
  seo_desc     TEXT NULL,
  created_at   TEXT NOT NULL,
  updated_at   TEXT NOT NULL
);
CREATE INDEX IF NOT EXISTS idx_events_status ON events (status, published_at);

CREATE TABLE IF NOT EXISTS articles (
  id           INTEGER PRIMARY KEY AUTOINCREMENT,
  title        TEXT NOT NULL,
  slug         TEXT NOT NULL UNIQUE,
  excerpt      TEXT NULL,
  body         TEXT NULL,
  image        TEXT NULL,
  author       TEXT NULL,
  sources      TEXT NULL,
  published_at TEXT NULL,
  status       TEXT NOT NULL DEFAULT 'draft' CHECK (status IN ('published','draft')),
  seo_title    TEXT NULL,
  seo_desc     TEXT NULL,
  created_at   TEXT NOT NULL,
  updated_at   TEXT NOT NULL
);
CREATE INDEX IF NOT EXISTS idx_articles_status ON articles (status, published_at);

CREATE TABLE IF NOT EXISTS gallery_items (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  type       TEXT NOT NULL DEFAULT 'image' CHECK (type IN ('image','video')),
  title      TEXT NOT NULL,
  caption    TEXT NULL,
  media_url  TEXT NULL,
  thumb_url  TEXT NULL,
  category   TEXT NOT NULL DEFAULT 'center',
  sort_order INTEGER NOT NULL DEFAULT 0,
  status     TEXT NOT NULL DEFAULT 'draft' CHECK (status IN ('published','draft')),
  created_at TEXT NOT NULL,
  updated_at TEXT NOT NULL
);
CREATE INDEX IF NOT EXISTS idx_gallery_status ON gallery_items (status, category, sort_order);

CREATE TABLE IF NOT EXISTS membership_applications (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  full_name   TEXT NOT NULL,
  phone       TEXT NOT NULL,
  email       TEXT NULL,
  city        TEXT NULL,
  member_type TEXT NOT NULL,
  interests   TEXT NULL,
  skills      TEXT NULL,
  notes       TEXT NULL,
  consent     INTEGER NOT NULL DEFAULT 0,
  status      TEXT NOT NULL DEFAULT 'new' CHECK (status IN ('new','reviewing','approved','rejected')),
  admin_note  TEXT NULL,
  ip          TEXT NULL,
  created_at  TEXT NOT NULL,
  updated_at  TEXT NOT NULL
);
CREATE INDEX IF NOT EXISTS idx_membership_status ON membership_applications (status, created_at);

CREATE TABLE IF NOT EXISTS contact_messages (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  name       TEXT NOT NULL,
  phone      TEXT NULL,
  email      TEXT NULL,
  subject    TEXT NULL,
  body       TEXT NOT NULL,
  status     TEXT NOT NULL DEFAULT 'new' CHECK (status IN ('new','read','archived')),
  ip         TEXT NULL,
  created_at TEXT NOT NULL,
  updated_at TEXT NOT NULL
);
CREATE INDEX IF NOT EXISTS idx_messages_status ON contact_messages (status, created_at);

CREATE TABLE IF NOT EXISTS media (
  id         INTEGER PRIMARY KEY AUTOINCREMENT,
  file_path  TEXT NOT NULL,
  file_name  TEXT NOT NULL,
  mime       TEXT NULL,
  size_bytes INTEGER NULL,
  alt_text   TEXT NULL,
  created_at TEXT NOT NULL
);
CREATE INDEX IF NOT EXISTS idx_media_created ON media (created_at);

CREATE TABLE IF NOT EXISTS migrations (
  version    TEXT PRIMARY KEY,
  applied_at TEXT NOT NULL
);
