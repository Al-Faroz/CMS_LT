# Tahapan Pengerjaan CMS LT

Dokumen ini menunjukkan status tahapan dokumentasi dan implementasi secara terpisah. Selesai menyusun rancangan tidak berarti fitur sudah dibangun atau lulus acceptance.

## Tahap 1 — Inventarisasi sumber
**Status: Selesai untuk keluaran inventaris.**
- Pemulihan paket 34 file dokumentasi.
- Inventaris percakapan, dua catatan utama, repository CMS lama, schema, dependency, test, dan CI.
- Fakta repository dipisahkan dari keputusan, requirement, analisis, proposal, dan isu terbuka.

## Tahap 2 — Perumusan produk dan kebutuhan
**Status: Baseline dokumen tersedia; approval formal per requirement tetap mengikuti status di dokumen.**
- Product Overview.
- Functional Requirements.
- Role & Permission Matrix.
- Data & Content Rules.
- Acceptance Criteria.
- Keputusan pemilik: single-site, dua role internal, direct publish/delete, workflow Draft/Terbit tanpa approval.

## Tahap 3 — Perancangan sistem dan arsitektur
**Status: Delapan keluaran rancangan tersedia.**
- Technical Standards dan Dependency Register.
- Architecture Decisions dan Technology Decisions.
- System Context, System Architecture, Module & Component, ERD.
- PHP 8.2 sebagai compatibility floor untuk XAMPP 3.3.0 lokal; PHP 8.4.1+ production direkomendasikan karena PHP 8.2 security support berakhir 31 Desember 2026.
- Target control panel cPanel 138.0.46; web server Apache/LiteSpeed sesuai konfigurasi hosting.
- Rekomendasi teknis CI4 4.7.7, MySQL 8.4 LTS, Vite 8.x, SSR, modular monolith, dan Storage Adapter.
- Keputusan tambahan pemilik: Menu/Submenu target Page/internal/external URL; Object Draft/Aktif/Nonaktif; Preview Draft tersimpan; Trash/restore/purge; SEO V1 otomatis dengan OG image manual.
- Status rekomendasi tetap dibedakan dari persetujuan eksplisit pemilik; CKEditor 5 license gate belum diselesaikan.

## Tahap 4 — Perancangan UI/UX dan alur kerja
**Status: Sembilan keluaran baseline desain V1 tersedia.**
1. UI/UX Guidelines.
2. Layout Specification — inventaris layar dan layout modul.
3. Design System — token visual netral untuk prototyping, bukan brand final.
4. Workflow Specification — 15 workflow inti.
5. Responsive Specification.
6. Information Architecture.
7. Activity / Workflow Diagram.
8. Sequence Diagram.
9. State Lifecycle.
**Batas:** rancangan belum menjadi bukti implementasi, usability test, atau acceptance visual.

## Tahap 5 — Infrastruktur, keamanan, dan pengujian
**Status: Empat keluaran rancangan tersedia.**
1. Deployment & Infrastructure — target cPanel, environment, webroot, release, migration, backup/restore, monitoring, rollback.
2. Security & Access Control — trust boundary, role/permission, session, CSRF, sanitasi, upload, SSRF, audit, threat register.
3. Test Strategy — unit hingga E2E, security, accessibility, responsive, performance, operational gates, evidence.
4. Test Case Register — 75 skenario yang terhubung ke FR/AC/threat.
**Batas:** semua test case Not Ready sampai source dan environment tersedia. Tidak ada klaim deployment atau runtime test.

## Tahap 6 — Integrasi dan finalisasi dokumentasi
**Status: Selesai untuk keluaran dokumentasi.**
- Melengkapi Master Dokumen Utama sebagai indeks normatif dan kontrak pemeliharaan.
- Menyelaraskan README, Catatan Progres, Tahapan, Daftar Istilah, Changelog, dan Decision Changelog.
- Melengkapi Reference Inventory dengan batas otoritas sumber dan daftar 34 dokumen.
- Memvalidasi keberadaan 34 file, indeks, tautan internal, ID test, status, serta konsistensi requirement–decision–diagram–test.
- Menyelaraskan runtime: PHP 8.2 compatibility floor lokal; PHP 8.4.1+ production direkomendasikan; PHPUnit 11.5.x sementara (Life Support), dengan jalur upgrade PHP 8.4.1+/PHPUnit 13.5.x.
- Menyelaraskan target cPanel 138.0.46 dan menambahkan keputusan Menu target, Object lifecycle, saved preview, Trash, serta SEO V1.
- Memisahkan keputusan produk yang disetujui dari rekomendasi teknis yang masih menunggu persetujuan.
**Batas:** validasi ini adalah pemeriksaan dokumentasi dan konsistensi statis; bukan test runtime, license audit final, atau bukti hosting aktual.

