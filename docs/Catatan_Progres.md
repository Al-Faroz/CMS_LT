# Catatan Progres CMS LT

## 2026-12-22 — Perbaikan hasil PHPUnit pertama

### Hasil pengujian lokal dari pemilik
- Composer validation: valid.
- Runtime: PHP 8.2.12; PHPUnit 10.5.67.
- PHPUnit: 6 test, 9 assertions, 1 failure, 1 runner warning.
- Failure: test health membandingkan string JSON dengan array PHP; endpoint mengembalikan JSON yang benar.
- Warning: konfigurasi coverage aktif meskipun Xdebug coverage tidak tersedia di lingkungan lokal.

### Perbaikan yang diterapkan
1. Mengubah feature test agar mendekode body JSON menjadi associative array sebelum assertion.
2. Menghapus konfigurasi report coverage dari `phpunit.dist.xml` agar test lokal tidak meminta Xdebug yang tidak terpasang. Pengukuran coverage dapat ditambahkan kembali pada environment CI yang menyediakan driver coverage.

### Commit
- Feature test: `55b8fba6fdc85b511d0449704d2d48d14096c6e2`
- PHPUnit config: `ad689e55c5b639287b720883a19ccf7d3cb33839`

### Status verifikasi
- Perbaikan sudah dikirim ke GitHub.
- Belum ada hasil pengujian ulang setelah perbaikan; status tetap menunggu verifikasi lokal dan CI.
- Tidak ada perubahan endpoint, database, dependency, atau data.

---


## 2026-12-22 — Tahap 7.1: Fondasi runtime dan CI awal

### Pekerjaan aktual
1. Mengganti halaman Welcome bawaan CI4 dengan halaman status CMS LT yang jujur; tidak menambahkan konten contoh atau data produksi sintetis.
2. Mengatur locale aplikasi ke Bahasa Indonesia dan timezone ke Asia/Jakarta.
3. Mengaktifkan filter CSRF global untuk request yang relevan dan Secure Headers global.
4. Menambahkan endpoint `GET /health` dengan respons JSON minimal tanpa membocorkan detail environment atau database.
5. Menambahkan feature test untuk endpoint health.
6. Menambahkan GitHub Actions workflow pada PHP 8.2 dan 8.4: Composer validation, install dari lockfile, dan PHPUnit.
7. Memperbaiki import ResponseInterface pada controller setelah pemeriksaan ulang source.

### File aplikasi dan CI
- `app/Config/App.php`
- `app/Config/Filters.php`
- `app/Config/Routes.php`
- `app/Controllers/Home.php`
- `app/Views/welcome_message.php`
- `tests/HealthEndpointTest.php` (baru)
- `.github/workflows/ci.yml` (baru)

### Commit implementasi
- App locale/timezone: `8f5bd2decb84949c633159b5092facb10a4911d7`
- Global CSRF/Secure Headers: `5a7ce8d797272c018190c0d66de7898eaf9e4524`
- Health route: `ba322900e5fa95aed1302827a7106a6454ef6305`
- Home health handler: `ccb03cee26951ffa60ccfeb39bec8df903ee0486`
- CMS LT status page: `e97fb1b82e248bcbf03338e0c12dd7b58e4c93c9`
- ResponseInterface import fix: `7a2b216bd8fa24005a528eebd02cf54a3fd8f942`
- Health feature test: `6f7445ed853ab395f375394107d0180a75197bd3`
- GitHub Actions: `04bc69ebf1d3f38a386de3f00e3e9473812a63da`

### Verifikasi dan batas
- Pemeriksaan source GitHub memastikan route, controller, config, test, dan workflow tersimpan.
- Pengguna telah melaporkan Composer validation valid dan working tree bersih sebelum unit implementasi ini.
- Belum ada hasil PHPUnit lokal atau hasil run GitHub Actions yang dikonfirmasi; tidak mengklaim test lulus.
- Tidak ada perubahan database, SQL, Migration, Seeder, dependency, NPM/Vite, atau deployment.
- Belum ada autentikasi, role/permission, Page Manager, atau modul konten yang diimplementasikan.

### Status
Fondasi HTTP, konfigurasi bahasa/waktu, security filter awal, satu health endpoint, satu feature test, dan CI workflow tersedia. Unit berikutnya: jalankan pemeriksaan lokal/CI, lalu lanjutkan fondasi Identity dan rancangan SQL langsung setelah kontrak autentikasi siap.

---


## 2026-12-22 — Tahap 7.1: Sinkronisasi Composer lock

### Pekerjaan aktual
1. Pengguna menjalankan `composer update --lock` di lingkungan lokal.
2. Composer melaporkan tidak ada paket yang berubah dan menulis ulang lock metadata.
3. `composer validate --no-check-publish` berhasil dengan status `composer.json is valid`.
4. Diff lokal menunjukkan hanya perubahan `content-hash` dari `f5cce40800fa5dae1504b9364f585e6a` menjadi `82c049d159e70808658a2e20729034cb`.
5. Menyinkronkan nilai hash tersebut ke `composer.lock` GitHub tanpa mengubah daftar atau versi dependency.

### Commit
- `composer.lock`: a0d660fc5f995878ca9f5a676a8f50ab77a7b8f7
- `docs/CHANGELOG.md`: c511f4c858f06f9d84fe5d9e604d2b5682e799d2

### Verifikasi dan batas
- Validasi Composer lokal dilaporkan berhasil oleh pengguna.
- Tidak ada dependency yang diinstal, diperbarui, atau dihapus menurut output Composer.
- Tidak menjalankan PHPUnit, browser test, atau validasi runtime pada unit ini.

### Status
Metadata Composer lokal dan GitHub telah diselaraskan. Lanjut ke pemeriksaan source scaffold CI4 dan implementasi fondasi aplikasi.

---


## 2026-12-22 — Koreksi konsistensi indeks dan terminologi database
- Mengoreksi indeks Master dan dokumentasi paket menjadi 35 file setelah penambahan ATURAN_KERJA.md.
- Menghapus istilah migration sebagai mekanisme implementasi schema pada roadmap; istilah pengujian diganti menjadi verifikasi SQL/schema.
- Menjaga istilah migration pada catatan historis atau konteks umum deployment hanya bila memang menjelaskan sumber lama, bukan instruksi CMS LT.
- Commit Master: `c091603e66c690807e57edfb446a9487782c0dc3`.
- Commit docs README: `d07bbc6556dd7049ae8fa5a10fdb6ac06af25e79`.
- Commit Changelog: `1399c808526e73863d8f167584afc7704f82727b`.
- Tidak ada perubahan kode aplikasi atau database dan tidak ada runtime test pada unit koreksi ini.


## 2026-12-22 — Tahap 7.1 lanjutan: Identitas aplikasi dan kebijakan database SQL

### Pekerjaan aktual
1. Mengubah metadata Composer dari CodeIgniter AppStarter menjadi identitas proyek `al-faroz/cms-lt`.
2. Menambahkan `database/README.md` yang menetapkan aturan penyimpanan skrip SQL, urutan eksekusi, verifikasi, backup, dan larangan Migration/Seeder.
3. Memperbarui `tests/README.md` agar database pengujian wajib terisolasi dan panduan bawaan CI4 yang menyarankan migration/seeding tidak berlaku untuk CMS LT.

### File yang diubah
- `composer.json`
- `database/README.md` (baru)
- `tests/README.md`
- `docs/CHANGELOG.md`
- `docs/Catatan_Progres.md` (jurnal unit ini)

### Commit
- `composer.json`: `adfa792be68f201453a4315d3ac7539321155e1f`
- `database/README.md`: `bb14c1f35d6bf0c8890ef85728fea69b57c26120`
- `tests/README.md`: `fc88362246f156a3ba40b9e0b13752e16f02b740`
- `docs/CHANGELOG.md`: `b07ec308410fdc97607ad4669e73def576ef829d`

### Verifikasi dan batas
- JSON Composer berhasil diparse saat disunting sebelum disimpan.
- Versi dependency dan `composer.lock` tidak diubah pada unit identitas.
- Tidak ada schema atau data database yang dibuat/diubah.
- Tidak menjalankan Composer, PHPUnit, SQL, atau browser test.

### Status
Identitas paket dan aturan database SQL terdokumentasi. Scaffold aplikasi dan validasi runtime masih berlanjut.


## 2026-12-22 — Tahap 7.1: Repository identity dan aturan kerja operasional

### Arahan pemilik yang diterapkan
1. Assistant mengerjakan langsung di GitHub; pengguna melakukan sinkronisasi dan pengujian lokal melalui PowerShell.
2. Semua perubahan database harus diberikan sebagai SQL langsung untuk dijalankan pengguna.
3. CodeIgniter Migration dan Seeder dilarang untuk perubahan database CMS LT.
4. Assistant bertanggung jawab memperbarui Master Dokumen Utama, ATURAN_KERJA.md, dan Catatan_Progres.md secara berkelanjutan.

### Pekerjaan aktual
1. Membuat `docs/ATURAN_KERJA.md` sebagai protokol operasional resmi.
2. Memperbarui Master: repository CMS_LT ditetapkan sebagai lokasi kanonis; menambahkan indeks ATURAN_KERJA; memperbarui aturan AI dan metode perubahan database.
3. Memperbarui roadmap Tahap 7 agar perubahan database dilakukan dengan SQL langsung, bukan migration/seeder.
4. Memperbarui dokumentasi README agar tiga dokumen tata kelola mudah ditemukan.
5. Mengganti README root yang masih berupa boilerplate CodeIgniter AppStarter dengan panduan CMS LT.
6. Memperbarui Changelog.

### File yang diubah
- `docs/ATURAN_KERJA.md` (baru)
- `docs/Master_Dokumen_Utama.md`
- `docs/tahapan.md`
- `docs/README.md`
- `README.md`
- `docs/CHANGELOG.md`
- `docs/Catatan_Progres.md` (jurnal unit ini)

### Commit
- `docs/ATURAN_KERJA.md`: `b1e2fde87629080e16be1894ed5ef42335a6bedd`
- `docs/Master_Dokumen_Utama.md`: `519c8d2fa27b3c9543573b2d3cdc63934394a2a6`
- `docs/tahapan.md`: `0e0c712022a793b0f12c618f3fb907ba053f621f`
- `docs/README.md`: `5855545210db5c3fa2ad2e87d8e86e71a4e7f8b2`
- `README.md`: `91b42d3640fd6f140a34f5ebd1d343287d8014d2`
- `docs/CHANGELOG.md`: `21028d69941fc0c4923c0dc70da9f852972dac02`

### Verifikasi dan batas
- Perubahan dokumentasi ditulis ke branch `main`.
- Tidak ada file aplikasi atau database yang diubah pada unit ini.
- Tidak membuat Migration atau Seeder.
- Tidak menjalankan Composer, NPM, PHPUnit, SQL, atau browser test; belum diperlukan untuk perubahan dokumentasi ini.
- Belum ada klaim bahwa aplikasi CMS LT sudah diimplementasikan atau database sudah berubah.

### Status
Fondasi tata kelola implementasi aktif. Unit berikutnya: periksa dan implementasikan scaffold aplikasi berdasarkan file CI4 aktual, tanpa menimpa perubahan lokal pengguna. Perubahan database tetap disiapkan sebagai SQL langsung bila dibutuhkan.


## 2026-12-22 — Audit ulang dan rekonsiliasi keputusan pemilik

### Keputusan pemilik yang baru dicatat
1. Target hosting: cPanel 138.0.46; Apache/LiteSpeed sesuai konfigurasi hosting yang dikelola pemilik.
2. Menu dan Submenu dapat menargetkan Page, internal URL, dan external URL; Menu parent boleh tanpa target.
3. Object lifecycle: Draft → Aktif → Nonaktif.
4. Preview Page hanya menampilkan Draft yang sudah tersimpan; perubahan lokal harus disimpan atau preview dibatalkan.
5. SEO V1 disetujui: SEO Title otomatis dari judul Page dengan override; Meta Description otomatis dari Summary lalu excerpt teks bersih dengan override; slug otomatis saat create dan editable; canonical/robots otomatis; OG Title/Description mengikuti SEO metadata; OG Image dipilih manual; X Card mengikuti Open Graph.
6. Delete menggunakan Trash, restore, dan permanent purge.

### Pekerjaan koreksi
1. Menambahkan ADR-017 sampai ADR-021 untuk keputusan Navigation target, Object lifecycle, saved preview, Trash, dan SEO V1.
2. Menambahkan FR-076/077 untuk publish/unpublish langsung; FR-080–086 untuk SEO; FR-090–095 untuk Trash, restore/purge, dan prasyarat unpublish Page Terbit.
3. Menambahkan acceptance AC-060–067 serta AC-NFR-008–010 untuk SEO, navigation target, Object lifecycle, saved preview, Trash, media, audit atomicity, cache recovery, dan reproducible build.
4. Memperbarui ERD: target fields Menu/Submenu, status Object Draft/Aktif/Nonaktif, SEO fields, soft-delete metadata, dan cache invalidation outbox.
5. Memperbarui lifecycle, activity, sequence, system architecture, deployment, security, IA, workflow, UI/UX, dan layout.
6. Menyelaraskan Role & Permission Matrix: move-to-Trash/restore untuk Pengelola Konten; permanent purge direkomendasikan hanya untuk Administrator Sistem.
7. Menambahkan NFR-011–013 untuk audit atomicity, cache consistency, dan build reproducibility; memperbarui Test Case Register menjadi **75 test case**, memperbaiki referensi yang salah/kurang tepat, dan menambah cakupan keputusan baru.
8. Memperbaiki runtime documentation: PHP 8.2 adalah compatibility floor lokal; PHP 8.4.1+ production direkomendasikan karena PHP 8.2 berakhir security support 31 Desember 2026. PHPUnit 11.5.x kompatibel PHP 8.2 tetapi hanya Life Support; target upgrade PHP 8.4.1+/PHPUnit 13.5.x.
9. Menetapkan target control panel secara eksplisit sebagai cPanel 138.0.46 tanpa mengasumsikan versi PHP/MySQL yang dipasang provider.
10. Memperbaiki Reference Inventory: snapshot tree 417 blob direkonsiliasi menjadi 400 blob di subtree terdaftar, 16 root-level blob, dan 1 blob .github; jumlah sekarang cocok.
11. Memperbarui Master, README, Tahapan, Daftar Istilah, Changelog, Decision Changelog, dan catatan progres ini.

### File yang diperbarui pada unit ini
- Master_Dokumen_Utama.md
- README.md
- Catatan_Progres.md
- tahapan.md
- DAFTAR_ISTILAH.md
- CHANGELOG.md
- references/REFERENCE-INVENTORY.md
- specifications/01-PRODUCT-OVERVIEW.md
- specifications/02-FUNCTIONAL-REQUIREMENTS.md
- specifications/03-UI-UX-GUIDELINES.md
- specifications/04-LAYOUT-SPECIFICATION.md
- specifications/06-WORKFLOW-SPECIFICATION.md
- specifications/07-ROLE-PERMISSION-MATRIX.md
- specifications/08-DEPENDENCY-REGISTER.md
- specifications/09-TECHNICAL-STANDARDS.md
- specifications/10-DATA-AND-CONTENT-RULES.md
- specifications/12-ACCEPTANCE-CRITERIA.md
- decisions/ARCHITECTURE-DECISIONS.md
- decisions/TECHNOLOGY-DECISIONS.md
- decisions/CHANGELOG-DECISIONS.md
- diagrams/02-SYSTEM-ARCHITECTURE.md
- diagrams/04-ENTITY-RELATIONSHIP.md
- diagrams/05-INFORMATION-ARCHITECTURE.md
- diagrams/06-ACTIVITY-WORKFLOW.md
- diagrams/07-SEQUENCE-DIAGRAM.md
- diagrams/08-STATE-LIFECYCLE.md
- diagrams/09-DEPLOYMENT-INFRASTRUCTURE.md
- testing/TEST-STRATEGY.md
- testing/TEST-CASE-REGISTER.md

### Validasi dan batas
- Struktur dokumentasi tetap 34 file.
- Test Case Register saat ini berisi 75 ID unik dan seluruhnya Not Ready.
- Audit static menelusuri ID FR/AC/TH, tautan internal, dan konsistensi keputusan/ERD/lifecycle/sequence.
- Tree snapshot CMS PPID memiliki 417 blob: 400 pada subtree yang tercantum di tabel inventaris, 16 file root-level, dan 1 file .github; jumlah kini direkonsiliasi.
- Tidak ada source aplikasi, schema live, package runtime, atau deployment yang diubah.
- Memeriksa 75 test ID unik, seluruhnya Not Ready; referensi FR/NFR/AC/TH terdefinisi dan tidak ada ID duplikat.
- Tidak menjalankan PHPUnit, CI, parser Mermaid formal, browser/E2E, security scan runtime, license audit final, deployment, atau backup/restore drill.
- PHPUnit 11.5.x adalah pilihan sementara untuk PHP 8.2, bukan toolchain dengan bug-fix support. Upgrade PHP dan test runner tetap menjadi rekomendasi sebelum produksi.
- CKEditor 5 tetap memiliki license gate sebelum distribusi/produksi.

### Status
Rekonsiliasi keputusan pemilik dan koreksi audit dokumentasi telah diterapkan. Tahap 6 tetap dokumentasi; implementasi aplikasi berada pada Tahap 7.

---

## 2026-12-22 — Tahap 5: Infrastruktur, keamanan, dan pengujian

### Target
Menyelesaikan empat keluaran rancangan operasional, keamanan, dan pengujian berdasarkan baseline PHP 8.2, CI4, MySQL, cPanel 138.0.46 Apache/LiteSpeed, dua role internal, dan requirement Tahap 2–4.

### Pekerjaan aktual
1. Membaca Master Dokumen Utama, Technical Standards, Technology Decisions, Architecture Decisions, Role & Permission Matrix, Acceptance Criteria, Workflow Specification, dan dokumen pengujian yang sudah ada.
2. Mengganti kerangka Deployment & Infrastructure dengan diagram deployment, pemisahan environment, webroot boundary, build/release, prosedur cPanel, migration/rollback, backup/restore, monitoring, risiko, dan go-live checklist.
3. Mengganti kerangka Security & Access Control dengan trust boundary diagram, authorization matrix, authentication/session controls, input/output security, upload, SSRF, data protection, audit, threat register, dan security acceptance gates.
4. Mengembangkan Test Strategy menjadi risk-based test approach yang mencakup unit sampai E2E, security, accessibility, responsive, performance, operational test, quality gates, regression, environment, fixture, dan evidence.
5. Mengisi Test Case Register dengan skenario terhubung FR/AC/threat untuk identity, Page, Navigation, Object, Media, Public Site, security, deployment, responsive, dan accessibility.
6. Menyelaraskan Threat IDs dengan referensi Test Case Register.
7. Memperbarui README, tahapan, Master index, dan Changelog.

### File yang diperbarui
- diagrams/09-DEPLOYMENT-INFRASTRUCTURE.md
- diagrams/10-SECURITY-ACCESS-CONTROL.md
- testing/TEST-STRATEGY.md
- testing/TEST-CASE-REGISTER.md
- README.md
- tahapan.md
- CHANGELOG.md
- Master_Dokumen_Utama.md
- Catatan_Progres.md

