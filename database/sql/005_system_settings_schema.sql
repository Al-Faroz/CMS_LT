-- CMS LT System Settings V1
-- Run after 001_identity_schema.sql and 002_audit_log.sql.
-- Stores administrator-managed integration settings, including the CKEditor Cloud license key.
-- The key is delivered to authenticated editor pages because CKEditor validates it client-side.
-- Do not insert any key here; configure it through Admin > Pengaturan Sistem.
CREATE TABLE IF NOT EXISTS system_settings (
    setting_key VARCHAR(100) NOT NULL,
    setting_value LONGTEXT NULL,
    updated_by BIGINT UNSIGNED NULL,
    created_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
    updated_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
    PRIMARY KEY (setting_key),
    KEY idx_system_settings_updated_by (updated_by),
    CONSTRAINT fk_system_settings_updated_by FOREIGN KEY (updated_by) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Verification
SHOW TABLES LIKE 'system_settings';
SELECT setting_key, updated_at FROM system_settings ORDER BY setting_key;