## Tahap 7 — Implementasi aplikasi, pengujian, dan acceptance
**Status: Berjalan.** Runtime/CI fondasi lulus. Identity, Manajemen Pengguna/Hak Akses, Audit Log, Page Manager V1, dan Page Editor V1 telah diverifikasi manual oleh pemilik pada lingkungan lokal. Management Shell dan Dashboard V1 sudah diimplementasikan di `main`; CI final dan verifikasi browser lokal masih menunggu.
1. Scaffold CI4 awal: konfigurasi Bahasa Indonesia/Asia Jakarta, CSRF/Secure Headers, endpoint health, halaman status, PHPUnit, dan GitHub Actions PHP 8.2/8.4.
2. Identity V1: login/logout, session, role/permission, throttle, Manajemen Pengguna dan Hak Akses. Pengguna mengonfirmasi login Operator-1, pembatasan menu, dan aktivasi/nonaktivasi akun.
3. Audit Log V1: SQL 002, event autentikasi dan manajemen akun/role/permission, halaman Audit Log. Pengguna mengonfirmasi tabel tersedia dan event login/logout tampil.
4. Page Manager V1: SQL 003, daftar/tambah/ubah halaman, slug, SEO override, Draft/Terbit, Trash/restore, dan route permission. Pemilik telah menguji alur inti secara lokal.
5. Page Editor V1: SQL 004, Editor.js + CKEditor 5 Rich Text, penyimpanan transaksional, reload konten, sanitasi server-side, dan license key melalui Pengaturan Sistem SQL 005. Pemilik telah mengonfirmasi alur tulis/simpan/buka ulang berhasil.
6. Management Shell dan Dashboard V1: shell bersama untuk layar pengelolaan, sidebar berbasis permission, topbar, logout, collapse desktop, drawer mobile, ringkasan data nyata, aktivitas, dan quick access. Kode tersedia di main; CI terbaru dan verifikasi browser pemilik menunggu.
7. Navigation Manager V1, Object Manager V1, Object Placement, dan Public Object Renderer awal tersedia di repository. Object Authoring V1 kini memiliki baseline pola 1 Step/2 Step dan roadmap OA-01–OA-07; implementasi authoring dua tahap menjadi pekerjaan berikutnya sebelum acceptance Object Manager. Setelahnya lanjutkan Media Library, Integrations, dan Site Settings sesuai dependency order.
8. Jalankan automated test, security checks, verifikasi SQL/schema, browser/E2E, responsive/accessibility, dan performance test.
9. Lakukan release rehearsal, backup/restore verification, deployment cPanel, smoke test, dan acceptance pemilik.

## Aturan status
- **Dokumentasi selesai:** artefak dan konsistensi dokumen tersedia.
- **Implementasi selesai:** kode tersedia dan pemeriksaan build/test terkait lulus.
- **Test lulus:** hasil aktual memiliki bukti yang dapat diulang.
- **Accepted:** pemilik menyetujui hasil sesuai acceptance criteria.
- Status satu kategori tidak otomatis mengubah status kategori lainnya.


### Tahap 7 — Audit Log V1
- Implementasi tersedia di repository: SQL 002, AuditLogger, event autentikasi dan manajemen akun/role/permission, serta halaman Audit Log dengan filter dan permission server-side.
- Status belum accepted: SQL 002 perlu dijalankan pada database lokal dan CI perlu lulus; pemilik perlu memverifikasi catatan audit aktual.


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


### Tahap 7 — Page Editor V1 (Editor.js + CKEditor 5)
- Implementasi awal tersedia di `main`: SQL 004, route editor, UI Editor.js, custom rich-text block CKEditor 5, transactional save/reload, Audit Log event, dan server-side sanitizer.
- Menunggu SQL 004 dieksekusi pada database lokal, CKEditor Cloud license key dimasukkan ke `.env`, CI akhir, dan pengujian lokal save/reload serta sanitasi.
- Batas tahap ini: hanya blok Teks Kaya. Blok referensi Object, preview Draft tersimpan, Page Renderer, media/image upload, dan toolbar lanjutan belum dibangun.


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


### Page Editor — Pengaturan CKEditor dan label Rich Text
- SQL 005 menyiapkan tabel `system_settings`.
- Administrator Sistem mengelola key melalui Admin → Pengaturan Sistem; dapat mengganti/menghapus tanpa mengedit `.env`.
- Label blok pada UI: **Tambah Rich Text**; tipe internal tetap `richText`.
- Menunggu SQL 005, CI, dan verifikasi lokal.