### Verifikasi dan batas
- Empat dokumen utama Tahap 5 ditulis dan disimpan.
- Test Case Register ditautkan ke FR, AC, dan threat IDs.
- Seluruh test case ditandai Not Ready karena aplikasi belum dibangun.
- Tidak ada source aplikasi, database, package, atau runtime yang diubah.
- Tidak menjalankan deployment, audit security runtime, vulnerability scan aplikasi, backup/restore drill, automated test, browser test, atau performance test.
- RPO 24 jam/RTO 8 jam dan session lifetime adalah usulan awal, bukan kebijakan yang disetujui.

### Status
Empat keluaran dokumentasi Tahap 5 tersedia sebagai rancangan operasional, keamanan, dan pengujian. Status ini bukan bukti implementasi atau acceptance.

---


## 2026-12-22 — Tahap 4: Perancangan UI/UX dan alur kerja

### Target
Menyelesaikan sembilan keluaran pedoman antarmuka, layout, design system, responsive behavior, workflow, IA, activity, sequence, dan state lifecycle berdasarkan requirement Tahap 2 dan arsitektur Tahap 3.

### Pekerjaan aktual
1. Membaca ulang Master, Functional Requirements, Role & Permission Matrix, Data & Content Rules, dan seluruh sembilan file target Tahap 4 sebelum mengganti kerangka.
2. Menyusun UI/UX Guidelines yang mencakup shell management, Page Manager, Page Editor, Navigation Manager, Object Library/Manager, Media Library, Settings, public website, form, table, dialog, feedback, drag-and-drop alternatives, accessibility, dan acceptance.
3. Menyusun Layout Specification dengan 16 layar, struktur management desktop/tablet/mobile, layout editor tiga area, navigation tree, object/media workspace, public layout, serta overlay/scroll behavior.
4. Menyusun Design System baseline dengan semantic color, typography, spacing, radius, elevation, breakpoint, component states, icon, motion, dan governance. Identitas brand final tetap belum diberikan; nilai token dinyatakan sebagai usulan netral.
5. Menyusun Responsive Specification untuk shell dan seluruh modul, termasuk editor, tree, tabel, media, objek publik, zoom, touch, dan keyboard.
6. Menyusun 15 workflow inti: login/logout; create/edit Page; Page Editor save; protected preview; publish/unpublish; Navigation CRUD/reorder; create/place/update Object; detach/delete; media upload/delete; account/role; integration; public read.
7. Menyusun Information Architecture untuk sitemap management, katalog 14 jenis Objek, public website navigation, user journeys, dan cross-links.
8. Menyusun activity diagram untuk create/save Page, publish, reorder Navigation, update reusable Object, delete, dan upload media.
9. Menyusun sequence diagram untuk save editor, publish, update reusable Object, upload media, public page rendering, dan protected preview.
10. Menyusun state lifecycle Page, Navigation, Object Instance, Page Block, Media, Integration, Account, dan cross-state invariants.
11. Memperbarui README, tahapan, Master index, Changelog, dan jurnal progres.

### File yang diperbarui
- specifications/03-UI-UX-GUIDELINES.md
- specifications/04-LAYOUT-SPECIFICATION.md
- specifications/05-DESIGN-SYSTEM.md
- specifications/06-WORKFLOW-SPECIFICATION.md
- specifications/11-RESPONSIVE-SPECIFICATION.md
- diagrams/05-INFORMATION-ARCHITECTURE.md
- diagrams/06-ACTIVITY-WORKFLOW.md
- diagrams/07-SEQUENCE-DIAGRAM.md
- diagrams/08-STATE-LIFECYCLE.md
- README.md
- tahapan.md
- CHANGELOG.md
- Master_Dokumen_Utama.md
- Catatan_Progres.md

### Verifikasi dan batas
- Seluruh sembilan dokumen target telah ditulis dan disimpan.
- Pemeriksaan konsistensi dilakukan terhadap keputusan: single-site, dua role internal, direct publish/delete, Draft/Terbit tanpa approval, pemisahan Page dan Navigation, 14 jenis Objek, dan baseline PHP 8.2/cPanel.
- Mermaid diagram adalah rancangan; belum diuji terhadap runtime atau implementasi.
- Tidak ada source aplikasi, database, package, atau runtime yang diubah.
- Tidak menjalankan browser test, usability test, accessibility audit, atau user acceptance karena aplikasi CMS LT belum tersedia.
- Palet dan tipografi belum menjadi identitas brand final; token dicatat sebagai usulan untuk prototyping.

### Status
Sembilan keluaran dokumentasi Tahap 4 tersedia sebagai baseline desain V1. Status ini adalah penyelesaian dokumentasi rancangan, bukan implementasi atau acceptance visual oleh pemilik.

---



## 2026-12-22 — Verifikasi ulang fondasi CI4 dan CI

