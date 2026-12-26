# Changelog CMS LT

## 2026-12-22 — Perbaikan pengujian fondasi
- Memperbaiki feature test health agar membandingkan hasil decode JSON, bukan string JSON dengan array.
- Menghapus konfigurasi coverage PHPUnit default yang memicu warning ketika Xdebug tidak tersedia; coverage tetap dapat dijalankan pada runner yang dikonfigurasi khusus.
- Menunggu hasil pengujian ulang lokal dan CI.


## 2026-12-22 — Fondasi aplikasi CMS LT dan CI awal
- Mengganti halaman Welcome CI4 dengan status aplikasi CMS LT tanpa konten sintetis.
- Mengatur locale Bahasa Indonesia dan timezone Asia/Jakarta.
- Mengaktifkan CSRF global dan Secure Headers.
- Menambahkan endpoint health JSON dan feature test.
- Menambahkan GitHub Actions untuk PHP 8.2/8.4, Composer validation, dependency install dari lockfile, dan PHPUnit.
- Belum ada perubahan schema/database, dependency, NPM/Vite, autentikasi, atau modul konten.


## 2026-12-22 — Sinkronisasi metadata Composer
- Memperbarui hanya `content-hash` pada `composer.lock` agar sesuai dengan `composer.json` setelah perubahan identitas paket.
- Tidak ada versi dependency, paket, atau referensi distribusi yang berubah.
- Pengguna menjalankan `composer update --lock` dan `composer validate --no-check-publish` secara lokal; Composer melaporkan file valid dan tidak ada advisory kerentanan.


## 2026-12-22 — Aktivasi aturan kerja dan implementasi repository CMS LT
- Mengoreksi indeks Master menjadi 35 file setelah penambahan ATURAN_KERJA; memperjelas bahwa verifikasi schema dilakukan melalui SQL langsung, bukan migration.
- Menetapkan identitas Composer sebagai `al-faroz/cms-lt` tanpa mengubah versi dependency atau lockfile.
- Menambahkan `database/README.md` sebagai aturan penyimpanan dan eksekusi SQL; schema belum dibuat dan tidak ada SQL yang dijalankan.
- Menyelaraskan panduan test agar database pengujian terisolasi dan tidak menggunakan Migration/Seeder CI4.
- Menetapkan `docs/ATURAN_KERJA.md` sebagai protokol operasional kolaborasi, eksekusi, database SQL langsung, dokumentasi wajib, commit, dan pelaporan.
- Menetapkan repository `Al-Faroz/CMS_LT` sebagai lokasi kanonis aplikasi dan dokumentasi; menghapus framing dokumentasi sementara di repository PPID dari Master dan entry point.
- Menambahkan ATURAN_KERJA ke indeks Master; paket dokumentasi menjadi 35 file.
- Menetapkan larangan CodeIgniter Migration dan Seeder; perubahan database disiapkan sebagai SQL langsung untuk dijalankan pemilik.
- Mengganti README appstarter dengan panduan proyek CMS LT.
- Memulai Tahap 7 pada unit fondasi repository dan tata kelola. Belum ada perubahan schema/database atau klaim runtime test.


Catatan perubahan dokumentasi CMS LT. Perubahan kode aplikasi, deployment, dan test runtime harus dicatat terpisah pada riwayat implementasi.

## 2026-12-22 — Tahap 6: Integrasi dan finalisasi dokumentasi
- Melengkapi Master Dokumen Utama versi 1.0.0-draft sebagai indeks normatif, kontrak dokumentasi, baseline produk/teknis, arsitektur, keamanan, pengujian, dan Definition of Done.
- Menyelaraskan README dan roadmap agar status Tahap 1–6 dan rencana Tahap 7 tidak saling tumpang tindih.
- Memutakhirkan Daftar Istilah agar definisi Page, Navigation, Page Block, Object Type/Instance/Item/Placement, role, permission, security, dan testing konsisten.
- Memutakhirkan Reference Inventory untuk menautkan paket 34 file serta membedakan fakta sumber, keputusan pemilik, rekomendasi, dan hal yang belum diverifikasi.
- Merevisi Product Overview: baseline CI4/PHP 8.2, MySQL 8.4 LTS, Vite 8.x, SSR, Storage Adapter, dan cPanel ditulis sebagai rekomendasi/batas operasional yang statusnya jelas; tidak lagi menyatakan semua teknologi belum memiliki baseline.
- Memperjelas Role & Permission Matrix: dua role internal adalah keputusan disetujui; RBAC adalah rekomendasi implementasi.
- Mengoreksi baseline test runner: PHPUnit 11.5.x kompatibel PHP 8.2 tetapi hanya Life Support; target toolchain jangka lanjut PHP 8.4.1+ dengan PHPUnit 13.5.x.
- Mengoreksi Decision Changelog dan TDR agar target hosting adalah cPanel 138.0.46, PHP 8.2 compatibility floor lokal, dan production PHP 8.4.1+ direkomendasikan.
- Menyelaraskan NFR kompatibilitas dan AC responsivitas dengan PHP 8.2 serta viewport test matrix.
- Memperbaiki Security trust-boundary diagram agar public read tidak melewati autentikasi CMS, sementara protected preview tetap melalui authorization.
- Melakukan validasi silang spesifikasi, ADR/TDR, diagram, acceptance, security threat, dan test register; mempertahankan status rekomendasi serta batas bukti.
- Merekonsiliasi keputusan pemilik tambahan: Menu/Submenu target Page/internal/external URL; Object lifecycle Draft/Aktif/Nonaktif; preview hanya Draft tersimpan; Trash/restore/purge; SEO V1 otomatis dengan OG image manual.
- Menambahkan requirement, acceptance, ERD, lifecycle, workflow, UI layout, SEO metadata, Trash, audit transaction, cache invalidation outbox, dan test coverage.
- Tidak mengubah source aplikasi, database, package runtime, atau deployment; tidak mengklaim test aplikasi/security runtime telah dijalankan.

## 2026-12-22 — Tahap 5: Infrastruktur, keamanan, dan pengujian
- Menyusun Deployment & Infrastructure untuk target cPanel 138.0.46 Apache/LiteSpeed, PHP 8.2, pemisahan webroot/environment, build artifact, migration, rollback, backup/restore, monitoring, dan go-live.
- Menyusun Security & Access Control dengan trust boundary, dua role, authentication/session, authorization, content security, upload, SSRF, audit, dan threat register.
- Menyusun Test Strategy berbasis risiko, lapisan pengujian, environment isolation, fixture, quality gates, regression, browser/viewport, evidence, dan definition of test complete.
- Memperbarui Test Case Register menjadi 75 skenario terhubung FR/AC/threat untuk alur inti, security, deployment, responsive, dan accessibility.
- Seluruh test case berstatus Not Ready; tidak ada klaim implementasi, deployment, audit runtime, backup/restore, atau test aplikasi telah dijalankan.

## 2026-12-22 — Tahap 4: Perancangan UI/UX dan alur kerja
- Menyusun UI/UX Guidelines untuk shell management, Page Manager, Page Editor, Navigation, Object Library, Media, Settings, public site, feedback states, keyboard, dan accessibility.
- Menetapkan layout inventory 16 layar termasuk management, editor, admin, public page, dan error states.
- Menyusun Design System baseline: semantic color, typography, spacing, radius, elevation, breakpoint, component states, icon, motion, dan governance. Nilai visual masih usulan netral; bukan identitas brand final.
- Menyusun Responsive Specification untuk management desktop-first, public mobile-first, dan perilaku tiap modul.
- Mendefinisikan 15 workflow inti termasuk jalur sukses/gagal, validasi, permission, transaksi, dan feedback.
- Menyusun Information Architecture untuk sitemap management, katalog 14 Object, public navigation, dan user journeys.
- Menambahkan activity, sequence, dan state lifecycle diagrams.
- Tidak mengubah source aplikasi atau menjalankan usability/browser test karena aplikasi CMS LT belum tersedia.

## 2026-12-22 — Penyesuaian runtime dan deployment CMS LT
- Menetapkan PHP 8.2 sebagai compatibility floor lokal karena lingkungan XAMPP 3.3.0; PHP 8.2 security support berakhir 31 Desember 2026.
- Menyesuaikan target deployment ke cPanel 138.0.46; tidak mensyaratkan VPS, Nginx, root access, atau PHP-FPM khusus.
- Menetapkan Vite/Node hanya pada tahap build; hasil asset diunggah ke hosting.
- Menambahkan ketentuan source, .env, vendor, dan storage privat berada di luar public_html bila custom document root tidak tersedia.
- Tidak mengubah aplikasi atau menjalankan runtime test.

## 2026-12-22 — Tahap 3: Perancangan sistem dan arsitektur
- Menyusun Technical Standards, Dependency Register, Architecture Decisions, Technology Decisions, System Context, System Architecture, Module & Component, dan ERD.
- Memisahkan keputusan produk yang disetujui dari rekomendasi arsitektur/teknologi.
- Tidak mengubah source aplikasi, database, dependency, atau runtime.

## 2026-12-22 — Tahap 2: Perumusan produk dan kebutuhan
- Menyusun Product Overview, Functional Requirements, Role & Permission Matrix, Data & Content Rules, dan Acceptance Criteria.
- Mencatat keputusan single-site, dua role internal, direct publish/delete, dan workflow Draft/Terbit tanpa approval berjenjang.

## 2026-12-22 — Tahap 1: Inventarisasi sumber
- Memulihkan struktur dokumentasi CMS LT dan menyusun Reference Inventory.
- Memisahkan sumber percakapan, catatan diskusi, bukti repository CMS lama, fakta teknis, dan isu terbuka.

## 2026-12-22 — Rekonsiliasi keputusan pemilik setelah audit ulang
- Mencatat keputusan cPanel 138.0.46 sebagai target control panel.
- Menu dan Submenu dapat menargetkan Page, internal URL, external URL; Menu parent boleh tanpa target.
- Object lifecycle disetujui Draft → Aktif → Nonaktif.
- Preview Page hanya menampilkan Draft tersimpan; perubahan lokal harus disimpan atau preview dibatalkan.
- Delete menggunakan Trash, restore, dan permanent purge.
- SEO V1 disetujui: SEO Title/Meta Description otomatis dengan override, slug auto saat create dan editable, canonical/robots otomatis, Open Graph Title/Description inherited, OG Image manual, X Card mengikuti OG.
- Menambah FR-076/077, FR-080–086, FR-090–095, NFR-011–013; acceptance AC-060–067 dan AC-NFR-008–010; test register bertambah menjadi 75 test case.
- Menyelaraskan ERD, lifecycle, workflow, sequence, security, layout, UI/UX, glossary, Master, README, roadmap, dan Reference Inventory.
- Mengoreksi dukungan toolchain: PHPUnit 11.5.x hanya Life Support untuk PHP 8.2; PHP 8.2 berakhir security support 31 Desember 2026; PHP 8.4.1+/PHPUnit 13.5.x adalah jalur upgrade jangka lanjut.


## 2026-12-22 — Verifikasi fondasi aplikasi
- Memperbaiki decoding JSON pada feature test endpoint health dan menghapus konfigurasi coverage PHPUnit yang memicu warning ketika Xdebug tidak tersedia.
- Verifikasi pengguna: Composer valid; PHPUnit **6 tests / 9 assertions / 0 failure / 0 warning** pada PHP 8.2.12.
- GitHub Actions commit `0fa59ad` selesai dengan kesimpulan **success**.
- Working tree lokal dilaporkan bersih setelah fast-forward pull.


## 2026-12-22 — Tahap 7.2: Fondasi Identity V1
- Menambahkan SQL identity schema dan baseline roles/permissions tanpa membuat akun default.
- Menambahkan login/logout, session-backed AuthService, database-backed PermissionService, auth/permission filters, serta protected /admin route.
- Menambahkan throttling login berbasis identitas dan alamat IP, pengaturan cookie session, halaman login, dan halaman awal pengelola.
- Menambahkan feature tests untuk login page dan akses /admin tanpa autentikasi.
- Menambahkan panduan provisioning Administrator Sistem pertama dengan password hash yang dibuat lokal.
- SQL belum dijalankan dan test baru menunggu verifikasi lokal/CI; tidak mengklaim schema atau autentikasi telah lulus runtime.


## 2026-12-22 — Verifikasi CI Identity
- Memperbaiki route filter management menjadi array alias terpisah setelah CI menemukan format string gabungan tidak dikenali.
- GitHub Actions run #43 success pada PHP 8.2.37 dan PHP 8.4.29.
- Kedua runtime: 8 tests / 14 assertions lulus; Composer validation dan install lockfile berhasil.
- Verifikasi lokal dan eksekusi SQL tetap menunggu pemilik.


## 2026-12-25 — Kompatibilitas SQL Identity V1 dengan MariaDB
- Mengganti collation MySQL-only `utf8mb4_0900_ai_ci` dengan `utf8mb4_unicode_ci` pada seluruh tabel Identity setelah import phpMyAdmin pengguna gagal dengan error `#1273`.
- Memperbarui panduan SQL agar menyebut dukungan collation untuk MySQL 8.4 dan MariaDB.
- Eksekusi ulang pada database lokal masih menunggu; tidak mengklaim schema aktif atau login terverifikasi.


## 2026-12-25 — Penegasan lingkungan pengembangan lokal
- Master Dokumen Utama kini menyebut XAMPP Control Panel v3.3.0 dan PHP 8.2.12 secara terpisah sebagai baseline lokal CMS LT.
- Memperbaiki ringkasan status implementasi Identity agar sesuai kondisi repository terkini.
- Versi MySQL/MariaDB lokal tetap ditandai belum diverifikasi; tidak disimpulkan dari versi XAMPP.


## 2026-12-25 — Konfirmasi MariaDB lokal
- Mencatat hasil `SELECT VERSION()` pengguna: MariaDB 10.4.32 pada XAMPP Control Panel v3.3.0 / PHP 8.2.12.
- Memisahkan versi database lokal dari baseline rancangan/target production MySQL 8.4 LTS.
- Status import ulang SQL Identity tetap menunggu bukti hasil eksekusi.