## 2026-12-25 — Status aktual Page Editor dan Management Shell
- Page Editor V1 tidak lagi berstatus PoC/menunggu SQL: pemilik telah mengonfirmasi Rich Text bisa ditambahkan, diisi, disimpan, dan dimuat kembali setelah kembali ke daftar halaman.
- SQL 004 Page Blocks dan SQL 005 System Settings telah digunakan secara operasional; CKEditor license key dikelola melalui `/admin/settings`.
- Management Shell dan Dashboard V1 tersedia di main; automated CI pada commit `e5d5e436` lulus 14 tests / 45 assertions di PHP 8.2 dan PHP 8.4. Perubahan quick link terbaru menunggu CI #263.
- Dashboard belum accepted secara visual sampai pemilik pull, membuka dashboard dan modul-modul yang sudah memakai shell, serta mengirim hasil uji desktop/mobile.


### CI dan koreksi terakhir Dashboard V1
- CI run #263 untuk dashboard dan quick links awal lulus: PHP 8.2/8.4 masing-masing 14 tests / 45 assertions.
- Koreksi terakhir menambahkan permission `pages.create` ke permission context untuk quick link Buat Halaman (commit `e5c11a7`); CI #268 menunggu hasil.


## 2026-12-25 — Hasil CI final Management Shell dan Dashboard V1
- CI run #268 pada commit `e5c11a7` **success**: PHP 8.2 dan PHP 8.4 masing-masing **14 tests / 45 assertions**.
- Perubahan Dashboard V1 yang sudah tervalidasi CI meliputi shared shell, permission-aware sidebar/quick links, shortcut Buat Halaman, data ringkasan aktual, dan responsive sidebar desktop/mobile.
- Dashboard V1 siap untuk verifikasi browser lokal. Belum ada klaim visual acceptance sampai pemilik menguji desktop dan mobile.


## Tahap 8 — Navigation Manager V1
**Status: Implementasi V1 di main; menunggu CI dan verifikasi browser lokal.**
- SQL 006 membuat tabel Menu dan Submenu tanpa data contoh.
- UI awal mendukung tree, target Page/internal/external HTTPS, CRUD, status, Trash/restore, pindah Submenu melalui pemilihan parent, dan urutan naik/turun.
- SortableJS 1.15.6 telah dihubungkan ke endpoint tree-save untuk drag-and-drop Menu dan Submenu, termasuk perpindahan Submenu lintas parent. Tombol naik/turun tetap tersedia sebagai alternatif.
- Public Renderer V1 telah dibuat untuk halaman Terbit, Rich Text tersanitasi, dan navigasi aktif. Root memakai slug beranda; jika belum Terbit, tampil empty state jujur.
- Permanent purge dan preview Draft belum dibangun.
- SQL 006 telah dikonfirmasi berhasil dijalankan lokal; kedua tabel tersedia dan kosong.


## Tahap 8A — Drag-and-drop dan renderer publik
- Implementasi drag-and-drop Navigation Manager dan public page/navigation renderer berada di main.
- Tidak ada perubahan schema/SQL.
- Acceptance lokal menunggu: pindah Menu, pindah Submenu lintas parent, simpan dan reload; kemudian uji halaman Terbit, link Page/internal/external, dan halaman Draft yang tidak boleh tampil publik.


## Tahap 7 — Integrasi Object Placement Page Editor
**Status: Implementasi awal di `main`; menunggu SQL 008, CI, dan verifikasi lokal.**
- Page Editor mendukung blok referensi Reusable Object Instance; hanya instance Aktif yang tersedia untuk placement baru.
- Relasi disimpan pada `page_block_object_refs`, bukan sebagai salinan konfigurasi pada Page Block.
- Save memvalidasi server-side dan menyimpan block serta relasi dalam transaksi.
- Public renderer menampilkan placement hanya jika instance Aktif, tidak dihapus, dan type enabled.
- Rendering konfigurasi masih generik; form authoring spesifik 14 jenis serta integrasi layanan eksternal belum selesai.
- Jalankan SQL 008 setelah SQL 007 sebelum mencoba placement lokal.


