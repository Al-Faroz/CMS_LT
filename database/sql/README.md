# SQL changes

Execute scripts in numeric order after selecting the CMS LT database.

## 001 — Identity schema

File: `001_identity_schema.sql`

Creates:
- `users`, `roles`, `permissions`, `user_roles`, and `role_permissions`.
- The approved roles Administrator Sistem and Pengelola Konten.
- Baseline action/resource permissions and role mappings.

The script does not create an account, set a default password, or modify unrelated application data. Back up the database before execution. It uses the portable `utf8mb4_unicode_ci` collation and is intended for MySQL 8.4 / InnoDB and the confirmed local MariaDB 10.4.32 / InnoDB environment. This avoids the MySQL-only `utf8mb4_0900_ai_ci` collation, which MariaDB does not recognize. The full SQL script must still be executed and verified on the local server before compatibility is marked as proven.

## 002 — Audit Log

File: `002_audit_log.sql`

Run after `001_identity_schema.sql`. It creates the append-only application audit table `audit_logs` without altering Identity tables or existing records. The application records successful and failed login, logout, account creation/update, account activation/deactivation, role changes, and role permission changes. Password values and password hashes are never written to audit metadata.

The Audit Log screen is available to users with the `audit.view` permission (baseline Administrator Sistem only). Records are not editable or deletable through the application. The UI currently displays the newest 200 matching records.

## 003 — Pages schema

File: `003_pages_schema.sql`

Run after `001_identity_schema.sql` and `002_audit_log.sql`. It creates the Page Manager metadata table only; it does not insert demo pages or alter existing content. Page records begin as Draft. Slugs are unique, including while a page is in Trash, to prevent conflicting restoration. Published pages must be changed back to Draft before moving to Trash.

The initial Page Manager supports metadata create/update, Draft/Published state, Trash, and restore. Page Editor, page blocks, public rendering, preview, OG media selection, and permanent purge are separate subsequent work.

## 004 — Page Blocks schema

File: `004_page_blocks_schema.sql`

Run after SQL 001, 002, and 003. It creates `page_blocks` for Editor.js block identity, type, order, JSON payload, and audit ownership. It inserts no content. V1 currently accepts the `richText` block type only. The save endpoint replaces the page's block set in a single database transaction; a failed write rolls back and preserves the previous content.

### CKEditor 5 activation

The Page Editor loads pinned Editor.js 2.31.0 and CKEditor 5 49.3.2 browser builds from their official CDNs. Set `CKEDITOR_LICENSE_KEY` in the local `.env` file; do not commit the key. The current integration uses the CKEditor Cloud CDN, which requires a commercial license key. CKEditor documents a free commercial Cloud plan with a limit of 1,000 editor loads per month; confirm its usage limit and domain/environment terms before production use. A GPL key is not accepted by the Cloud CDN. Do not switch to the self-hosted GPL build without an explicit project licensing decision.

Example local setting (replace the placeholder with the key issued by CKEditor):

```ini
CKEDITOR_LICENSE_KEY = your-issued-license-key
```

If the key is absent, Page Editor displays a setup notice and disables content saving. No trial key may be used for production. The CMS application does not include or commit any license key.

## Provision the first Administrator Sistem

After executing 001, generate a password hash locally. Do not send the password or hash to the assistant and do not store it in source control.

From the project root in PowerShell:

```powershell
php -r "fwrite(STDOUT, 'Password baru: '); `$p = trim(fgets(STDIN)); echo password_hash(`$p, PASSWORD_DEFAULT), PHP_EOL;"
```

Copy the resulting hash for the SQL statement below, replacing the two placeholders. Use a unique username and the real administrator display name. Email is optional.

```sql
INSERT INTO users (username, email, password_hash, display_name, is_active)
VALUES ('ganti_username', NULL, 'TEMPEL_HASH_HASIL_PHP_DI_SINI', 'Nama Administrator', 1);

INSERT INTO user_roles (user_id, role_id)
SELECT u.id, r.id
FROM users u
JOIN roles r ON r.code = 'administrator_sistem'
WHERE u.username = 'ganti_username';
```

Run the statements together. The user account is not usable until its role assignment exists. Do not reuse the example username.

## Verification

```sql
SELECT u.id, u.username, u.display_name, u.is_active, r.code AS role_code
FROM users u
LEFT JOIN user_roles ur ON ur.user_id = u.id
LEFT JOIN roles r ON r.id = ur.role_id
ORDER BY u.id;

SELECT r.code AS role_code, COUNT(rp.permission_id) AS permission_count
FROM roles r
LEFT JOIN role_permissions rp ON rp.role_id = r.id
GROUP BY r.id, r.code
ORDER BY r.id;
``

Expected: the new administrator has exactly one role, `administrator_sistem`. Do not share the password or password hash in chat or commit either value.