## 2026-12-25 — Verifikasi manual Identity V1 pada lingkungan lokal
- Pengguna berhasil login dan membuka halaman `/index.php/admin`; halaman menampilkan Area Pengelola dan nama akun FajriAR.
- Login, pembentukan/pemulihan sesi, dan pemeriksaan permission untuk akses dashboard dasar terverifikasi secara manual pada lingkungan lokal.
- Tidak memperluas klaim ke fitur Identity lain yang belum diuji.


## 2026-12-25 — Manajemen Pengguna dan Hak Akses V1
- Menambahkan UI dan backend daftar/tambah/ubah akun, password reset oleh administrator, aktivasi/nonaktivasi, dan assignment satu role.
- Menambahkan matriks permission Pengelola Konten; permission administratif tetap dibatasi untuk Administrator Sistem, yang seluruh permission-nya dikunci aktif.
- Menambahkan proteksi server-side untuk setiap route dan aksi, guard akun sendiri, serta perlindungan Administrator Sistem aktif terakhir.
- Menambahkan test route terlindungi tanpa autentikasi.
- Tidak ada perubahan schema/database atau dependency.
- CI run #74 untuk commit implementasi terakhir masih queued saat pencatatan; verifikasi lokal menunggu pengguna.


## 2026-12-25 — Koreksi CI Manajemen Pengguna dan Hak Akses
- Run #74 menemukan ParseError pada namespace PermissionService di controller pengguna; kedua matrix gagal pada tahap PHPUnit, sedangkan Composer validation dan install berhasil.
- Memperbaiki import class dan pemanggilan PermissionService pada commit `82e751d`.
- CI run #79 untuk commit perbaikan sedang berjalan; status akhir belum tersedia.


## 2026-12-25 — CI Manajemen Pengguna dan Hak Akses lulus
- Setelah memperbaiki ParseError yang ditemukan run #74, GitHub Actions run #79 pada commit `82e751d` berhasil pada PHP 8.2.37 dan PHP 8.4.29.
- Masing-masing runtime: 9 tests / 20 assertions lulus; Composer validation dan install lockfile berhasil.
- Pengujian ini belum membuktikan alur CRUD dan perubahan permission terhadap database lokal.


## 2026-12-25 — Verifikasi pembuatan akun Pengelola Konten
- Pengguna berhasil membuat akun Operator-1 melalui Manajemen Pengguna.
- Daftar pengguna menampilkan akun dengan role Pengelola Konten dan status Aktif serta notifikasi sukses.
- Pembuatan akun dan assignment role terverifikasi secara manual; pengujian login akun baru dan permission masih menyusul.


## 2026-12-25 — Verifikasi role Pengelola Konten dan aktivasi akun
- Login akun Operator-1 berhasil.
- Menu Manajemen Pengguna/Hak Akses tidak ditampilkan pada akun Pengelola Konten.
- Aktivasi dan nonaktivasi akun melalui Administrator Sistem berhasil.
- Ketiga skenario dikonfirmasi pengguna pada lingkungan lokal.


## 2026-12-25 — Audit Log V1
- Menambahkan SQL langsung untuk tabel audit_logs melalui `database/sql/002_audit_log.sql`.
- Menambahkan pencatatan autentikasi, logout, pembuatan/perubahan akun, perubahan status akun, perubahan role, dan perubahan permission.
- Menambahkan halaman Audit Log yang dilindungi permission `audit.view`, dengan filter event/pelaku dan batas 200 catatan terbaru.
- Metadata tidak menyimpan password/hash; tidak ada Migration/Seeder atau penghapusan data lama.
- SQL dan CI masih menunggu verifikasi.


## 2026-12-25 — CI Audit Log V1 lulus
- GitHub Actions run #105 pada commit `efc15cbc` berhasil pada PHP 8.2.37 dan PHP 8.4.29.
- Kedua runtime: 9 tests / 22 assertions lulus.
- SQL 002 dan verifikasi pencatatan event di database lokal masih menunggu.


## 2026-12-25 — Penyesuaian Audit Log
- Menetapkan timestamp audit eksplisit UTC.
- Memperbaiki deteksi perubahan email kosong agar tidak menghasilkan false positive.
- CI untuk commit koreksi terakhir masih menunggu.


## 2026-12-25 — Perbaikan logout saat tabel Audit Log belum tersedia
- Akar masalah: `Auth::logout()` menulis event `auth.logout` sebelum menghapus sesi; `AuditLogger` melempar exception ketika tabel `audit_logs` belum dibuat melalui SQL 002. Akibatnya proses logout terhenti.
- Perbaikan: kegagalan penyimpanan audit kini ditangani di dalam `AuditLogger` dan dicatat ke application log; kegagalan audit tidak boleh menggagalkan login/logout maupun operasi akun. Logout tetap menghapus sesi dan mengarahkan pengguna ke halaman login.
- Menambahkan feature/unit-level regression test pada kondisi tabel audit tidak tersedia.
- Perubahan kode: `a136a20`, `ee44052`, `109ba6d`.
- CI untuk commit pengujian terakhir masih menunggu. SQL 002 tetap perlu dijalankan agar event audit tersimpan; penanganan error hanya memastikan fitur autentikasi tidak rusak ketika tabel belum ada.


## 2026-12-25 — Analisis dan perbaikan Audit Log yang belum memiliki tabel
- Akar error 1146 terkonfirmasi dari source: halaman `Audit::index()` langsung melakukan query ke `audit_logs` tanpa memeriksa keberadaan tabel. AuditLogger sudah menangani kegagalan INSERT agar tidak mengganggu logout, tetapi halaman pembaca belum memiliki fallback. Karena SQL 002 belum dijalankan pada database lokal, halaman Audit Log tetap melempar exception.
- Perbaikan: controller memeriksa `tableExists('audit_logs')` sebelum query. Jika belum ada, halaman menampilkan instruksi menjalankan `database/sql/002_audit_log.sql` pada database `cms_lt`, bukan exception.
- Pemeriksaan tambahan menemukan format waktu `gmdate('Y-m-d H:i:s.v')` tidak menghasilkan pecahan milidetik yang benar karena `gmdate()` tidak mendukung token `v`. Diganti dengan `DateTimeImmutable` UTC dan format milidetik.
- Commit: `5965b73`, `3040672`, `54ae1b2`, `d1280f7`.
- Tetap diperlukan eksekusi SQL 002 oleh pemilik. Tanpa tabel, halaman akan menampilkan setup notice dan pencatatan event tidak tersimpan (kegagalan ditulis ke application log).
- CI terbaru masih perlu diperiksa; verifikasi runtime lokal menunggu pull dan uji pemilik.


### Hasil perbaikan loop error Audit Log — 25 Desember 2026
- Akar penyebab dipastikan: tabel `audit_logs` belum ada karena SQL `database/sql/002_audit_log.sql` belum dijalankan pada database lokal. Writer sudah dibuat fail-safe untuk tidak memblokir logout; reader `Audit::index()` sebelumnya masih query langsung dan memicu error 1146.
- Reader kini memeriksa keberadaan tabel dan menampilkan instruksi setup SQL jika belum tersedia.
- Format timestamp audit diperbaiki menggunakan `DateTimeImmutable` UTC agar token milidetik valid untuk kolom DATETIME(3).
- Regression test diperbaiki agar kompatibel PHPUnit 10.5.
- CI run #135 pada commit `54bb1a768d6c618278aa85fdb0aa1c78aac7252a`: **success**, PHP 8.2.37 dan 8.4.29 masing-masing **10 tests / 23 assertions**.
- Sisa tindakan yang wajib dilakukan di lokal: jalankan SQL 002 pada database `cms_lt`; sampai itu dilakukan, UI akan aman menampilkan pesan setup tetapi event audit tidak tersimpan.


## 2026-12-25 — Verifikasi lokal Audit Log dan Hak Akses
- Pemilik mengonfirmasi Audit Log sudah dapat dibuka setelah tabel `audit_logs` dibuat pada database `cms_lt`.
- Screenshot halaman Audit Log memperlihatkan event `auth.login_success` dan `auth.logout` oleh pengguna FajriAR, lengkap dengan waktu UTC, objek user, ringkasan, dan IP lokal.
- Screenshot halaman Hak Akses memperlihatkan matriks permission role Administrator Sistem dan Pengelola Konten; permission administratif seperti accounts/roles/audit dibatasi dari Pengelola Konten, sedangkan permission konten diberikan sesuai konfigurasi yang terlihat.
- Pemilik juga menunjukkan hasil SQL `SHOW TABLES LIKE 'audit_logs'` yang mengonfirmasi tabel tersedia. Hasil `COUNT(*)` pada tangkapan SQL tersebut tercatat 0; tangkapan layar Audit Log yang ditunjukkan kemudian sudah menampilkan dua event autentikasi. Angka hitung nol diperlakukan sebagai hasil pada waktu eksekusi query, bukan disamakan dengan tangkapan layar yang lebih baru.
- Status: Audit Log berhasil diaktifkan dan halaman pembacanya terverifikasi manual. Pemeriksaan konsistensi seluruh jenis event dan permission endpoint tetap dapat dilanjutkan saat modul terkait diimplementasikan.


## 2026-12-25 — Page Manager V1 (fondasi metadata)
- Menambahkan SQL 003 dan tabel metadata halaman tanpa seed konten dummy.
- Menambahkan UI daftar halaman/Trash, tambah/ubah metadata, slug otomatis dan validasi unik, SEO title/description override.
- Menambahkan Draft/Terbit, publish/unpublish, Trash/restore, audit event, dan permission server-side.
- Page Editor, blok, preview, renderer publik, OG image, purge permanen, dan integrasi Navigation belum termasuk perubahan ini.
- Menambahkan test route terlindungi; SQL lokal dan CI final masih menunggu.