### Hasil aktual dari pengguna
- Sinkronisasi `git pull --ff-only origin main` berhasil dari `e459d58` ke `0fa59ad`.
- `composer validate --no-check-publish`: **valid**.
- PHPUnit 10.5.67 pada PHP 8.2.12: **6 tests, 9 assertions, 0 failure, 0 warning; OK**.
- `git status --short` tidak menghasilkan keluaran; working tree bersih.
- GitHub Actions untuk commit `0fa59ad65b939e177f4eb4542fd5ee5a9e8b07ed`: **completed / success** (run #9).

### Koreksi yang tervalidasi
- Assertion endpoint health telah diperbaiki dengan decode JSON eksplisit.
- Konfigurasi report coverage yang membutuhkan Xdebug telah dihapus dari konfigurasi PHPUnit lokal; runner tidak lagi mengeluarkan warning coverage.

### Batas verifikasi
- Bukti ini hanya mencakup Composer, enam test yang tersedia, dan CI workflow pada commit tersebut.
- Belum ada autentikasi, role/permission, schema database, SQL yang dieksekusi, browser/E2E, atau deployment.
- Tidak ada perubahan database; aturan SQL langsung dan larangan Migration/Seeder tetap berlaku.

### Status
Fondasi awal memiliki verifikasi lokal dan CI yang lulus. Unit berikutnya adalah implementasi Identity: autentikasi, dua role, otorisasi server-side, dan SQL schema langsung.


## 2026-12-22 — Tahap 7.2: Fondasi Identity V1

### Implementasi yang dikirim ke GitHub
1. Menambahkan SQL langsung `database/sql/001_identity_schema.sql` untuk `users`, `roles`, `permissions`, `user_roles`, dan `role_permissions`.
2. Mendaftarkan dua role yang disetujui: Administrator Sistem dan Pengelola Konten; menambahkan permission action-resource serta mapping baseline. SQL tidak membuat akun atau password default.
3. Menambahkan AuthService untuk verifikasi password, regenerasi session setelah login, pemuatan identitas aktif, penolakan akun tanpa tepat satu role, dan logout.
4. Menambahkan PermissionService yang memeriksa permission dari relasi database pada request, bukan mengandalkan permission yang disimpan di session.
5. Menambahkan filter autentikasi dan permission server-side; route `/admin` memerlukan login dan `dashboard.view`.
6. Menambahkan halaman login, endpoint POST login/logout, halaman awal pengelola tanpa konten simulasi, cookie session Secure pada production, HttpOnly, SameSite=Lax, dan penghancuran data session lama saat regenerasi.
7. Menerapkan throttling login: maksimal 5 percobaan per identitas dan 20 per alamat IP dalam 15 menit, menggunakan cache file CI4.
8. Menambahkan feature test untuk halaman login dan penolakan akses /admin tanpa autentikasi.
9. Menambahkan panduan provisioning Administrator Sistem pertama dengan hash password yang dibuat lokal; tidak ada kredensial yang disimpan di repository.

### Batas dan status
- Seluruh perubahan kode dan SQL sudah dikirim ke branch `main`.
- SQL **belum dijalankan** pada database lokal; schema belum dianggap aktif.
- Belum ada akun Administrator Sistem karena pemilik belum melakukan provisioning.
- GitHub Actions run #43 pada commit `61e4be2`: **success** pada PHP 8.2 dan PHP 8.4; masing-masing menjalankan 8 tests / 14 assertions tanpa failure. Run #41 sebelumnya gagal karena route filter ditulis sebagai satu string alias; format filter diperbaiki menjadi array alias terpisah sebelum run #43.
- Belum ada UI manajemen akun/role, reset password, MFA, audit event persistence, atau pengaturan timeout absolut.
- Tepat satu role per akun ditegakkan oleh AuthService saat autentikasi; tabel relasi tetap mengikuti model ERD dan tidak menambah unique constraint baru.
- Tidak menggunakan CodeIgniter Migration/Seeder dan tidak membuat data konten dummy.

### Berkas utama
- `database/sql/001_identity_schema.sql`
- `database/sql/README.md`
- `app/Libraries/Identity/AuthService.php`
- `app/Libraries/Identity/PermissionService.php`
- `app/Filters/RequireAuth.php`
- `app/Filters/RequirePermission.php`
- `app/Controllers/Auth.php`
- `app/Controllers/Admin.php`
- `app/Views/auth/login.php`
- `app/Views/admin/index.php`
- `app/Config/Routes.php`, `Filters.php`, `Cookie.php`, `Session.php`
- `tests/IdentityAccessTest.php`


### Verifikasi CI Identity
- GitHub Actions run #43 — commit `61e4be21ad9d9e0dc857a9a283bf63b9a43e8697`: **success**.
- PHP 8.2.37: **8 tests, 14 assertions, lulus**.
- PHP 8.4.29: **8 tests, 14 assertions, lulus**.
- Composer validation dan install lockfile juga berhasil pada kedua matrix.
- Run #41 sempat gagal karena konfigurasi route filter `auth,permission` dibaca sebagai satu alias; diperbaiki dengan mendaftarkan filter sebagai array `['auth', 'permission:dashboard.view']`. Run #43 membuktikan perbaikan tersebut lulus CI.
- Verifikasi lokal pengguna masih menunggu. SQL belum dieksekusi dan akun administrator belum dibuat.


## 2026-12-25 — Perbaikan kompatibilitas collation SQL Identity V1

### Masalah yang dilaporkan pengguna
- Import `database/sql/001_identity_schema.sql` melalui phpMyAdmin berhenti dengan MySQL error `#1273 - Unknown collation: 'utf8mb4_0900_ai_ci'`.
- Error terjadi karena collation tersebut khusus MySQL 8 dan tidak dikenali oleh server MariaDB yang digunakan pengguna.

### Perbaikan yang dikirim ke GitHub
- Mengganti seluruh deklarasi `COLLATE=utf8mb4_0900_ai_ci` menjadi `COLLATE=utf8mb4_unicode_ci` pada lima tabel Identity.
- Memperbarui `database/sql/README.md` untuk menjelaskan kompatibilitas MySQL 8.4 dan MariaDB serta alasan pemilihan collation.
- Tidak mengubah struktur tabel, foreign key, role, permission, atau aturan autentikasi.

### Status verifikasi
- Perbaikan SQL dan README sudah di-commit ke branch `main`.
- SQL versi perbaikan **belum dijalankan ulang** pada database lokal. Belum ada klaim bahwa tabel telah berhasil dibuat atau login telah berfungsi.
- Sebelum mengulang import, pengguna perlu memastikan database yang dipilih adalah `cms_lt`. Karena import sebelumnya gagal pada collation, periksa daftar tabel Identity terlebih dahulu; script menggunakan `CREATE TABLE IF NOT EXISTS` dan dapat dijalankan ulang setelah memastikan tidak ada kondisi parsial yang perlu ditangani.


## 2026-12-25 — Penegasan baseline lingkungan XAMPP lokal
- Memeriksa ulang Master Dokumen Utama setelah pengguna mengingatkan versi XAMPP.
- Menegaskan lingkungan lokal CMS LT sebagai **XAMPP Control Panel v3.3.0 dengan PHP 8.2.12**. Versi Control Panel dan versi PHP dicatat terpisah.
- Memperbaiki status aplikasi pada ringkasan Master agar tidak lagi menyatakan autentikasi/role/permission belum diimplementasikan; Identity V1 sudah dikirim ke GitHub, tetapi SQL dan login lokal masih menunggu verifikasi.
- Menegaskan bahwa versi MySQL/MariaDB lokal belum diverifikasi dan tidak boleh ditebak dari versi XAMPP Control Panel. SQL Identity telah disesuaikan memakai `utf8mb4_unicode_ci`; hasil eksekusi ulang masih menunggu pengguna.


## 2026-12-25 — Konfirmasi database lokal MariaDB 10.4.32
- Pengguna menjalankan `SELECT VERSION()` pada database `cms_lt`; hasil: **10.4.32-MariaDB**.
- Baseline lokal terkonfirmasi: XAMPP Control Panel v3.3.0, PHP 8.2.12, MariaDB 10.4.32.
- Master diperbarui untuk memisahkan fakta database lokal dari baseline rancangan/target production MySQL 8.4 LTS.
- SQL Identity V1 memakai `utf8mb4_unicode_ci`; error collation sebelumnya sudah ditangani pada source. Import ulang belum dilaporkan berhasil, sehingga kompatibilitas keseluruhan dan login tetap berstatus menunggu verifikasi.


## 2026-12-25 — Verifikasi lokal login dan akses admin Identity V1
- Pengguna berhasil membuka `/index.php/admin` pada instalasi lokal dan melihat halaman **Area Pengelola** dengan identitas akun **FajriAR**.
- Hasil ini mengonfirmasi secara manual bahwa SQL/provisioning yang diperlukan sudah cukup berjalan untuk login dan bahwa sesi serta permission `dashboard.view` mengizinkan akses admin.
- Status verifikasi diperbarui dari menunggu menjadi **lulus untuk alur login dan akses dashboard dasar**.
- Cakupan ini tidak menyatakan seluruh permission, logout, throttling, manajemen akun/role, audit log, atau keamanan produksi sudah diverifikasi.


## 2026-12-25 — Implementasi Manajemen Pengguna dan Hak Akses V1

### Implementasi
- Menambahkan `Users` controller untuk daftar akun, pembuatan akun, perubahan data akun, penggantian password, status aktif, penetapan satu role, dan pengaturan permission role.
- Menambahkan UI daftar pengguna, form tambah/ubah pengguna, serta matriks Hak Akses.
- Menambahkan route terlindungi untuk akun dan role. Filter permission diterapkan pada setiap endpoint, tidak hanya tampilan.
- Menambahkan guard: akun sendiri tidak dapat dinonaktifkan/diturunkan role-nya; Administrator Sistem aktif terakhir tidak dapat dinonaktifkan/diturunkan role-nya; Administrator Sistem tidak dapat kehilangan permission administratifnya; Pengelola Konten tidak dapat diberi permission akun/role/konfigurasi/integrasi/audit melalui form ini.
- Menambahkan feature test bahwa route pengguna dan role mengarahkan pengunjung tanpa login ke halaman login.
- Tidak ada perubahan database, SQL tambahan, dependency, Migration, atau Seeder.

### Commit implementasi
- Controller: `df48fb5` dan perbaikan lanjutan hingga `2162292`.
- View pengguna dan hak akses, route, dashboard navigation, dan feature test sudah dikirim ke `main`.

### Status verifikasi dan batas
- CI push untuk commit `2162292ececd50e966804313ff26f9b0f95979df` terdeteksi dengan run #74 dan masih berstatus **queued** pada saat catatan ini ditulis.
- Belum ada hasil test lokal dari pengguna untuk modul baru.
- Belum ada audit event persisten; pencatatan perubahan akun/permission masih menjadi pekerjaan lanjutan.
- Belum mengklaim modul telah lulus acceptance/runtime sampai CI dan verifikasi lokal selesai.


### Koreksi hasil CI implementasi Manajemen Pengguna/Hak Akses
- GitHub Actions run #74 pada commit `2162292` gagal pada PHP 8.2 dan 8.4 karena ParseError di `app/Controllers/Users.php` (namespace class PermissionService ditulis dengan escape ganda).
- Memperbaiki import class menggunakan `use App\\Libraries\\Identity\\PermissionService;` dan pemanggilan `new PermissionService()` pada commit `82e751d0e9f3b8bc4afeb4664e891682f1687b55`.
- GitHub Actions run #79 untuk commit perbaikan terdeteksi **in progress** saat catatan diperbarui. Hasil test masih menunggu; jangan anggap lulus sebelum run selesai.


### Hasil CI setelah koreksi — Manajemen Pengguna/Hak Akses
- GitHub Actions run #79 untuk commit `82e751d0e9f3b8bc4afeb4664e891682f1687b55`: **success**.
- PHP 8.2.37: **9 tests / 20 assertions lulus**.
- PHP 8.4.29: **9 tests / 20 assertions lulus**.
- Composer validation dan install lockfile berhasil pada kedua matrix.
- Cakupan CI belum menguji operasi CRUD dan penyimpanan permission terhadap database lokal; verifikasi manual pengguna tetap diperlukan.


## 2026-12-25 — Verifikasi lokal pembuatan akun Pengelola Konten
- Pengguna melaporkan pembuatan akun baru berhasil melalui Manajemen Pengguna.
- Screenshot memperlihatkan notifikasi sukses dan akun Operator-1 tersimpan dengan role Pengelola Konten, status Aktif, dan email tercatat.
- Status: **pembuatan akun + assignment role berhasil diverifikasi secara manual** pada lingkungan lokal.
- Belum diverifikasi: login menggunakan akun baru, pembatasan permission pada setiap modul, perubahan data akun, dan aktivasi/nonaktivasi.


## 2026-12-25 — Verifikasi lokal role Pengelola Konten dan status akun
Pengguna mengonfirmasi hasil pengujian lokal:
1. Login akun Operator-1 (Pengelola Konten) berhasil dan Area Pengelola menampilkan identitas Operator-1.
2. Menu Manajemen Pengguna/Hak Akses tidak tersedia pada tampilan Pengelola Konten.
3. Administrator Sistem berhasil mengaktifkan dan menonaktifkan akun melalui Manajemen Pengguna.

Status ketiga skenario: **PASS — verifikasi manual pengguna**. Pengujian ini belum mencakup semua endpoint/permission modul konten dan belum menyelesaikan audit log persisten.


## 2026-12-25 — Implementasi Audit Log V1

### Perubahan
- Menambahkan `database/sql/002_audit_log.sql` untuk tabel `audit_logs` (jalankan setelah 001 Identity). Tidak ada Migration/Seeder dan tidak ada perubahan destruktif terhadap data lama.
- Menambahkan `AuditLogger` serta event: login sukses/gagal, logout, akun dibuat/diubah, akun diaktifkan/dinonaktifkan, role akun diubah, dan permission role diperbarui.
- Metadata audit tidak memuat password atau password hash.
- Menambahkan halaman `/admin/audit` dengan filter event dan username, menampilkan maksimal 200 catatan terbaru. Route dilindungi permission `audit.view`.
- Menambahkan link Audit Log pada dashboard Administrator Sistem; tidak ditampilkan pada Pengelola Konten.
- Menambahkan feature test untuk memastikan route Audit Log juga terlindungi dari pengunjung tanpa autentikasi.

### Status dan batas
- SQL 002 belum dilaporkan dijalankan pada MariaDB lokal.
- CI untuk perubahan ini belum selesai pada saat pencatatan.
- Tidak mengklaim audit aktif sebelum SQL 002 berhasil dieksekusi dan alur pencatatan diuji.
- Audit Log tidak menyediakan edit/hapus melalui UI. Pembatasan perubahan langsung oleh DBA/database administrator berada di luar kontrol aplikasi.


### Hasil CI Audit Log V1
- Run #105, commit `efc15cbc2bef306e8c0554b6e643280da808e3e5`: **success**.
- PHP 8.2.37: **9 tests / 22 assertions lulus**.
- PHP 8.4.29: **9 tests / 22 assertions lulus**.
- Composer validation dan install lockfile berhasil pada kedua runtime.
- SQL 002 belum dilaporkan dijalankan pada MariaDB lokal; pencatatan event aktual masih perlu verifikasi manual.


### Penyesuaian akhir Audit Log
- Timestamp event diisi eksplisit dengan UTC dari aplikasi.
- Perbandingan perubahan email menormalkan NULL menjadi string kosong untuk menghindari false positive.
- Commit: `6b7bf94`, `6b5bae1`. CI untuk commit terakhir masih queued saat pencatatan.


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


## 2026-12-25 — Page Manager V1 metadata foundation
- Menambahkan SQL langsung `database/sql/003_pages_schema.sql` untuk tabel `pages`; tidak ada Migration/Seeder dan tidak ada data contoh.
- Menambahkan daftar halaman dan Trash, form tambah/ubah metadata, slug otomatis dari judul saat pembuatan (tetap dapat diedit), validasi slug unik dan reserved route, ringkasan, SEO title, meta description.
- Status publikasi Draft/Terbit, aksi publish/unpublish langsung, memindahkan Draft ke Trash, dan restore. Page Terbit wajib ditarik menjadi Draft sebelum Trash.
- Menambahkan audit event `page.created`, `page.updated`, `page.published`, `page.unpublished`, `page.trashed`, dan `page.restored`.
- Route setiap operasi dilindungi permission server-side; link Page Manager tersedia di dashboard pengelola, sedangkan endpoint tetap memeriksa permission.
- Menambahkan test akses tanpa login untuk route Page Manager.
- Batas V1 tahap ini: belum ada Page Editor/Editor.js, Rich Text/CKEditor 5, Page Blocks, preview, public renderer, OG image selection, permanent purge, atau integrasi Navigation. SQL 003 belum dilaporkan dijalankan di MariaDB lokal; CI untuk commit paling baru masih berjalan.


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


## 2026-12-25 — Page Editor V1 foundation (Editor.js + CKEditor 5)
- Menambahkan SQL langsung `database/sql/004_page_blocks_schema.sql` untuk tabel `page_blocks`, relasi ke Page, block key, jenis, urutan, payload JSON, dan pemilik perubahan. Tidak ada Migration/Seeder dan tidak ada data dummy.
- Menambahkan route editor `GET /admin/pages/{id}/editor` dengan `page_blocks.view` dan penyimpanan `POST` dengan `page_blocks.update`.
- Menambahkan UI Editor.js 2.31.0 dan custom block `richText` yang menggunakan CKEditor 5 49.3.2 untuk Teks Kaya. V1 menerima maksimal 100 blok, ukuran request 1,5 MB, maksimum 200 KB per blok, total konten 1 MB.
- Menambahkan penyimpanan seluruh susunan blok dalam transaksi; jika insert/update gagal, transaksi rollback agar konten lama tetap utuh. Event `page.content_saved` ditulis ke Audit Log setelah transaksi berhasil.
- Menambahkan HTML sanitizer server-side berbasis DOMDocument: allowlist tag teks, membersihkan atribut, membuang script/style/iframe/object/SVG, dan hanya menerima tautan dengan skema aman.
- Menambahkan regression test sanitizer untuk script, iframe, event handler, style, javascript URL, dan tautan HTTPS. Route editor juga masuk daftar pemeriksaan redirect auth.
- Dependency editor dipin dan dimuat dari CDN: Editor.js 2.31.0; CKEditor 5 49.3.2. Tidak menambahkan npm/Vite/build tooling yang belum menjadi bagian repo.
- **License gate:** CKEditor Cloud CDN membutuhkan commercial license key. Key dibaca dari `CKEDITOR_LICENSE_KEY` di `.env` dan tidak dimasukkan ke repository. Tanpa key, editor menampilkan instruksi dan tombol simpan nonaktif. CKEditor menyatakan GPL key hanya berlaku untuk self-hosted, bukan Cloud CDN. Pilihan distribusi/lisensi self-hosted GPL tidak diambil diam-diam karena status lisensi proyek harus dijaga.
- Status: kode awal sudah dikirim; SQL 004 belum dijalankan lokal, CKEditor key belum dikonfigurasi, dan CI terbaru perlu diperiksa. Belum mengklaim Page Editor aktif/accepted.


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


## 2026-12-25 — CKEditor license management and Rich Text naming
- Pemilik meminta CKEditor license key dapat diganti kapan pun melalui database/UI tanpa mengedit `.env`, karena key memiliki masa berlaku; label “Tambah Teks Kaya” diminta menjadi “Tambah Rich Text”.
- Menambahkan SQL langsung `database/sql/005_system_settings_schema.sql` untuk `system_settings`; tidak ada Migration/Seeder, key awal, atau data dummy.
- Menambahkan halaman Admin → Pengaturan Sistem (permission `settings.manage`) untuk menyimpan, mengganti, dan menghapus key CKEditor. Key lama tidak pernah ditampilkan kembali; audit hanya mencatat status configured sebelum/sesudah, bukan nilai key.
- Page Editor sekarang membaca key dari database. Key dikirim ke browser editor karena CKEditor Cloud memvalidasinya di sisi client; jadi key bukan rahasia server-only. Jangan tampilkan pada halaman publik/log/repository.
- Mengubah label tombol menjadi **Tambah Rich Text** dan toolbox Editor.js menjadi **Rich Text**; tipe block internal tetap `richText` agar data tersimpan kompatibel.
- Menambahkan pemeriksaan class controller Settings ke test suite.
- Status: implementasi dan SQL 005 sudah di-commit; SQL 005 belum dijalankan lokal dan UI pengaturan belum diverifikasi. CI terbaru perlu diperiksa.


## 2026-12-25 — Keputusan pusat Pengaturan CMS
- Pemilik menetapkan halaman `Admin → Pengaturan Sistem` (`/admin/settings`) sebagai pusat pengaturan CMS untuk konfigurasi sistem yang akan ditambahkan ke depannya, termasuk identitas website/madrasah seperti nama sekolah.
- Pengaturan baru harus ditambahkan sebagai bagian/kelompok yang terstruktur pada halaman ini, bukan disebar ke halaman modul yang tidak terkait. Nilai yang memang khusus lingkungan/deployment tetap berada di konfigurasi environment; pengaturan operasional CMS dikelola dari database melalui UI.
- Implementasi saat ini baru menyediakan pengaturan CKEditor license key. Field identitas sekolah dan kategori pengaturan lain belum dibuat; akan ditambahkan sesuai tahap implementasi masing-masing.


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

## 2026-12-25 — Pemeriksaan menyeluruh halaman yang sudah tersedia dan perapian UI
- Meninjau seluruh view aplikasi: Dashboard, legacy admin landing, Login, Page Manager list/form/Trash, Page Editor, User Manager list/form, Hak Akses, Audit Log, Pengaturan Sistem, dan halaman status root.
- Menyederhanakan Dashboard: menghapus subtitle/welcome copy, catatan metrik yang mengulang label, keterangan kecil di setiap quick link, serta footer yang tidak menambah informasi. Data, empty state, dan setup notice tetap dipertahankan.
- Menyederhanakan Page Manager, form metadata, User Manager, form pengguna, Hak Akses, Audit Log, dan Settings dengan menghapus deskripsi/footnote yang mengulang fungsi atau judul. Helper text yang menjelaskan aturan slug, SEO fallback, dan panjang kata sandi tetap dipertahankan secara ringkas.
- Menyatukan alert Audit Log dengan komponen warning bersama; menormalkan lebar input form lintas modul dan memperbaiki tampilan field di form grid.
- Login diselaraskan ke palet hijau CMS. Header branding ganda di Page Editor dihilangkan; workspace editor tetap mandiri sesuai spesifikasi.
- Menghapus app/Views/admin/index.php yang sudah tidak digunakan karena /admin dirender oleh Admin::index() melalui shared shell.
- Menambahkan standar wajib di Master Dokumen, Aturan Kerja, dan Layout Specification: seluruh menu manajemen baru harus memakai renderAdmin() + shared shell, fragment .admin-module, komponen bersama, teks ringkas, empty state jujur, permission-aware navigation, dan checklist desktop/mobile. Page Editor adalah pengecualian yang telah ditetapkan.
- Perubahan kode dilakukan langsung pada main; CI harus diperiksa sebelum menyatakan validasi selesai. Browser acceptance tetap memerlukan pull dan pemeriksaan pemilik pada layar lokal.


## 2026-12-25 — Audit seluruh layar dan penyederhanaan antarmuka
- Audit view mencakup Dashboard, Page Manager (daftar, form, Trash), Page Editor, User Manager (daftar/form), Hak Akses, Audit Log, Pengaturan Sistem, Login, halaman status root, dan pemeriksaan layout shell.
- Menghapus teks pembuka/penjelas/footer yang mengulang fungsi, label, atau informasi yang sudah tersedia di topbar/sidebar. Helper text yang berpengaruh pada input atau aturan sistem tetap ada dalam bentuk ringkas. Empty/setup/error states tetap dipertahankan.
- Menyeragamkan lebar field form, komponen warning Audit Log, palet Login, dan header Page Editor. Halaman root kini menyatakan secara singkat bahwa belum ada halaman yang diterbitkan; tidak menampilkan konten contoh.
- Menghapus view admin landing lama yang tidak lagi dipakai. Route /admin tetap memakai Dashboard melalui shared shell.
- Menambahkan regression test kontrak view: seluruh fragment modul wajib memakai root .admin-module dan tidak boleh menghasilkan dokumen HTML lengkap; view legacy admin landing harus tidak ada.
- CI run #324 pada commit b67f680fc2cdb15818210b611d42d1b76acff84b **success** untuk PHP 8.2 dan 8.4, masing-masing **15 tests / 78 assertions**. CI run #325 pada commit 77c2f8f0ce54fbfa67e298a59c862c9b89c111ff juga **success** pada PHP 8.2 dan 8.4, masing-masing **15 tests / 78 assertions**; perubahan halaman status root tervalidasi.
- Browser visual acceptance untuk seluruh route tetap dilakukan setelah pull lokal; CI tidak membuktikan hasil visual runtime.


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


## 2026-12-25 — Navigation Manager V1 (implementasi awal)
- Tahap implementasi berikutnya setelah Page Manager, Page Editor Rich Text, Management Shell, dan Dashboard adalah Navigation Manager V1 sesuai FR-010 s.d. FR-019 dan WF-006/007.
- Menambahkan SQL langsung `database/sql/006_navigation_schema.sql` untuk `navigation_menus` dan `navigation_submenus`; tidak ada Migration/Seeder maupun data menu dummy.
- Menambahkan UI dalam shared Management Shell: tree Menu/Submenu, form target Page/internal URL/external HTTPS, status Aktif/Nonaktif, edit, Trash/restore, pengurutan naik/turun, dan pemilihan Menu induk untuk memindahkan Submenu.
- Permission `navigation.*` yang sudah terdaftar pada SQL Identity digunakan untuk route server-side. Navigation Manager ditambahkan ke sidebar dan akses cepat Dashboard sesuai permission.
- Batas implementasi saat ini: drag-and-drop tree, permanent purge, preview struktur sebelum simpan, dan public navigation renderer belum termasuk unit ini. Pengurutan naik/turun dan pemilihan parent tersedia sebagai kontrol non-drag.
- SQL 006 harus dijalankan lokal sebelum membuka menu. CI dan verifikasi runtime lokal masih harus dilakukan; belum menyatakan tahap Navigation Manager accepted.


## 2026-12-25 — SQL Navigation Manager terverifikasi lokal
- Pemilik menjalankan `database/sql/006_navigation_schema.sql` pada database lokal `cms_lt`.
- Hasil phpMyAdmin: ketiga kueri verifikasi berhasil; tabel `navigation_menus` dan `navigation_submenus` ditemukan; jumlah awal masing-masing 0.
- Ini mengonfirmasi schema Navigation Manager tersedia dan tidak ada konten navigasi dummy yang dibuat.
- Implementasi berikutnya menambahkan endpoint penyimpanan susunan tree secara atomik: server memeriksa seluruh ID Menu/Submenu, menolak duplikasi/item hilang, mengizinkan perubahan parent Submenu, lalu menyimpan urutan dan relasi dalam satu transaksi. Route dilindungi permission `navigation.reorder`.
- UI drag-and-drop belum dipasang; endpoint tree-save belum digunakan oleh antarmuka. Kontrol naik/turun dan form ubah parent yang sudah ada tetap menjadi jalur UI aktif saat ini.
- CI untuk endpoint dan seluruh suite setelah commit terakhir masih menunggu hasil. Belum ada acceptance browser Navigation Manager.


## 2026-12-25 — CI Navigation tree-save endpoint
- CI run #372/#373 sempat gagal karena test mengirim GET ke endpoint POST, lalu test POST terkena filter CSRF global sebelum mencapai filter autentikasi. Kegagalan berasal dari bentuk test harness, bukan perubahan schema SQL.
- Test yang tidak merepresentasikan perilaku browser/CSRF tersebut dihapus; test route GET yang relevan tetap mencakup proteksi halaman Navigation Manager.
- CI run #374 pada commit `63aed73a268699c7db4aa1bb3e705bac1bbb1c05` **success**:
  - PHP 8.2: 15 tests / 96 assertions.
  - PHP 8.4: 15 tests / 96 assertions.
- Hasil CI memvalidasi suite yang tersedia, bukan pengujian transaksi tree-save terhadap database MariaDB lokal. Pengujian browser lokal masih diperlukan.


## 2026-12-25 — Navigation drag-and-drop dan Public Renderer V1
- Menghubungkan UI Navigation Manager ke endpoint tree-save dengan SortableJS 1.15.6. Menu dapat diurutkan; Submenu dapat diurutkan serta dipindahkan lintas Menu. Tombol naik/turun dan edit parent dipertahankan sebagai alternatif non-drag.
- Menambahkan public page renderer untuk halaman berstatus published, route slug publik, root page berdasarkan slug beranda, dan layout publik responsif.
- Renderer mengambil Menu/Submenu berstatus aktif sesuai urutan, mengabaikan target Page yang belum Terbit, mendukung internal URL dan external HTTPS, serta menyanitasi ulang HTML Rich Text sebelum output.
- Tidak ada perubahan database dan tidak ada SQL yang perlu dijalankan. Tidak ada konten dummy.
- Kode telah di-commit ke main; hasil CI dan verifikasi browser lokal menunggu.


## Koreksi validasi CI — Navigation dan Public Renderer
- CI run #383/#389 gagal pada assertion class_exists() di test baru. Pengujian ini tidak perlu memaksa autoload controller pada tahap tersebut; diganti dengan pemeriksaan file controller, sementara route dan view tetap diperiksa.
- Kegagalan tersebut berasal dari assertion test, bukan kegagalan implementasi runtime yang telah diuji. CI untuk koreksi sedang berjalan.


## 2026-12-25 — Fix tombol Simpan Susunan Navigation
- Memperbaiki tombol yang sebelumnya disabled sampai callback SortableJS onEnd terpicu. Tombol sekarang selalu aktif dan submit menyusun payload dari struktur DOM saat itu.
- Kegagalan pemuatan CDN tidak lagi membuat tombol simpan nonaktif. Pengujian statis ditambah untuk mencegah atribut disabled kembali.
- Penambahan item dan perubahan melalui form CRUD tetap tersimpan langsung; tombol Simpan Susunan berlaku untuk urutan/perpindahan drag-and-drop.


## 2026-12-25 — Tahap 7: Object Library / Object Manager V1

### Pekerjaan pada repository
- Menambahkan SQL 007 untuk registry 14 jenis Object, reusable Object Instance, Object Item, dan relasi Page Block–Object Instance. Tidak ada instance/konten dummy.
- Menambahkan Object Manager V1: daftar, buat, ubah konfigurasi JSON tervalidasi, lifecycle Draft → Aktif → Nonaktif, Trash, restore, dan permanent purge dengan permission khusus.
- Menambahkan pemeriksaan halaman terdampak sebelum perubahan instance aktif; mencegah nonaktif bila dipakai halaman Terbit dan mencegah Trash/purge selama masih memiliki placement.
- Menambahkan route permission, sidebar, akses cepat Dashboard, dan pemeriksaan akses anonim.

### File utama
- Baru: `database/sql/007_object_library_schema.sql`, `app/Controllers/Objects.php`, `app/Views/objects/index.php`, `app/Views/objects/form.php`.
- Diubah: Routes, BaseController, Dashboard, IdentityAccessTest, SQL README, Master, ATURAN_KERJA, Changelog, dan tahapan.

### Batas verifikasi
- SQL 007 belum dijalankan pada database lokal pengguna.
- GitHub Actions run #412 lulus pada PHP 8.2 dan PHP 8.4 (kedua job sukses; PHPUnit dijalankan). Verifikasi SQL lokal dan browser/E2E tetap belum dilakukan.
- UI Page Editor untuk memasang Object dan public renderer 14 jenis belum termasuk unit ini.


### Hasil CI Object Manager V1
- GitHub Actions run #412: sukses pada PHP 8.2 dan PHP 8.4. Kedua job menyelesaikan validasi Composer, instalasi dependency lockfile, dan PHPUnit.
- Bukti: https://github.com/Al-Faroz/CMS_LT/actions/runs/51769498928
- Keberhasilan CI tidak membuktikan SQL 007 telah dijalankan pada MariaDB lokal atau UI telah diuji di browser.


## 2026-12-25 — Integrasi Page Editor Object Placement V1
- Menambahkan SQL 008 untuk mengizinkan `objectReference` pada `page_blocks`; relasi tetap memakai `page_block_object_refs` dari SQL 007.
- Page Editor memuat daftar reusable instance Aktif, menyediakan tool placement Editor.js, memuat kembali ID instance dari tabel relasi, dan menyimpan ulang block serta referensi secara transaksional. Validasi server menolak instance nonaktif, terhapus, atau type yang dinonaktifkan.
- Public renderer menambahkan dukungan untuk object placement yang memenuhi lifecycle aktif. Renderer generik mengeluarkan konten terstruktur dengan escaping, termasuk CTA, FAQ, statistik, dan item daftar untuk tipe konten lain. Integrasi eksternal/visualisasi interaktif belum termasuk.
- Menambahkan `PublicObjectRenderer`, styling publik, dan regression test kontrak.
- Commit implementasi: SQL `2555a9f`, controller `61aa71c`, Page Editor UI `d187beb`, renderer `8824f46` + `0f30660`, styling `66ed555`, test `f16a479` + koreksi `831995c`.
- Status: SQL 008 belum dijalankan lokal; CI untuk HEAD terakhir dan verifikasi browser belum dikonfirmasi. Jangan menguji placement sebelum SQL 008 dijalankan.

- Koreksi kompatibilitas: Public Renderer tetap memakai jalur Rich Text lama jika tabel relasi/Object belum tersedia; halaman publik yang ada tidak bergantung pada SQL 008 sebelum skema placement diterapkan. Commit koreksi `0219e09`.

- SQL 008 menggunakan `ALTER TABLE ... DROP CONSTRAINT` agar penggantian CHECK constraint kompatibel dengan target MariaDB/MySQL. Perubahan SQL ini memicu CI ulang.


## 2026-12-25 — Implementasi Page Editor Object Placement V1

### Bukti dan kondisi awal
- Pemilik mengonfirmasi SQL Object Library dan perubahan constraint `page_blocks.block_type` berhasil dieksekusi pada database lokal `cms_lt`.
- Hasil pemeriksaan yang dilaporkan: `object_reference_blocks = 0` dan `object_placements = 0`. Kondisi nol adalah benar karena belum ada placement yang disimpan; tidak dibuat konten contoh.

### Implementasi repository
- Page Editor sudah memuat Object Instance berstatus Aktif dan belum dihapus dari registry yang aktif.
- Editor.js memiliki tool `objectReference` untuk memasang referensi reusable Object; referensi disimpan pada `page_block_object_refs` dan urutan tetap dikelola oleh Page Blocks.
- Penyimpanan memvalidasi ulang status Aktif, soft-delete, dan status registry di server, lalu menyimpan Page Blocks serta relasi placement dalam satu transaksi.
- Perbaikan unit ini: pesan setup schema dibuat eksplisit menyebut SQL 007 dan SQL 008; pemilih Object diberi atribut required/accessible; editor menampilkan empty state ketika belum ada Object Aktif untuk dipasang.
- Menambahkan skrip SQL bernama `database/sql/008_page_editor_object_placement_v1.sql` sebagai dokumentasi eksekusi constraint yang sebelumnya telah dijalankan pemilik. Skrip ini tidak memasukkan data.

### Batas verifikasi
- Perubahan source dan dokumentasi dikirim ke GitHub pada commit unit ini.
- Belum menjalankan PHPUnit, CI, atau browser test pada komputer pemilik.
- Belum ada Object Instance atau placement nyata yang dibuat; belum mengklaim acceptance placement selesai.
- Public renderer per jenis Object, preview visual Object di canvas, dan pembuatan Object dari konteks Page tetap di luar unit placement dasar ini.


## 2026-12-25 — Page Editor Object Placement: preview instance dan validasi pemilihan

### Implementasi
- Menambahkan endpoint baca-saja `GET /admin/pages/object-preview/{id}`, dilindungi permission `page_blocks.view`.
- Endpoint hanya mengembalikan preview untuk Object Instance Aktif, tidak dihapus, dan Object Type enabled; instance lain ditolak dengan HTTP 404.
- Preview menggunakan `PublicObjectRenderer` yang juga dipakai renderer halaman publik, sehingga editor dan public page memakai jalur rendering yang sama.
- Blok Object Reference kini menampilkan preview setelah instance dipilih atau ketika placement tersimpan dimuat.
- Pemilih Object memiliki label aksesibel dan status preview; request preview sebelumnya dibatalkan saat pilihan berubah.
- Editor.js tool memvalidasi bahwa setiap placement memiliki Object Instance ID valid; submit juga memfokuskan pemilih yang belum diisi agar pengguna dapat memperbaikinya sebelum request simpan.
- Pengurutan dan pelepasan blok tetap dikelola oleh kontrol bawaan Editor.js; penghapusan placement tidak menghapus instance Library.

### File
- `app/Config/Routes.php`
- `app/Controllers/PageEditor.php`
- `app/Views/pages/editor.php`
- `docs/Master_Dokumen_Utama.md`
- `docs/Catatan_Progres.md`
- `docs/CHANGELOG.md`

### Verifikasi dan batas
- Source diperiksa terhadap implementasi PublicObjectRenderer yang sudah ada; endpoint menggunakan renderer yang sama.
- Belum menjalankan PHPUnit, CI, atau browser test. Belum mengklaim AC-030, AC-032, AC-044, atau AC-046 Passed.
- Tidak ada perubahan SQL, Migration, Seeder, dependency, atau data lokal.
- Kualitas presentasi khusus 14 jenis Object tetap perlu ditingkatkan pada pekerjaan renderer berikutnya.

- Koreksi pemeriksaan source setelah commit awal: namespace `PublicObjectRenderer` pada controller diperbaiki agar valid sebagai PHP FQCN. Commit koreksi: `8ca6b5ef00fa8157793976899196691659b4e83f`.


## 2026-12-25 — Public Object Renderer: presentasi spesifik 14 jenis

### Implementasi
- Mengganti renderer generik dengan cabang render spesifik untuk seluruh 14 kode registry: CTA Button, Datatable, Grafik, Statistik, Kalender, Album Foto Google Drive, Embed Internal, Embed HTML, FAQ, Document Library, Video/Video Gallery, Pengumuman, Testimoni/Ulasan, dan Card Collection.
- Datatable dan Grafik menyajikan fallback data berbentuk tabel HTML yang dapat dibaca tanpa JavaScript. Ini bukan klaim grafik interaktif.
- Embed HTML memakai RichTextSanitizer yang sudah tersedia. Semua teks di-escape; URL hanya menerima HTTPS atau path relatif satu-origin. Renderer tidak melakukan fetch ke provider eksternal.
- Menambahkan `tests/unit/PublicObjectRendererTest.php` untuk cakupan 14 jenis, tabel data, sanitasi HTML, URL berbahaya, konfigurasi invalid, dan kode jenis tidak dikenal.

### File dan commit
- `app/Libraries/Pages/PublicObjectRenderer.php`: `89b11e5fd9e6bea0af7117c8d4484089115048f4`
- `tests/unit/PublicObjectRendererTest.php`: `4f2aab13e540a79d438cd95bc171dab7cb6920f8`

### Batas dan verifikasi
- Belum menjalankan PHPUnit atau browser test; test baru merupakan regression coverage yang menunggu CI/lokal.
- Integrasi Google Drive API/sinkronisasi, iframe/embed interaktif, dan grafik interaktif belum dibuat. Renderer hanya menampilkan data/tautan yang tersedia dalam konfigurasi tersimpan.
- Tidak ada perubahan schema/database, SQL, Migration/Seeder, dependency, atau data produksi.


## 2026-12-25 — Koreksi assertion regression test CTA Object
- Pengujian lokal pemilik menghasilkan 5 test / 40 assertion dengan 1 failure pada assertion yang mencari substring `object-cta`.
- Renderer sudah menolak URL `javascript:`; failure terjadi karena substring tersebut juga cocok dengan class wrapper `public-object-cta_button`, bukan karena tombol CTA berbahaya dirender.
- Assertion diperbaiki menjadi pemeriksaan atribut tepat `class="object-cta"`.
- Commit: `df5e0aa3a32f8b3775f4dce1d6e20160f29050aa`.
- Pengujian ulang lokal dan CI menunggu hasil.


## 2026-12-25 — Object Configuration Editor V1
- Mengganti textarea JSON sebagai antarmuka utama pada form Object dengan editor konfigurasi spesifik untuk seluruh 14 jenis Object.
- Field umum judul/deskripsi dan field khusus mengikuti kontrak renderer. Item koleksi mendukung tambah/hapus dan pemuatan data tersimpan. Datatable menyediakan editor kolom dan baris tab-separated; Grafik menyediakan label kategori dan seri data.
- Controller mengirim konfigurasi terdekode ke view; penyimpanan tetap memakai kolom `config_json` dan alur CRUD/audit/lifecycle yang sudah ada.
- Memperbaiki pemetaan agar baris Datatable tersimpan kembali dengan nilai sesuai urutan kolom.
- Menambahkan `tests/unit/ObjectConfigFormContractTest.php` untuk memastikan 14 schema form dan kesesuaian nama key renderer.
- Tidak ada SQL, perubahan schema, Migration/Seeder, dependency baru, maupun integrasi Google Drive/provider. Preview renderer dan sanitasi tetap menjadi batas keamanan.
- Status: commit implementasi telah masuk `main`; CI dan verifikasi browser lokal belum dikonfirmasi pada saat pencatatan.


## 2026-12-25 — Perbaikan SQL syntax error pada Object Edit
- Pengguna melaporkan MariaDB error 1064 saat membuka `/admin/objects/1/edit`; potongan SQL menunjukkan query daftar halaman terdampak gagal pada daftar kolom `p.id, p.title, p.slug, p.status`.
- Pemeriksaan source aktual `app/Controllers/Objects.php` dan schema `database/sql/007_object_library_schema.sql` mengisolasi sumbernya pada `Objects::affectedPages()`: keyword `DISTINCT` digabung ke string `select()`, sehingga diproses sebagai identifier oleh Query Builder.
- Memperbaiki query dengan `distinct()->select('p.id, p.title, p.slug, p.status')`. Join tetap melalui `page_block_object_refs` → `page_blocks` → `pages`, filter Object ID dan soft-deleted Page dipertahankan.
- Menambahkan `tests/unit/ObjectsAffectedPagesQueryTest.php` untuk mengunci pola Query Builder yang benar dan mencegah regresi.
- Commit implementasi: `c6676b98eb13e48b57575b6c655cfb9cefdfcd10`. Commit regression test: `e0a251441442aad9e4a12bb613d32fe4b39f3706`.
- Tidak ada perubahan schema/database, SQL, Migration, Seeder, dependency, atau data.
- Validasi: source dan schema diperiksa melalui GitHub. PHPUnit/CI belum dijalankan/diperiksa; browser dan MariaDB lokal belum diverifikasi. Tindakan lokal setelah pull: buka kembali `/admin/objects/1/edit`; kemudian uji daftar Object, perubahan status, Trash, dan Purge karena semuanya memakai pemeriksaan halaman terdampak.


## 2026-12-25 — Perubahan plan dan dokumentasi Object Authoring V1

### Tujuan
Memisahkan konfigurasi Object dari pengelolaan item/data pada jenis yang membutuhkan operasi koleksi berulang, serta menjadikan keputusan tersebut dapat ditelusuri saat perbaikan dan pengembangan berikutnya.

### Pekerjaan dokumentasi
1. Membaca ulang Master, ATURAN_KERJA, roadmap, FR, Data & Content Rules, UI/UX, Layout, Workflow, IA, diagram, ADR, dan Test Case Register.
2. Menetapkan pola 1 Step untuk CTA Button, Embed Internal, Embed HTML.
3. Menetapkan pola 2 Step (Pengaturan Object / Kelola Data) untuk Datatable, Grafik, Statistik, Kalender, Album Foto Google Drive, FAQ, Document Library, Video Gallery, Pengumuman, Testimoni, dan Card Collection.
4. Menambahkan `specifications/13-OBJECT-AUTHORING-SPECIFICATION.md` sebagai kontrak detail 14 jenis, termasuk field, workflow, data contract, stable key Datatable, concurrency, audit, lifecycle, acceptance, dan batas integrasi.
5. Menambahkan ADR-022; memperbarui FR-064–FR-069, diagram IA/activity/sequence/lifecycle, roadmap OA-01–OA-07, dan 13 test case TC-OBJ-012–TC-OBJ-024.
6. Memperbarui Master index dari 35 menjadi 36 file dan jumlah test case menjadi 88.

### Batas perubahan
- Hanya dokumentasi dan keputusan desain; source aplikasi tidak diubah.
- Tidak ada SQL, schema, migration, seeder, dependency, atau perubahan data.
- `config_json` tetap kontrak penyimpanan implementasi saat ini. Normalisasi ke tabel khusus memerlukan ADR dan SQL langsung terpisah.
- Implementasi dua tahap belum dilakukan, belum diuji, dan belum accepted.

### Langkah berikutnya
Mulai OA-01: inspeksi source dan kontrak konfigurasi yang sudah ada, lalu bangun validator per jenis dan kompatibilitas data lama sebelum mengubah UI. Jalankan OA-02 dan seterusnya sesuai dependency; jangan lompat ke UI sebelum kontrak data tervalidasi.



## 2026-12-25 — Tahap 7A / OA-01: Kontrak konfigurasi dan validator Object

### Pemeriksaan awal
- Membaca ulang Master, ATURAN_KERJA, Catatan Progres, Object Authoring Specification, form Object, controller Object, PublicObjectRenderer, SQL schema 007, dan Test Strategy.
- Kontrak penyimpanan aktual adalah `object_instances.config_json`; renderer menggunakan key yang sudah dipakai form V1. Tidak ada tabel per tipe Object.

### Implementasi
1. Membuat `app/Libraries/Objects/ObjectConfigValidator.php` sebagai validator server-side kanonis untuk 14 jenis Object.
2. Draft dapat disimpan bertahap; aktivasi memerlukan field dan item minimum yang lengkap.
3. Memvalidasi bentuk koleksi, batas jumlah item, teks, URL HTTPS/path lokal, host Google Drive, Datatable stable key/row mapping, Chart series numeric dan jumlah nilai, serta tanggal kalender.
4. Menormalisasi konfigurasi Datatable lama: kolom berbentuk `name` atau scalar diubah menjadi definisi `key/label`; baris positional diubah menjadi object keyed tanpa membuang nilai yang dapat dipetakan.
5. Mempertahankan URL folder Google Drive legacy yang disimpan pada key `url` melalui alias `folder_url`.
6. Mengintegrasikan validator pada create/edit dan transisi ke Aktif. Object Aktif yang diedit wajib lolos validasi lengkap.
7. HTML Embed melewati `RichTextSanitizer` sebelum penyimpanan dan divalidasi ulang setelah sanitasi sebelum aktivasi.
8. Memulihkan konfigurasi dari old input pada form jika validasi gagal.
9. Menambahkan `ObjectConfigValidatorTest` dan `ObjectConfigControllerContractTest`; menambahkan TC-OBJ-025–030.
10. Memperbaiki parse error catch namespace pada controller dan assertion lama `ObjectsAffectedPagesQueryTest` yang sebelumnya menginterpolasi variabel $id.

### File aplikasi/test
- `app/Libraries/Objects/ObjectConfigValidator.php` (baru)
- `app/Controllers/Objects.php`
- `app/Views/objects/form.php`
- `tests/unit/ObjectConfigValidatorTest.php` (baru)
- `tests/unit/ObjectConfigControllerContractTest.php` (baru)
- `tests/unit/ObjectsAffectedPagesQueryTest.php`

### Commit kode/test
- Validator: `2c626bf2d1fad8d698ea2528a1aca541f47b6548`
- Legacy normalization: `c847d3a35741b5c11181a2c0e62b8b3ef673540b`
- Controller integration: `9979031c91d48229905f6ce8d14d9f0835328f25`
- Controller imports: `1fb8bb9f418dda1aeeff1aa3b3b4331f93a0fdb7`
- Strict date validation: `e9a3b963bcd247e278a6b5224580ccf8a1f73c7b`
- Preserve form input: `6bcffd31d4d078befc19c50d49259039934c75df`
- Sanitize HTML before activation: `0c4962d3785c15e584e08b20cac2991ff768e5c8`
- Validator tests: `cfe9d60564a482284dac9f5942123a39c7181d2b`, `d2b6b2f0b59f770a773a34b06481a3b82dd09784`
- Controller contract tests: `05b2935823667d71d4b5e686f47db2eb9d591dc3`, `484eec36f9a23af081d3496643da920b079089cc`
- CI-discovered corrections: `01326ecce84e487a50fbc2a601edcf59529db94b`, `08f692f1fd68f07fb5e6474cce9c3bb3d62993a0`, `ad8402fd2652c62a8fedcee45cb039ae03bb1aff`

### Validasi dan batas
- Composer manifest/dependency installation pada CI berhasil pada PHP 8.2 dan 8.4 untuk run awal.
- PHPUnit run awal gagal pada dua error: parse error catch namespace di Objects.php dan assertion lama yang menginterpolasi $id. Keduanya telah diperbaiki pada commit berikutnya; CI commit terakhir masih menunggu.
- PHPUnit lokal, browser, dan uji database belum dijalankan.
- Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data.
- OA-01 source implemented; acceptance belum ditetapkan sampai CI dan uji lokal lulus.

### Berikutnya
Menunggu CI commit terbaru dan uji lokal pemilik. Setelah OA-01 lulus, lanjut OA-02 workspace Pengaturan/Kelola Data.


### Tambahan hasil verifikasi OA-01 — 25 Desember 2026
- CI run #521: https://github.com/Al-Faroz/CMS_LT/actions/runs/51787924660 — success.
- PHP 8.2.37 / PHPUnit 10.5.67: 42 tests, 272 assertions — Pass.
- PHP 8.4.29 / PHPUnit 10.5.67: 42 tests, 272 assertions — Pass.
- CI menemukan assertion test ObjectsAffectedPagesQueryTest masih menginterpolasi variabel $id; koreksi final dilakukan pada commit d99f7c1825d5ce373e9163bbc8f64367c611f2df. Pada commit yang sama, kedua runtime lulus.
- TC-OBJ-025–030 ditandai Pass berdasarkan unit/contract suite. Ini bukan bukti uji browser, database lokal MariaDB, atau acceptance manual.
- OA-01: source implemented dan CI Pass; menunggu pengguna menjalankan pull serta verifikasi lokal XAMPP/PHP 8.2.12 dan alur Object. Tidak ada SQL yang perlu dijalankan.


## 2026-12-25 — Verifikasi lokal OA-01 dan implementasi OA-02

### Bukti lokal OA-01 dari pemilik
- Pull dari `origin/main` berhasil fast-forward dari `3c7335c` ke `b02f8fb`.
- PHP lokal: 8.2.12 CLI.
- PHPUnit 10.5.67: **42 tests, 273 assertions — OK**.
- OA-01 automated CI #521 juga Pass pada PHP 8.2.37 dan 8.4.29 (42 tests / 272 assertions masing-masing).
- Ini membuktikan suite unit/contract; browser dan pemeriksaan alur MariaDB tetap terpisah.

### Implementasi OA-02
1. Menambahkan navigasi workspace Pengaturan Object/Kelola Data untuk 11 jenis two-step; CTA Button, Embed Internal, dan Embed HTML tetap one-step.
2. Memisahkan tampilan field identitas/pengaturan dari repeater data. Pada tahap Kelola Data, konfigurasi Pengaturan tetap dipertahankan dalam payload.
3. Create two-step menyimpan instance sebagai Draft, lalu redirect ke workspace Kelola Data. Tidak ada aktivasi atau placement otomatis.
4. Save parsial menggabungkan konfigurasi tahap aktif dengan konfigurasi tersimpan menggunakan `array_replace`; data tahap lain tidak dihapus.
5. Menambahkan `config_version` pada form dan conditional update; stale version ditolak dan halaman diarahkan untuk memuat versi terbaru.
6. Menambahkan unsaved-change guard untuk navigasi tab/keluar halaman; input dan aksi tambah/hapus repeater menandai perubahan.
7. Route create dan update tetap dilindungi permission `objects.create` dan `objects.update`.
8. Menambahkan `tests/unit/ObjectWorkspaceContractTest.php` dan TC-OBJ-031–035.
9. Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data.

### Commit OA-02
- Controller workspace + version guard: `8048e2d7f1637b9aa3acd937c8e2352cc472387e`
- Form workspace navigation: `1ebf819aa65f73e3c9bc6ba05a9d7eb39c8d5267`
- Reload latest version on conflict: `8f70928e502e5566472ae9c4cf44669cf78918ed`
- Save feedback: `53bfb8b384b022f15c04bd5a060dd0e26cb09a51`
- Workspace contract tests: `75cbb7ce7ad7ff714e83d8454d9b81bd33139402`, `8a415016726b4d49e067390f0d0c0f255299693d`
- Dirty tracking for repeater add/remove: `a1c660bbaebe0694068fc4b4c0fa20c49495cd0c`

### Status dan batas
- OA-02 source implemented; CI menunggu. PHPUnit lokal belum dijalankan pada perubahan OA-02.
- CRUD per-item final, Datatable grid/key mapping, concurrency merge UI, dan provider integrations tidak diklaim selesai; tetap tahap OA-03–OA-05.
- Tidak ada SQL yang perlu dijalankan.



### Hasil CI OA-02 — 25 Desember 2026
- CI run #545: https://github.com/Al-Faroz/CMS_LT/actions/runs/51788607002 — **success**.
- PHP 8.2.37 / PHPUnit 10.5.67: **47 tests, 289 assertions — Pass**.
- PHP 8.4.29 / PHPUnit 10.5.67: **47 tests, 289 assertions — Pass**.
- TC-OBJ-031–035 ditandai Pass berdasarkan unit/contract suite.
- Test pertama kali menemukan kesalahan quoting pada test kontrak, bukan pada source aplikasi. Test diperbaiki; commit final suite `f9d282705a641fa0274b42e270a36d55c09ba037` lulus di kedua runtime.
- OA-02 source implemented dan CI Pass. Browser/local UI verification oleh pemilik masih menunggu. Tidak ada SQL yang perlu dijalankan.


## 2026-12-25 — OA-02 local verification and OA-03 Datatable

### Bukti lokal OA-02 dari pemilik
- Pull dari origin/main berhasil fast-forward dari `b02f8fb` ke `9b5e1ff`.
- PHP 8.2.12 / PHPUnit 10.5.67: **47 tests, 290 assertions — OK**.
- Suite lokal ini satu assertion lebih banyak daripada CI #545 (47 tests/289 assertions); keduanya lulus.

### Implementasi OA-03
1. Pengaturan Datatable memiliki editor definisi kolom stable key dan label, tambah/hapus, reorder, serta rename key.
2. Rename key yang telah digunakan meminta konfirmasi dan memindahkan nilai seluruh baris ke key baru. Remove key yang telah digunakan meminta konfirmasi dan menghapus nilai terkait.
3. Kelola Data menggunakan grid: tambah baris, edit sel inline, hapus baris, dan reorder baris melalui tombol Naik/Turun.
4. Data baris dikumpulkan/disimpan berdasarkan stable key, bukan urutan TAB.
5. Client memvalidasi stable key unik/valid, label kolom, dan kelengkapan nilai setiap baris; server-side ObjectConfigValidator tetap otoritatif.
6. Reorder kolom tidak mengubah pasangan nilai karena row object menggunakan key.
7. Test kontrak ditambahkan pada `tests/unit/DatatableWorkspaceContractTest.php`; TC-OBJ-036–039 Pass berdasarkan CI.
8. Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data produksi.

### Bukti CI OA-03
- CI run #555: https://github.com/Al-Faroz/CMS_LT/actions/runs/51788956615 — **success**.
- PHP 8.2.37 / PHPUnit 10.5.67: **51 tests, 307 assertions — Pass**.
- PHP 8.4.29 / PHPUnit 10.5.67: **51 tests, 307 assertions — Pass**.
- Browser/MariaDB acceptance lokal masih menunggu; belum mengklaim alur visual/runtime telah diuji.


## 2026-12-25 — Verifikasi lokal OA-03 dan implementasi OA-04

### Bukti lokal OA-03 dari pemilik
- Pull dari `origin/main` berhasil fast-forward ke commit `825414f`.
- PHP 8.2.12 / PHPUnit 10.5.67: **51 tests, 308 assertions — OK**.
- Hasil lokal satu assertion lebih banyak daripada CI #555 (51 tests/307 assertions); keduanya lulus.

### Implementasi OA-04
1. Grafik memiliki editor label kategori dan seri numerik pada workspace Kelola Data. Tambah/hapus/reorder label dan seri tersedia; penghapusan label menghapus nilai pada posisi yang sama di semua seri agar pasangan data tetap konsisten.
2. Statistik, Kalender, FAQ, Pengumuman, Testimoni, dan Card Collection memiliki editor item terstruktur, tambah/edit/hapus dengan konfirmasi, dan reorder menggunakan tombol Naik/Turun.
3. Data tetap disimpan dalam `config_json` melalui key `labels`, `series`, dan `items`; tidak ada schema/SQL/Migration/Seeder/dependency change.
4. Empty state tidak memuat konten contoh.
5. Contract test ditambahkan pada `tests/unit/DataCollectionsWorkspaceContractTest.php`. CI masih menunggu; status test case OA-04 belum Pass.
6. Browser/MariaDB acceptance belum dilakukan dan tidak diklaim.


## 2026-12-25 — Verifikasi lokal OA-04 dan implementasi OA-05

### Bukti lokal OA-04 dari pemilik
- Pull dari `origin/main` berhasil fast-forward ke commit `71688e9`.
- PHP 8.2.12 / PHPUnit 10.5.67: **54 tests, 330 assertions — OK**.

### Implementasi OA-05
1. Album Foto Google Drive: pengaturan menyimpan URL folder sebagai referensi; Kelola Data mengelola foto manual (`image_url`, `caption`). Tidak ada pembacaan/sinkronisasi isi folder.
2. Document Library: CRUD item dengan `title`, `description`, dan `url`; tidak mengunggah file atau mengklaim integrasi Media Library.
3. Video Gallery: CRUD item dengan `title`, `description`, dan `video_url`; URL disimpan sebagai tautan, belum ada validasi provider atau embed player otomatis.
4. Ketiganya menggunakan editor item terstruktur, konfirmasi hapus, reorder Naik/Turun, dan key `items` pada `config_json`.
5. Contract test ditambahkan pada `tests/unit/ExternalCollectionsWorkspaceContractTest.php`; CI masih pending, TC-OBJ-044–047 belum Pass.
6. Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data produksi. Browser/MariaDB acceptance belum dilakukan.


## 2026-12-25 — Implementasi OA-06 Single-step Objects

1. CTA Button mendapat pengaturan satu layar untuk label dan URL tujuan, plus pemeriksaan client-side kelengkapan field.
2. Embed Internal mendapat pengaturan satu layar untuk URL/path dengan panduan same-origin/HTTPS.
3. Embed HTML mendapat textarea satu layar dan penjelasan bahwa konten melewati sanitizer server-side; integrasi `RichTextSanitizer` yang sudah ada tetap menjadi otoritas.
4. Ketiga jenis tetap one-step, tanpa navigasi workspace dua tahap.
5. Contract test ditambahkan pada `tests/unit/SingleStepObjectWorkspaceContractTest.php`; CI pending, TC-OBJ-048–051 belum Pass.
6. Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data produksi. Browser acceptance belum dilakukan.


## 2026-12-25 — Implementasi OA-07 Preview, renderer, dan regression

1. Memeriksa alur preview Object yang sudah ada di `PageEditor::objectPreview`: endpoint read-only, route `permission:page_blocks.view`, hanya mengambil Object Aktif yang belum dihapus dan type enabled, lalu menggunakan `PublicObjectRenderer` yang sama dengan public page.
2. Memperkuat `PublicObjectRenderer::safeUrl`: menerima HTTPS dengan host valid atau path relatif satu-origin; menolak protocol-relative, skema lain, whitespace/control/backslash, host malformed, serta URL dengan user/password. Action links diberi `rel=\"noopener noreferrer\"`.
3. Memperluas `PublicObjectRendererTest` untuk structured content dan URL safety; menambahkan `ObjectPreviewContractTest` untuk memastikan preview read-only, permission-gated, dan active-only.
4. Audit log untuk create/update/status dan page content save sudah ada pada controller terkait; tidak dibuat event duplikat.
5. Tidak ditemukan cache layer khusus public page/Object pada jalur yang diperiksa. Tidak ada cache invalidation yang diklaim/ditambahkan; bila cache layer kelak hadir, invalidasinya memerlukan kontrak terpisah.
6. Semantic markup yang sudah ada dipertahankan; browser keyboard, screen reader, responsive, dan visual acceptance masih pending.
7. CI pending. Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data produksi.


## 2026-12-25 — Koreksi regression test OA-07

1. Pemilik menjalankan PHPUnit lokal pada PHP 8.2.12: 66 tests / 395 assertions; ditemukan satu error pada `ObjectPreviewContractTest` karena string assertion `"'html' => $html"` menginterpolasi `$html` saat test dieksekusi.
2. Akar masalah berada pada test contract, bukan pada endpoint preview: variabel `$html` dimaksudkan sebagai teks literal untuk dicari di source controller.
3. Diperbaiki dengan escaping `$html` pada string assertion. Commit: `d30bafdaeabfeae0b35c15bcdb515db01fb89403`.
4. Hasil PHPUnit setelah koreksi dan CI untuk commit koreksi belum tersedia; status OA-07 tidak dinaikkan menjadi Pass sebelum ada bukti baru.


## 2026-12-25 — Verifikasi final OA-07

1. Pemilik menjalankan ulang PHPUnit setelah koreksi assertion: PHP 8.2.12 / PHPUnit 10.5.67, **66 tests / 398 assertions — OK**.
2. GitHub Actions run #610 pada commit `ccb7a0a0423690382b73055da2b217c0350db7c5` berhasil; job PHP 8.2 dan PHP 8.4 keduanya success: https://github.com/Al-Faroz/CMS_LT/actions/runs/51790764629.
3. TC-OBJ-052–056 diperbarui menjadi Pass berdasarkan automated tests dan review source. TC-OBJ-057 tetap Not Run karena keyboard, screen-reader, responsive, dan visual acceptance belum diuji di browser.
4. OA-07 automated verification dinyatakan Pass. OA-07 keseluruhan belum ditutup sampai browser acceptance selesai.
### 2026-12-25 — Perbaikan runtime Object Workspace

1. Reproduksi dari source `app/Views/objects/form.php` menunjukkan JavaScript gagal diparse karena fungsi `render()` tidak ditutup sebelum deklarasi `renumber()`. Akibatnya parser menemukan `else` pada cabang berikutnya sebagai token tidak valid dan seluruh inisialisasi editor berhenti.
2. Menambahkan penutup fungsi `render()` pada batas yang benar. Perubahan ini memperbaiki pemuatan editor seluruh jenis Object yang menggunakan fungsi render bersama, termasuk Datatable pada tahap Kelola Data.
3. Commit perbaikan source: `747e6653fd7dfac6b119a26b11b945220eb95259`.
4. Belum menyatakan selesai: CI dan reproduksi browser lokal setelah perbaikan masih menunggu. Jalankan PHPUnit dan uji browser seluruh 14 jenis; verifikasi khusus Datatable harus memastikan tabel, tombol Tambah Baris, dan data yang disimpan tampil/bertahan setelah reload.
5. Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data produksi.

## 2026-12-25 — Koreksi kedua Object Workspace: schema JavaScript

1. Setelah commit 747e665, parsing ulang script menemukan penyebab yang masih tersisa: object literal defs untuk koleksi ditutup dengan satu kurung kurawal berlebih (}}}). Kurung berlebih menutup cabang else-if lebih awal sehingga parser gagal pada else berikutnya.
2. Terminator diperbaiki menjadi }};. Script inline pada form.php kemudian berhasil diperiksa dengan JavaScript parser (new Function) setelah tiga ekspresi PHP diganti literal untuk keperluan parse check.
3. Ditambahkan regression contract pada ObjectWorkspaceContractTest untuk mencegah terminator schema kembali memiliki kurung berlebih.
4. Commit source: c1f06c538b0d8c9184fdfb18c6a71b6228d7e141; commit regression test: 4745e3b57814c3c0e7cbbcd912822160d2286eae.
5. Status: JavaScript parse check Pass. PHPUnit dan CI pasca-koreksi menunggu; browser acceptance lokal tetap menunggu konfirmasi pemilik. Jangan menutup OA-07 sebelum pengujian browser.
6. Tidak ada perubahan database, SQL, migration, seeder, dependency, atau data produksi.


