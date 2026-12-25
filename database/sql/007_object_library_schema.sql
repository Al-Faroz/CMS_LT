-- CMS LT Object Library / Object Manager V1
-- Run after SQL 001-004. Select database cms_lt and take a backup first.
-- Seeds the approved 14-type registry only; no instance or demo content is created.
-- Target: MariaDB 10.4+ / MySQL 8.4, InnoDB, utf8mb4.
CREATE TABLE IF NOT EXISTS object_types (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
 code VARCHAR(80) NOT NULL, name VARCHAR(120) NOT NULL, description VARCHAR(255) NULL,
 schema_version INT UNSIGNED NOT NULL DEFAULT 1, renderer_key VARCHAR(100) NOT NULL,
 is_enabled TINYINT(1) NOT NULL DEFAULT 1,
 created_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
 updated_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
 PRIMARY KEY(id), UNIQUE KEY uq_object_types_code(code), KEY idx_object_types_enabled(is_enabled)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS object_instances (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, object_type_id BIGINT UNSIGNED NOT NULL,
 name VARCHAR(180) NOT NULL, status ENUM('draft','active','inactive') NOT NULL DEFAULT 'draft',
 config_json LONGTEXT NOT NULL, config_version INT UNSIGNED NOT NULL DEFAULT 1,
 deleted_at DATETIME(3) NULL, deleted_by BIGINT UNSIGNED NULL,
 created_by BIGINT UNSIGNED NULL, updated_by BIGINT UNSIGNED NULL,
 created_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
 updated_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
 PRIMARY KEY(id), KEY idx_object_instances_type_status(object_type_id,status),
 KEY idx_object_instances_deleted(deleted_at), KEY idx_object_instances_name(name),
 CONSTRAINT fk_object_instances_type FOREIGN KEY(object_type_id) REFERENCES object_types(id) ON DELETE RESTRICT,
 CONSTRAINT fk_object_instances_deleted_by FOREIGN KEY(deleted_by) REFERENCES users(id) ON DELETE SET NULL,
 CONSTRAINT fk_object_instances_created_by FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL,
 CONSTRAINT fk_object_instances_updated_by FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS object_items (
 id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, object_instance_id BIGINT UNSIGNED NOT NULL,
 position INT UNSIGNED NOT NULL DEFAULT 1, item_data LONGTEXT NOT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
 updated_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
 PRIMARY KEY(id), UNIQUE KEY uq_object_items_position(object_instance_id,position),
 CONSTRAINT fk_object_items_instance FOREIGN KEY(object_instance_id) REFERENCES object_instances(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS page_block_object_refs (
 page_block_id BIGINT UNSIGNED NOT NULL, object_instance_id BIGINT UNSIGNED NOT NULL,
 created_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
 PRIMARY KEY(page_block_id), KEY idx_page_block_object_instance(object_instance_id),
 CONSTRAINT fk_page_block_object_block FOREIGN KEY(page_block_id) REFERENCES page_blocks(id) ON DELETE CASCADE,
 CONSTRAINT fk_page_block_object_instance FOREIGN KEY(object_instance_id) REFERENCES object_instances(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO object_types(code,name,description,schema_version,renderer_key,is_enabled) VALUES
('cta_button','CTA Button','Tombol ajakan dengan tujuan tautan.',1,'cta_button',1),
('datatable','Datatable','Tabel data terstruktur.',1,'datatable',1),
('chart','Grafik','Visualisasi dataset.',1,'chart',1),
('statistic','Statistik','Metrik dan angka ringkasan.',1,'statistic',1),
('calendar','Kalender','Daftar event dan tanggal.',1,'calendar',1),
('google_drive_album','Album Foto Google Drive','Galeri foto dari folder Google Drive yang diizinkan.',1,'google_drive_album',1),
('internal_embed','Embed Internal','Embed konten dari URL internal yang diizinkan.',1,'internal_embed',1),
('html_embed','Embed HTML','Konten HTML yang disanitasi.',1,'html_embed',1),
('faq','FAQ / Tanya Jawab','Kumpulan pertanyaan dan jawaban.',1,'faq',1),
('document_library','Document Library','Daftar dokumen dan tautan berkas.',1,'document_library',1),
('video_gallery','Video / Video Gallery','Video tunggal atau galeri video.',1,'video_gallery',1),
('announcement','Pengumuman','Informasi pengumuman.',1,'announcement',1),
('testimonial','Testimoni / Ulasan','Kumpulan testimoni dan ulasan.',1,'testimonial',1),
('card_collection','Card Collection','Kumpulan kartu konten.',1,'card_collection',1)
ON DUPLICATE KEY UPDATE name=VALUES(name),description=VALUES(description),schema_version=VALUES(schema_version),renderer_key=VALUES(renderer_key);
SELECT COUNT(*) AS total_object_types FROM object_types;
SELECT COUNT(*) AS total_instances FROM object_instances;
SELECT COUNT(*) AS total_placements FROM page_block_object_refs;