## 2026-12-25 — Verifikasi SQL Page Manager V1
- Pemilik menjalankan `database/sql/003_pages_schema.sql` pada database lokal `cms_lt` melalui phpMyAdmin.
- Hasil eksekusi menunjukkan `CREATE TABLE` berhasil dan verifikasi `SHOW TABLES LIKE 'pages'` mengembalikan tabel `pages`.
- `SELECT COUNT(*) AS pages_count FROM pages` menghasilkan 0. Ini adalah kondisi awal yang diharapkan karena SQL tidak memasukkan konten dummy; belum ada halaman yang dibuat.
- CI untuk koreksi slug dan reserved route terakhir, commit `de2cbb9` (run #160), **success**. CI #159/#158 juga success.
- Status: schema Pages terverifikasi tersedia pada database lokal. Langkah berikutnya adalah uji UI CRUD, validasi slug, publish/unpublish, Trash/restore, serta pemeriksaan Audit Log untuk setiap event. Page Manager belum accepted sampai skenario tersebut diuji.


## 2026-12-25 — Verifikasi pembuatan halaman pertama
- Pemilik mengonfirmasi berhasil membuat halaman melalui Page Manager V1 dan mengirim screenshot daftar halaman.
- Bukti UI memperlihatkan notifikasi “Halaman Draft berhasil dibuat.” serta satu record **Beranda**, slug `beranda`, status **Draft**, dengan aksi Ubah, Terbitkan, dan Trash.
- Ini memverifikasi alur create dan pembacaan daftar halaman terhadap database lokal. Belum memverifikasi update, publish/unpublish, Trash/restore, validasi slug duplikat, maupun event Page Manager di Audit Log.


## 2026-12-25 — Verifikasi update metadata halaman
- Pemilik mengonfirmasi perubahan metadata halaman berhasil disimpan melalui Page Manager V1.
- Screenshot daftar halaman memperlihatkan notifikasi “Metadata halaman berhasil diperbarui.”; judul berubah dari **Beranda** menjadi **Home**, slug tetap `beranda`, status tetap **Draft**, dan waktu pembaruan berubah.
- Ini memverifikasi alur update metadata serta bahwa perubahan judul tidak otomatis mengubah slug yang sudah tersimpan, sesuai keputusan desain.
- Belum memverifikasi publish/unpublish, Trash/restore, validasi slug duplikat, dan event halaman di Audit Log.


## 2026-12-25 — Verifikasi publish dan unpublish halaman
- Pemilik mengirim dua screenshot berurutan untuk halaman **Home** dengan slug `beranda`.
- Screenshot pertama menampilkan notifikasi “Halaman berhasil diterbitkan.” dan status **Terbit**.
- Screenshot kedua menampilkan notifikasi “Halaman ditarik menjadi Draft.” dan status kembali **Draft**.
- Waktu pembaruan berubah sesuai masing-masing aksi. Ini memverifikasi alur publish/unpublish pada UI dan perubahan status halaman.
- Event Audit Log `page.published` dan `page.unpublished` belum diverifikasi melalui halaman Audit Log.
- Belum diuji: Trash/restore, validasi slug duplikat, serta perilaku URL publik karena public renderer belum dibangun.


## 2026-12-25 — Verifikasi Trash dan Restore Page Manager
- Pemilik mengonfirmasi aksi Trash dan Pulihkan pada halaman berstatus Draft sudah berfungsi di lingkungan lokal.
- Ini melengkapi verifikasi alur Page Manager yang telah dikonfirmasi: create Draft, update metadata, publish, unpublish, Trash, dan restore.
- Hal yang belum dikonfirmasi terpisah: validasi slug duplikat/reserved pada UI, event Page Manager di Audit Log, dan public rendering/preview (belum diimplementasikan).


## 2026-12-25 — Page Editor V1 foundation
- Added SQL 004 for page_blocks and Editor.js Page Editor route/view.
- Added CKEditor 5 rich-text custom block, transactional block persistence, audit event, and server-side HTML sanitizer.
- Added sanitizer regression tests. Editor libraries are pinned to Editor.js 2.31.0 and CKEditor 5 49.3.2 via official CDNs.
- CKEditor Cloud license key remains an environment prerequisite; SQL 004 and local end-to-end verification remain pending.


### Validasi CI Page Editor — 25 Desember 2026
- GitHub Actions run #191 pada commit `8e8613163e6b0c75042c99c12dd05737bbbacdb9`: **success** pada PHP 8.2 dan PHP 8.4, masing-masing **12 tests / 40 assertions**.
- Setelah itu ditambahkan test pemuatan class controller PageEditor pada commit `fe18d94`; CI run #198 masih queued saat catatan ini dibuat.
- Hasil CI tersebut belum menggantikan verifikasi SQL 004 dan pengujian browser lokal.


## 2026-12-25 — Diagnosis dan koreksi inisialisasi CKEditor
- Screenshot pengguna memperlihatkan Editor.js dan tombol Tambah Teks Kaya telah tampil, tetapi custom tool gagal saat membuat instance CKEditor.
- Pemeriksaan source menemukan pemanggilan `CKEDITOR.ClassicEditor.create(...)` dan referensi plugin sebagai properti `CKEDITOR.*`. Pola ini tidak sesuai contoh resmi CDN CKEditor 5 v49.3.2 yang mengekspor `ClassicEditor` dan plugin melalui destructuring dari global `CKEDITOR`, lalu memanggil `ClassicEditor.create({ attachTo, licenseKey, plugins, toolbar })`.
- Memperbaiki inisialisasi sesuai API resmi tersebut pada `app/Views/pages/editor.php`; pesan error kini juga menampilkan pesan runtime dari exception agar diagnosis berikutnya tidak menebak.
- Commit koreksi: `768d57e9f50caa13bdbcb6b7f09823da38b99506`. CI run #205 queued saat catatan dibuat. Belum ada bukti browser lokal setelah koreksi; menunggu pengguna pull dan reload.
- Rujukan API resmi: https://ckeditor.com/docs/ckeditor5/latest/getting-started/installation/cloud/quick-start.html


## 2026-12-25 — CKEditor source-element attachment fix
- Pengguna mengonfirmasi error `editor-source-element-not-attached` muncul tepat setelah menekan tombol **+ Tambah Teks Kaya**.
- Penyebab sesuai lifecycle Editor.js: `render()` mengembalikan node blok sebelum Editor.js memasangnya ke DOM, sementara CKEditor langsung diinisialisasi pada node tersebut.
- Perbaikan: tunda `ClassicEditor.create()` satu animation frame dan pastikan elemen mount sudah `isConnected` sebelum inisialisasi. Jika belum terpasang, tampilkan error spesifik.
- Commit kode: `674f381509c25e8b5701cac3872e9541e307e171`. CI run #210 queued saat catatan dibuat. Verifikasi browser lokal setelah pull masih diperlukan.


## 2026-12-25 — CKEditor settings dan Rich Text
- Added SQL 005 system_settings and an Administrator Sistem-only settings page to set, replace, or clear the CKEditor license key.
- Page Editor reads the key from the database; the UI does not reveal the stored key and Audit Log excludes its value.
- Renamed the visible add-block action and Editor.js toolbox to Rich Text. Internal block type remains `richText`.
- SQL 005 and local settings/editor browser verification remain pending.


## 2026-12-25 — Keputusan Pengaturan CMS terpusat
- `/admin/settings` ditetapkan sebagai pusat pengaturan CMS yang dapat diperluas untuk konfigurasi berikutnya, termasuk nama sekolah/identitas madrasah.
- Saat ini halaman baru mengelola CKEditor license key. Field identitas sekolah belum diimplementasikan.


## 2026-12-25 — Management Shell dan Dashboard V1
- Mengimplementasikan shared management shell: sidebar permission-aware, topbar dengan identitas akun dan logout POST+CSRF, breadcrumb konteks, area konten, sidebar collapse desktop, dan drawer navigasi pada viewport <=900px. Reduced-motion dan focus-visible disediakan.
- Shell dipakai oleh Dashboard, Page Manager (termasuk form dan Trash), Manajemen Pengguna (termasuk form), Hak Akses, Audit Log, dan Pengaturan Sistem. Page Editor tetap memakai workspace khusus sesuai LYT-05.
- Sidebar hanya menampilkan modul yang route/permission-nya sudah tersedia dan diizinkan bagi akun aktif; modul Navigation, Objects, dan Media belum ditampilkan sebagai tautan mati karena belum diimplementasikan.
- Dashboard V1 membaca jumlah Page total/Draft/Terbit, akun aktif (hanya bila permission accounts.view), lima halaman terakhir diperbarui, dan enam aktivitas audit terakhir (hanya bila audit.view). Jika tabel belum ada atau belum ada data, tampilkan status/empty state jujur; tidak ada statistik dummy.
- Quick access dibatasi permission yang sama. Tidak ada perubahan schema atau Migration/Seeder.
- Regression test menambahkan pemeriksaan keberadaan controller Dashboard dan aset shell. CI run #254 gagal karena referensi class test ditulis dengan separator namespace ganda; diperbaiki pada commit `e5d5e436`. CI run #256 masih queued ketika catatan ini dibuat. CI run #253 (sebelum test tambahan) success; menunggu run terkini untuk validasi final.
- Status implementasi GitHub: kode shell dan dashboard sudah berada di `main`. Status browser lokal belum diverifikasi; pengguna perlu pull dan menguji Dashboard serta setiap modul yang sudah dibungkus shell.


## 2026-12-25 — Management Shell dan Dashboard V1 (CI dan status akhir)
- Shared shell dan dashboard sudah di-commit. Perubahan terakhir setelah baseline test menambahkan quick link **Buat Halaman** yang hanya tampil dengan permission `pages.create`.
- CI run #256 pada commit `e5d5e4362c816a16901b6279122e200ce290e679` lulus pada PHP 8.2 dan PHP 8.4, masing-masing 14 tests / 45 assertions. CI run #263 untuk perubahan quick link terbaru masih queued saat pembaruan ini dibuat.
- Pemilik perlu pull setelah CI #263 success dan memverifikasi dashboard serta shell pada desktop/mobile. Belum mengklaim visual acceptance.


## 2026-12-25 — Koreksi permission Dashboard V1
- CI run #263 lulus pada PHP 8.2 dan PHP 8.4, masing-masing 14 tests / 45 assertions.
- Pemeriksaan source setelah itu menemukan permission `pages.create` belum masuk daftar permission yang diteruskan ke Dashboard; akibatnya shortcut Buat Halaman tidak akan tampil walau user berhak. Konteks permission diperbaiki pada commit `e5c11a7` dan CI #268 menunggu hasil.


## 2026-12-25 — Hasil CI final Management Shell dan Dashboard V1
- CI run #268 pada commit `e5c11a7` **success**: PHP 8.2 dan PHP 8.4 masing-masing **14 tests / 45 assertions**.
- Perubahan Dashboard V1 yang sudah tervalidasi CI meliputi shared shell, permission-aware sidebar/quick links, shortcut Buat Halaman, data ringkasan aktual, dan responsive sidebar desktop/mobile.
- Dashboard V1 siap untuk verifikasi browser lokal. Belum ada klaim visual acceptance sampai pemilik menguji desktop dan mobile.


## 2026-12-25 — Konsistensi visual seluruh layar Management Shell
- Pemilik mengirim tiga screenshot desktop Dashboard, Manajemen Halaman, dan Manajemen Pengguna. Perbedaan yang tampak: halaman modul menampilkan brand box putih, item navigasi putih, padding/layout bergeser, serta breadcrumb ganda; Dashboard sendiri tampil dengan shell hijau yang benar.
- Akar masalah ditemukan pada view modul lama yang masih mengeluarkan dokumen HTML lengkap (`doctype/html/head/body`) beserta CSS global seperti `body`, `main`, `a`, dan `button`. View tersebut disisipkan ke dalam shared shell sehingga aturan globalnya menimpa tampilan sidebar, topbar, dan workspace.
- Memperbaiki Pages index/form, Users index/form/roles, Audit Log, dan Settings menjadi fragment view di dalam shared shell. CSS modul dipusatkan dan di-scope di `.admin-module`; shell menjadi satu-satunya pemilik layout global, body, sidebar, topbar, warna dasar, dan navigasi.
- Menghapus breadcrumb/brand modul dan tombol Dashboard yang redundan karena konteks sudah tersedia pada topbar/sidebar. Memperbarui deskripsi form Page agar sesuai kemampuan saat ini.
- Page Editor sengaja tetap memakai workspace mandiri sesuai spesifikasi LYT-05, bukan dibungkus ulang oleh shell umum.
- Validasi GitHub Actions run #296 pada commit `91a8631c308ac523ca10cb05b83c6c913b8b745e`: **success** pada PHP 8.2 dan PHP 8.4, masing-masing **14 tests / 45 assertions**. Run #294 untuk Hak Akses juga success pada kedua versi PHP.
- Status: perbaikan kode sudah di `main` dan CI lulus. Pemeriksaan screenshot/browser ulang setelah pengguna pull masih diperlukan untuk acceptance visual.


### UI consistency audit — 2026-12-25
- Audited all existing management and entry views; removed redundant helper copy and aligned shared form, alert, login, editor header, and empty-state presentation.
- Added a regression test for the shared-shell fragment contract. CI #324 and #325 passed on PHP 8.2 and 8.4 (15 tests, 78 assertions each).


### Hasil akhir pemeriksaan UI — 25 Desember 2026
- Perbaikan lanjutan: CSS Dashboard di-scope ke root .dashboard-module; ukuran input bersama mengecualikan hidden field; instruksi SEO fallback dan CKEditor license key dikoreksi agar sesuai perilaku sistem; Login dan Page Editor tidak lagi mengulang branding shell.
- CI run #336 pada commit e6e84bd113b512a83d6a488e409471d2590b422c **success** pada PHP 8.2 dan PHP 8.4, masing-masing **15 tests / 78 assertions**.
- CI #324/#325 juga success (15 tests / 78 assertions masing-masing). Pemeriksaan otomatis menjaga kontrak shared shell untuk seluruh view menu manajemen.
- Kode dan dokumentasi sudah berada di main. Langkah tersisa hanya sinkronisasi dan pemeriksaan visual browser lokal setelah pull; tidak ada klaim browser lokal telah diuji oleh assistant.


### Dashboard layout refinement — 25 Desember 2026
- Menata ulang panel Dashboard agar Aktivitas Terbaru menggunakan lebar penuh di bawah dua panel utama, bukan menyisakan setengah area kerja kosong.
- Daftar aktivitas disusun tiga kolom pada desktop, dua kolom pada tablet, dan satu kolom pada mobile. Panel Halaman Terakhir Diperbarui tidak lagi dipaksa setinggi panel Akses Cepat.
- Format waktu pembaruan halaman diringkas menjadi tanggal dan jam lokal aplikasi, tanpa pecahan detik yang tidak diperlukan.
- Perubahan kode: commit `558d62352498015a43539bcf0186166697f652cf`. CI run #340 pada commit `558d62352498015a43539bcf0186166697f652cf` **success** pada PHP 8.2 dan PHP 8.4, masing-masing **15 tests / 78 assertions**. Browser lokal belum diverifikasi.


## 2026-12-25 — Navigation Manager V1 foundation
- Added SQL 006 for navigation menu/submenu tables and initial protected management UI, routes, status, Trash/restore, parent selection, and order controls.
- Added Navigation Manager to the permission-aware shell and Dashboard quick access. No production navigation content was seeded.
- Drag-and-drop, public rendering, and permanent purge remain out of scope for this foundation.


## 2026-12-25 — Navigation tree persistence
- Added protected `POST /admin/navigation/tree` endpoint to validate complete Menu/Submenu membership and persist order plus submenu parent changes in one transaction.
- Local SQL 006 execution was confirmed by the owner; both navigation tables exist and are empty as expected.
- Drag-and-drop UI is not yet wired to the endpoint.


## 2026-12-25 — Navigation CI verification
- CI run #374 passed on PHP 8.2 and PHP 8.4: 15 tests / 96 assertions each.
- A test-harness mismatch (GET to POST route, then CSRF rejection) was corrected by removing the invalid POST feature test; no application CSRF policy was weakened.


## 2026-12-25 — Navigation drag-and-drop dan Public Renderer V1
- Wired SortableJS 1.15.6 to the protected navigation tree-save endpoint for menu ordering and cross-parent submenu moves; retained up/down controls as an alternative.
- Added published page routes and a responsive public page/navigation renderer with server-side Rich Text sanitization.
- No database changes or dummy content.

- Added a static controller-file assertion for public renderer wiring; the test no longer forces controller autoload in the isolated feature-test bootstrap.

- Fixed Navigation Manager save button: it is no longer gated by SortableJS drag callbacks; every submit serializes the current tree. CDN failure no longer disables the save action.


## 2026-12-25 — Object Library / Object Manager V1
- Menambahkan registry 14 jenis Object, schema SQL reusable Object Instance/Item, dan relasi Page Block–Object Instance.
- Menambahkan UI Object Library, konfigurasi JSON, lifecycle, Trash/restore/purge, permission route, sidebar, dan akses cepat Dashboard.
- Tidak membuat instance atau konten contoh. SQL 007 dan test runtime menunggu verifikasi.
- Integrasi placement di Page Editor dan public renderer per jenis belum termasuk unit ini.


## 2026-12-25 — Page Editor Object Placement V1
- Added SQL 008 to allow `objectReference` Page Blocks while reusing the SQL 007 placement relation.
- Added an Editor.js reusable-object tool that lists active instances, restores selected instance IDs, and submits placement references with the page document.
- Server-side save validates active/non-deleted instances and enabled object types, then replaces page blocks and placement references in one transaction. Public rendering resolves only active, non-deleted, enabled instances and escapes displayed values.
- Generic rendering baseline is present; dedicated per-type authoring schemas and advanced Google Drive/embed/chart/calendar integrations remain future work.
- SQL 008 and local browser acceptance are pending.

## 2026-12-25 — Page Editor Object Placement V1
- Menegaskan alur penempatan reusable Object melalui blok `objectReference` di Editor.js.
- Memperjelas pesan prasyarat SQL dan empty state ketika belum ada Object Aktif.
- Menambahkan skrip SQL 008 untuk constraint jenis Page Block; skrip tidak membuat instance atau konten.
- Status verifikasi runtime/browser masih menunggu pengujian lokal dan CI.

## 2026-12-25 — Page Editor Object Placement preview
- Menambahkan endpoint preview Object yang memeriksa lifecycle dan registry di server.
- Menampilkan preview reusable Object pada blok Editor.js dengan renderer yang sama seperti halaman publik.
- Menolak penyimpanan placement tanpa pilihan instance; menjaga operasi preview bersifat read-only.
- Belum menjalankan PHPUnit, CI, atau browser acceptance test.

- Koreksi namespace PHP pada pemanggilan PublicObjectRenderer di endpoint preview (commit `8ca6b5ef00fa8157793976899196691659b4e83f`).


## 2026-12-25 — Public Object Renderer per jenis
- Menambahkan presentasi khusus untuk seluruh 14 jenis Object, termasuk tabel data aksesibel untuk Datatable/Grafik.
- HTML Embed menggunakan RichTextSanitizer; output teks di-escape dan URL dibatasi ke HTTPS/path relatif satu-origin.
- Menambahkan regression test untuk registry 14 jenis, data tabular, sanitasi, URL berbahaya, konfigurasi invalid, dan jenis tak dikenal.
- Integrasi Google Drive, embed interaktif, dan grafik interaktif tetap belum tersedia; tidak ada simulasi provider.
- PHPUnit/CI dan browser acceptance belum dijalankan pada saat commit dokumentasi.


## 2026-12-25 — Koreksi regression test CTA Object
- Memperbaiki false positive pada assertion URL berbahaya: pemeriksaan kini menargetkan atribut `class="object-cta"`, bukan substring yang juga terdapat pada wrapper.
- Tidak ada perubahan perilaku aplikasi, schema, SQL, dependency, atau data.
- Pengujian ulang dan CI menunggu hasil.


## [Unreleased] — Object Configuration Editor
- Added type-specific structured configuration forms for all 14 reusable Object types.
- Added repeatable item editors, structured Datatable columns/rows, and Chart labels/series while retaining the existing `config_json` storage contract.
- Added a regression contract test for the configuration form. Provider integrations remain out of scope.


## 2026-12-25 — Fix Object affected-pages SQL query
- Fixed MariaDB syntax failure by moving `DISTINCT` from the Query Builder select string to `distinct()`.
- Added a regression contract test for `Objects::affectedPages()` query construction.
- No schema, SQL script, dependency, or data changes.
- Commits: `c6676b98eb13e48b57575b6c655cfb9cefdfcd10`, `e0a251441442aad9e4a12bb613d32fe4b39f3706`.
- Runtime/browser and PHPUnit/CI verification remain pending.

## 2026-12-25 — Object Authoring V1
- Menetapkan pola 1 Step untuk CTA Button, Embed Internal, Embed HTML; pola 2 Step untuk 11 jenis Object koleksi.
- Menambahkan Object Authoring Specification sebagai acuan tunggal field, workflow, validasi, penyimpanan, dan acceptance per jenis.
- Memperbarui Master, roadmap, FR, Data Rules, UI/UX, Layout, Workflow, IA, diagram activity/sequence/lifecycle, ADR-022, dan 13 test case Object Authoring.
- Tidak mengubah source aplikasi, schema, SQL, dependency, atau data. Implementasi dan acceptance authoring masih menunggu.

## 2026-12-25 — OA-01 Object Configuration Contract and Validator
- Added `ObjectConfigValidator` for all 14 registered Object types, with partial Draft validation and complete activation validation.
- Added server-side validation to Object save/activation; HTML Embed is sanitized before persistence and revalidated after sanitization.
- Added backward normalization for legacy Datatable column names/scalar columns and positional rows; retained legacy Google Drive folder URL key.
- Added validation for collection shape/limits, Datatable keys and rows, Chart numeric series, calendar dates, required activation content, and safe URL rules.
- Restored submitted configuration in the form after validation errors.
- Added unit and controller contract tests; registered TC-OBJ-025–030.
- No database schema, SQL, Migration, Seeder, dependency, or production data changes.
- CI initially exposed an exception namespace parse error and a pre-existing interpolated-variable assertion; both fixes were committed. Latest CI and local verification are pending.


## 2026-12-25 — OA-01 CI verification
- GitHub Actions run #521 passed on PHP 8.2.37 and PHP 8.4.29; each runtime reports 42 tests and 272 assertions.
- TC-OBJ-025–030 marked Pass based on the automated unit/contract evidence.
- Local XAMPP/PHP 8.2.12, MariaDB, browser, and manual activation checks remain pending.
- Test correction commit: d99f7c1825d5ce373e9163bbc8f64367c611f2df.

## 2026-12-25 — OA-02 Object Authoring Workspace
- Added one-step/two-step workspace navigation: Pengaturan Object and Kelola Data.
- Two-step create now persists a Draft before opening Kelola Data; no activation or Page placement is performed automatically.
- Workspace saves merge submitted step fields with stored configuration; added config_version checks and conditional update to reject stale writes.
- Added unsaved-change warning for navigation/unload and dirty tracking for repeater add/remove.
- Added workspace contract tests and TC-OBJ-031–035.
- No schema, SQL, Migration, Seeder, dependency, or production data changes.
- CI and local browser verification pending.

## 2026-12-25 — OA-02 CI verification
- GitHub Actions run #545 passed on PHP 8.2.37 and PHP 8.4.29; each runtime reports 47 tests and 289 assertions.
- TC-OBJ-031–035 marked Pass based on the automated unit/contract suite.
- Browser verification of workspace navigation, partial saves, and unsaved-change prompts remains pending.
- CI evidence: https://github.com/Al-Faroz/CMS_LT/actions/runs/51788607002

## 2026-12-25 — OA-03 Datatable authoring
- Replaced TAB-position row editing with stable-key column definitions and an editable data grid.
- Added column add/reorder, stable-key rename with explicit confirmation/value remapping, and remove with explicit confirmation/value removal.
- Added row create, inline cell edit, delete, and accessible up/down reorder controls.
- Added Datatable contract coverage and TC-OBJ-036–039.
- CI run #555 passed: PHP 8.2.37 and 8.4.29, each 51 tests / 307 assertions.
- Local browser/MariaDB acceptance remains pending; no schema/SQL/Migration/Seeder/dependency/data changes.


## 2026-12-25 — OA-03 local verification and OA-04 data collections
- Owner confirmed local OA-03 suite: PHP 8.2.12 / PHPUnit 10.5.67, 51 tests / 308 assertions — OK.
- Implemented structured data workspace for Chart labels and numeric series, including add/remove/reorder and positional value alignment.
- Added structured item CRUD and accessible up/down ordering for Statistic, Calendar, FAQ, Announcement, Testimonial, and Card Collection.
- Added `tests/unit/DataCollectionsWorkspaceContractTest.php`; CI verification is pending.
- No schema, SQL, Migration, Seeder, dependency, or production data changes. No provider or interactive chart integration is implied.


## 2026-12-25 — OA-04 local verification and OA-05 external collections
- Owner confirmed OA-04 local suite: PHP 8.2.12 / PHPUnit 10.5.67, 54 tests / 330 assertions — OK.
- Added structured Google Drive Album manual photo entries (`image_url`, `caption`) while retaining folder URL as a reference only.
- Added Document Library item editor (`title`, `description`, `url`) and Video Gallery item editor (`title`, `description`, `video_url`).
- External collection items support add/edit/delete confirmation and accessible up/down ordering; payload remains `config_json.items`.
- Explicitly documented provider boundaries: no Drive folder sync, Media Library upload, provider validation, or automatic video embed.
- Added `tests/unit/ExternalCollectionsWorkspaceContractTest.php`; CI verification pending.
- No schema, SQL, Migration, Seeder, dependency, or production data changes.


## 2026-12-25 — OA-06 single-step object authoring
- Added dedicated one-screen authoring guidance and fields for CTA Button, Internal Embed, and HTML Embed.
- Added basic client-side required-content checks; server-side `ObjectConfigValidator` remains authoritative.
- Internal Embed guidance documents same-origin relative paths or HTTPS; HTML Embed continues through existing `RichTextSanitizer` before persistence.
- Confirmed the three types remain one-step and do not display the two-step workspace navigation.
- Added `tests/unit/SingleStepObjectWorkspaceContractTest.php`; CI verification pending.
- No schema, SQL, Migration, Seeder, dependency, or production data changes.


## 2026-12-25 — OA-07 preview, renderer hardening, and regression
- Reviewed the existing read-only Object preview endpoint and route permission; preview is active-only and uses the same `PublicObjectRenderer` as public pages.
- Hardened renderer URL handling: only valid HTTPS URLs with a host or same-origin relative paths are rendered; reject protocol-relative URLs, unsafe schemes, control/whitespace/backslash characters, malformed hosts, and embedded credentials.
- Added `rel=\"noopener noreferrer\"` to rendered action links.
- Expanded `PublicObjectRendererTest` for structured collection output and unsafe URL rejection; added `ObjectPreviewContractTest` for read-only, permission-gated, active-only preview.
- Existing audit logging remains in Object and Page Editor write flows; no duplicate events added.
- No dedicated public Object/Page cache layer was found in the reviewed path, so no cache invalidation is claimed or introduced.
- Browser keyboard, screen-reader, responsive and visual acceptance remain pending. No schema, SQL, Migration, Seeder, dependency, or production data changes.


## 2026-12-25 — OA-07 regression test correction
- Fixed `ObjectPreviewContractTest` assertion to search for the literal `$html` token instead of interpolating an undefined PHP variable.
- Root cause was a double-quoted test expectation; production preview controller was not implicated by this error.
- Local PHPUnit and CI rerun evidence is pending; OA-07 acceptance remains open.


## 2026-12-25 — OA-07 automated verification passed
- Owner confirmed local PHP 8.2.12 / PHPUnit 10.5.67: 66 tests / 398 assertions — OK.
- GitHub Actions run #610 passed on PHP 8.2 and PHP 8.4: https://github.com/Al-Faroz/CMS_LT/actions/runs/51790764629.
- TC-OBJ-052–056 marked Pass; TC-OBJ-057 remains Not Run pending browser accessibility/responsive/visual acceptance.
### 2026-12-25 — Object Workspace runtime fix
- Fixed a missing closing brace in the shared `render()` JavaScript function in `app/Views/objects/form.php`. The parse error prevented all Object authoring editors from initializing; the Kelola Data screen therefore showed only its navigation/actions with an empty editor area.
- No database schema, SQL, migration, seeder, dependency, or production data changes.
- CI and browser regression verification are pending.

### 2026-12-25 — Object Workspace JavaScript parse correction
- Corrected an extra closing brace at the end of the external collection defs object in app/Views/objects/form.php. The extra brace prematurely closed the collection branch and caused a syntax error at the following else.
- Verified the inline JavaScript parses successfully after substituting the three PHP-generated constants for parse-checking.
- Added a regression contract in ObjectWorkspaceContractTest for the schema terminator.
- Source commit: c1f06c538b0d8c9184fdfb18c6a71b6228d7e141; test commit: 4745e3b57814c3c0e7cbbcd912822160d2286eae.
- PHPUnit, CI and browser acceptance after this correction remain pending.


### 2026-12-25 — Object Workspace CI verification
- GitHub Actions run #623 passed on PHP 8.2 and PHP 8.4 for the schema-closure regression test: https://github.com/Al-Faroz/CMS_LT/actions/runs/51792198492.
- JavaScript parse check passed. Browser acceptance remains pending.


### 2026-12-25 — Datatable legacy configuration compatibility
- Normalize missing, malformed, or non-canonical Datatable column keys into unique stable keys before workspace rendering and server validation.
- Remap existing associative and positional row values to the normalized keys to preserve existing content.
- Added regression tests for legacy label-only columns, malformed keys, unique-key generation, and row-value remapping.
- CI #638 passed on PHP 8.2 and PHP 8.4: 69 tests / 407 assertions each. Browser acceptance remains pending.


## 2026-12-25 — Audit kesenjangan Object Authoring
- Menambahkan matriks audit statis 14 Object yang membandingkan kontrak spesifikasi dengan source form, validator, controller, renderer, dan tests.
- Mencatat kesenjangan field per jenis serta batas fitur provider/keputusan yang belum ditetapkan.
- Tidak mengubah aplikasi, schema, SQL, dependency, atau data.


## 2026-12-25 — Object Workspace: konfirmasi penghapusan
- Hapus baris Datatable dan hapus item pada repeater pengaturan generik kini meminta konfirmasi sesuai kontrak UX OA.
- Regression contract untuk hapus baris Datatable ditambahkan. CI/browser acceptance pascaperubahan menunggu.


## 2026-12-25 — Statistik dan Kalender
- Menambahkan pengaturan dan metadata Statistik (format angka, satuan, sumber metrik) serta preferensi Kalender (zona waktu, format tanggal, waktu selesai).
- Renderer Statistik menampilkan satuan/sumber; renderer Kalender memakai format tanggal yang disimpan dan menampilkan waktu selesai.
- Validasi dan regression tests diperluas. CI #660 menunggu hasil.


## 2026-12-25 — Koreksi CI renderer Kalender
- Memperbaiki namespace PHP yang tertulis dengan backslash ganda pada renderer Kalender setelah terdeteksi oleh CI #660.
- Commit koreksi: `83eed7bc6d3b760a81fda2a09adae21b89527203`. CI #665 menunggu hasil.


## 2026-12-25 — Object Authoring: tanggal Pengumuman
- Menambahkan field tanggal opsional pada item Pengumuman, validasi tanggal server-side, dan render semantik `<time>`.
- Regression test validator dan renderer ditambahkan; hasil CI untuk commit ini menunggu.


## 2026-12-25 — Object Authoring: no synthetic chart values
- Editor Grafik tidak lagi membuat angka nol otomatis pada baris data baru; field dibiarkan kosong sampai diisi dengan nilai aktual.
- Regression contract ditambahkan. CI menunggu hasil.


## 2026-12-25 — Object Authoring: calendar range validation
- Kalender kini menolak waktu selesai yang lebih awal daripada waktu mulai; regression tests untuk rentang waktu ditambahkan.
- CI pascaperubahan menunggu.


## 2026-12-25 — Object Authoring: calendar end date formatting
- Format tanggal Kalender sekarang konsisten untuk waktu mulai dan selesai; metadata `datetime` tetap memakai ISO original.
- Regression test diperbarui; CI menunggu.


## 2026-12-25 — Object Authoring: strict calendar datetime validation
- Kalender kini memvalidasi komponen jam dan offset ISO selain tanggal; regression test ditambahkan untuk nilai tidak valid dan valid.
- CI menunggu.


## 2026-12-25 — Object Authoring: statistic source requirement
- Sumber/definisi metrik Statistik diwajibkan saat aktivasi, tanpa menghalangi penyimpanan Draft parsial. Regression test ditambahkan.
- CI menunggu.


## 2026-12-25 — Object Authoring CI evidence
- CI #689, #704, dan #711 sukses pada PHP 8.2 dan PHP 8.4.
- Run #711: 80 tests / 451 assertions per runtime.
- Test Case Register membedakan hasil automated contract dari browser acceptance; TC-OBJ-040–051 tetap Not Run untuk browser.


## 2026-12-25 — CI #721
- Verifikasi ulang branch `main` setelah pembaruan dokumentasi: PHP 8.2 dan PHP 8.4 Pass.


## 2026-12-25 — Object Authoring regression traceability
- Menambahkan TC-OBJ-060–063; total Test Case Register kini 107 skenario.


## 2026-12-25 — CI #727
- Test suite setelah penambahan empat regression case Object Authoring: 80 tests / 451 assertions, PHP 8.2 dan 8.4 Pass.


## 2026-12-25 — CI #736
- CI setelah penambahan dan pembaruan traceability: PHP 8.2/8.4 Pass.


## 2026-12-26
- Fix Object authoring: konfigurasi awal kosong kini diperlakukan sebagai JSON object, bukan Array, agar pembuatan instance baru menyimpan field konfigurasi dengan benar.
- Menambahkan regression contract untuk mencegah payload konfigurasi baru kembali menjadi JSON list.


## 2026-12-26 — Rencana remediasi Object dan koreksi konsep Pengumuman
- Menambahkan `docs/OBJECT_IMPLEMENTATION_REMEDIATION_PLAN.md` sebagai rencana kerja aktif.
- Menegaskan Pengumuman sebagai Popup/Modal, bukan Post/daftar berita; pelaksanaannya paling akhir setelah 13 Object lain dan integrasi/acceptance-nya.
- Menyelaraskan Master, Object Authoring Specification, Functional Requirements, aturan kerja, roadmap, dan Test Case Register.
- Baseline CI pada main commit `e7881424b36fe05e1e223c7d2b7ffcfaca489763`: run #749 dan #750 gagal pada dua assertion test yang masih mengharapkan pola clone konfigurasi lama. Tidak mengklaim CI lulus.


## 2026-12-26 — Baseline audit 14 Object
- Menambahkan `docs/audits/OBJECT_REMEDIATION_BASELINE_2026-12-26.md` dengan matriks source, bug, gap, keputusan, dan TBD per Object.
- CI #751 lulus pada PHP 8.2 dan PHP 8.4 (81 tests / 454 assertions per runtime).
- Browser/provider acceptance belum diklaim.


## 2026-12-26 — Tahap 1.1: konsistensi lifecycle Object
- Status transition, Trash, dan Restore memakai optimistic concurrency (status + deleted state + config_version), menaikkan config_version, dan mengikat mutasi serta Audit Event dalam satu transaksi.
- Save konfigurasi menolak Object yang sudah berada di Trash.
- Menambahkan regression contract `ObjectLifecycleConcurrencyContractTest`.
- Tidak ada perubahan schema/database/SQL/Migration/Seeder/dependency/data.


## 2026-12-26 — Koreksi regression assertion JSON workspace
- Menyelaraskan dua contract assertion lama dari pola clone JSON ke object spread yang benar-benar digunakan source saat ini.
- Pemicu: CI #753/#754 gagal hanya pada dua assertion source contract tersebut (81 tests / 452 assertions).


### Koreksi test lifecycle
- Memperbaiki syntax error PHP pada expected string `ObjectLifecycleConcurrencyContractTest` yang disebabkan interpolasi variabel array. Kode aplikasi tidak berubah.


### Koreksi kedua regression test lifecycle
- Expected source fragment pada `ObjectLifecycleConcurrencyContractTest` kini memakai nowdoc agar tidak memicu interpolasi atau parse error PHP.


## 2026-12-26 — CI #758: Tahap 1.1 automated verification
- PHP 8.2 dan PHP 8.4 Pass; masing-masing 85 tests / 488 assertions.
- Kontrak lifecycle Object dan assertion konfigurasi workspace sudah terverifikasi otomatis.
- Browser dan MariaDB concurrency acceptance tetap belum dilakukan.


## 2026-12-26 — Tahap 1.2: atomic Create dan Audit Object

- Membuat Create Object Instance Draft dan event audit dalam satu transaksi.
- Menambahkan mode fail-closed pada AuditLogger untuk memicu rollback jika insert audit gagal.
- Menerapkan mode ketat pada seluruh event mutasi Object dan memperketat pemeriksaan purge.
- Menambahkan regression contract untuk atomic create/audit.
- Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data.


## 2026-12-26 — CI #771: atomic Create dan Audit Object

- PHP 8.2 dan PHP 8.4 Pass; masing-masing 89 tests / 513 assertions.
- Verifikasi otomatis mencakup create/audit fail-closed, keenam event mutasi Object, dan purge.
- Bukti masih berupa unit/source contract; uji transaksi dan kegagalan audit langsung pada MariaDB belum dilakukan.
- Koreksi sintaks namespace exception yang ditemukan CI #769/#770 sudah diperbaiki sebelum run #771.


## 2026-12-26 — Unit 1.3: verifikasi hasil transaksi Object

- Menambahkan pemeriksaan `transStatus()` dan hasil `transCommit()` pada Create, Update, perubahan status, Trash, Restore, dan Purge.
- Menambahkan regression contract untuk seluruh enam jalur mutasi.
- PHPUnit lokal Unit 1.2: PHP 8.2.12, 89 tests / 514 assertions — Pass. CI Unit 1.3 menunggu.


## 2026-12-26 — CI #787: Unit 1.3 transaction outcomes

- PHP 8.2 dan PHP 8.4 Pass; masing-masing 90 tests / 515 assertions.
- TC-OBJ-075 terverifikasi pada level source/contract.
- Pengujian MariaDB transaction failure dan browser acceptance masih pending.
## 2026-12-26 — Unit 1.4: pemeriksaan awal transaksi Object

- Enam jalur mutasi Object kini memeriksa hasil `transBegin()` dan berhenti jika transaksi gagal dimulai.
- Regression contract baru mencakup keenam jalur mutasi.
- Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data.
- PHPUnit lokal pemilik sebelum Unit 1.4: 90 tests / 516 assertions — Pass; CI pascaperubahan menunggu.
## 2026-12-26 — Unit 1.5: Audit menggunakan koneksi transaksi Object

- AuditLogger menerima koneksi database eksplisit opsional.
- Keenam operasi mutasi Object mengirim koneksi transaksi aktif ke AuditLogger.
- Menambahkan regression contract untuk koneksi Audit yang sama.
- PHPUnit lokal Unit 1.4: 91 tests / 517 assertions — Pass; verifikasi Unit 1.5 menunggu.

## 2026-12-26 — Unit 1.5 verified; Unit 1.6 permission contract coverage

- Unit 1.5: PHPUnit lokal 92 tests / 520 assertions — Pass; CI #813 PHP 8.2/8.4 success.
- Unit 1.6: menambahkan automated contract test untuk permission pada seluruh endpoint Object, RequirePermission, dan PermissionService.
- Tidak ada perubahan runtime permission, database, SQL, Migration, Seeder, dependency, atau data.

## 2026-12-26 — Unit 1.6 permission contract CI

- CI #815 lulus pada PHP 8.2 dan PHP 8.4, masing-masing 95 tests / 538 assertions.
- TC-OBJ-078 ditandai Pass untuk automated source/contract coverage.
- HTTP authorization integration test masih diperlukan.

## 2026-12-26 — Unit 1.7 Object input preservation

- Menambahkan regression contract untuk seluruh 14 jalur redirect balik pada save dan pemulihan input form.
- Tidak ada perubahan runtime, schema, SQL, Migration, Seeder, dependency, atau data.
- PHPUnit/CI pascaperubahan menunggu.

## 2026-12-26 — Unit 1.7 input preservation CI

- CI #830 lulus pada PHP 8.2 dan PHP 8.4, masing-masing 98 tests / 550 assertions.
- TC-OBJ-079 ditandai Pass untuk automated source/contract coverage.
- Browser validation/recovery acceptance tetap diperlukan.


## 2026-12-26 — Unit 1.8: kontrak empty state Object

- Menambahkan regression contract untuk empty state Object Library/Trash, koleksi workspace, dan Datatable tanpa kolom/baris.
- Tujuan: menjaga tampilan kosong tetap jujur dan mencegah data contoh/simulasi.
- Tidak ada perubahan runtime, schema, SQL, Migration, Seeder, dependency, atau data.
- PHPUnit/CI pascaperubahan menunggu.


## 2026-12-26 — Unit 1.8 automated verification

- CI #845 sukses pada PHP 8.2 dan PHP 8.4, masing-masing 101 tests / 560 assertions.
- TC-OBJ-080 Pass untuk source/contract coverage; verifikasi lokal dan browser masih diperlukan.


## 2026-12-26 — Unit 1.9: regression contract Rich Text Sanitizer

- Menambahkan test adversarial untuk elemen aktif/embedded, atribut event/style, URL scheme berbahaya/entity obfuscation, dan link yang diizinkan.
- Perubahan hanya pada test dan dokumentasi; tidak mengubah runtime, schema, SQL, Migration, Seeder, dependency, atau data.
- PHPUnit lokal pemilik PHP 8.2.12: 105 tests / 596 assertions — Pass; CI #868 PHP 8.2 dan PHP 8.4 jobs success.
- TC-OBJ-081 Pass untuk automated source/contract; security review dan browser acceptance tetap diperlukan.

## 2026-12-26 — Unit 1.10: validasi host HTTPS Object URL

- Regression test menolak host HTTPS malformed pada CTA Button, Embed Internal, Document Library, dan Video Gallery.
- ObjectConfigValidator kini memeriksa sintaks domain/IP host HTTPS pada jalur URL umum dan Embed Internal.
- Path lokal satu-origin tetap diterima; URL dengan userinfo ditolak.
- CI #877 PHP 8.2 dan PHP 8.4 jobs success. PHPUnit lokal pemilik masih menunggu.


## 2026-12-26 — Penutupan gap optimistic concurrency Permanent Purge

- DELETE Permanent Purge kini mensyaratkan ID, deleted state, status, dan `config_version` yang sama dengan record hasil baca; stale lifecycle state tidak dapat dihapus berdasarkan data lama.
- Regression contract ditambahkan pada `ObjectLifecycleConcurrencyContractTest` (TC-OBJ-083).
- Commit kode/test: `7925ff3bc32966e2c397f69058fefe4888e918a1`. CI PHP 8.2/8.4 sedang berjalan; status Pass belum diklaim.
- Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data.


## 2026-12-26 — Verifikasi CI penutupan gap Permanent Purge

- CI #914/#915 lebih dahulu gagal karena syntax error pada assertion baru yang menginterpolasi array key di string PHP; test diperbaiki menggunakan nowdoc untuk kondisi source literal.
- Commit koreksi test: `e3e54c21afcee68fcdd72f0788ec448dfe1a098f`.
- CI #916 sukses pada PHP 8.2 dan PHP 8.4, masing-masing **107 tests / 605 assertions**. TC-OBJ-083 Pass untuk automated source/contract.
- PHPUnit lokal pemilik, MariaDB concurrency/failure injection, dan browser acceptance masih menunggu.

## 2026-12-26 — Koreksi evidence TC-OBJ-082

- Register diselaraskan dengan log CI #877: PHP 8.2 dan PHP 8.4 masing-masing **106 tests / 599 assertions**. Klaim PHPUnit lokal 106/600 dihapus karena tidak didukung bukti yang tersedia pada catatan progres/changelog terkini.
- TC-OBJ-082 tetap Pass untuk CI automated unit/contract; PHPUnit lokal pemilik dan security/browser acceptance tetap menunggu.


## 2026-12-26 — PHPUnit lokal pemilik untuk TC-OBJ-083

- Pemilik menarik `main` sampai commit `8fc95bec545a745eb4118b7907f511d64982895e` dan menjalankan `php vendor/bin/phpunit` pada PHP 8.2.12 / PHPUnit 10.5.67.
- Hasil lokal: **107 tests / 606 assertions — Pass**; 0,677 detik; memory 20 MB.
- CI #916/#917 pada PHP 8.2/8.4: masing-masing **107 tests / 605 assertions — Pass**. Selisih satu assertion dicatat tanpa menyamakan angka antar-environment.
- TC-OBJ-083 memiliki bukti automated CI dan lokal. Browser acceptance dan MariaDB concurrency/failure injection belum dilakukan.


## 2026-12-26 — Page Editor: atomicity konten dan audit

- Pemeriksaan source menemukan `PageEditor::save()` sebelumnya mengabaikan hasil `transBegin()` dan `transCommit()`, serta menulis `page.content_saved` setelah transaksi konten selesai.
- Perbaikan: penolakan jika transaksi gagal dimulai; Audit Event kini ditulis fail-closed melalui koneksi transaksi yang sama; `transStatus()` dan hasil `transCommit()` diperiksa sebelum sukses.
- Menambahkan `PageEditorSaveAtomicityContractTest` (TC-PAGE-013) untuk urutan transaksi dan audit.
- Commit implementasi/test: `e4d5206169599ec230963b8d48e25ada8b9f0d0c`. CI dan PHPUnit lokal pascaperubahan belum diverifikasi saat catatan ini dibuat.
- Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data.


## 2026-12-26 — CI #921: Page Editor Save atomicity

- CI PHP 8.2 dan PHP 8.4 keduanya sukses, masing-masing **108 tests / 618 assertions — Pass**.
- TC-PAGE-013 Pass untuk automated source/contract coverage.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51902758445.
- MariaDB failure injection/rollback dan browser acceptance tetap perlu diuji.


## 2026-12-26 — Page Editor: validasi ulang Object Placement dalam transaksi

- Audit lanjutan menemukan race condition: status Object diperiksa sebelum transaksi Page Editor dimulai, sehingga Object berpotensi berubah menjadi Nonaktif/Trash sebelum relasi placement disimpan.
- `PageEditor::save()` kini mengumpulkan ID Object yang dirujuk, mengurutkannya secara numerik untuk urutan lock deterministik, lalu membaca dan mengunci setiap target menggunakan `SELECT ... FOR UPDATE` di dalam transaksi sebelum Page Block lama dihapus.
- Jika target tidak lagi Aktif, belum dihapus, atau jenis Object tidak enabled, penyimpanan dibatalkan dan transaksi di-rollback.
- Regression contract TC-PAGE-014 memeriksa posisi lock, kondisi kegagalan, dan urutan lock deterministik.
- Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data.
- CI PHP 8.2/8.4 dan PHPUnit lokal pascaperubahan menunggu. `FOR UPDATE` masih perlu diuji pada MariaDB 10.4.32 aktual.


## 2026-12-26 — CI #923: Object Placement race closure

- CI PHP 8.2 dan PHP 8.4 sukses; masing-masing **108 tests / 622 assertions — Pass**.
- TC-PAGE-014 Pass pada level automated source/contract. `FOR UPDATE` aktual pada MariaDB 10.4.32 dan browser acceptance tetap belum diuji.
- Commit implementasi: `bf67aa6f12c955ed563d04dbbe2143e40ff703f7`; run https://github.com/Al-Faroz/CMS_LT/actions/runs/51903424012.


## 2026-12-26 — Datatable: implementasi tipe kolom V1

- Audit Tahap 2 mengonfirmasi gap: UI Datatable sebelumnya hanya mendukung Text, sedangkan Master/Rencana Remediasi mewajibkan 11 tipe kolom.
- Workspace Pengaturan kini menyediakan Text, Long Text, Integer, Decimal, Currency, Date, DateTime, Boolean, Email, URL, dan Select. Select menyediakan daftar opsi satu per baris.
- Workspace Kelola Data memilih kontrol input sesuai tipe kolom: textarea, number, date, datetime-local, checkbox, email, URL, atau select.
- Validator server-side memvalidasi format nilai per tipe, opsi Select, batas 5.000 karakter Long Text, dan tipe yang dikenal. Kolom legacy tanpa tipe dinormalisasi sebagai Text agar nilai lama tetap terbaca.
- Currency saat ini menyimpan nilai numerik; kode mata uang/simbol/locale tidak ditambahkan karena belum ditetapkan dalam spesifikasi. Tidak ada perubahan schema/config_json contract.
- Regression test TC-OBJ-084 ditambahkan; hasil CI menunggu.
- Tidak ada perubahan SQL, Migration, Seeder, dependency, atau data produksi.

- Renderer publik Datatable menampilkan empty state `Belum ada data untuk ditampilkan.` saat definisi kolom ada tetapi belum ada baris; regression test memastikan tidak ada tabel kosong yang disajikan sebagai data.


## 2026-12-26 — CI #930: Datatable typed columns

- CI pada commit `0a184702d0f54d2c407c131d0da17457a44c5b87` sukses pada PHP 8.2 dan PHP 8.4, masing-masing **113 tests / 648 assertions — Pass**.
- TC-OBJ-084 Pass untuk automated unit/contract coverage, termasuk tipe kolom, nilai invalid, Select options, dan empty state renderer.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51904245273.
- Browser acceptance, pemeriksaan data lama pada database pemilik, dan currency presentation policy tetap belum diverifikasi.
- CI #927 awal gagal hanya karena satu assertion kontrak lama masih mencari pola validasi sebelum refactor; assertion diselaraskan pada #928 dan suite kembali Pass. Tidak ada failure runtime tersisa pada #930.


## 2026-12-26 — Datatable renderer: pertahankan nilai Boolean false

- Audit lanjutan menemukan renderer mengubah boolean false menjadi string kosong melalui casting PHP, sementara UI Kelola Data menyimpan checkbox sebagai boolean native.
- Renderer kini menampilkan nilai boolean secara eksplisit sebagai `true` atau `false`, termasuk input string legacy; false tidak lagi hilang sebagai sel kosong.
- Regression test TC-OBJ-085 ditambahkan. CI pascaperubahan menunggu.


## 2026-12-26 — Grafik: tipe visualisasi terstruktur

- Workspace Pengaturan Grafik kini menyediakan empat tipe yang ditetapkan Rencana Remediasi: Bar/Column, Line, Pie, dan Doughnut.
- Validator server-side menerima hanya enum tersebut; konfigurasi legacy tanpa tipe dinormalisasi sebagai Bar/Column.
- Renderer menampilkan tipe terpilih secara eksplisit dan mempertahankan tabel data aksesibel. Ini belum merupakan visualisasi grafik interaktif; dependency/library dan keputusan visualisasi interaktif tetap terpisah sesuai spesifikasi.
- TC-OBJ-086 ditambahkan untuk form, validator, dan renderer. CI pascaperubahan menunggu.


## 2026-12-26 — CI #932: Datatable Boolean renderer

- CI PHP 8.2 dan PHP 8.4 masing-masing **114 tests / 650 assertions — Pass**.
- TC-OBJ-085 Pass untuk automated renderer contract.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51905052253.

## 2026-12-26 — CI #933: Grafik visualization type contract

- CI PHP 8.2 dan PHP 8.4 masing-masing **117 tests / 670 assertions — Pass**.
- TC-OBJ-086 Pass untuk pengaturan enum, validasi server-side, dan renderer fallback yang menyatakan tipe.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51905193843.
- Visualisasi grafik interaktif tetap belum tersedia; fallback tabel aksesibel adalah perilaku yang terverifikasi.


## 2026-12-26 — Rekonsiliasi Test Case Register

- Pemeriksaan seluruh baris skenario unik menemukan 148 ID test case.
- Master dikoreksi dari 112 menjadi 148 skenario dan header register diperbarui agar status aktual mengikuti evidence per skenario.
- Tidak ada ID yang dihapus atau digabung.


## 2026-12-26 — FAQ renderer: empty state publik

- Renderer FAQ kini menampilkan empty state saat tidak ada pertanyaan valid, termasuk ketika item kosong atau hanya berisi nilai kosong.
- Tidak membuat elemen details/summary kosong.
- TC-OBJ-087 ditambahkan; CI PHP 8.2/8.4 menunggu.


## 2026-12-26 — CI #937: FAQ public empty state

- CI PHP 8.2 dan PHP 8.4 masing-masing **118 tests / 672 assertions — Pass**.
- TC-OBJ-087 Pass pada automated renderer contract.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51905670266.


## 2026-12-26 — Video Gallery: provider allowlist

- Workspace Video Gallery kini meminta provider YouTube, Google Drive, atau URL eksternal.
- Validator server-side menolak provider tak dikenal/non-string dan memeriksa host YouTube/Google Drive sesuai pilihan provider. URL eksternal tetap melewati safe URL contract.
- Renderer menampilkan label tautan sesuai provider. Tidak ada klaim player otomatis; integrasi playback tetap belum dibangun.
- Kolom provider legacy tanpa nilai diperlakukan sebagai external agar konfigurasi lama tetap dapat dibaca.
- TC-OBJ-088 ditambahkan; CI PHP 8.2/8.4 menunggu.


## 2026-12-26 — CI #941: Video Gallery provider validation

- CI PHP 8.2 dan PHP 8.4 masing-masing **121 tests / 691 assertions — Pass**.
- TC-OBJ-088 Pass untuk workspace provider, validasi provider/host, dan label renderer.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51906204935.
- CI #940 awal gagal karena satu assertion lama masih mencari keterangan sebelum provider validation ditambahkan. Assertion kontrak diselaraskan pada commit `0500e40`; tidak ada failure runtime tersisa pada #941.


## 2026-12-26 — CI #943: Video Gallery legacy provider compatibility

- CI PHP 8.2 dan PHP 8.4 masing-masing **121 tests / 694 assertions — Pass**.
- Regression coverage memastikan konfigurasi video legacy tanpa provider diperlakukan sebagai URL eksternal; nilai provider malformed ditolak.
- TC-OBJ-088 tetap Pass; run https://github.com/Al-Faroz/CMS_LT/actions/runs/51906390557.


## 2026-12-26 — Public Object renderer: empty state lintas tipe

- Renderer kini menampilkan empty state terstruktur saat konten/aksi valid tidak ada pada seluruh tipe Object; sebelumnya sejumlah tipe menghasilkan section kosong tanpa penjelasan.
- FAQ tetap menggunakan pesan khusus yang telah diuji. Datatable dan koleksi lain mendapat pesan sesuai konteks.
- TC-OBJ-089 ditambahkan; CI PHP 8.2/8.4 menunggu.


## 2026-12-26 — CI #945: Public Object empty states

- CI PHP 8.2 dan PHP 8.4 masing-masing **122 tests / 720 assertions — Pass**.
- TC-OBJ-089 Pass untuk 13 tipe Object; FAQ tetap dikunci oleh TC-OBJ-087.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51906775480.


## 2026-12-26 — Testimoni: status Ditampilkan/Disembunyikan

- Workspace Testimoni menyediakan status publikasi Ditampilkan/Disembunyikan.
- Validator server-side menerima enum tersebut dan menolak nilai tak dikenal/malformed.
- Renderer publik tidak merender item Disembunyikan. Konfigurasi lama tanpa status tetap Ditampilkan untuk menjaga perilaku konten yang sebelumnya sudah publik.
- UI mengingatkan pengelola memastikan izin publikasi identitas dan isi. Tidak ada form publik atau workflow moderasi berjenjang.
- TC-OBJ-090 ditambahkan; CI PHP 8.2/8.4 menunggu.


## 2026-12-26 — CI #951: Testimoni visibility

- CI PHP 8.2 dan PHP 8.4 masing-masing **125 tests / 731 assertions — Pass**.
- TC-OBJ-090 Pass untuk validasi status, default legacy, kontrol workspace, dan renderer suppression.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51907185273.
- CI #948–#950 sempat gagal akibat assertion kontrak workspace lama dan normalisasi item visibility belum disalin kembali ke config; kedua penyebab diperbaiki sebelum #951. Tidak ada kegagalan test tersisa pada #951.


## 2026-12-26 — Google Drive Album: tautan Viewer foto

- Foto manual kini memiliki field opsional URL Google Drive Viewer terpisah dari URL gambar yang digunakan untuk menampilkan thumbnail/foto.
- Validator membatasi viewer URL ke host `drive.google.com` atau `docs.google.com`.
- Renderer membungkus foto dengan tautan ke viewer pada tab baru dan `rel="noopener noreferrer"`. Konfigurasi lama tanpa viewer URL tetap membuka URL gambar.
- Tidak menambah API atau sinkronisasi folder Drive.
- TC-OBJ-091 ditambahkan; CI PHP 8.2/8.4 menunggu.


## 2026-12-26 — CI #955: Google Drive Album Viewer link

- CI PHP 8.2 dan PHP 8.4 masing-masing **128 tests / 740 assertions — Pass**.
- TC-OBJ-091 Pass untuk host allowlist, workspace field, dan renderer tab baru.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51907514271.
- CI #953/#954 sempat gagal karena assertion lama pada ExternalCollectionsWorkspaceContractTest masih mengharapkan keterangan dan field album sebelum penambahan viewer URL. Assertion diselaraskan pada commit `caf3980`; #955 lulus.


## 2026-12-26 — Rekonsiliasi test case authoring dan single-step

- TC-OBJ-040–051 dan TC-OBJ-080 ditandai Pass pada level automated contract berdasarkan CI #956, PHP 8.2/8.4 masing-masing **128 tests / 740 assertions**.
- Bukti meliputi DataCollectionsWorkspace, ExternalCollectionsWorkspace, SingleStepObjectWorkspace, ObjectConfigValidator, RichTextSanitizerSecurityContract, dan ObjectEmptyStateContract.
- TC-OBJ-057 tetap Not Run karena browser keyboard/responsive/accessibility belum diverifikasi.
- Register total tetap 153 skenario. Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51907635007.


## 2026-12-26 — Snapshot Test Case Register

- 153 skenario unik: 64 Pass, 1 Not Run, 88 Not Ready.
- CI #957 pada PHP 8.2 dan 8.4 masing-masing **128 tests / 740 assertions — Pass**.
- Browser, DB concurrency, deployment, dan owner acceptance tetap dibedakan dari automated CI.


## 2026-12-26 — Card Collection: gambar menjadi tautan kartu

- Pada Card Collection, gambar kartu kini menjadi tautan ke URL tujuan yang sudah melewati safe URL renderer. Tautan teks tetap tersedia.
- Link image menggunakan accessible label berbasis judul kartu; alt text gambar tetap memakai judul.
- Tidak menambah field/schema/dependency. TC-OBJ-092 ditambahkan; CI menunggu.


## 2026-12-26 — Grafik: validasi nilai numerik finite

- Validator Grafik kini menolak nilai INF, -INF, NAN, dan overflow numerik; hanya angka finite yang diterima.
- Mencegah data tidak terdefinisi masuk ke seri grafik dan fallback tabel aksesibel.
- TC-OBJ-093 ditambahkan; CI menunggu.


## 2026-12-26 — CI #961: Grafik finite numeric validation

- CI PHP 8.2 dan PHP 8.4 masing-masing **130 tests / 752 assertions — Pass**.
- TC-OBJ-093 Pass untuk INF, -INF, NAN, dan overflow.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51908279283.


## 2026-12-26 — Google Drive Album: defense-in-depth host allowlist

- Public renderer kini memeriksa ulang host URL folder dan viewer, tidak hanya mengandalkan validasi saat save.
- Hanya `drive.google.com` dan `docs.google.com` yang diterima. URL viewer legacy/terkontaminasi dari host lain tidak dirender; renderer fallback ke URL gambar yang sudah lolos safe URL check.
- TC-OBJ-094 ditambahkan; CI menunggu.


## 2026-12-26 — CI #964: Google Drive Album renderer host validation

- CI PHP 8.2 dan PHP 8.4 masing-masing **131 tests / 755 assertions — Pass**.
- TC-OBJ-094 Pass untuk URL folder/viewer legacy di luar allowlist.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51908603327.


## 2026-12-26 — CI #966: Google Drive Album host allowlist

- CI PHP 8.2 dan PHP 8.4 masing-masing **131 tests / 755 assertions — Pass**.
- TC-OBJ-094 Pass.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51908731085.


## 2026-12-26 — Video Gallery: provider host defense-in-depth

- Public renderer kini memeriksa ulang host URL berdasarkan provider, selain validasi saat save.
- Provider YouTube hanya menerima host allowlist YouTube; Google Drive hanya menerima `drive.google.com`/`docs.google.com`; external tetap menggunakan safe HTTPS/path validation; provider tak dikenal ditolak.
- Konfigurasi legacy yang tidak cocok tidak menghasilkan tautan. TC-OBJ-095 ditambahkan; CI menunggu.


## 2026-12-26 — CI #968: Video Gallery provider host validation

- CI PHP 8.2 dan PHP 8.4 masing-masing **132 tests / 759 assertions — Pass**.
- TC-OBJ-095 Pass.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51908881172.


## 2026-12-26 — Grafik: renderer rejects invalid legacy values

- Public renderer kini hanya menampilkan nilai seri yang numerik dan finite pada fallback tabel aksesibel.
- Nilai legacy non-finite atau malformed ditampilkan kosong, konsisten dengan validasi aktivasi.
- TC-OBJ-096 ditambahkan; CI menunggu.


## 2026-12-26 — CI #972: Grafik renderer finite fallback

- CI PHP 8.2 dan PHP 8.4 masing-masing **133 tests / 763 assertions — Pass**.
- TC-OBJ-096 Pass; malformed/overflow JSON fixture diuji dengan raw JSON.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51909088736.


## 2026-12-26 — Document Library renderer malformed legacy fields

- Public renderer kini hanya mengonversi nilai scalar pada field judul, deskripsi, URL, dan gambar di collection renderer. Field array/object dari konfigurasi legacy/corrupt diabaikan, bukan dipaksa menjadi string.
- Item Document Library yang valid tetap dirender; TC-OBJ-097 ditambahkan. CI menunggu.


## 2026-12-26 — CI #977: Document Library malformed legacy fields

- CI PHP 8.2 dan PHP 8.4 masing-masing **134 tests / 767 assertions — Pass**.
- TC-OBJ-097 Pass.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51909800180.


## 2026-12-26 — Public Object Renderer scalar safety across types

- Pengamanan konversi scalar diperluas ke metadata/config dan item renderer untuk CTA, Statistik, FAQ, Datatable, Grafik, Kalender, Album Foto Google Drive, Embed Internal, Embed HTML, dan Pengumuman.
- Nilai array/object dari konfigurasi legacy/corrupt diabaikan, bukan dikonversi menjadi string. Nilai scalar valid tetap ditampilkan.
- TC-OBJ-098 ditambahkan; CI menunggu.


## 2026-12-26 — CI #981: Public renderer scalar safety across Object types

- CI PHP 8.2 dan PHP 8.4 masing-masing **135 tests / 775 assertions — Pass**.
- TC-OBJ-098 Pass untuk field non-scalar legacy pada beberapa jenis Object.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51910232415.


## 2026-12-26 — Document Library descriptive accessible link labels

- Tautan dokumen kini memiliki aria-label berbasis judul dokumen agar tautan berulang dapat dibedakan melalui assistive technology.
- Item tanpa judul menggunakan label fallback "Buka dokumen"; teks tautan visual tetap ringkas.
- TC-OBJ-099 ditambahkan; CI menunggu.


## 2026-12-26 — CI #985: Document Library accessible link labels

- CI PHP 8.2 dan PHP 8.4 masing-masing **136 tests / 779 assertions — Pass**.
- TC-OBJ-099 Pass; accessible label unik berbasis judul dokumen diuji.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51910551298.


## 2026-12-26 — Video Gallery descriptive accessible link labels

- Tautan Video Gallery kini memiliki aria-label berbasis judul dan provider untuk membedakan beberapa video ketika dibaca sebagai daftar tautan.
- Item tanpa judul tetap memiliki label fallback yang menyebut jenis provider.
- TC-OBJ-100 ditambahkan; CI menunggu.


## 2026-12-26 — CI #987: Video Gallery accessible link labels

- CI PHP 8.2 dan PHP 8.4 masing-masing **137 tests / 783 assertions — Pass**.
- TC-OBJ-100 Pass; accessible label berbasis judul/provider dan fallback diuji.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51910952062.


## 2026-12-26 — Announcement descriptive accessible link labels

- Tautan pengumuman kini memiliki aria-label berbasis judul; tanggal digunakan sebagai fallback kedua, kemudian fallback umum.
- Teks tautan visual "Baca selengkapnya" tetap dipertahankan.
- TC-OBJ-101 ditambahkan; CI menunggu.


## 2026-12-26 — CI #989: Announcement accessible link labels

- CI PHP 8.2 dan PHP 8.4 masing-masing **137 tests / 783 assertions — Pass**.
- TC-OBJ-101 Pass; accessible label berbasis judul/tanggal dan fallback diuji.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51911095831.


## 2026-12-26 — Embed Internal descriptive accessible link label

- Tautan Embed Internal memiliki aria-label berbasis judul konfigurasi; fallback umum dipakai bila judul kosong.
- Teks tautan visual dan validasi URL tetap tidak berubah.
- TC-OBJ-102 ditambahkan; CI menunggu.


## 2026-12-26 — CI #993: Embed Internal accessible link label

- CI PHP 8.2 dan PHP 8.4 masing-masing **139 tests / 790 assertions — Pass**.
- TC-OBJ-102 Pass; judul dan fallback accessible label diuji.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51911340496.


## 2026-12-26 — Card Collection descriptive accessible link labels

- Tautan kartu kini memiliki aria-label berbasis judul; kartu tanpa judul menggunakan fallback "Buka kartu".
- Label tautan pada gambar dan tautan teks konsisten.
- TC-OBJ-103 ditambahkan; CI menunggu.


## 2026-12-26 — CI #996: Card Collection accessible link labels

- CI PHP 8.2 dan PHP 8.4 masing-masing **140 tests / 793 assertions — Pass**.
- TC-OBJ-103 Pass; accessible label berbasis judul/fallback diuji.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51911514517.


## 2026-12-26 — Embed HTML sanitizer regression coverage

- Regression test Embed HTML diperluas untuk atribut event, tautan javascript, atribut target, serta tautan HTTPS aman.
- Script/iframe dan event handler harus hilang; safe HTTPS link tetap dipertahankan.
- TC-OBJ-104 ditambahkan; CI menunggu.


## 2026-12-26 — CI #999: Embed HTML sanitizer regression coverage

- CI PHP 8.2 dan PHP 8.4 masing-masing **140 tests / 798 assertions — Pass**.
- TC-OBJ-104 Pass; event handler dan javascript URL ditolak, safe HTTPS link dipertahankan.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51911771882.


## 2026-12-26 — Public renderer unsafe legacy link regression

- Regression test mencakup Document Library, Announcement, Card Collection, dan Embed Internal.
- Skema javascript/data serta protocol-relative URL dari legacy config tidak boleh menghasilkan tautan publik.
- TC-OBJ-105 ditambahkan; CI menunggu.


## 2026-12-26 — CI #1005: Public renderer unsafe legacy links

- CI PHP 8.2 dan PHP 8.4 masing-masing **141 tests / 814 assertions — Pass**.
- TC-OBJ-105 Pass; javascript/data/protocol-relative URL tidak menghasilkan link publik.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51912310472.


## 2026-12-26 — Card Collection align image/text accessible labels

- Perbaikan menyamakan accessible label pada tautan gambar dan tautan teks kartu.
- Regression test TC-OBJ-103 diperluas agar memastikan label yang sama muncul pada kedua tautan.
- CI baru menunggu.


## 2026-12-26 — CI #1010: Card Collection accessible label consistency

- CI PHP 8.2 dan PHP 8.4 masing-masing **141 tests / 814 assertions — Pass**.
- TC-OBJ-103 Pass; label pada image link dan text link dipastikan identik.
- CI #1008/#1009 sempat gagal karena satu assertion lama masih mengharapkan label sebelum perubahan; assertion diperbarui dan CI #1010 lulus.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51912677684.


## 2026-12-26 — Media Library / Embed HTML Bridge infrastructure gate

- Repository tree tidak memuat Media module, Storage Adapter, Media routes, Embed HTML Bridge, atau frontend build scaffold.
- Tidak ada migration Media. Upload tidak dibuat sebelum kontrak storage, metadata, permission, serving, retention, dan approval ditetapkan.


## 2026-12-26 — Video Gallery malformed legacy URL guard

- Validator tidak lagi memaksa nilai video_url non-scalar menjadi string saat pemeriksaan provider.
- itemUrl tetap menghasilkan error field yang spesifik; nilai array legacy tidak memicu konversi string.
- TC-OBJ-106 ditambahkan; CI menunggu.


## 2026-12-26 — CI #1013: Video Gallery malformed legacy URL guard

- CI PHP 8.2 dan PHP 8.4 masing-masing **141 tests / 816 assertions — Pass**.
- TC-OBJ-106 Pass; video_url array ditolak tanpa konversi string.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51913072456.


## 2026-12-26 — Calendar malformed legacy scalar guard

- Validator kini menjaga nilai timezone, tanggal mulai, dan tanggal selesai non-scalar sebelum parsing tanggal/timezone.
- Field malformed menghasilkan validation error spesifik tanpa konversi array menjadi string.
- TC-OBJ-107 ditambahkan; CI menunggu.


## 2026-12-26 — CI #1016: Calendar malformed legacy scalar guard

- CI PHP 8.2 dan PHP 8.4 masing-masing **142 tests / 821 assertions — Pass**.
- TC-OBJ-107 Pass; timezone/date/end malformed array diuji tanpa warning konversi string.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51913379395.


## 2026-12-26 — Google Drive Album malformed legacy URL guard

- Validator tidak lagi memaksa folder_url dan viewer_url non-scalar menjadi string setelah validasi URL.
- Host allowlist hanya memeriksa nilai scalar; malformed legacy fields menghasilkan validation error.
- TC-OBJ-108 ditambahkan; CI menunggu.


## 2026-12-26 — CI #1019: Google Drive Album malformed legacy URL guard

- CI PHP 8.2 dan PHP 8.4 masing-masing **143 tests / 824 assertions — Pass**.
- TC-OBJ-108 Pass; folder_url dan viewer_url non-scalar ditolak tanpa konversi string.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51913595554.


## 2026-12-26 — Embed Internal malformed URL guard

- Validator kini memeriksa tipe URL sebelum konversi string; array/object ditolak dengan pesan validasi.
- TC-OBJ-109 ditambahkan; CI menunggu.


## 2026-12-26 — CI #1022: Embed Internal malformed URL guard

- CI PHP 8.2 dan PHP 8.4 masing-masing **144 tests / 826 assertions — Pass**.
- TC-OBJ-109 Pass; URL non-scalar ditolak tanpa string conversion warning.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51913828539.


## 2026-12-26 — Embed HTML malformed content guard

- Validator kini memeriksa tipe konten HTML sebelum konversi dan sanitasi; array/object ditolak dengan pesan validasi.
- TC-OBJ-110 Pass pada CI #1026.


## 2026-12-26 — Chart / Announcement malformed scalar validation

- Validator memeriksa tipe chart_type, nama seri, dan tanggal pengumuman sebelum konversi string.
- Nilai array/object legacy menghasilkan validation error spesifik, tanpa warning konversi.
- TC-OBJ-111 Pass pada CI #1028 (146 tests / 833 assertions).


## 2026-12-26 — Chart / Announcement malformed scalar guard

- TC-OBJ-111 ditambahkan untuk menolak chart_type, series.name, dan announcement.date non-scalar.
- CI #1027 PHP 8.2/8.4 masing-masing **146 tests / 833 assertions — Pass** untuk perubahan validator Embed Internal sebelumnya; perubahan TC-OBJ-111 Pass pada CI #1028.


## 2026-12-26 — Embed HTML malformed content guard CI

- TC-OBJ-110 Pass pada CI #1026; PHP 8.2/8.4 masing-masing **145 tests / 828 assertions**.
- Konten HTML non-scalar ditolak sebelum sanitasi.


## 2026-12-26 — CI #1028: Chart / Announcement malformed scalar guard

- CI PHP 8.2 dan PHP 8.4 masing-masing **146 tests / 833 assertions — Pass**.
- TC-OBJ-111 Pass; chart_type, series.name, dan announcement.date non-scalar ditolak.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51914251065.


## 2026-12-26 — Datatable malformed legacy column scalar guard

- Normalisasi kolom legacy memeriksa scalar sebelum konversi label/key/type.
- Key stabil tetap dibuat dari fallback index; label malformed menghasilkan error wajib, type malformed menghasilkan enum error tanpa warning.
- TC-OBJ-112 Pass pada CI #1033 (147 tests / 837 assertions).


## 2026-12-26 — CI #1033: Datatable malformed legacy column scalar guard

- CI PHP 8.2 dan PHP 8.4 masing-masing **147 tests / 837 assertions — Pass**.
- TC-OBJ-112 Pass; malformed key/label/type dinormalisasi/ditolak tanpa warning.
- CI #1031/#1032 menemukan label array masih tertinggal pada normalized column; normalizer diperbaiki agar label selalu disimpan sebagai scalar hasil normalisasi. CI #1033 lulus.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51914656672.


## 2026-12-26 — Datatable malformed legacy Boolean display

- Renderer hanya menampilkan true/false untuk nilai Boolean yang dikenali: native bool, string true/false, atau 1/0.
- Nilai legacy lain dan non-scalar tidak lagi dipaksa menjadi false; ditampilkan kosong sampai data diperbaiki.
- TC-OBJ-113 ditambahkan; CI menunggu.


## 2026-12-26 — CI #1044: Datatable defensive Boolean rendering

- CI PHP 8.2 dan PHP 8.4 masing-masing **148 tests / 840 assertions — Pass**.
- TC-OBJ-113 Pass: nilai Boolean malformed/non-scalar tidak lagi salah ditampilkan sebagai false.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51915874388.


## 2026-12-26 — TC-OBJ-012 workspace type split

- TC-OBJ-012 Pass sebagai contract test: tepat 3 jenis one-step dan 11 jenis two-step.
- CI #1044 PHP 8.2/8.4 masing-masing 148 tests / 840 assertions.
- Status ini tidak menyatakan E2E browser lulus.


## 2026-12-26 — Grafik accessible table caption

- Tabel fallback Grafik kini memiliki elemen `caption` yang mengidentifikasi data grafik dan judul Object bila tersedia.
- Menambahkan TC-OBJ-114 untuk regression coverage; CI menunggu.


## 2026-12-26 — CI #1048: Grafik accessible fallback caption

- CI PHP 8.2 dan PHP 8.4 masing-masing **149 tests / 842 assertions — Pass**.
- TC-OBJ-114 Pass: tabel fallback Grafik memiliki caption deskriptif yang mengaitkan data dengan judul Object.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51916926259.


## 2026-12-26 — Datatable accessible table caption

- Tabel Datatable kini memiliki elemen `caption` deskriptif yang mengaitkan data dengan judul Object bila tersedia.
- TC-OBJ-115 ditambahkan; CI menunggu.


## 2026-12-26 — CI #1051: Datatable accessible table caption

- CI PHP 8.2 dan PHP 8.4 masing-masing **150 tests / 844 assertions — Pass**.
- TC-OBJ-115 Pass: tabel Datatable memiliki caption deskriptif.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51917132377.


## 2026-12-26 — Datatable malformed legacy row empty state

- Renderer memfilter baris non-object pada konfigurasi legacy sebelum menentukan empty state.
- Jika tidak ada baris valid, ditampilkan empty state dan bukan tabel kosong tanpa isi.
- TC-OBJ-116 ditambahkan; CI menunggu.


## 2026-12-26 — CI #1054: Datatable malformed legacy row empty state

- CI PHP 8.2 dan PHP 8.4 masing-masing **151 tests / 846 assertions — Pass**.
- TC-OBJ-116 Pass: seluruh baris malformed menghasilkan empty state, bukan tabel kosong.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51917340046.


## 2026-12-26 — Grafik malformed legacy series empty state

- Renderer memfilter entri seri Grafik yang bukan object/array sebelum memutuskan apakah tabel fallback dapat dirender.
- Jika seluruh seri malformed, renderer menampilkan empty state Grafik.
- TC-OBJ-117 ditambahkan; CI menunggu.


## 2026-12-26 — CI #1058: Grafik malformed legacy series

- PHP 8.2 dan PHP 8.4 masing-masing **152 tests / 848 assertions — Pass**.
- TC-OBJ-117 Pass: seluruh entri seri malformed menghasilkan empty state.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51917896034.


## 2026-12-26 — Datatable malformed legacy column definitions

- Renderer memfilter definisi kolom legacy yang malformed sebelum membuat tabel.
- Jika tidak ada kolom valid, empty state ditampilkan alih-alih header kosong.
- TC-OBJ-118 ditambahkan; CI menunggu.


## 2026-12-26 — CI #1061: Datatable malformed legacy columns

- PHP 8.2 dan PHP 8.4 masing-masing **153 tests / 850 assertions — Pass**.
- TC-OBJ-118 Pass: definisi kolom malformed difilter dan empty state ditampilkan bila tidak ada kolom valid.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51918138506.


## 2026-12-26 — Grafik malformed legacy category and series filtering

- Renderer memfilter label kategori non-scalar/kosong dan seri tanpa nama/data array yang valid.
- Filtering label mempertahankan key/index asal agar nilai seri pada kategori valid tidak bergeser.
- TC-OBJ-119 ditambahkan; CI menunggu.


## 2026-12-26 — CI #1065: Grafik malformed legacy category and series filtering

- PHP 8.2 dan PHP 8.4 masing-masing **154 tests / 855 assertions — Pass**.
- TC-OBJ-119 Pass: kategori malformed difilter dengan mempertahankan key/index; seri malformed diabaikan.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51918566734.


## 2026-12-26 — CI #1068: Grafik legacy shape alignment

- PHP 8.2 dan PHP 8.4 masing-masing **154 tests / 856 assertions — Pass**.
- Follow-up TC-OBJ-119 memastikan seri hanya menerima data list sesuai validator dan filtering kategori mempertahankan indeks.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51918823907.


## 2026-12-26 — Video Gallery provider embeds

- Video Gallery kini membangun YouTube privacy-enhanced embed (`youtube-nocookie.com`) dari URL allowlist dan ID video 11 karakter yang valid.
- Google Drive file URL yang memuat file ID valid ditampilkan melalui Drive preview. Tautan asli tetap tersedia sebagai fallback/aksi buka.
- Provider external tetap link-only; malformed URL atau ID tidak menghasilkan iframe.
- Iframe memiliki title deskriptif, lazy loading, referrer policy strict-origin, dan hanya allow encrypted-media/picture-in-picture.
- CI #1071 PHP 8.2/8.4 masing-masing 156 tests / 865 assertions — Pass. TC-OBJ-120 Pass.


## 2026-12-26 — Video Gallery optional thumbnail

- Workspace Kelola Data Video Gallery kini menyediakan URL thumbnail opsional.
- Validator menggunakan kontrak URL aman yang sama dengan URL konten; skema berbahaya ditolak.
- Renderer memakai thumbnail aman dengan `loading="lazy"` dan alt berdasarkan judul video.
- CI #1074 PHP 8.2/8.4 masing-masing 158 tests / 870 assertions — Pass. TC-OBJ-121 Pass.
- CI #1073 sempat gagal karena tiga contract assertion lama masih mengunci perilaku link-only dan bentuk schema lama; assertion diperbarui agar sesuai embed provider dan thumbnail, lalu CI #1074 lulus.


## 2026-12-26 — Video Gallery responsive presentation

- Public page memberi rasio 16:9 responsif pada wrapper embed provider; iframe mengisi wrapper tanpa border.
- Thumbnail dan gambar item dibatasi lebar kontainer, tinggi otomatis, dan sudut membulat.
- CI #1076 PHP 8.2/8.4 masing-masing 159 tests / 873 assertions — Pass. TC-OBJ-122 Pass.


## 2026-12-26 — Testimoni optional photo

- Workspace Testimoni kini menyediakan URL foto opsional; nama/atribusi tetap opsional.
- Panduan consent diperluas untuk mencakup identitas, foto, dan isi sebelum item ditampilkan.
- Validator menerapkan safe URL check pada foto; renderer menggunakan lazy-loaded image dengan alt berdasarkan atribusi. Item hidden tetap tidak dirender.
- TC-OBJ-123 Pass; CI #1079 PHP 8.2/8.4 masing-masing 162 tests / 881 assertions — Pass.
- CI #1078 sempat gagal pada satu contract assertion yang masih mencari teks panduan consent lama; assertion diselaraskan dan CI #1079 lulus.


## 2026-12-26 — Card Collection URL safety coverage

- Regression coverage ditambahkan untuk URL gambar dan tujuan kartu.
- Validator menolak skema berbahaya pada kedua field opsional; renderer tidak menghasilkan elemen gambar/tautan dari URL yang tidak aman dan tetap mempertahankan teks kartu.
- TC-OBJ-124 Pass; CI #1081 PHP 8.2/8.4 masing-masing 165 tests / 894 assertions — Pass.
- Opsi layout koleksi dan integrasi referensi Media Library tetap terbuka; tidak ada enum layout atau upload paralel yang ditambahkan.


## 2026-12-26 — Card Collection responsive public layout

- Renderer Card Collection kini membungkus item dalam CSS grid responsif dengan kolom adaptif, gap konsisten, kartu berbingkai, dan gambar rasio 16:9 dengan object-fit cover.
- Empty state tetap ditampilkan ketika tidak ada item valid; regression test mengunci layout dan empty-state contract.
- TC-OBJ-125 Pass; CI #1085 PHP 8.2/8.4 masing-masing 167 tests / 898 assertions — Pass.
- Ini adalah baseline layout responsif, bukan penyelesaian opsi layout yang masih perlu spesifikasi/persetujuan. Media Library reference tetap belum terintegrasi.


## 2026-12-26 — Testimonial responsive scroller

- Testimoni publik kini ditampilkan sebagai horizontal scroller responsif dengan CSS scroll snap, focus-visible outline, dan penghormatan terhadap prefers-reduced-motion.
- Hanya item visible yang dirender; wrapper kosong tetap menghasilkan empty state yang jujur.
- TC-OBJ-126 Pass; CI #1087 PHP 8.2/8.4 masing-masing 168 tests / 902 assertions — Pass.
- Implementasi menggunakan native browser scrolling; belum mengklaim Swiper.js atau kontrol carousel khusus.


## 2026-12-26 — Google Drive Album responsive photo grid

- Foto manual Google Drive Album kini disajikan dalam responsive grid dengan kolom adaptif, gambar rasio 4:3/object-fit cover, caption, dan tautan viewer.
- Empty state tetap muncul ketika tidak ada foto valid; tautan folder Drive tetap tersedia secara terpisah.
- TC-OBJ-127 Pass; CI #1089 PHP 8.2/8.4 masing-masing 169 tests / 906 assertions — Pass.
- Integrasi folder sync/API Google Drive belum dibuat dan tidak diklaim selesai.


## 2026-12-26 — Chart.js interactive rendering and Vite build foundation

- Menambahkan frontend scaffold Vite dengan exact pins Chart.js 4.6.4 dan Vite 8.4.6; npm lockfile committed.
- Public renderer menyiapkan canvas berlabel aksesibel dan mempertahankan tabel data sebagai fallback/alternatif aksesibel.
- Frontend module membangun Bar, Line, Pie, dan Doughnut dari tabel server-rendered; Pie/Doughnut menampilkan seri pertama dan tabel tetap memuat seluruh seri.
- Public page hanya memuat asset lokal melalui Vite manifest; tanpa build output, tabel fallback tetap tersedia.
- CI menjalankan npm ci, npm audit --audit-level=high (0 vulnerabilities), dan npm run build.
- TC-OBJ-128 Pass; CI #1094 PHP 8.2/8.4 masing-masing 171 tests / 913 assertions — Pass; frontend build/audit Pass.
- Browser visual acceptance dan deployment build pipeline di hosting masih perlu diverifikasi.


## 2026-12-26 — Statistik CountUp.js dan lazy-loaded frontend

- Memasang CountUp.js 2.10.1 secara lokal dengan exact pin dan lockfile.
- Metrik numerik tetap server-rendered sebagai fallback; animasi menghormati prefers-reduced-motion.
- Chart.js dan CountUp.js menggunakan dynamic import sehingga chunk hanya diminta ketika halaman memiliki grafik/metrik terkait.
- TC-OBJ-129 lulus CI #1101: PHP 8.2/8.4 masing-masing 173 tests / 921 assertions; npm audit high+ 0 vulnerabilities; Vite production build Pass.
- number_format belum diterapkan karena aturan format/locale/rounding belum disetujui.


## 2026-12-26 — Video Gallery least-privilege iframe permissions

- Regression test mengunci izin iframe YouTube/Google Drive hanya pada encrypted-media dan picture-in-picture, dengan lazy loading dan strict-origin referrer policy.
- Autoplay, kamera, mikrofon, geolocation, dan clipboard tidak diizinkan.
- TC-OBJ-130 lulus CI #1104: PHP 8.2/8.4 masing-masing 174 tests / 928 assertions; frontend audit dan production build Pass.


## 2026-12-26 — Rekonsiliasi register dan verifikasi ADR

- Master dan ringkasan Test Case Register diselaraskan pada 192 ID unik: 104 Pass, 1 Not Run, 87 Not Ready.
- Memperbarui snapshot OA historis agar tidak terbaca sebagai status implementasi terkini.
- CI #1106 untuk proposal ADR-023/ADR-024 lulus pada PHP 8.2/8.4 dan frontend audit/build; proposal tetap menunggu keputusan pemilik.


## 2026-12-26 — Native CSS untuk Testimoni dan Card Collection

- Menghapus Swiper.js sebagai dependency yang direncanakan untuk V1 karena kebutuhan saat ini telah ditangani native CSS: horizontal scroller/scroll-snap untuk Testimoni dan responsive grid untuk Card Collection.
- Tidak menambah package baru; browser keyboard/visual/responsive acceptance tetap wajib.


## 2026-12-26 — CI ADR-025 dan Object Authoring Specification

- CI #1108 lulus seluruh job PHP 8.2/8.4 dan frontend audit/build untuk keputusan native CSS Testimoni/Card Collection.
- CI #1109 lulus seluruh job PHP 8.2/8.4 dan frontend audit/build untuk koreksi status implementasi OA-01–OA-07.
- Tidak ada perubahan runtime atau schema pada dua commit dokumentasi tersebut.