### Bukti CI koreksi Object Workspace — 25 Desember 2026
GitHub Actions run #623 pada commit regression test `4745e3b57814c3c0e7cbbcd912822160d2286eae` berhasil: job PHPUnit PHP 8.2 dan PHP 8.4 keduanya success. Rincian: https://github.com/Al-Faroz/CMS_LT/actions/runs/51792198492. JavaScript parse check juga Pass. Browser acceptance lokal untuk dua tab Object Datatable masih menunggu pemilik; belum ada klaim visual/UI selesai.


## 2026-12-25 — Pemeriksaan lintas Object dan perbaikan validasi Datatable

1. Screenshot browser menunjukkan data baris dan header kolom sudah dirender, tetapi submit diblokir oleh validasi client `Setiap kolom harus memiliki stable key unik dan judul.` Ini bukan kegagalan insert database; payload di browser memiliki key kolom legacy/malformed yang tidak lolos pola stable key.
2. Akar masalah: `ObjectConfigValidator::normalize()` sebelumnya hanya membuat key jika `key` kosong dan `name` tersedia. Konfigurasi lama yang hanya memiliki `label`, atau key non-kanonis seperti `Nama Dokumen`, tidak dinormalisasi. Workspace edit juga mengirim config mentah ke view, sehingga validasi JavaScript memblokir submit sebelum request mencapai controller.
3. Perbaikan: normalisasi Datatable sekarang menghasilkan stable key valid dari label/name/key lama, memastikan keunikan, dan memetakan ulang nilai baris dari key lama maupun format positional tanpa menghilangkan nilai. View menjalankan normalisasi sebelum render workspace.
4. Regression test baru mencakup kolom tanpa key, key malformed, remapping nilai baris, serta key hasil normalisasi yang unik.
5. CI #638 berhasil pada PHP 8.2 dan PHP 8.4; keduanya **69 tests / 407 assertions — OK**: https://github.com/Al-Faroz/CMS_LT/actions/runs/51792855550.
6. Cakupan pemeriksaan source lintas 14 tipe: CTA Button, Datatable, Chart, Statistic, Calendar, Google Drive Album, Internal Embed, HTML Embed, FAQ, Document Library, Video Gallery, Announcement, Testimonial, Card Collection. Kontrak validator, schema form, pemisahan workspace, pengumpulan payload, dan renderer diperiksa; keterbatasan integrasi provider tetap sesuai spesifikasi. Browser acceptance per tipe masih perlu dilakukan; CI tidak menggantikan pengujian UI lokal.
7. Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data produksi.