## Tahap 7A — Object Authoring V1 (perubahan plan 25 Desember 2026)
**Status: OA-01–OA-03 implemented; CI Pass. Pemilik mengonfirmasi OA-03 lokal 51 tests / 308 assertions. OA-04 source dan contract test tersedia; CI/browser verification pending.**
1. OA-01 **Implemented / Verification Pending** — validator server-side 14 jenis, normalisasi Datatable legacy, validasi draft/aktivasi, URL/date/collection rules, sanitasi HTML, dan pemulihan input. No schema/SQL changes.
2. OA-02 **Source Implemented / CI Pass #545 (47 tests / 289 assertions pada PHP 8.2 dan 8.4)** — workspace 1 Step/2 Step, navigasi Pengaturan/Kelola Data, save per tahap dengan merge konfigurasi, config_version guard, permission route, dan unsaved-change guard. Belum termasuk CRUD/grid final per jenis.
3. OA-03 Datatable: stable column key, grid CRUD baris, perubahan kolom dengan pemetaan aman, concurrency.
4. OA-04 **Source Implemented / local PHPUnit Pass (54 tests / 330 assertions)** — editor data Grafik, Statistik, Kalender, FAQ, Pengumuman, Testimoni, Card Collection; browser acceptance pending.
5. OA-05 **Source Implemented / CI Pending** — Album Foto Google Drive (manual entries), Document Library, Video Gallery. Provider integration tetap pekerjaan terpisah.
6. OA-06 Single-step: CTA Button, Embed Internal, Embed HTML.
7. OA-07 Preview, renderer, audit, cache invalidation, accessibility, regression dan acceptance 14 jenis.

**Gate:** setiap OA unit memperbarui Master, Catatan Progres, Changelog, dan test case; schema database tidak berubah tanpa ADR dan SQL langsung terpisah. Pengguna melakukan pull dan uji lokal setelah commit; status test/acceptance hanya naik dengan evidence.


### Koreksi OA-07 — 25 Desember 2026
- Ditemukan error test lokal pada `ObjectPreviewContractTest`: `$html` pada expected string terinterpolasi sebagai variabel PHP yang tidak terdefinisi.
- Assertion diperbaiki agar mencari token literal `$html`.
- Commit koreksi: `d30bafdaeabfeae0b35c15bcdb515db01fb89403`.
- PHPUnit ulang dan CI belum diverifikasi; OA-07 belum dinyatakan lulus.


### OA-07 — hasil verifikasi otomatis, 25 Desember 2026
- Koreksi test assertion `$html` telah diverifikasi pemilik: PHPUnit lokal PHP 8.2.12, **66 tests / 398 assertions — OK**.
- CI run #610 pada PHP 8.2 dan PHP 8.4 **success**.
- TC-OBJ-052–056 Pass. TC-OBJ-057 masih Not Run karena acceptance browser (keyboard, screen reader, responsive, visual) belum dilakukan.
- OA-07 automated verification Pass; penutupan OA-07 tetap menunggu acceptance browser.


### Perbaikan Object Workspace — 25 Desember 2026
- Fixed missing closing brace pada JavaScript `render()` yang menyebabkan editor Object tidak terinisialisasi (termasuk Kelola Data Datatable).
- Commit: `747e6653fd7dfac6b119a26b11b945220eb95259`.
- Status: source fix committed; CI, PHPUnit pasca-perbaikan, dan browser acceptance masih pending. OA-07 belum ditutup.


### Koreksi kedua Object Workspace — 25 Desember 2026
- Syntax error lanjutan ditemukan pada object literal defs: satu } berlebih menutup cabang koleksi sebelum waktunya dan membuat else berikutnya invalid.
- Terminator diperbaiki (}};); JavaScript parse check berhasil.
- Regression contract ditambahkan untuk menjaga terminator schema.
- Commit source c1f06c538b0d8c9184fdfb18c6a71b6228d7e141; test 4745e3b57814c3c0e7cbbcd912822160d2286eae.
- PHPUnit, CI, dan browser acceptance masih pending. OA-07 belum ditutup.


### Verifikasi koreksi Object Workspace — 25 Desember 2026
- JavaScript parse check Pass; regression contract ditambahkan.
- CI #623 sukses pada PHP 8.2 dan PHP 8.4: https://github.com/Al-Faroz/CMS_LT/actions/runs/51792198492.
- Browser acceptance lokal dua workspace masih pending; OA-07 belum ditutup.


### Koreksi kompatibilitas Datatable dan audit lintas tipe — 25 Desember 2026
- Menangani konfigurasi kolom legacy yang key-nya kosong, malformed, atau hanya memiliki label; stable key kini dibentuk secara deterministik dan unik.
- Nilai baris lama dipetakan ulang ke stable key tanpa menghilangkan data.
- Regression tests: missing/malformed key, duplicate normalized key, dan preservasi nilai baris.
- CI #638 Pass: PHP 8.2 dan PHP 8.4, masing-masing 69 tests / 407 assertions.
- Source review mencakup seluruh 14 Object Type. Browser acceptance per tipe masih terbuka; jangan menutup OA-07 hanya berdasarkan CI.


