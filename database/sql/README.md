# SQL changes

Execute scripts in numeric order after selecting the CMS LT database.

## 001 — Identity schema

File: `001_identity_schema.sql`

Creates:
- `users`, `roles`, `permissions`, `user_roles`, and `role_permissions`.
- The approved roles Administrator Sistem and Pengelola Konten.
- Baseline action/resource permissions and role mappings.

The script does not create an account, set a default password, or modify unrelated application data. Back up the database before execution. It uses the portable `utf8mb4_unicode_ci` collation and is intended for MySQL 8.4 / InnoDB and the confirmed local MariaDB 10.4.32 / InnoDB environment. This avoids the MySQL-only `utf8mb4_0900_ai_ci` collation, which MariaDB does not recognize. The full SQL script must still be executed and verified on the local server before compatibility is marked as proven.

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
