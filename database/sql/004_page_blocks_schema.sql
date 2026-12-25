-- CMS LT Page Blocks V1 — Editor.js rich-text block storage
-- Run after 001_identity_schema.sql, 002_audit_log.sql and 003_pages_schema.sql.
-- Select database cms_lt and take a backup before execution.
-- No demo content is inserted.
CREATE TABLE IF NOT EXISTS page_blocks (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    page_id BIGINT UNSIGNED NOT NULL,
    block_key VARCHAR(64) NOT NULL,
    block_type VARCHAR(40) NOT NULL,
    position INT UNSIGNED NOT NULL,
    payload_json LONGTEXT NOT NULL,
    created_by BIGINT UNSIGNED NULL,
    updated_by BIGINT UNSIGNED NULL,
    created_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
    updated_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
    PRIMARY KEY (id),
    UNIQUE KEY uq_page_blocks_key (page_id, block_key),
    UNIQUE KEY uq_page_blocks_position (page_id, position),
    KEY idx_page_blocks_type (block_type),
    CONSTRAINT fk_page_blocks_page FOREIGN KEY (page_id) REFERENCES pages (id) ON DELETE CASCADE,
    CONSTRAINT fk_page_blocks_created_by FOREIGN KEY (created_by) REFERENCES users (id) ON DELETE SET NULL,
    CONSTRAINT fk_page_blocks_updated_by FOREIGN KEY (updated_by) REFERENCES users (id) ON DELETE SET NULL,
    CONSTRAINT chk_page_blocks_type CHECK (block_type IN ('richText')),
    CONSTRAINT chk_page_blocks_json CHECK (JSON_VALID(payload_json))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Verification
SHOW TABLES LIKE 'page_blocks';
SELECT COUNT(*) AS page_blocks_count FROM page_blocks;