### Audit kesenjangan Object Authoring — 25 Desember 2026
- Menambahkan `docs/audits/OBJECT_AUTHORING_GAP_AUDIT_2026-12-25.md` sebagai matriks pembanding 14 Object terhadap spesifikasi dan source aktual.
- Kesenjangan field authoring dicatat terpisah dari integrasi provider dan kebijakan yang belum diputuskan.
- Commit laporan: `327c904205bcd0b644675cf00c636ea8bfe843b9`.
- Status: audit statis selesai; implementasi kesenjangan dan browser acceptance masih terbuka.


### Perbaikan Object Authoring — 25 Desember 2026
- Konfirmasi penghapusan ditambahkan pada baris Datatable dan repeater pengaturan generik sesuai OA §4.6.
- Regression contract ditambahkan untuk penghapusan baris Datatable.
- Commit source `0f83425ac39c2ad0421026493311ad52f5c4f489`; test `93a4d0ea42c179ad017ea5d2a061b5a2201ca076`.
- Verifikasi CI/browser pascaperubahan masih terbuka.


### Pengayaan Object Authoring — 25 Desember 2026
- Statistik: field format angka (tersimpan; perilaku formatting belum ditetapkan), satuan, dan sumber metrik; satuan/sumber dirender.
- Kalender: zona waktu IANA, format tanggal, waktu selesai opsional; validasi dan renderer diperbarui.
- Regression tests form, validator, dan renderer ditambahkan. CI #660 menunggu hasil saat pembaruan ini.
- Belum ada perubahan schema/SQL/dependency atau data.


### Koreksi renderer Kalender — 25 Desember 2026
- CI #660 gagal karena ParseError namespace PHP di renderer Kalender. Source dikoreksi pada commit `83eed7bc6d3b760a81fda2a09adae21b89527203`.
- CI #665 masih queued saat catatan diperbarui; verifikasi tetap terbuka.


### Object Authoring — tindak lanjut OA-04
- Pengumuman: field tanggal opsional `date` telah ditambahkan pada form, validator, dan renderer; regression tests ditambahkan.
- Batasan tetap: tidak ada penjadwalan atau status moderasi. CI perubahan terbaru dan browser acceptance masih menunggu bukti.


### Object Authoring — integritas data Grafik
- Nilai pada kategori/seri baru Grafik kini kosong, bukan `0` sintetis. Validasi aktivasi menuntut nilai numerik aktual.
- Regression contract ditambahkan; CI perubahan terbaru belum diverifikasi.


### Object Authoring — validasi rentang Kalender
- Waktu selesai Kalender divalidasi agar tidak mendahului waktu mulai, dengan regression test untuk rentang terbalik, sama, dan lebih akhir.
- CI pascaperubahan menunggu.


### Object Authoring — konsistensi format Kalender
- Renderer menerapkan format tanggal yang dikonfigurasi pada tanggal mulai dan selesai; regression test memeriksa tampilan waktu selesai.
- CI pascaperubahan menunggu.


### Object Authoring — validasi ISO Kalender
- Validasi Kalender memeriksa komponen waktu dan offset ISO, bukan hanya tanggal.
- Regression test ditambahkan; CI menunggu.


### Object Authoring — sumber metrik Statistik
- Aktivasi Statistik kini mensyaratkan sumber/definisi setiap metrik; Draft tetap parsial. Regression test ditambahkan; CI menunggu.


### Object Authoring — status verifikasi
- CI #689, #704, #711 Pass pada PHP 8.2/8.4; run #711: 80 tests / 451 assertions per runtime.
- Automated contract suite OA-04/OA-05/OA-06 telah diverifikasi CI. Browser/MariaDB/provider/accessibility/responsive acceptance tetap belum dilakukan; TC-OBJ-040–051 tidak dinaikkan menjadi Pass browser.


### Verifikasi terakhir 25 Desember 2026
- CI #721 pada source dan dokumentasi terkini: PHP 8.2/8.4 Pass.


### Traceability Object Authoring — 25 Desember 2026
- TC-OBJ-060–063 ditambahkan untuk regression Kalender, Statistik, dan Grafik. Total Test Case Register menjadi 107.
- CI #711: 80 tests / 451 assertions per runtime, PHP 8.2 dan 8.4 Pass.


### CI #727 — traceability
- 80 tests / 451 assertions per runtime pada PHP 8.2/8.4 Pass setelah register bertambah menjadi 107 skenario.


### CI #736
- CI terbaru setelah pembaruan register 107 skenario: PHP 8.2 dan PHP 8.4 Pass.


### Tahap 7B.1 — Fondasi lifecycle lintas Object

**Status:** Source dan regression contract disiapkan; menunggu CI.

- [x] Status transition memakai optimistic concurrency dan version bump.
- [x] Trash/Restore memakai optimistic concurrency dan version bump.
- [x] Audit Event berada dalam transaksi mutasi lifecycle.
- [x] Save konfigurasi mensyaratkan Object belum dihapus lunak.
- [x] PHPUnit dan CI PHP 8.2/8.4 — CI #758 Pass (85 tests / 488 assertions per runtime).
- [ ] Browser/MariaDB acceptance Draft → Aktif → Nonaktif → Trash → Restore dan stale request.


