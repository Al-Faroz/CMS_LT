-- CMS LT Navigation Manager V1
-- Run after SQL 001, 002, and 003. Select database cms_lt and take a backup.
-- Creates navigation tables only. No menus, links, or demo content are inserted.
-- Compatible with MySQL 8.4 and the local MariaDB 10.4 baseline.

CREATE TABLE IF NOT EXISTS navigation_menus (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    label VARCHAR(120) NOT NULL,
    target_type VARCHAR(20) NOT NULL DEFAULT 'none',
    page_id BIGINT UNSIGNED NULL,
    target_url VARCHAR(2048) NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    created_by BIGINT UNSIGNED NULL,
    updated_by BIGINT UNSIGNED NULL,
    created_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
    updated_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
    deleted_at DATETIME(3) NULL,
    PRIMARY KEY (id),
    KEY idx_navigation_menus_order (deleted_at, sort_order),
    KEY idx_navigation_menus_page (page_id),
    KEY idx_navigation_menus_status (status, deleted_at),
    CONSTRAINT fk_navigation_menus_page FOREIGN KEY (page_id) REFERENCES pages (id) ON DELETE RESTRICT,
    CONSTRAINT fk_navigation_menus_created_by FOREIGN KEY (created_by) REFERENCES users (id) ON DELETE SET NULL,
    CONSTRAINT fk_navigation_menus_updated_by FOREIGN KEY (updated_by) REFERENCES users (id) ON DELETE SET NULL,
    CONSTRAINT chk_navigation_menus_target CHECK (target_type IN ('none','page','internal','external')),
    CONSTRAINT chk_navigation_menus_status CHECK (status IN ('active','inactive')),
    CONSTRAINT chk_navigation_menus_target_data CHECK (
        (target_type = 'none' AND page_id IS NULL AND target_url IS NULL) OR
        (target_type = 'page' AND page_id IS NOT NULL AND target_url IS NULL) OR
        (target_type IN ('internal','external') AND page_id IS NULL AND target_url IS NOT NULL)
    )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS navigation_submenus (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    menu_id BIGINT UNSIGNED NOT NULL,
    label VARCHAR(120) NOT NULL,
    target_type VARCHAR(20) NOT NULL,
    page_id BIGINT UNSIGNED NULL,
    target_url VARCHAR(2048) NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    created_by BIGINT UNSIGNED NULL,
    updated_by BIGINT UNSIGNED NULL,
    created_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
    updated_at DATETIME(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3),
    deleted_at DATETIME(3) NULL,
    PRIMARY KEY (id),
    KEY idx_navigation_submenus_parent_order (menu_id, deleted_at, sort_order),
    KEY idx_navigation_submenus_page (page_id),
    KEY idx_navigation_submenus_status (status, deleted_at),
    CONSTRAINT fk_navigation_submenus_menu FOREIGN KEY (menu_id) REFERENCES navigation_menus (id) ON DELETE RESTRICT,
    CONSTRAINT fk_navigation_submenus_page FOREIGN KEY (page_id) REFERENCES pages (id) ON DELETE RESTRICT,
    CONSTRAINT fk_navigation_submenus_created_by FOREIGN KEY (created_by) REFERENCES users (id) ON DELETE SET NULL,
    CONSTRAINT fk_navigation_submenus_updated_by FOREIGN KEY (updated_by) REFERENCES users (id) ON DELETE SET NULL,
    CONSTRAINT chk_navigation_submenus_target CHECK (target_type IN ('page','internal','external')),
    CONSTRAINT chk_navigation_submenus_status CHECK (status IN ('active','inactive')),
    CONSTRAINT chk_navigation_submenus_target_data CHECK (
        (target_type = 'page' AND page_id IS NOT NULL AND target_url IS NULL) OR
        (target_type IN ('internal','external') AND page_id IS NULL AND target_url IS NOT NULL)
    )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Verification
SHOW TABLES LIKE 'navigation_%';
SELECT COUNT(*) AS menu_count FROM navigation_menus;
SELECT COUNT(*) AS submenu_count FROM navigation_submenus;
