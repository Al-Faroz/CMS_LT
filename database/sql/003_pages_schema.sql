-- CMS LT Pages V1 — Page Manager metadata foundation
-- Run after 001_identity_schema.sql and 002_audit_log.sql.
-- Select database cms_lt and take a backup before execution.
-- Creates only the pages table; does not seed dummy/production content.
CREATE TABLE IF NOT EXISTS pages (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(180) NOT NULL,
    slug VARCHAR(190) NOT NULL,
    summary TEXT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'draft',
    seo_title VARCHAR(70) NULL,
    meta_description VARCHAR(320) NULL,
    og_image_asset_id BIGINT UNSIGNED NULL,
    published_at DATETIME(3) NULL,
    created_by BIGINT UNSIGNED NULL,
    updated_by BIGINT UNSIGNED NULL,
    created_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
    updated_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
    deleted_at DATETIME(3) NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_pages_slug (slug),
    KEY idx_pages_status_deleted (status, deleted_at),
    KEY idx_pages_updated (updated_at),
    KEY idx_pages_created_by (created_by),
    KEY idx_pages_updated_by (updated_by),
    CONSTRAINT fk_pages_created_by FOREIGN KEY (created_by) REFERENCES users (id) ON DELETE SET NULL,
    CONSTRAINT fk_pages_updated_by FOREIGN KEY (updated_by) REFERENCES users (id) ON DELETE SET NULL,
    CONSTRAINT chk_pages_status CHECK (status IN ('draft', 'published'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Verification
SHOW TABLES LIKE 'pages';
SELECT COUNT(*) AS pages_count FROM pages;