### Tahap 7B.2 — Atomic Create dan Audit Object

**Status:** Source dan regression contract ditambahkan; PHPUnit/CI pascaperubahan menunggu.

- [x] Create Object Instance dan `object.created` berada dalam satu transaksi.
- [x] AuditLogger menyediakan mode fail-closed untuk pemanggil transaksional.
- [x] Seluruh enam event mutasi Object menggunakan mode audit ketat.
- [x] Purge memeriksa hasil delete dan affectedRows serta rollback saat audit gagal.
- [x] PHPUnit dan CI #771: PHP 8.2/8.4 Pass, masing-masing 89 tests / 513 assertions.
- [ ] Uji kegagalan audit dan transaksi nyata pada MariaDB.


### Tahap 7B.3 — Pemeriksaan hasil transaksi Object

**Status:** Implementasi dan regression contract sudah dikirim; CI menunggu.

- [x] Enam jalur mutasi memeriksa `transStatus()` sebelum commit.
- [x] Enam jalur mutasi memeriksa hasil `transCommit()`.
- [x] Regression contract memeriksa keenam jalur.
- [x] CI #787: PHP 8.2/8.4 Pass, masing-masing 90 tests / 515 assertions.
- [ ] Integration test kegagalan transaksi/commit pada MariaDB.
- [ ] Browser acceptance.
### Tahap 7B.4 — Pemeriksaan awal transaksi Object

**Status:** Implementasi dan regression contract sudah dikirim; CI menunggu.

- [x] Create, Update, Status, Trash, Restore, dan Purge memeriksa hasil `transBegin()`.
- [x] Operasi berhenti jika transaksi tidak berhasil dimulai.
- [x] Regression contract mencakup keenam jalur mutasi.
- [ ] PHPUnit/CI pascaperubahan Unit 1.4.
- [ ] Integration test failure injection pada MariaDB.
- [ ] Browser acceptance.
### Tahap 7B.5 — Koneksi Audit mengikuti transaksi Object

**Status:** Implementasi dan regression contract sudah dikirim; PHPUnit/CI menunggu.

- [x] AuditLogger menerima koneksi database eksplisit.
- [x] Keenam mutasi Object meneruskan koneksi transaksi yang sama ke AuditLogger.
- [x] Regression contract mencakup seluruh enam pemanggilan.
- [ ] PHPUnit/CI pascaperubahan Unit 1.5.
- [ ] Integration test rollback/failure injection MariaDB.
- [ ] Browser acceptance.

### Tahap 7B.5 — Koneksi Audit mengikuti transaksi Object

- [x] AuditLogger menerima koneksi database eksplisit.
- [x] Keenam mutasi Object meneruskan koneksi transaksi yang sama ke AuditLogger.
- [x] Regression contract mencakup seluruh enam pemanggilan.
- [x] PHPUnit lokal pemilik: 92 tests / 520 assertions — Pass.
- [x] CI #813: PHP 8.2 dan PHP 8.4 success.
- [ ] Integration test rollback/failure injection MariaDB.
- [ ] Browser acceptance.

### Tahap 7B.6 — Kontrak permission server-side Object

- [x] Regression contract memeriksa permission pada 10 endpoint Object.
- [x] Regression contract memeriksa penolakan permission kosong/tidak cocok dan syarat user aktif.
- [ ] PHPUnit/CI pascaperubahan.
- [ ] HTTP authorization integration test.

### Tahap 7B.6 — Kontrak permission server-side Object

- [x] Regression contract memeriksa permission pada 10 endpoint Object.
- [x] Regression contract memeriksa penolakan permission kosong/tidak cocok dan syarat user aktif.
- [x] CI #815: PHP 8.2/8.4 masing-masing 95 tests / 538 assertions — Pass.
- [ ] HTTP authorization integration test.
- [ ] Browser acceptance.

### Tahap 7B.6 — Kontrak permission server-side Object

- [x] Regression contract memeriksa permission pada 10 endpoint Object.
- [x] Regression contract memeriksa penolakan permission kosong/tidak cocok dan syarat user aktif.
- [x] CI #815: PHP 8.2/8.4 masing-masing 95 tests / 538 assertions — Pass.
- [x] PHPUnit lokal pemilik: 95 tests / 539 assertions — Pass.
- [ ] HTTP authorization integration test.
- [ ] Browser acceptance.

### Tahap 7B.7 — Kontrak preservasi input Object