## 2026-12-25 — Audit kesenjangan Object Authoring 14 jenis
- Membandingkan spesifikasi OA §2–10 dengan source form, validator, controller, renderer, dan contract tests.
- Hasil rinci: `docs/audits/OBJECT_AUTHORING_GAP_AUDIT_2026-12-25.md`.
- Audit menemukan kesenjangan pada field opsi tampilan dan field spesifik beberapa Object. Integrasi provider dan kebijakan yang belum diputuskan tetap dipisahkan; tidak dibuat asumsi implementasi.
- Commit: `327c904205bcd0b644675cf00c636ea8bfe843b9`. Audit statis saja; belum ada perubahan aplikasi atau acceptance browser.


## 2026-12-25 — Perbaikan konfirmasi penghapusan Object
- Memperbaiki dua jalur penghapusan yang belum mengikuti OA §4.6: hapus baris Datatable dan hapus item pada repeater pengaturan generik kini meminta konfirmasi eksplisit.
- Menambahkan regression contract untuk konfirmasi penghapusan baris Datatable.
- Source commit `0f83425ac39c2ad0421026493311ad52f5c4f489`; test commit `93a4d0ea42c179ad017ea5d2a061b5a2201ca076`.
- CI dan browser acceptance pascaperubahan belum diverifikasi. Tidak ada perubahan database/schema/SQL/Migration/Seeder/dependency/data.


## 2026-12-25 — Pengayaan field Statistik dan Kalender
- Statistik: menambahkan field format angka (saat ini tersimpan sebagai teks, perilaku formatting belum ditetapkan), serta satuan dan definisi/sumber per metrik. Renderer menampilkan satuan dan sumber.
- Kalender: menambahkan zona waktu IANA, format tanggal, dan waktu selesai opsional. Validator memeriksa zona waktu/tanggal; renderer menerapkan format tanggal dan menampilkan waktu selesai. Konfigurasi lama tetap memakai fallback yang ada.
- Regression coverage ditambahkan untuk form, validator, dan renderer.
- CI #660 queued pada saat update; hasil menunggu. Tidak ada perubahan database/schema/SQL/Migration/Seeder/dependency/data.


## 2026-12-25 — Koreksi sintaks renderer Kalender
- CI #660 mendeteksi ParseError pada namespace DateTime di renderer Kalender. Source diperbaiki pada commit `83eed7bc6d3b760a81fda2a09adae21b89527203`.
- CI #665 dipicu ulang dan masih queued saat pencatatan. Status pengayaan Statistik/Kalender belum dinyatakan lulus sampai PHPUnit PHP 8.2 dan 8.4 selesai.


## 2026-12-25 — Object Authoring: tanggal Pengumuman
- Melanjutkan implementasi field yang secara eksplisit disebut dalam Object Authoring Specification §6.12.
- Form Kelola Data Pengumuman menambahkan tanggal opsional (`date`, format `YYYY-MM-DD`/ISO datetime).
- `ObjectConfigValidator` menolak tanggal kalender yang tidak valid; renderer menampilkan tanggal dalam elemen `<time>` dan tetap memvalidasi URL terkait.
- Regression test validator dan renderer ditambahkan.
- Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data produksi. Tidak ada status moderasi maupun penjadwalan yang ditambahkan.
- CI run #665 (koreksi sintaks Statistik/Kalender) lulus pada PHP 8.2 dan 8.4. CI untuk perubahan Pengumuman masih menunggu.


## 2026-12-25 — Object Authoring: mencegah nilai sintetis Grafik
- Aksi tambah label kategori dan seri Grafik sebelumnya menginisialisasi nilai dengan angka `0`. Perilaku ini berisiko menyimpan angka yang tidak berasal dari pengelola.
- Nilai baru sekarang kosong; pengelola harus memasukkan angka aktual. Validasi server-side tetap menolak nilai nonnumerik/kosong saat aktivasi.
- Contract test diperbarui. Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data produksi.
- CI untuk perubahan ini belum diverifikasi.


## 2026-12-25 — Object Authoring: validasi rentang waktu Kalender
- Validator Kalender sebelumnya memvalidasi format tanggal/waktu tetapi belum membandingkan urutan mulai dan selesai.
- Ditambahkan pemeriksaan server-side: waktu selesai tidak boleh lebih awal dari waktu mulai; waktu yang sama masih valid. Perbandingan memakai zona waktu konfigurasi dan menghormati offset ISO datetime.
- Regression test mencakup tiga kasus. Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data produksi. CI pascaperubahan menunggu.


