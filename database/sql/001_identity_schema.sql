-- CMS LT Identity V1
-- Purpose: create account, role, and permission tables and register the two approved roles.
-- Preconditions: select the CMS LT database before execution; take a database backup.
-- Scope: creates only identity tables and baseline role/permission records. No user account
-- or default password is created. Existing unrelated tables/data are not modified.
-- Execution: run once through phpMyAdmin or the MySQL client.
-- Engine/charset: MySQL 8.4 LTS or compatible MariaDB, InnoDB, utf8mb4.

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(80) NOT NULL,
    email VARCHAR(190) NULL,
    password_hash VARCHAR(255) NOT NULL,
    display_name VARCHAR(160) NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    last_login_at DATETIME(3) NULL,
    created_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
    updated_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_email (email),
    KEY idx_users_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS roles (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    code VARCHAR(60) NOT NULL,
    name VARCHAR(120) NOT NULL,
    description TEXT NULL,
    created_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
    updated_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
    PRIMARY KEY (id),
    UNIQUE KEY uq_roles_code (code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS permissions (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    code VARCHAR(100) NOT NULL,
    resource VARCHAR(80) NOT NULL,
    action VARCHAR(60) NOT NULL,
    description VARCHAR(255) NULL,
    created_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
    PRIMARY KEY (id),
    UNIQUE KEY uq_permissions_code (code),
    KEY idx_permissions_resource_action (resource, action)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS user_roles (
    user_id BIGINT UNSIGNED NOT NULL,
    role_id BIGINT UNSIGNED NOT NULL,
    assigned_by BIGINT UNSIGNED NULL,
    created_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
    PRIMARY KEY (user_id, role_id),
    KEY idx_user_roles_role (role_id),
    KEY idx_user_roles_assigned_by (assigned_by),
    CONSTRAINT fk_user_roles_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE,
    CONSTRAINT fk_user_roles_role FOREIGN KEY (role_id) REFERENCES roles (id) ON DELETE RESTRICT,
    CONSTRAINT fk_user_roles_assigned_by FOREIGN KEY (assigned_by) REFERENCES users (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS role_permissions (
    role_id BIGINT UNSIGNED NOT NULL,
    permission_id BIGINT UNSIGNED NOT NULL,
    PRIMARY KEY (role_id, permission_id),
    KEY idx_role_permissions_permission (permission_id),
    CONSTRAINT fk_role_permissions_role FOREIGN KEY (role_id) REFERENCES roles (id) ON DELETE CASCADE,
    CONSTRAINT fk_role_permissions_permission FOREIGN KEY (permission_id) REFERENCES permissions (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO roles (code, name, description) VALUES
('administrator_sistem', 'Administrator Sistem', 'Mengelola akun, hak akses, konfigurasi, audit, dan seluruh konten CMS.'),
('pengelola_konten', 'Pengelola Konten', 'Mengelola konten website dan publikasi sesuai kewenangan.')
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    description = VALUES(description);

INSERT INTO permissions (code, resource, action, description) VALUES
('dashboard.view', 'dashboard', 'view', 'Melihat dashboard pengelola.'),
('accounts.view', 'accounts', 'view', 'Melihat daftar akun.'),
('accounts.create', 'accounts', 'create', 'Membuat akun.'),
('accounts.update', 'accounts', 'update', 'Mengubah akun.'),
('accounts.disable', 'accounts', 'disable', 'Menonaktifkan akun.'),
('roles.manage', 'roles', 'manage', 'Mengelola role dan permission.'),
('settings.manage', 'settings', 'manage', 'Mengelola konfigurasi sistem.'),
('integrations.manage', 'integrations', 'manage', 'Mengelola integrasi provider.'),
('audit.view', 'audit', 'view', 'Melihat audit log.'),
('pages.view', 'pages', 'view', 'Melihat halaman.'),
('pages.create', 'pages', 'create', 'Membuat halaman.'),
('pages.update', 'pages', 'update', 'Mengubah halaman.'),
('pages.delete', 'pages', 'delete', 'Memindahkan halaman ke Trash.'),
('pages.restore', 'pages', 'restore', 'Memulihkan halaman dari Trash.'),
('pages.purge', 'pages', 'purge', 'Menghapus halaman secara permanen.'),
('pages.preview', 'pages', 'preview', 'Melihat preview Draft tersimpan.'),
('pages.publish', 'pages', 'publish', 'Menerbitkan atau menarik halaman.'),
('navigation.view', 'navigation', 'view', 'Melihat navigasi.'),
('navigation.create', 'navigation', 'create', 'Membuat item navigasi.'),
('navigation.update', 'navigation', 'update', 'Mengubah item navigasi.'),
('navigation.delete', 'navigation', 'delete', 'Memindahkan item navigasi ke Trash.'),
('navigation.restore', 'navigation', 'restore', 'Memulihkan item navigasi.'),
('navigation.purge', 'navigation', 'purge', 'Menghapus item navigasi permanen.'),
('navigation.reorder', 'navigation', 'reorder', 'Mengurutkan item navigasi.'),
('page_blocks.view', 'page_blocks', 'view', 'Melihat blok halaman.'),
('page_blocks.create', 'page_blocks', 'create', 'Membuat blok halaman.'),
('page_blocks.update', 'page_blocks', 'update', 'Mengubah blok halaman.'),
('page_blocks.delete', 'page_blocks', 'delete', 'Menghapus blok halaman.'),
('page_blocks.reorder', 'page_blocks', 'reorder', 'Mengurutkan blok halaman.'),
('objects.view', 'objects', 'view', 'Melihat Object Library.'),
('objects.create', 'objects', 'create', 'Membuat Object Instance.'),
('objects.update', 'objects', 'update', 'Mengubah Object Instance.'),
('objects.delete', 'objects', 'delete', 'Memindahkan Object ke Trash.'),
('objects.restore', 'objects', 'restore', 'Memulihkan Object.'),
('objects.purge', 'objects', 'purge', 'Menghapus Object permanen.'),
('objects.preview', 'objects', 'preview', 'Melihat preview Object.'),
('media.view', 'media', 'view', 'Melihat Media Library.'),
('media.create', 'media', 'create', 'Mengunggah media.'),
('media.update', 'media', 'update', 'Mengubah metadata media.'),
('media.delete', 'media', 'delete', 'Memindahkan media ke Trash.'),
('media.restore', 'media', 'restore', 'Memulihkan media.'),
('media.purge', 'media', 'purge', 'Menghapus media permanen.')
ON DUPLICATE KEY UPDATE
    resource = VALUES(resource),
    action = VALUES(action),
    description = VALUES(description);

-- Administrator Sistem receives every registered permission.
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
CROSS JOIN permissions p
WHERE r.code = 'administrator_sistem';

-- Pengelola Konten receives content-management permissions only.
INSERT IGNORE INTO role_permissions (role_id, permission_id)
SELECT r.id, p.id
FROM roles r
JOIN permissions p ON p.code IN (
    'dashboard.view',
    'pages.view', 'pages.create', 'pages.update', 'pages.delete', 'pages.restore', 'pages.preview', 'pages.publish',
    'navigation.view', 'navigation.create', 'navigation.update', 'navigation.delete', 'navigation.restore', 'navigation.reorder',
    'page_blocks.view', 'page_blocks.create', 'page_blocks.update', 'page_blocks.delete', 'page_blocks.reorder',
    'objects.view', 'objects.create', 'objects.update', 'objects.delete', 'objects.restore', 'objects.preview',
    'media.view', 'media.create', 'media.update', 'media.delete', 'media.restore'
)
WHERE r.code = 'pengelola_konten';

-- Verification
SELECT code, name FROM roles ORDER BY id;
SELECT r.code AS role_code, COUNT(rp.permission_id) AS permission_count
FROM roles r
LEFT JOIN role_permissions rp ON rp.role_id = r.id
GROUP BY r.id, r.code
ORDER BY r.id;
SELECT COUNT(*) AS users_count FROM users;