- [x] Regression contract memeriksa 14 jalur redirect balik pada `Objects::save()`.
- [x] Regression contract memeriksa pemulihan config JSON, identitas Object, dan workspace step.
- [ ] PHPUnit/CI pascaperubahan.
- [ ] Browser validation/recovery acceptance.

### Tahap 7B.7 — Kontrak preservasi input Object

- [x] Regression contract memeriksa 14 jalur redirect balik pada `Objects::save()`.
- [x] Regression contract memeriksa pemulihan config JSON, identitas Object, dan workspace step.
- [x] CI #830: PHP 8.2/8.4 masing-masing 98 tests / 550 assertions — Pass.
- [ ] Browser validation/recovery acceptance.


### Tahap 7B.8 — Kontrak empty state Object

- [x] Regression contract memeriksa empty state Object Library dan Trash.
- [x] Regression contract memeriksa empty state koleksi dan Grafik.
- [x] Regression contract membedakan Datatable tanpa kolom dan tanpa baris.
- [ ] PHPUnit lokal pemilik.
- [x] CI #877 PHP 8.2/8.4 jobs success.
- [ ] Browser acceptance pada kondisi kosong.


### Tahap 7B.8 — Kontrak empty state Object

- [x] Regression contract memeriksa empty state Object Library dan Trash.
- [x] Regression contract memeriksa empty state koleksi dan Grafik.
- [x] Regression contract membedakan Datatable tanpa kolom dan tanpa baris.
- [x] CI #845: PHP 8.2/8.4 masing-masing 101 tests / 560 assertions — Pass.
- [ ] PHPUnit lokal pemilik.
- [ ] Browser acceptance pada kondisi kosong.


### Tahap 7B.9 — Kontrak keamanan Rich Text Sanitizer

- [x] Regression test memeriksa elemen aktif dan embedded dibuang bersama kontennya.
- [x] Regression test memeriksa atribut event handler, style, dan atribut tak diizinkan dihapus.
- [x] Regression test memeriksa skema URL berbahaya termasuk entity obfuscation.
- [x] Regression test memeriksa link internal, HTTPS, dan mailto yang diizinkan.
- [x] PHPUnit lokal pemilik PHP 8.2.12: 105 tests / 596 assertions — Pass.
- [x] CI #868: PHP 8.2/8.4 jobs success.
- [ ] Security review/browser acceptance.

### Tahap 7B.10 — Validasi sintaks host HTTPS Object URL

- [x] Regression test memeriksa host HTTPS malformed pada CTA Button.
- [x] Regression test memeriksa host HTTPS malformed pada Embed Internal.
- [x] Regression test memeriksa host HTTPS malformed pada Document Library dan Video Gallery.
- [x] Validator memeriksa sintaks host domain/IP untuk URL HTTPS.
- [x] PHPUnit lokal pemilik PHP 8.2.12 / PHPUnit 10.5.67: 106 tests / 600 assertions — Pass.
- [x] CI #877 PHP 8.2/8.4 jobs success.
- [ ] Security review/browser acceptance.


### Tahap 7B — Grafik accessible fallback caption (26 Desember 2026)

- Tabel fallback Grafik diberi caption yang menghubungkan tabel dengan judul Object, tanpa menambah dependency visualisasi.
- TC-OBJ-114 ditambahkan; CI PHP 8.2/8.4 menunggu.


### CI #1048 — Grafik accessible fallback caption (26 Desember 2026)

- PHP 8.2/8.4 masing-masing 149 tests / 842 assertions — Pass.
- TC-OBJ-114 Pass; acceptance browser tetap terpisah.


### Tahap 7B — Datatable accessible table caption (26 Desember 2026)

- Tabel Datatable diberi caption deskriptif untuk konteks pembaca layar.
- TC-OBJ-115 ditambahkan; CI PHP 8.2/8.4 menunggu.


### CI #1051 — Datatable accessible caption (26 Desember 2026)

- PHP 8.2/8.4 masing-masing 150 tests / 844 assertions — Pass.
- TC-OBJ-115 Pass; browser accessibility acceptance tetap terpisah.


### Tahap 7B — Datatable malformed legacy row empty state (26 Desember 2026)

- Renderer menampilkan empty state bila seluruh row legacy tidak valid, bukan tabel kosong.
- TC-OBJ-116 ditambahkan; CI menunggu.


### CI #1054 — Datatable malformed legacy row empty state (26 Desember 2026)

- PHP 8.2/8.4 masing-masing 151 tests / 846 assertions — Pass.
- TC-OBJ-116 Pass; browser acceptance tetap terpisah.


### Tahap 7B — Grafik malformed legacy series empty state (26 Desember 2026)