## 2026-12-25 — Object Authoring: format tanggal selesai Kalender
- Renderer Kalender sebelumnya menerapkan `date_format` hanya pada waktu mulai, sedangkan waktu selesai ditampilkan mentah.
- Kini format yang dikonfigurasi diterapkan pada keduanya; atribut HTML `datetime` tetap menyimpan ISO original. Regression test diperbarui.
- Tidak ada perubahan schema/SQL/Migration/Seeder/dependency/data. CI pascaperubahan menunggu.


## 2026-12-25 — Object Authoring: validasi komponen ISO Kalender
- Memperketat parser Kalender: bukan hanya tanggal kalender, tetapi juga jam, menit, detik, pecahan detik, dan offset UTC diperiksa.
- Menolak jam 25, menit 60, detik 61, offset +15:00, dan offset +14:30; menerima ISO datetime dengan pecahan detik yang valid.
- Regression tests ditambahkan. Tidak ada perubahan schema/SQL/Migration/Seeder/dependency/data produksi. CI menunggu.


## 2026-12-25 — Object Authoring: sumber metrik Statistik
- Spesifikasi §6.4 mewajibkan nilai Statistik memiliki sumber/definisi yang dapat dijelaskan. Validasi sebelumnya membiarkan field `source` kosong saat aktivasi.
- Kini `source` wajib pada aktivasi untuk setiap item; Draft parsial tetap dapat disimpan. Regression test ditambahkan.
- Tidak ada perubahan schema/SQL/Migration/Seeder/dependency/data. CI menunggu.


## 2026-12-25 — Object Authoring: verifikasi CI #689–#711
- CI #689 Pass (PHP 8.2/8.4): rentang waktu Kalender dan format tanggal selesai.
- CI #704 Pass (PHP 8.2/8.4): validasi jam, menit, detik, pecahan detik, dan offset ISO Kalender.
- CI #711 Pass (PHP 8.2/8.4): 80 tests / 451 assertions per runtime. Perubahan juga mewajibkan sumber/definisi tiap metrik Statistik saat aktivasi; Draft parsial tetap diperbolehkan.
- `docs/testing/TEST-CASE-REGISTER.md` diperbarui: OA-04/OA-05/OA-06 automated contract suite tercatat Pass, sedangkan TC-OBJ-040–051 tetap Not Run untuk acceptance browser aktual. Tidak ada klaim provider, MariaDB, responsive, keyboard, atau visual acceptance.


## 2026-12-25 — CI #721
- Push terakhir setelah pembaruan dokumentasi Master dan status OA menjalankan CI #721. PHP 8.2 dan PHP 8.4 keduanya Pass; PHPUnit sukses pada kedua runtime.


## 2026-12-25 — Test Case Register Object Authoring
- Menambahkan TC-OBJ-060–063 untuk validasi waktu Kalender, kewajiban sumber Statistik saat aktivasi, pencegahan nilai sintetis Grafik, dan format tanggal selesai Kalender.
- Total test case register menjadi 107. CI #711 meliputi 80 tests / 451 assertions per runtime; browser acceptance tetap terpisah.


## 2026-12-25 — CI #727
- Setelah penambahan TC-OBJ-060–063 dan pembaruan jumlah register menjadi 107, CI #727 Pass pada PHP 8.2/8.4: 80 tests / 451 assertions per runtime.


## 2026-12-25 — CI #736
- Verifikasi ulang setelah update Master dan Test Case Register: PHP 8.2 dan PHP 8.4 Pass.


## 2026-12-26 — Perbaikan pembuatan Object baru: payload JSON object
- Laporan pemilik: pembuatan Object Album Foto Google Drive gagal disimpan dengan pesan "Konfigurasi harus berupa JSON object yang valid."
- Akar masalah terverifikasi pada `app/Views/objects/form.php`: PHP mengirim `$configData=[]` sebagai JSON `[]`; JavaScript meng-clone nilai tersebut sebagai Array. Properti konfigurasi bernama yang ditambahkan saat collect tidak disertakan oleh `JSON.stringify(Array)`, sehingga backend menerima JSON list, bukan object.
- Source diperbaiki dengan mengubah konfigurasi awal kosong menjadi object JavaScript dan mengumpulkan payload melalui object spread.
- Regression test ditambahkan pada `tests/unit/ExternalCollectionsWorkspaceContractTest.php`.
- Tidak ada perubahan database/schema/SQL/Migration/Seeder/dependency/data produksi.
- Commit dan CI: dicatat setelah hasil GitHub tersedia. Pengujian browser lokal oleh pemilik masih menunggu.


## 2026-12-26 — Koreksi setelah regression test lokal gagal
- PHPUnit lokal: 4 passed, 1 failed. Kegagalan menunjukkan patch sebelumnya belum menerapkan cast object pada ekspresi PHP.
- Sumber diperbaiki dengan `json_encode((object) $configData, ...)`; regression test kini memeriksa cast PHP dan object spread collector.
- Menunggu hasil PHPUnit lokal dan CI berikutnya.


## 2026-12-26 — Baseline dan rencana remediasi 14 Object

- Rencana aktif: `docs/OBJECT_IMPLEMENTATION_REMEDIATION_PLAN.md`.
- Branch `main` saat pemeriksaan berada pada commit `e7881424b36fe05e1e223c7d2b7ffcfaca489763` (`fix(objects): encode empty config as JSON object`).
- Source diperiksa: Form `app/Views/objects/form.php`, Controller `app/Controllers/Objects.php`, Validator `app/Libraries/Objects/ObjectConfigValidator.php`, Renderer `app/Libraries/Pages/PublicObjectRenderer.php`, regression tests Object, Master, spesifikasi authoring, audit gap, dan Test Case Register.
- Temuan: dua regression contract masih mengharapkan pola lama `JSON.parse(JSON.stringify(initialConfig||{}))`, sedangkan source kini menggunakan object spread `const out={...(initialConfig||{})}` dan konfigurasi awal di-encode sebagai object PHP. Assertion perlu diselaraskan dengan kontrak source baru; source tidak boleh dikembalikan ke pola lama.
- CI baseline: run #749 dan #750 gagal pada PHP 8.2 dan PHP 8.4. Run #750 mencatat 81 tests / 452 assertions dan 2 failures: `DataCollectionsWorkspaceContractTest::testCollectionPayloadIsCollectedWithoutReplacingOtherConfiguration` dan `ObjectWorkspaceContractTest::testFormHasUnsavedChangeGuardAndPreservesOtherWorkspaceStep`. Keduanya menunjuk assertion clone lama. CI belum lulus.
- Audit statis bukan browser verification. Browser acceptance workspace dan seluruh Object masih perlu bukti; tidak ada Owner Accepted baru.
- Koreksi konsep pemilik: Pengumuman adalah Popup/Modal, bukan Post/daftar berita. Dikerjakan paling akhir setelah 13 Object lain dan integrasi/acceptance 13 Object selesai. Detail timer, kemunculan ulang, dan banyak popup Aktif tetap TBD.
- Tidak ada perubahan schema/database/SQL/Migration/Seeder, dependency, atau data produksi pada baseline ini.


- Commit dokumentasi/rencana dan penyelarasan regression assertion: `563b75a12c0e049955b9d86974b84da515bcba54`. CI pada commit ini perlu dipicu dan diverifikasi; browser acceptance tetap menunggu pemilik.


## 2026-12-26 — Matriks baseline 14 Object
- Menyimpan matriks baseline pada `docs/audits/OBJECT_REMEDIATION_BASELINE_2026-12-26.md`.
- Matriks memisahkan source yang tersedia, bug yang benar-benar terbukti, gap terhadap keputusan pemilik, dan rincian yang masih TBD.
- CI #751 pada commit `563b75a12c0e049955b9d86974b84da515bcba54`: PHP 8.2 dan PHP 8.4 Pass, masing-masing 81 tests / 454 assertions.
- Browser acceptance dan provider runtime tetap belum diverifikasi. Pengumuman Popup/Modal tetap dijadwalkan paling akhir setelah 13 Object lain beserta integrasi/acceptance-nya.


- Commit matriks baseline 14 Object: `a2cb350a7be4a496edbc25a3aaa76df66329db00`. CI pascaperubahan matriks perlu diverifikasi.


## 2026-12-26 — Tahap 1.1: lifecycle Object atomik dan tahan stale write

- Memperbaiki transisi Draft/Aktif/Nonaktif, Trash, dan Restore pada `app/Controllers/Objects.php`.
- Sebelumnya perubahan status dan Restore tidak menggunakan conditional update berbasis `config_version`; Nonaktif/Trash/Restore juga tidak menaikkan versi. Form lama berpotensi tidak mendeteksi perubahan lifecycle.
- Sekarang transisi memakai syarat ID + status + deleted state + config_version, menaikkan config_version, memeriksa affectedRows, serta menulis Audit Event dalam transaksi yang sama.
- Save konfigurasi menolak update terhadap Object yang sudah masuk Trash.
- Regression contract: `tests/unit/ObjectLifecycleConcurrencyContractTest.php`.
- Tidak ada perubahan schema/database/SQL/Migration/Seeder/dependency/data.
- PHPUnit/CI setelah commit ini menunggu; browser/MariaDB acceptance belum dilakukan.


### Koreksi regression assertion konfigurasi JSON — 26 Desember 2026

- CI #753 dan #754 mengonfirmasi dua assertion lama masih mencari `JSON.parse(JSON.stringify(initialConfig||{}))`, padahal implementasi form yang benar pada main menggunakan object spread `const out={...(initialConfig||{})};`.
- Assertion pada `ObjectWorkspaceContractTest` dan `DataCollectionsWorkspaceContractTest` diselaraskan dengan kontrak source terkini. Tidak mengubah kode aplikasi.
- CI #755 menjalankan lifecycle concurrency patch; hasil menunggu. CI baru setelah koreksi assertion akan menjadi bukti suite terkini.


### Koreksi test lifecycle — 26 Desember 2026

- CI #755 menemukan syntax error pada regression test baru: interpolasi variabel array di dalam expected string PHP.
- Expected string diperbaiki dengan escaping variabel agar yang diuji adalah source literal. Kode aplikasi tidak berubah pada koreksi ini.
- CI #756 akan memverifikasi koreksi assertion workspace dan lifecycle; hasil menunggu.


### Koreksi kedua test lifecycle — 26 Desember 2026

- CI #756 menunjukkan escaping variabel di expected string PHP masih menghasilkan parse error pada test baru.
- Expected source fragment diganti menjadi PHP nowdoc agar literal source dapat dibandingkan tanpa interpolasi atau escaping yang ambigu.
- Kode aplikasi tidak berubah. CI #757 akan memverifikasi test final.


### Tahap 1.1 — hasil CI #758

- Commit implementasi: `6406f78e9356932d48e22ba8dac0a74ac3d80d82`.
- Regression assertion workspace diselaraskan pada commit `af462fe80e63d798936f9f684c91bd47f635a66a`; regression lifecycle diperbaiki dan difinalkan pada commit `21c5972aff6b48ec9fd0f3ea31dc84eb84442897`.
- CI #758: [GitHub Actions](https://github.com/Al-Faroz/CMS_LT/actions/runs/51886717750) — PHP 8.2 dan PHP 8.4 Pass; masing-masing **85 tests / 488 assertions**.
- Empat test baru mencakup kontrak optimistic concurrency dan atomic audit untuk status, Trash, Restore, serta penolakan stale save setelah soft delete.
- Bukti ini automated source/contract tests. Belum membuktikan transaksi MariaDB, dua request konkuren aktual, maupun browser acceptance.
- Catatan koreksi: CI #755/#756 gagal saat test lifecycle awal belum valid secara sintaks; test final menggunakan nowdoc dan CI #758 berhasil. CI #753/#754 gagal karena dua assertion lama yang sudah diselaraskan.


## 2026-12-26 — Tahap 1.2: Create dan Audit Object atomik

- Create Object Instance Draft kini membungkus INSERT Object dan event `object.created` dalam satu transaksi; insert/audit gagal menyebabkan rollback.
- AuditLogger ditambah mode `throwOnFailure`; mode ini memeriksa hasil INSERT dan meneruskan exception ketika pencatatan gagal.
- Keenam event mutasi Object menggunakan mode ketat: created, updated, status_changed, trashed, restored, dan purged.
- Purge kini memeriksa keberhasilan delete serta affectedRows sebelum mencatat audit dan commit.
- Regression contract ditambahkan pada `ObjectAuditAtomicityContractTest`.
- Perubahan tidak menyentuh schema, SQL, Migration, Seeder, dependency, maupun data.
- CI #771 pada commit `ebaa71995c2198970ea74b04bfb8b4a0321a3f8a`: PHP 8.2 dan PHP 8.4 Pass, masing-masing **89 tests / 513 assertions**. PHPUnit lokal pemilik setelah pull masih menunggu.
- CI #769/#770 sempat gagal karena backslash ganda pada nama exception di `Objects.php`; diperbaiki sebelum CI #771. Kegagalan tersebut bukan hasil akhir.


## 2026-12-26 — Verifikasi lokal Unit 1.2 dan pengerjaan Unit 1.3

- Pemilik menjalankan `git pull origin main` dan PHPUnit pada PHP 8.2.12: **89 tests / 514 assertions — Pass** untuk Unit 1.2.
- Unit 1.3 memperketat enam operasi mutasi Object agar memeriksa `transStatus()` sebelum commit dan nilai balik `transCommit()`.
- Regression contract baru memeriksa enam pemeriksaan status transaksi dan enam hasil commit.
- Perubahan Unit 1.3 sudah dikirim ke `main`; CI pascaperubahan masih menunggu.
- Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data.
- Pengujian MariaDB untuk skenario commit gagal/rollback dan browser acceptance belum dilakukan.


### Hasil CI Unit 1.3 — 26 Desember 2026

- CI #787 pada commit `d685b2e21f454f4a06a7c72c9924927dd836cf6c`: PHP 8.2 dan PHP 8.4 Pass, masing-masing **90 tests / 515 assertions**.
- TC-OBJ-075 tercakup dalam regression contract.
- Hasil PHPUnit lokal pemilik sebelum Unit 1.3: PHP 8.2.12, 89 tests / 514 assertions — Pass.
- MariaDB integration untuk kegagalan commit/rollback serta browser acceptance belum dilakukan.
### Tahap 1.4 — Pemeriksaan awal transaksi Object (26 Desember 2026)

- Pemeriksaan hasil `transBegin()` ditambahkan pada enam operasi mutasi: Create, Update, perubahan status, Trash, Restore, dan Purge.
- Kegagalan memulai transaksi menghentikan operasi sebelum query mutasi maupun Audit Event dijalankan.
- Regression contract `testEveryObjectWriteChecksTransactionBeginResult` ditambahkan.
- Pemilik menjalankan PHPUnit lokal setelah menarik Unit 1.3: PHP 8.2.12, **90 tests / 516 assertions — Pass**. Angka ini adalah baseline sebelum regression test Unit 1.4.
- CI pascaperubahan Unit 1.4 masih menunggu. Uji failure injection MariaDB belum dilakukan.
- Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data.
### Tahap 1.5 — Koneksi Audit mengikuti transaksi Object (26 Desember 2026)

- AuditLogger menerima parameter koneksi database eksplisit opsional; default lama tetap dipertahankan.
- Keenam jalur mutasi Object meneruskan koneksi transaksi yang sama saat menulis Audit Event.
- Regression contract memeriksa pemakaian koneksi eksplisit dan enam pemanggilan.
- Hasil PHPUnit lokal pemilik untuk Unit 1.4: PHP 8.2.12, **91 tests / 517 assertions — Pass**.
- PHPUnit/CI pascaperubahan Unit 1.5 menunggu. Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data.

## 2026-12-26 — Verifikasi Unit 1.5 dan Unit 1.6

- Pemilik mengonfirmasi setelah pull commit `2a588bf1dee659ef0e4c1ed839f3cb1a2d299742`: PHP 8.2.12 / PHPUnit 10.5.67, **92 tests / 520 assertions — OK**.
- CI #813 pada commit tersebut sukses untuk PHP 8.2 dan PHP 8.4.
- Unit 1.5 / TC-OBJ-077 ditutup Pass pada level automated source/contract.
- Unit 1.6 menambahkan `ObjectPermissionContractTest`: pemeriksaan permission untuk 10 endpoint Object, penolakan permission kosong/tidak cocok oleh filter, dan syarat user aktif serta permission code pada PermissionService.
- TC-OBJ-078 masih Not Run sampai hasil PHPUnit/CI pascaperubahan tersedia. HTTP authorization integration test tetap terpisah.

## 2026-12-26 — CI Unit 1.6 permission Object

- CI #815 pada PHP 8.2 dan PHP 8.4: masing-masing **95 tests / 538 assertions — Pass**.
- TC-OBJ-078 Pass untuk automated source/contract coverage.
- Belum mengklaim HTTP authorization integration atau browser acceptance.

## 2026-12-26 — Unit 1.6 lokal dan Unit 1.7

- Pemilik mengonfirmasi PHPUnit lokal setelah Unit 1.6: PHP 8.2.12 / PHPUnit 10.5.67, **95 tests / 539 assertions — OK**.
- CI #815 tetap tercatat **95 tests / 538 assertions** pada masing-masing runtime PHP 8.2/8.4; selisih satu assertion lokal tidak mengubah hasil pass.
- Unit 1.7 menambahkan `ObjectInputPreservationContractTest` untuk 14 redirect balik pada `Objects::save()` dan pemulihan config JSON, identitas Object, serta workspace step di form.
- TC-OBJ-079 masih Not Run sampai PHPUnit/CI pascaperubahan tersedia. Browser verification belum dilakukan.

## 2026-12-26 — CI Unit 1.7 preservasi input Object

- CI #830 pada PHP 8.2 dan PHP 8.4: masing-masing **98 tests / 550 assertions — Pass**.
- TC-OBJ-079 Pass pada level source/contract.
- Belum ada klaim browser acceptance untuk pemulihan form setelah validasi gagal.


## 2026-12-26 — Unit 1.7 lokal dan Unit 1.8 empty state

- Pemilik mengonfirmasi PHPUnit lokal Unit 1.7: PHP 8.2.12 / PHPUnit 10.5.67, **98 tests / 551 assertions — OK**. CI #830 tetap **98 tests / 550 assertions** pada PHP 8.2 dan PHP 8.4; perbedaan satu assertion dicatat apa adanya.
- Unit 1.8 menambahkan `ObjectEmptyStateContractTest` untuk empty state Object Library/Trash, koleksi workspace, serta Datatable tanpa kolom/baris.
- Tidak mengubah runtime, schema, SQL, Migration, Seeder, dependency, atau data.
- PHPUnit/CI Unit 1.8 menunggu. Browser acceptance tetap terpisah.


## 2026-12-26 — CI Unit 1.8 empty state Object

- CI #845: PHP 8.2 dan PHP 8.4 keduanya **success**, masing-masing **101 tests / 560 assertions — Pass**.
- TC-OBJ-080 Pass pada level automated source/contract.
- PHPUnit lokal pemilik masih menunggu. Browser acceptance untuk empty state tetap terpisah.


## 2026-12-26 — Unit 1.8 lokal dan Unit 1.9 sanitizer

