-- CMS LT Audit Log V1
-- Jalankan setelah 001_identity_schema.sql pada database CMS LT yang benar.
-- Tidak menghapus atau mengubah tabel/data yang sudah ada.
CREATE TABLE IF NOT EXISTS audit_logs (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    actor_user_id BIGINT UNSIGNED NULL,
    actor_username VARCHAR(80) NOT NULL,
    event_code VARCHAR(100) NOT NULL,
    subject_type VARCHAR(80) NOT NULL,
    subject_id BIGINT UNSIGNED NULL,
    summary VARCHAR(255) NOT NULL,
    metadata_json LONGTEXT NULL,
    ip_address VARCHAR(45) NULL,
    user_agent VARCHAR(500) NULL,
    created_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
    PRIMARY KEY (id),
    KEY idx_audit_created (created_at, id),
    KEY idx_audit_actor (actor_user_id, created_at),
    KEY idx_audit_event (event_code, created_at),
    KEY idx_audit_subject (subject_type, subject_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Verification
SELECT COUNT(*) AS audit_log_count FROM audit_logs;