- Entri seri non-array difilter sebelum rendering; seluruh seri malformed menghasilkan empty state.
- TC-OBJ-117 ditambahkan; CI menunggu.


### CI #1058 — Grafik malformed legacy series (26 Desember 2026)

- PHP 8.2/8.4 masing-masing 152 tests / 848 assertions — Pass.
- TC-OBJ-117 Pass; browser acceptance tetap terpisah.


### Tahap 7B — Datatable malformed legacy column definitions (26 Desember 2026)

- Definisi kolom malformed difilter sebelum rendering; tanpa kolom valid, renderer menampilkan empty state.
- TC-OBJ-118 ditambahkan; CI menunggu.


### CI #1061 — Datatable malformed legacy column definitions (26 Desember 2026)

- PHP 8.2/8.4 masing-masing 153 tests / 850 assertions — Pass.
- TC-OBJ-118 Pass; browser acceptance tetap terpisah.


### Tahap 7B — Grafik malformed legacy category and series filtering (26 Desember 2026)

- Renderer memfilter kategori/seri malformed dengan mempertahankan key kategori untuk pemetaan nilai.
- TC-OBJ-119 ditambahkan; CI menunggu.


### CI #1065 — Grafik malformed legacy category and series filtering (26 Desember 2026)

- PHP 8.2/8.4 masing-masing 154 tests / 855 assertions — Pass.
- TC-OBJ-119 Pass; browser acceptance tetap terpisah.


### CI #1068 — Grafik legacy shape alignment (26 Desember 2026)

- PHP 8.2/8.4 masing-masing 154 tests / 856 assertions — Pass.
- TC-OBJ-119 Pass; browser visual/accessibility acceptance tetap terpisah.


### Tahap 7B — Video Gallery provider embed (26 Desember 2026)

- Implementasi player iframe provider allowlist untuk YouTube privacy-enhanced dan Google Drive preview.
- External provider tetap link-only; malformed IDs tidak membuat iframe.
- TC-OBJ-120 lulus CI #1071 PHP 8.2/8.4 (156 tests / 865 assertions); acceptance browser/provider masih terbuka.


### Tahap 7B — Video Gallery thumbnail (26 Desember 2026)

- Tambahkan thumbnail opsional per video; validasi URL aman dan render alt/lazy loading.
- TC-OBJ-121 lulus CI #1074 PHP 8.2/8.4 (158 tests / 870 assertions).


### Tahap 7B — Video Gallery responsive player (26 Desember 2026)

- Player provider menggunakan wrapper 16:9 responsif; thumbnail mengikuti lebar kontainer.
- TC-OBJ-122 lulus CI #1076 PHP 8.2/8.4 (159 tests / 873 assertions).


### Tahap 7B — Testimoni foto opsional (26 Desember 2026)

- Field foto opsional ditambahkan; validasi URL aman dan renderer lazy-loaded dengan alt text.
- Item hidden tetap tidak dirender; panduan consent mencakup identitas, foto, dan isi.
- TC-OBJ-123 lulus CI #1079 PHP 8.2/8.4 (162 tests / 881 assertions).


### Tahap 7C — Card Collection URL safety (26 Desember 2026)

- Regression test memastikan validator menolak URL gambar/tujuan berbahaya.
- Renderer menghilangkan elemen gambar/tautan tidak aman tanpa menghilangkan teks kartu.
- TC-OBJ-124 lulus CI #1081 PHP 8.2/8.4 (165 tests / 894 assertions).
- Layout options dan Media Library reference tetap menunggu kontrak yang disetujui.


### Tahap 7D — Card Collection responsive rendering (26 Desember 2026)

- Public renderer menampilkan kartu dalam responsive CSS grid dengan gambar rasio 16:9.
- Empty state untuk koleksi kosong tetap diuji.
- TC-OBJ-125 lulus CI #1085 PHP 8.2/8.4 (167 tests / 898 assertions).
- Layout selector, Media Library reference, dan browser acceptance tetap terbuka.


### Tahap 7E — Testimoni responsive public scroller (26 Desember 2026)

- Public renderer menampilkan item visible dalam horizontal scroller responsif dengan scroll snap dan akses keyboard.
- Reduced-motion fallback dan empty state tercakup.
- TC-OBJ-126 lulus CI #1087 PHP 8.2/8.4 (168 tests / 902 assertions).
- Browser acceptance dan keputusan dependency carousel tetap terbuka.


### Tahap 7F — Google Drive Album responsive photo grid (26 Desember 2026)

- Public renderer menampilkan foto manual dalam grid responsif, crop 4:3, caption, dan viewer link.
- TC-OBJ-127 lulus CI #1089 PHP 8.2/8.4 (169 tests / 906 assertions).
- Sinkronisasi folder/API Google Drive tetap terbuka.