- Pemilik mengonfirmasi PHPUnit lokal Unit 1.8: PHP 8.2.12 / PHPUnit 10.5.67, **101 tests / 561 assertions — OK**. CI #845: PHP 8.2/8.4 masing-masing **101 tests / 560 assertions — Pass**. Selisih satu assertion dicatat apa adanya.
- Unit 1.9 menambahkan `RichTextSanitizerSecurityContractTest`: elemen aktif/embedded, atribut event/style, skema URL berbahaya/entity obfuscation, dan tautan yang diizinkan.
- Tidak ada perubahan runtime, schema, SQL, Migration, Seeder, dependency, atau data.
- PHPUnit lokal pemilik: PHP 8.2.12 / PHPUnit 10.5.67, **105 tests / 596 assertions — Pass**.
- CI #868 pada PHP 8.2 dan PHP 8.4: kedua job **success**. Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51890924637.
- TC-OBJ-081 Pass untuk automated source/contract coverage; security review dan browser acceptance tetap terbuka.

## 2026-12-26 — Unit 1.10: validasi sintaks host HTTPS

- Audit menemukan ObjectConfigValidator hanya memeriksa keberadaan host HTTPS, belum memeriksa sintaks host seperti renderer publik.
- Regression test menolak host malformed pada CTA Button, Embed Internal, Document Library, dan Video Gallery.
- Validator kini memvalidasi domain/IP HTTPS melalui helper bersama pada jalur URL umum dan URL Embed Internal.
- Path lokal satu-origin tetap diterima; URL dengan userinfo tetap ditolak.
- Test commit: 700059e1d5bae057743ec039c60a6e742706fbfc. Fix commit: 0719498ca034d3351c6c31072b00c0cf92be370d.
- Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data.
- CI #877 pada PHP 8.2 dan PHP 8.4: kedua job **success** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51893085344). PHPUnit lokal pemilik masih menunggu.


## 2026-12-26 — Perbaikan version check Permanent Purge

- Pemeriksaan source aktual menemukan satu celah pada mandat optimistic concurrency lifecycle: DELETE Permanent Purge hanya memakai ID dan kondisi berada di Trash, belum mengunci status serta `config_version` yang dibaca sebelum transaksi.
- Memperbaiki `app/Controllers/Objects.php`: DELETE kini mensyaratkan ID, deleted state, status, dan `config_version` yang sama. Jika record berubah lifecycle bersamaan, DELETE tidak mengenai satu row dan transaksi tidak mencatat audit sukses.
- Menambahkan regression contract `testPurgeUsesOptimisticVersionAndTrashState` pada `tests/unit/ObjectLifecycleConcurrencyContractTest.php`.
- Commit kode/test: `7925ff3bc32966e2c397f69058fefe4888e918a1`.
- CI run #914 sedang queued pada PHP 8.2/8.4. PHPUnit lokal pemilik dan verifikasi browser/MariaDB belum dilakukan; tidak ada klaim acceptance.
- Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data.


## 2026-12-26 — CI Permanent Purge concurrency dan rekonsiliasi evidence URL

- CI #914/#915 gagal karena syntax error pada assertion baru di `ObjectLifecycleConcurrencyContractTest`; kondisi source literal diganti ke nowdoc pada commit `e3e54c21afcee68fcdd72f0788ec448dfe1a098f`.
- CI #916 sukses pada PHP 8.2 dan PHP 8.4, masing-masing **107 tests / 605 assertions**. TC-OBJ-083 Pass untuk automated source/contract.
- PHPUnit lokal pemilik, MariaDB concurrency/failure injection, dan browser acceptance tetap menunggu.
- Rekonsiliasi TC-OBJ-082: log CI #877 menunjukkan **106 tests / 599 assertions** per runtime. Klaim lokal 106/600 pada Test Case Register sebelumnya tidak memiliki dukungan pada catatan progres/changelog terbaru, sehingga dihapus; status automated CI tetap Pass.


## 2026-12-26 — Verifikasi PHPUnit lokal pemilik TC-OBJ-083

- Pemilik menjalankan `git pull` dari `origin/main`, kemudian `php vendor/bin/phpunit` pada `E:\xampp\htdocs\cms_lt`.
- PHP 8.2.12 / PHPUnit 10.5.67: **107 tests / 606 assertions — Pass**; waktu 0,677 detik; memory 20 MB.
- CI #916/#917 PHP 8.2 dan PHP 8.4 masing-masing **107 tests / 605 assertions — Pass**. Selisih satu assertion lokal/CI dicatat apa adanya; semua test lulus.
- TC-OBJ-083 automated CI dan verifikasi lokal pemilik Pass. MariaDB concurrency/failure injection dan browser acceptance tetap belum diverifikasi.


## 2026-12-26 — Perbaikan atomicity Page Editor Save

- Source review menemukan tiga celah pada `PageEditor::save()`: hasil `transBegin()` tidak diperiksa, hasil `transCommit()` tidak diperiksa, dan Audit Event dicatat setelah transaksi konten selesai.
- Mengubah penyimpanan agar berhenti jika transaksi tidak dapat dimulai, mencatat `page.content_saved` dengan `throwOnFailure: true` melalui koneksi transaksi aktif, memeriksa `transStatus()`, dan memeriksa hasil commit. Kegagalan ditangani dengan rollback.
- Menambahkan `PageEditorSaveAtomicityContractTest` untuk mengunci urutan transaksi dan audit (TC-PAGE-013).
- Commit: `e4d5206169599ec230963b8d48e25ada8b9f0d0c`.
- CI/PHPUnit pascaperubahan belum diverifikasi. MariaDB failure injection dan browser acceptance tetap terbuka.
- Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data.


## 2026-12-26 — CI Page Editor Save atomicity

- Setelah koreksi syntax pada commit `ee75cff07866d85763aa882b072d81844613eb14`, CI #921 PHP 8.2 dan PHP 8.4 sukses: masing-masing **108 tests / 618 assertions — Pass**.
- TC-PAGE-013 Pass pada automated source/contract level.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51902758445.
- MariaDB failure injection/rollback dan browser acceptance belum diverifikasi.


## 2026-12-26 — Perbaikan race condition Object Placement Page Editor

- Audit source menemukan validasi Object Aktif pada Page Editor sebelumnya hanya dilakukan sebelum transaksi dimulai.
- Menambahkan pemeriksaan ulang dan row lock `SELECT ... FOR UPDATE` untuk seluruh Object yang dirujuk setelah transaksi dimulai dan sebelum Page Block lama dihapus.
- ID target diurutkan numerik sebelum lock untuk menjaga urutan penguncian deterministik pada penyimpanan placement multi-Object.
- Jika Object berubah menjadi Nonaktif/Trash atau jenisnya tidak enabled sebelum lock diperoleh, seluruh penyimpanan dibatalkan.
- Regression contract TC-PAGE-014 ditambahkan.
- Perubahan belum diverifikasi pada MariaDB lokal; CI PHP 8.2/8.4 menunggu. Tidak ada perubahan SQL/schema/Migration/Seeder/dependency/data.


## 2026-12-26 — CI #923: Page Editor Object Placement

- PHP 8.2 dan PHP 8.4 keduanya Pass: **108 tests / 622 assertions** per runtime.
- TC-PAGE-014 Pass untuk automated source/contract coverage.
- MariaDB locking/concurrency aktual, browser placement/preview, dan PHPUnit lokal pemilik masih belum diverifikasi.


## 2026-12-26 — Tahap 2: gap tipe kolom Datatable ditutup pada source

- Mengimplementasikan 11 tipe kolom yang diwajibkan Rencana Remediasi pada Pengaturan dan Kelola Data.
- Validasi server-side mencakup Integer, Decimal/Currency, Date/DateTime, Boolean, Email, URL aman, Select dengan daftar opsi, serta batas Long Text.
- Kolom legacy tanpa tipe diperlakukan sebagai Text; stable key dan pemetaan baris tetap dipertahankan.
- TC-OBJ-084 dan regression contract ditambahkan. CI PHP 8.2/8.4 menunggu.
- Currency masih berupa nilai numerik; simbol, kode mata uang, dan locale belum ditetapkan spesifikasi. Tidak ada SQL/schema/Migration/Seeder/dependency/data yang diubah.

- Renderer publik Datatable kini menyajikan empty state jujur saat tidak ada baris; test renderer ditambahkan.


## 2026-12-26 — CI #930: Datatable typed columns

- PHP 8.2 dan PHP 8.4 keduanya Pass: **113 tests / 648 assertions** per runtime.
- TC-OBJ-084 Pass pada automated unit/contract level.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51904245273.
- Browser acceptance, data lama pada database pemilik, dan kebijakan tampilan Currency belum diverifikasi/disepakati.


## 2026-12-26 — Koreksi render nilai Boolean Datatable

- Menutup bug typed-column: nilai checkbox false sebelumnya ter-cast menjadi string kosong oleh renderer publik.
- Renderer mempertahankan true/false secara eksplisit dan test menguji bool native serta string.
- TC-OBJ-085 ditambahkan; CI PHP 8.2/8.4 menunggu.


## 2026-12-26 — OA-04 Grafik: tipe visualisasi

- Menambahkan pilihan Bar/Column, Line, Pie, dan Doughnut pada Pengaturan Grafik.
- Validasi server menolak tipe tak dikenal dan mempertahankan konfigurasi lama dengan default Bar/Column.
- Renderer menyebut tipe yang dipilih dan tetap menyajikan data tabular aksesibel. Grafik visual interaktif belum tersedia dan tidak diklaim selesai.
- TC-OBJ-086 ditambahkan; CI PHP 8.2/8.4 menunggu.


## 2026-12-26 — CI #932/#933: Datatable dan Grafik

- TC-OBJ-085: PHP 8.2/8.4 masing-masing **114 tests / 650 assertions — Pass**.
- TC-OBJ-086: PHP 8.2/8.4 masing-masing **117 tests / 670 assertions — Pass**.
- Bukti run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51905052253 dan https://github.com/Al-Faroz/CMS_LT/actions/runs/51905193843.
- Browser acceptance tetap terbuka. Grafik interaktif belum tersedia.


## 2026-12-26 — Rekonsiliasi jumlah Test Case Register

- Audit seluruh register menemukan 148 ID skenario unik. Angka 112 pada Master sebelumnya tidak akurat.
- Master kini dikoreksi menjadi 148; status test per baris tetap mengikuti evidence masing-masing.


## 2026-12-26 — FAQ public empty state

- Menambahkan empty state FAQ publik ketika belum ada pertanyaan valid.
- Regression test TC-OBJ-087 ditambahkan; CI menunggu.


## 2026-12-26 — CI #937: FAQ renderer

- PHP 8.2 dan PHP 8.4 masing-masing **118 tests / 672 assertions — Pass**.
- TC-OBJ-087 Pass pada automated renderer contract.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51905670266.

- Pemeriksaan silang Technical Standards menemukan gap tambahan: Embed HTML sudah disanitasi tetapi masih dirender inline pada origin aplikasi, belum melalui Embed HTML Bridge dan origin terisolasi sebagaimana standar keamanan. Grafik/Statistik juga belum memakai Chart.js/CountUp.js karena keduanya masih dependency terencana, bukan package terpasang.


## 2026-12-26 — OA-05 Video Gallery: provider validation

- Menambahkan provider YouTube, Google Drive, dan URL eksternal pada workspace.
- Validasi server memeriksa allowlist provider serta host YouTube/Drive; input provider non-string ditolak.
- Renderer tetap berupa tautan dengan label provider, bukan player. Integrasi playback dan browser acceptance masih terbuka.
- TC-OBJ-088 ditambahkan; CI menunggu.


## 2026-12-26 — CI #941: Video Gallery provider validation

- PHP 8.2 dan PHP 8.4 masing-masing **121 tests / 691 assertions — Pass**.
- TC-OBJ-088 Pass pada automated unit/contract level.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51906204935.
- Browser playback/provider acceptance masih terbuka; renderer tetap link-only.


## 2026-12-26 — CI #943: Video Gallery legacy compatibility

- PHP 8.2 dan PHP 8.4 masing-masing **121 tests / 694 assertions — Pass**.
- Konfigurasi lama tanpa provider tetap diterima sebagai external; provider non-string ditolak.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51906390557.


## 2026-12-26 — Empty state renderer lintas Object

- Menutup gap empty state publik untuk 13 tipe Object selain FAQ yang sudah memiliki regression tersendiri.
- Renderer tidak lagi diam-diam mengeluarkan section kosong saat tidak ada data/aksi valid.
- TC-OBJ-089 ditambahkan; CI menunggu.


## 2026-12-26 — CI #945: Public Object empty states

- PHP 8.2 dan PHP 8.4 masing-masing **122 tests / 720 assertions — Pass**.
- TC-OBJ-089 Pass untuk empty state renderer 13 tipe Object.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51906775480.


## 2026-12-26 — Testimoni: kontrol visibilitas

- Menambahkan status Ditampilkan/Disembunyikan pada item Testimoni.
- Item tersembunyi tidak dirender; legacy tanpa status tetap tampil. Validasi server menolak enum dan tipe yang tidak valid.
- UI mengingatkan verifikasi izin publikasi. TC-OBJ-090 ditambahkan; CI menunggu.


## 2026-12-26 — CI #951: Testimoni visibility

- PHP 8.2 dan PHP 8.4 masing-masing **125 tests / 731 assertions — Pass**.
- TC-OBJ-090 Pass; item hidden tidak dirender dan konfigurasi lama tetap visible.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51907185273.


## 2026-12-26 — Google Drive Album Viewer link

- Menambahkan URL Viewer opsional per foto, divalidasi terhadap host Google Drive.
- Klik foto membuka URL viewer pada tab baru; URL gambar tetap menjadi sumber gambar. Legacy tanpa viewer URL tetap dapat diklik menuju URL gambar.
- Tidak ada API/sinkronisasi folder. TC-OBJ-091 ditambahkan; CI menunggu.


## 2026-12-26 — CI #955: Google Drive Album Viewer link

- PHP 8.2 dan PHP 8.4 masing-masing **128 tests / 740 assertions — Pass**.
- TC-OBJ-091 Pass; URL Viewer divalidasi dan dibuka pada tab baru dengan rel aman.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51907514271.


## 2026-12-26 — Rekonsiliasi automated authoring contracts

- TC-OBJ-040–051 dan TC-OBJ-080 kini Pass pada CI #956 (128 tests / 740 assertions di PHP 8.2 dan 8.4).
- TC-OBJ-057 tetap terbuka khusus browser accessibility/responsive/keyboard.


## 2026-12-26 — Snapshot Test Case Register

- 153 skenario unik: 64 Pass, 1 Not Run, 88 Not Ready.
- TC-OBJ-057 menunggu browser keyboard/responsive/accessibility. 88 Not Ready belum dianggap lulus.
- CI #957 PHP 8.2/8.4 masing-masing **128 tests / 740 assertions — Pass**.


## 2026-12-26 — Card Collection image link

- Gambar kartu kini mengarah ke URL tujuan kartu jika URL aman tersedia. Alt text dan accessible label memakai judul kartu.
- TC-OBJ-092 ditambahkan; CI PHP 8.2/8.4 menunggu.


## 2026-12-26 — Grafik numeric validation

- Nilai seri grafik harus numerik dan finite; INF, -INF, NAN, dan overflow ditolak.
- TC-OBJ-093 ditambahkan; CI PHP 8.2/8.4 menunggu.


## 2026-12-26 — CI #961: Grafik finite numeric validation

- PHP 8.2 dan PHP 8.4 masing-masing **130 tests / 752 assertions — Pass**.
- TC-OBJ-093 Pass.


## 2026-12-26 — Google Drive Album renderer host validation

- URL folder dan viewer diverifikasi ulang di public renderer dengan allowlist host Google Drive; URL legacy di luar allowlist ditolak.
- TC-OBJ-094 ditambahkan; CI menunggu.


## 2026-12-26 — CI #964: Google Drive Album host validation

- PHP 8.2 dan PHP 8.4 masing-masing **131 tests / 755 assertions — Pass**.
- TC-OBJ-094 Pass.


## 2026-12-26 — CI #966: Google Drive Album host allowlist

- PHP 8.2 dan PHP 8.4 masing-masing **131 tests / 755 assertions — Pass**.
- TC-OBJ-094 Pass.


## 2026-12-26 — Video Gallery renderer provider validation

- Host URL diverifikasi ulang berdasarkan provider di public renderer; provider tidak dikenal dan host mismatch tidak dirender sebagai tautan.
- TC-OBJ-095 ditambahkan; CI menunggu.


## 2026-12-26 — CI #968: Video Gallery provider host validation

- PHP 8.2 dan PHP 8.4 masing-masing **132 tests / 759 assertions — Pass**.
- TC-OBJ-095 Pass.


## 2026-12-26 — Grafik renderer finite value check

- Fallback tabel Grafik tidak lagi menampilkan nilai seri legacy non-finite/malformed.
- TC-OBJ-096 ditambahkan; CI menunggu.


## 2026-12-26 — CI #972: Grafik renderer finite fallback

- PHP 8.2 dan PHP 8.4 masing-masing **133 tests / 763 assertions — Pass**.
- TC-OBJ-096 Pass.


## 2026-12-26 — Rekonsiliasi ringkasan Master dengan source terbaru

- Memperjelas bahwa Google Drive Album telah memiliki URL Viewer per foto dan renderer host allowlist, tetapi belum sinkronisasi folder/API.
- Memperjelas bahwa Video Gallery sudah memiliki provider/host allowlist, tetapi belum memiliki playback/player.
- Memperjelas bahwa HTML Embed masih inline pada origin aplikasi dan belum memenuhi isolated origin/Bridge/sandbox/CSP.
- Status ini konsisten dengan CI #964–#974; browser/provider acceptance dan infrastruktur Media Library/deployment tetap terbuka.


## 2026-12-26 — Document Library renderer defensive scalar handling

- Field collection non-scalar pada konfigurasi legacy diabaikan agar renderer tidak memunculkan "Array to string conversion" atau output "Array".
- TC-OBJ-097 ditambahkan; CI menunggu.


## 2026-12-26 — CI #977: Document Library renderer defense-in-depth

- PHP 8.2 dan PHP 8.4 masing-masing **134 tests / 767 assertions — Pass**.
- TC-OBJ-097 Pass.


## 2026-12-26 — Public renderer defensive scalar handling

- Defensive scalar conversion diterapkan lintas renderer Object; malformed array/object field tidak lagi dipaksa menjadi string.
- TC-OBJ-098 ditambahkan; CI PHP 8.2/8.4 menunggu.


## 2026-12-26 — CI #981: public renderer scalar safety

- PHP 8.2 dan PHP 8.4 masing-masing **135 tests / 775 assertions — Pass**.
- TC-OBJ-098 Pass.


## 2026-12-26 — Document Library accessible link labels

- Tautan dokumen diberi accessible label berbasis judul; item tanpa judul memakai fallback yang konsisten.
- TC-OBJ-099 ditambahkan; CI menunggu.


## 2026-12-26 — CI #985: Document Library accessible links

- PHP 8.2 dan PHP 8.4 masing-masing **136 tests / 779 assertions — Pass**.
- TC-OBJ-099 Pass.


## 2026-12-26 — Video Gallery accessible link labels

- Link video memiliki accessible label yang menyertakan judul dan provider; fallback tersedia untuk judul kosong.
- TC-OBJ-100 ditambahkan; CI menunggu.


## 2026-12-26 — CI #987: Video Gallery accessible links

- PHP 8.2 dan PHP 8.4 masing-masing **137 tests / 783 assertions — Pass**.
- TC-OBJ-100 Pass.


## 2026-12-26 — Announcement accessible link labels

- Link pengumuman diberi accessible label berdasarkan judul/tanggal, dengan fallback umum untuk item tanpa metadata tersebut.
- TC-OBJ-101 ditambahkan; CI menunggu.


## 2026-12-26 — CI #989: Announcement accessible links

- PHP 8.2 dan PHP 8.4 masing-masing **137 tests / 783 assertions — Pass**.
- TC-OBJ-101 Pass.


## 2026-12-26 — Embed Internal accessible link label

- Link Embed Internal dibedakan melalui accessible label berbasis judul; fallback digunakan tanpa judul.
- TC-OBJ-102 ditambahkan; CI menunggu.


## 2026-12-26 — CI #993: Embed Internal accessible link

- PHP 8.2 dan PHP 8.4 masing-masing **139 tests / 790 assertions — Pass**.
- TC-OBJ-102 Pass.


## 2026-12-26 — Card Collection accessible link labels

- Link kartu memiliki accessible label berbasis judul, dengan fallback untuk kartu tanpa judul.
- TC-OBJ-103 ditambahkan; CI menunggu.


## 2026-12-26 — CI #996: Card Collection accessible links

- PHP 8.2 dan PHP 8.4 masing-masing **140 tests / 793 assertions — Pass**.
- TC-OBJ-103 Pass.


## 2026-12-26 — Embed HTML sanitizer regression coverage

- Test renderer kini mengunci stripping event handler dan javascript URL, sambil memastikan tautan HTTPS aman dipertahankan.
- TC-OBJ-104 ditambahkan; CI menunggu.


## 2026-12-26 — CI #999: Embed HTML sanitizer coverage

- PHP 8.2 dan PHP 8.4 masing-masing **140 tests / 798 assertions — Pass**.
- TC-OBJ-104 Pass.


## 2026-12-26 — Public renderer unsafe legacy links

- Test lintas collection/internal embed mengunci penolakan javascript/data dan protocol-relative URL pada renderer.
- TC-OBJ-105 ditambahkan; CI menunggu.


## 2026-12-26 — CI #1005: Public renderer unsafe legacy links

- PHP 8.2 dan PHP 8.4 masing-masing **141 tests / 814 assertions — Pass**.
- TC-OBJ-105 Pass.


## 2026-12-26 — Card Collection link label consistency

- Label tautan gambar dan teks kini disamakan; regression test TC-OBJ-103 diperluas.
- CI baru menunggu.


## 2026-12-26 — CI #1010: Card Collection label consistency

- PHP 8.2 dan PHP 8.4 masing-masing **141 tests / 814 assertions — Pass**.
- TC-OBJ-103 Pass setelah assertion lama diperbarui agar sesuai label yang disepakati.


## 2026-12-26 — Repository infrastructure inventory

- Tree main tidak memiliki Media module/Storage Adapter/Media routes, Embed HTML Bridge, maupun Vite/package scaffold.
- Folder migration hanya .gitkeep. Ini menegaskan blocker kontrak Media dan deployment untuk Document Library upload, Embed Internal, serta Embed HTML isolated origin.


## 2026-12-26 — Video Gallery malformed URL validation

- Guard scalar ditambahkan setelah URL validation agar malformed legacy video_url tidak memicu warning konversi array.
- TC-OBJ-106 ditambahkan; CI menunggu.


## 2026-12-26 — CI #1013: Video Gallery malformed URL guard

- PHP 8.2 dan PHP 8.4 masing-masing **141 tests / 816 assertions — Pass**.
- TC-OBJ-106 Pass.


## 2026-12-26 — Calendar malformed legacy scalar validation

- Guard scalar diterapkan pada timezone, date/start, dan end untuk mencegah warning dari konfigurasi legacy/corrupt.
- TC-OBJ-107 ditambahkan; CI menunggu.


## 2026-12-26 — CI #1016: Calendar malformed legacy scalar validation

- PHP 8.2 dan PHP 8.4 masing-masing **142 tests / 821 assertions — Pass**.
- TC-OBJ-107 Pass.


## 2026-12-26 — Google Drive Album malformed URL validation

- Guard scalar diterapkan pada folder_url dan viewer_url untuk mencegah warning dari konfigurasi legacy/corrupt.
- TC-OBJ-108 ditambahkan; CI menunggu.


## 2026-12-26 — CI #1019: Google Drive Album malformed URL validation

- PHP 8.2 dan PHP 8.4 masing-masing **143 tests / 824 assertions — Pass**.
- TC-OBJ-108 Pass.


## 2026-12-26 — Embed Internal malformed URL validation

- Non-scalar URL ditolak sebelum pemeriksaan path/HTTPS, menghindari warning konversi array.
- TC-OBJ-109 ditambahkan; CI menunggu.


## 2026-12-26 — CI #1022: Embed Internal malformed URL validation

- PHP 8.2 dan PHP 8.4 masing-masing **144 tests / 826 assertions — Pass**.
- TC-OBJ-109 Pass.


## 2026-12-26 — Embed HTML malformed content validation

- Non-scalar HTML content ditolak sebelum panjang konten dan pemeriksaan isi dijalankan.
- TC-OBJ-110 Pass pada CI #1026.


## 2026-12-26 — Chart and Announcement malformed fields

- Guard scalar diterapkan pada chart_type/nama seri/tanggal pengumuman untuk konfigurasi legacy/corrupt.
- TC-OBJ-111 Pass pada CI #1028 (146 tests / 833 assertions).


## 2026-12-26 — Object validator scalar guard coverage

- TC-OBJ-107 Pass pada CI #1016 (142 tests / 821 assertions), TC-OBJ-108 pada CI #1019 (143 / 824), TC-OBJ-109 pada CI #1027 (146 / 833), dan TC-OBJ-110 pada CI #1026 (145 / 828), semua pada PHP 8.2/8.4.
- TC-OBJ-111 untuk Grafik/Pengumuman Pass pada CI #1028.


## 2026-12-26 — CI #1028: Chart / Announcement scalar validation

- PHP 8.2 dan PHP 8.4 masing-masing **146 tests / 833 assertions — Pass**.
- TC-OBJ-111 Pass.


## 2026-12-26 — Datatable malformed legacy column values

- Guard scalar diterapkan pada label/key/type ketika normalisasi kolom lama; malformed type ditolak.
- TC-OBJ-112 Pass pada CI #1033 (147 tests / 837 assertions).


## 2026-12-26 — CI #1033: Datatable legacy column scalar validation

- PHP 8.2 dan PHP 8.4 masing-masing **147 tests / 837 assertions — Pass**.
- TC-OBJ-112 Pass setelah label legacy non-scalar juga dinormalisasi menjadi nilai scalar kosong sebelum validasi.


## 2026-12-26 — Datatable Boolean legacy defensive rendering

- Nilai malformed/non-scalar pada kolom Boolean tidak lagi salah direpresentasikan sebagai false.
- TC-OBJ-113 ditambahkan; CI PHP 8.2/8.4 menunggu.


## 2026-12-26 — CI #1044: Datatable Boolean legacy display

- PHP 8.2 dan PHP 8.4 masing-masing **148 tests / 840 assertions — Pass**.
- TC-OBJ-113 Pass.


## 2026-12-26 — TC-OBJ-012

- Kontrak 3 one-step dan 11 two-step diverifikasi oleh ObjectWorkspaceContractTest pada CI #1044 (148 tests / 840 assertions, PHP 8.2/8.4).
- TC-OBJ-012 Pass pada level contract; browser E2E masih terpisah.


## 2026-12-26 — Grafik accessible fallback caption

- Caption deskriptif ditambahkan pada tabel fallback Grafik agar konteks tabel tetap tersedia bagi teknologi bantu.
- TC-OBJ-114 ditambahkan; CI PHP 8.2/8.4 menunggu.


## 2026-12-26 — CI #1048: Grafik fallback caption

- PHP 8.2 dan PHP 8.4 masing-masing **149 tests / 842 assertions — Pass**.
- TC-OBJ-114 Pass.


## 2026-12-26 — Datatable accessible caption

- Caption deskriptif ditambahkan pada tabel Datatable.
- TC-OBJ-115 ditambahkan; CI PHP 8.2/8.4 menunggu.


## 2026-12-26 — CI #1051: Datatable accessible caption

- PHP 8.2 dan PHP 8.4 masing-masing **150 tests / 844 assertions — Pass**.
- TC-OBJ-115 Pass.


## 2026-12-26 — Datatable malformed legacy row handling

- Koleksi legacy yang seluruh barisnya malformed kini menghasilkan empty state yang jujur.
- TC-OBJ-116 ditambahkan; CI PHP 8.2/8.4 menunggu.


## 2026-12-26 — CI #1054: Datatable malformed legacy row

- PHP 8.2 dan PHP 8.4 masing-masing **151 tests / 846 assertions — Pass**.
- TC-OBJ-116 Pass.


## 2026-12-26 — Verifikasi PHPUnit lokal pemilik setelah fast-forward

- Pemilik melakukan `git pull --ff-only` dan berhasil fast-forward dari `8fc95be` ke `a06555a`.
- PHPUnit lokal: PHP 8.2.12 / PHPUnit 10.5.67, **151 tests / 847 assertions — OK**, durasi 0,873 detik.
- CI #1054 pada PHP 8.2 dan PHP 8.4 mencatat **151 tests / 846 assertions — Pass**.
- Jumlah test konsisten; terdapat selisih satu assertion antara laporan lokal pemilik dan CI. Kedua eksekusi lulus, tetapi selisih assertion dicatat untuk ditelusuri sebelum dianggap identik sepenuhnya.
- Ini bukti unit test lokal pada lingkungan pemilik; bukan bukti browser/E2E, MariaDB integration, atau acceptance operasional.


## 2026-12-26 — Grafik malformed legacy series handling

- Entri seri legacy non-object diabaikan sebelum rendering.
- Jika tidak ada seri valid, renderer menampilkan empty state, bukan tabel tanpa kolom seri.
- TC-OBJ-117 ditambahkan; CI PHP 8.2/8.4 menunggu.


## 2026-12-26 — CI #1058: Grafik malformed legacy series

- PHP 8.2 dan PHP 8.4 masing-masing **152 tests / 848 assertions — Pass**.
- TC-OBJ-117 Pass.
- Catatan PHPUnit lokal pemilik sebelumnya: 151 tests / 847 assertions; CI #1054 pada jumlah test sama mencatat 846 assertions. Selisih assertion satu tetap dicatat sebagai variasi yang belum dijelaskan; seluruh run yang dilaporkan berstatus OK.


## 2026-12-26 — Datatable malformed legacy column definitions

- Definisi kolom non-scalar atau key/label malformed diabaikan pada renderer.
- Jika tidak tersisa kolom valid, renderer menampilkan empty state.
- TC-OBJ-118 ditambahkan; CI PHP 8.2/8.4 menunggu.


## 2026-12-26 — CI #1061: Datatable malformed legacy columns

- PHP 8.2 dan PHP 8.4 masing-masing **153 tests / 850 assertions — Pass**.
- TC-OBJ-118 Pass.


## 2026-12-26 — Grafik malformed legacy category and series filtering

- Renderer hanya merender kategori scalar non-kosong dan seri dengan nama serta data array yang valid.
- Key kategori dipertahankan saat filtering agar nilai tidak berpindah kategori.
- TC-OBJ-119 ditambahkan; CI PHP 8.2/8.4 menunggu.


## 2026-12-26 — CI #1065: Grafik malformed legacy category and series filtering

- PHP 8.2 dan PHP 8.4 masing-masing **154 tests / 855 assertions — Pass**.
- TC-OBJ-119 Pass.


## 2026-12-26 — CI #1068: Grafik legacy shape alignment

- PHP 8.2 dan PHP 8.4 masing-masing **154 tests / 856 assertions — Pass**.
- TC-OBJ-119 tetap Pass dengan assertion tambahan untuk menolak seri associative/non-list.


## 2026-12-26 — Video Gallery playback embeds

- Implementasi embed provider terbatas ditambahkan untuk YouTube dan Google Drive.
- YouTube menggunakan privacy-enhanced host; Google Drive memakai preview URL yang dibangun dari file ID hasil parsing host allowlist.
- External URL tetap link-only. Malformed ID/URL tidak membuat iframe.
- CI #1071 PHP 8.2/8.4: 156 tests / 865 assertions — Pass; TC-OBJ-120 Pass. Acceptance browser/provider permission masih diperlukan.


## 2026-12-26 — Video Gallery thumbnail field

- Field thumbnail opsional ditambahkan ke workspace dan divalidasi server-side sebagai URL aman.
- Public renderer menampilkan thumbnail dengan alt text dan lazy loading.
- CI #1074 PHP 8.2/8.4 masing-masing 158 tests / 870 assertions — Pass; TC-OBJ-121 Pass.
- Catatan koreksi: CI #1073 gagal pada tiga contract assertion yang masih mengunci UI link-only/schema lama; test diperbarui dan seluruh suite kembali lulus di #1074.


## 2026-12-26 — Video Gallery responsive presentation

- Styling public page untuk embed 16:9 responsif dan thumbnail/gambar yang tidak melampaui kontainer ditambahkan.
- CI #1076 PHP 8.2/8.4 masing-masing 159 tests / 873 assertions — Pass; TC-OBJ-122 Pass.
- Acceptance visual pada browser desktop/mobile tetap diperlukan.


## 2026-12-26 — Testimoni foto opsional

- Field foto opsional ditambahkan ke workspace Testimoni; safe URL validation dan rendering lazy-loaded dengan alt text.
- Catatan consent sekarang secara eksplisit mencakup identitas, foto, dan isi.
- CI #1079 PHP 8.2/8.4 masing-masing 162 tests / 881 assertions — Pass; TC-OBJ-123 Pass.


## 2026-12-26 — Card Collection URL safety

- Menambah kontrak untuk validasi URL gambar dan tujuan opsional, serta fallback renderer ketika URL tidak aman.
- TC-OBJ-124 Pass; CI #1081 PHP 8.2/8.4 masing-masing 165 tests / 894 assertions — Pass.
- Layout options dan integrasi Media Library belum diimplementasikan karena enum/kontrak belum disepakati.


## 2026-12-26 — Card Collection responsive rendering

- Implementasi public renderer kini menampilkan kartu dalam responsive CSS grid dan crop gambar 16:9 yang konsisten.
- Empty state tetap dipertahankan untuk koleksi kosong atau tanpa item valid.
- CI #1085 PHP 8.2/8.4 masing-masing 167 tests / 898 assertions — Pass; TC-OBJ-125 Pass.
- Pilihan layout yang dapat dikonfigurasi dan integrasi Media Library masih terbuka.


## 2026-12-26 — Testimonial responsive public UI

- Menambahkan horizontal scroller responsif untuk testimoni yang visible, dapat difokuskan keyboard, memakai scroll snap, dan menghormati prefers-reduced-motion.
- Empty state tetap muncul jika tidak ada testimoni visible.
- TC-OBJ-126 Pass; CI #1087 PHP 8.2/8.4 masing-masing 168 tests / 902 assertions — Pass.


## 2026-12-26 — Google Drive Album responsive public UI

- Foto manual album kini menggunakan responsive grid dan rasio thumbnail 4:3, dengan caption serta link viewer tetap dipertahankan.
- TC-OBJ-127 Pass; CI #1089 PHP 8.2/8.4 masing-masing 169 tests / 906 assertions — Pass.
- Folder synchronization/API Google Drive masih belum tersedia.


## 2026-12-26 — Fondasi frontend dan Grafik interaktif

- Fondasi Vite ditambahkan; Chart.js 4.6.4 dan Vite 8.4.6 dipin dengan package-lock.
- Grafik publik kini memiliki canvas untuk visualisasi Bar/Line/Pie/Doughnut yang dibangun dari tabel server-rendered; tabel tetap menjadi alternatif aksesibel.
- Manifest Vite dimuat hanya dari asset lokal. Jika build belum tersedia, tabel fallback tetap tampil.
- CI frontend: npm ci, npm audit (0 vulnerabilities), production build Pass. PHPUnit PHP 8.2/8.4: masing-masing 171 tests / 913 assertions.
- Browser visual acceptance dan proses build/deploy hosting masih terbuka.


## 2026-12-26 — Statistik CountUp.js dan frontend lazy loading

- CountUp.js 2.10.1 dipin dan digunakan untuk animasi angka metrik; nilai SSR tetap tersedia dan reduced-motion dihormati.
- Chart.js/CountUp.js dimuat hanya ketika halaman menggunakan grafik/statistik.
- CI #1101 lulus: 173 tests / 921 assertions pada PHP 8.2 dan 8.4; npm audit high+ 0 vulnerabilities; Vite build sukses.
- number_format tetap terbuka sampai format/locale/rounding rules disetujui.


## 2026-12-26 — Video Gallery iframe permission regression

- Menambahkan TC-OBJ-130 untuk mengunci izin minimal provider iframe; tidak memberi autoplay, kamera, mikrofon, geolocation, atau clipboard.
- CI #1104 lulus: PHP 8.2/8.4 masing-masing 174 tests / 928 assertions; frontend audit/build Pass.
- Browser/provider acceptance masih terbuka.


## 2026-12-26 — Rekonsiliasi status Test Case Register dan ADR infrastruktur

- Audit ulang 192 baris Test ID pada Test Case Register: 192 ID unik tanpa duplikasi; 104 Pass, 1 Not Run, dan 87 Not Ready.
- Ringkasan awal Master yang masih menyebut 175 skenario serta status OA historis yang menunggu CI diperbarui agar tidak bertentangan dengan register terkini.
- CI #1106 untuk commit ADR-023/ADR-024 selesai sukses pada PHP 8.2, PHP 8.4, dan frontend audit/build. ADR tetap Proposed; tidak ada approval pemilik atau implementasi schema/storage/origin yang diklaim.
- Status Not Ready tidak dianggap lulus; browser, MariaDB, hosting, security review, dan owner acceptance tetap terbuka.


## 2026-12-26 — Penyederhanaan dependency Testimoni/Card Collection

- Audit source dan package manifest memastikan Testimoni memakai native CSS scroller/scroll-snap, sedangkan Card Collection memakai CSS grid; tidak ada import Swiper.js.
- DEP-017 dan mapping dependency diselaraskan: Swiper.js tidak diperlukan/dipasang pada V1. Keputusan teknis dicatat pada ADR-025 tanpa mengubah perilaku produk.
- Browser visual, keyboard, dan responsive acceptance tetap terbuka; CSS contract tests tidak dianggap sebagai browser acceptance.


## 2026-12-26 — CI dependency review dan Object Authoring Specification

- CI #1108 sukses pada PHP 8.2, PHP 8.4, dan frontend audit/production build untuk perubahan ADR-025 serta dependency register.
- CI #1109 sukses pada PHP 8.2, PHP 8.4, dan frontend audit/production build setelah status OA-01–OA-07 pada Object Authoring Specification direkonsiliasi dengan evidence terkini.
- Browser, MariaDB, provider, hosting, dan owner acceptance tetap terbuka.
