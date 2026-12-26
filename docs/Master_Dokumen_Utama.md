# MASTER DOKUMEN UTAMA — CMS LT (LematTeles)

> **Versi:** 1.2.8-draft (Object remediation plan and popup announcement decision, 26 Desember 2026)  
> **Tanggal:** 26 Desember 2026  
> **Status:** Baseline dokumentasi terpadu; siap menjadi pedoman implementasi setelah pemilik meninjau keputusan teknis yang masih berstatus rekomendasi.  
> **Ruang lingkup:** CMS LT/LematTeles. Bukan CMS PPID.

## 1. Tujuan dan cara menggunakan Master

Dokumen ini adalah indeks normatif dan kontrak pemeliharaan dokumentasi CMS LT. Gunakan bersama spesifikasi, keputusan, diagram, strategi pengujian, dan Reference Inventory. Master mengatur otoritas sumber, status keputusan, aturan perubahan, traceability, dan gerbang implementasi.

Master tidak menggantikan detail teknis pada dokumen spesifik. Jika ada perbedaan:
1. persetujuan eksplisit pemilik mengungguli rekomendasi;
2. Master versi terakhir yang disetujui mengatur hierarki;
3. spesifikasi mendefinisikan kebutuhan dan perilaku;
4. ADR/TDR mencatat keputusan dan statusnya;
5. diagram harus konsisten dengan spesifikasi/keputusan;
6. Test Strategy dan Test Case Register mendefinisikan pembuktian;
7. Reference Inventory mencatat asal dan batas otoritas sumber.

Jika konflik menyangkut kebutuhan atau preferensi pemilik, hentikan hanya bagian yang terdampak, tampilkan kedua rujukan, dampak, dan opsi; jangan diam-diam memilih. Konflik editorial/teknis yang dapat diselesaikan dari keputusan yang sudah ada harus langsung direkonsiliasi dan dicatat.

## 2. Identitas dan batas proyek

- **Nama:** CMS LT (LematTeles).
- **Produk:** CMS untuk mengelola satu website melalui area pengelola, Page Editor berbasis blok, Navigation Manager terpisah, Object Library reusable, dan public renderer.
- **Repository resmi dokumentasi dan aplikasi:** `Al-Faroz/CMS_LT`; dokumentasi normatif berada di folder `docs/`.
- **Batas repository:** CMS LT adalah produk terpisah; repository PPID hanya sumber historis/referensi terbatas. CMS LT tidak mewarisi schema, role, requirement, source, seed, atau implementasi PPID otomatis.
- **Aplikasi CMS LT:** Tahap 7 berjalan. Fondasi CI4, Identity, Manajemen Pengguna/Hak Akses, Audit Log, Page Manager V1, dan Page Editor V1 telah diverifikasi manual oleh pemilik di lingkungan lokal. Pemilik mengonfirmasi Page Editor Rich Text berhasil disimpan dan dimuat ulang; CKEditor license key dikelola melalui `/admin/settings`. Management Shell dan Dashboard V1 telah diimplementasikan di `main`, mencakup Dashboard berbasis data aktual dan shell bersama untuk layar admin yang telah tersedia. CI run #263 lulus pada PHP 8.2/8.4 (14 tests / 45 assertions); perbaikan permission quick link terbaru pada commit `e5c11a7` menunggu CI #268. Verifikasi visual/browser Dashboard oleh pemilik masih menunggu. Navigation Manager V1 telah memiliki schema SQL dan UI awal di main; SQL 006 telah dikonfirmasi berhasil dijalankan lokal. Drag-and-drop tree dan public navigation renderer belum selesai. Object Manager V1 tersedia pada main: registry 14 jenis, CRUD instance reusable, lifecycle Draft/Aktif/Nonaktif, Trash/restore/purge, dan daftar halaman terdampak melalui relasi Page Block. OA-01 Object Authoring telah menambahkan validator server-side untuk 14 jenis, validasi Draft/aktivasi, normalisasi Datatable legacy, sanitasi HTML, serta pemulihan input; CI #521 lulus pada PHP 8.2/8.4 (42 tests/272 assertions per runtime) dan pemilik mengonfirmasi PHPUnit lokal PHP 8.2.12 lulus (42 tests/273 assertions). OA-02 workspace Pengaturan/Kelola Data telah diimplementasikan; CI #545 lulus pada PHP 8.2/8.4 (47 tests/289 assertions per runtime); pemilik mengonfirmasi PHPUnit lokal PHP 8.2.12 lulus 47 tests/290 assertions. OA-03 Datatable grid authoring telah diimplementasikan; CI #555 lulus pada PHP 8.2/8.4 (51 tests/307 assertions per runtime), dan pemilik mengonfirmasi suite lokal PHP 8.2.12 lulus (51 tests/308 assertions). OA-04 editor koleksi data Grafik, Statistik, Kalender, FAQ, Pengumuman, Testimoni, dan Card Collection telah ditambahkan; pemilik mengonfirmasi PHPUnit lokal PHP 8.2.12 lulus (54 tests/330 assertions). OA-05 editor koleksi Album Foto Google Drive, Document Library, dan Video Gallery telah ditambahkan; pemilik mengonfirmasi PHPUnit lokal PHP 8.2.12 lulus (58 tests/345 assertions). OA-06 form authoring satu langkah CTA Button, Embed Internal, dan Embed HTML telah ditambahkan; pemilik mengonfirmasi PHPUnit lokal PHP 8.2.12 lulus (62 tests/358 assertions). OA-07 memperkuat URL safety renderer, menambah regression tests untuk koleksi 14 Object dan preview read-only; CI dan browser acceptance menunggu. CI run #412 lulus pada PHP 8.2/8.4. Pemilik mengonfirmasi SQL Object Library dan perubahan constraint Page Block berhasil dijalankan lokal pada 25 Desember 2026; jumlah placement tetap 0 karena belum ada konten yang dipasang. Page Editor Object Placement V1 telah memiliki pemilih instance aktif, validasi server-side saat simpan, penyimpanan relasi atomik, dan endpoint preview baca-saja yang memakai PublicObjectRenderer yang sama dengan halaman publik. Preview browser dan acceptance masih menunggu uji lokal/CI. PublicObjectRenderer kini memiliki cabang presentasi spesifik untuk seluruh 14 jenis Object dan fallback data tabular yang aksesibel untuk Grafik. Album Foto Google Drive mendukung URL Viewer per foto serta pemeriksaan ulang host Drive/Docs di renderer; sinkronisasi folder/API Drive belum tersedia. Video Gallery memiliki provider allowlist, YouTube privacy-enhanced player, Google Drive preview, thumbnail opsional, dan external URL tetap link-only; browser/provider acceptance masih terbuka. HTML Embed memakai RichTextSanitizer, tetapi masih dirender inline pada origin aplikasi dan belum memenuhi isolated origin/Embed HTML Bridge dengan sandbox/CSP. Grafik interaktif Chart.js dan animasi angka CountUp.js telah diimplementasikan dan dibundel lokal melalui Vite; browser/hosting acceptance masih terbuka. Regression test renderer terus diperluas; CI tidak menggantikan browser acceptance. Media Library dan deployment belum diimplementasikan.
- **Lokasi dokumentasi:** repository CMS LT ini adalah sumber dokumentasi kanonis. Tidak ada lagi status pemindahan dokumentasi dari PPID.

## 3. Otoritas sumber dan kategori informasi

### 3.1 Urutan otoritas
1. Persetujuan eksplisit pemilik proyek.
2. Master Dokumen Utama yang disetujui.
3. Spesifikasi produk/functional/UI/data/acceptance yang disetujui.
4. ADR/TDR sesuai status keputusan.
5. Diagram yang konsisten dengan spesifikasi dan keputusan.
6. Test Strategy, Test Case Register, serta bukti aktual.
7. Catatan progres dan changelog.
8. Reference Inventory dan sumber eksternal sebagai bukti/bahan, bukan requirement otomatis.
9. Analisis AI sebagai usulan sampai disetujui.

### 3.2 Label wajib
- **Disetujui:** dinyatakan eksplisit oleh pemilik.
- **Rekomendasi/Usulan:** keputusan teknis yang diajukan, belum disetujui pemilik.
- **Belum diputuskan:** belum ada pilihan.
- **Perlu verifikasi:** butuh pemeriksaan versi, lisensi, kompatibilitas, implementasi, atau bukti.
- **Ditolak:** tidak dipilih.
- **Tergantikan:** keputusan sebelumnya diganti; simpan jejak.
- **Not Ready / Not Run / Pass / Fail / Blocked / Not Applicable:** status test sesuai Test Strategy.

Fakta repository harus menyertakan path dan commit/ref. Catatan pembacaan tidak menggantikan pemeriksaan file asli. Persetujuan arah fitur tidak otomatis berarti dependency telah dipasang atau implementasi sudah lulus.

## 4. Keputusan produk yang telah disetujui

Keputusan berikut menjadi batas produk V1:
1. **Single-site:** satu instalasi mengelola satu website.
2. **Dua role internal:** Administrator Sistem dan Pengelola Konten. Pengunjung Publik adalah aktor tanpa akun pengelola, bukan role internal.
3. **Hak langsung:** Pengelola Konten dapat publish/unpublish dan delete konten secara langsung sesuai kewenangan yang disetujui; tetap wajib validasi, permission server-side, konfirmasi tindakan destruktif, integritas relasi, dan audit.
4. **Workflow sederhana:** Draft dan Terbit; tidak ada approval berjenjang pada baseline.
5. **Page Manager terpisah dari Navigation Manager:** halaman dapat ada tanpa Menu/Submenu.
6. **Reusable Object:** Object Instance terpisah dari Page placement; satu instance dapat digunakan beberapa Page; dampak perubahan ditampilkan sebelum penyimpanan; melepas placement tidak menghapus instance.
7. **Page Editor:** Editor.js sebagai arah block builder dan CKEditor 5 untuk Rich Text.
8. **Drag-and-drop:** SortableJS untuk Navigation tree dan pengurutan item umum; Editor.js tetap mengendalikan urutan/lifecycle blok Page Editor. Alternatif tombol/keyboard wajib tersedia.
9. **Katalog 14 jenis Object:** CTA Button; Datatable; Grafik; Statistik; Kalender; Album Foto Google Drive; Embed Internal; Embed HTML; FAQ/Tanya Jawab; Document Library; Video/Video Gallery; Pengumuman (Popup/Modal); Testimoni/Ulasan; Card Collection;
10. **No dummy production:** data sintetis hanya fixture test terisolasi; produksi memakai konten nyata atau empty state jujur.
11. **Navigation targets:** Menu dan Submenu mendukung target Page, internal URL, dan external URL; Menu parent boleh tanpa target.
12. **Object lifecycle:** Draft → Aktif → Nonaktif; hanya Aktif dapat dipasang dan dirender publik.
13. **Saved preview:** Preview hanya menampilkan Draft yang sudah tersimpan; perubahan lokal harus disimpan atau dibatalkan.
14. **Trash:** Delete memindahkan item ke Trash; restore tersedia; permanent purge merupakan aksi terpisah.
15. **SEO V1:** Title/Description otomatis dengan override manual, canonical/robots otomatis, OG Image dipilih manual, X Card mengikuti Open Graph.

Keputusan tersebut tidak boleh diubah tanpa persetujuan baru dan pencatatan pada ADR/decision changelog.

### 4.1 Rencana remediasi Object — 26 Desember 2026

- Rencana kerja aktif: [PLAN PERBAIKAN BUG & GAP IMPLEMENTASI OBJECT](OBJECT_IMPLEMENTATION_REMEDIATION_PLAN.md).
- Matriks baseline source 26 Desember 2026: [Baseline Audit Implementasi 14 Object](audits/OBJECT_REMEDIATION_BASELINE_2026-12-26.md).
- Pengumuman adalah **Popup/Modal**, bukan Post, daftar berita, atau kumpulan artikel. Popup muncul saat website dibuka, dapat memuat gambar/teks/tombol, dapat ditutup manual, dan dapat menutup otomatis setelah durasi tertentu.
- Pengumuman dikerjakan **paling akhir**, setelah seluruh 13 Object lain serta integrasi/acceptance 13 Object tersebut selesai. Rincian popup yang belum diputuskan tidak boleh diasumsikan.
- Implementasi daftar item Pengumuman yang sudah ada merupakan perilaku lama yang belum menjadi acceptance untuk konsep popup. Data lama tidak boleh dihapus atau dikonversi tanpa strategi kompatibilitas yang disetujui.
- Baseline CI 26 Desember 2026 pada commit `e7881424b36fe05e1e223c7d2b7ffcfaca489763`: run #749 dan #750 gagal pada dua assertion test yang masih mengharapkan pola clone konfigurasi lama. Status CI bukan Pass.


## 5. Baseline teknis dan status persetujuan

| Area | Baseline rancangan | Status |
|---|---|---|
| Backend | CodeIgniter 4.7.7 | Rekomendasi TDR; belum persetujuan eksplisit pemilik |
| Runtime | **Lingkungan lokal: XAMPP Control Panel v3.3.0, PHP 8.2.12**; aplikasi wajib kompatibel PHP 8.2. Production: PHP 8.4.1+ direkomendasikan (PHP 8.5 preferred bila tersedia) | Versi XAMPP/PHP lokal dikonfirmasi pemilik; production mengikuti siklus security support |
| Database | **Lokal: MariaDB 10.4.32** pada XAMPP; schema Identity memakai InnoDB/utf8mb4 dan collation `utf8mb4_unicode_ci`. Baseline rancangan/target production tetap MySQL 8.4 LTS sampai ada keputusan kompatibilitas/deployment baru. | Versi lokal dikonfirmasi pengguna melalui `SELECT VERSION()`; keberhasilan eksekusi SQL Identity pada versi ini masih menunggu verifikasi |
| Frontend build | Vite 8.x; JS modules, TypeScript untuk modul kompleks | Rekomendasi TDR |
| Rendering | Server-side rendering CI4 | Rekomendasi arsitektur |
| UI | Bootstrap 5 | Mapping dependency arah produk |
| Editor | Editor.js + CKEditor 5 | Arah produk disetujui; key CKEditor dikelola melalui Pengaturan Sistem dan telah digunakan pada Page Editor lokal |
| Drag-and-drop | SortableJS | Arah produk disetujui |
| Media | Local persistent filesystem di luar webroot via Storage Adapter | Rekomendasi V1 |
| Hosting | cPanel 138.0.46; Apache/LiteSpeed sesuai konfigurasi hosting; HTTPS | Versi panel ditetapkan pemilik; paket server dikelola pemilik |
| Build | Node.js hanya di workstation/CI | Rekomendasi operasional; tidak diperlukan pada runtime hosting |

### 5.1 Aturan penggunaan baseline
- Lingkungan pengembangan lokal yang menjadi acuan adalah **XAMPP Control Panel v3.3.0 dengan PHP 8.2.12**. Versi Control Panel bukan versi PHP; keduanya dicatat terpisah agar tidak tertukar. Kode aplikasi wajib kompatibel PHP 8.2 untuk lingkungan tersebut. PHP 8.2 upstream security support berakhir 31 Desember 2026; production disarankan PHP 8.4.1+ setelah verifikasi provider.
- PHPUnit 11.5.x adalah tool sementara yang kompatibel PHP 8.2 tetapi hanya Life Support sejak 6 Februari 2026. Target toolchain bug-fix supported: PHP 8.4.1+ dan PHPUnit 13.5.x.
- Server database lokal telah dikonfirmasi pengguna melalui `SELECT VERSION()` sebagai **10.4.32-MariaDB**. Ini adalah versi MariaDB, bukan versi MySQL. SQL Identity V1 menggunakan collation `utf8mb4_unicode_ci` (bukan collation khusus MySQL 8 `utf8mb4_0900_ai_ci`) dan sintaks schema ditujukan agar kompatibel dengan MariaDB 10.4.32. Namun, kompatibilitas baru boleh dinyatakan terverifikasi setelah import SQL berhasil dan tabel/relasi/role diperiksa. Baseline rancangan/target production tetap MySQL 8.4 LTS; jangan menyamakan baseline production dengan server lokal.
- Vite dan Node hanya untuk build. Hosting PHP tidak memerlukan Node runtime.
- Tidak mensyaratkan VPS, Nginx, root access, PHP-FPM khusus, SSH, cron, atau symlink untuk fungsi inti.
- Source, `.env`, `vendor`, `writable`, dan media privat tidak boleh terekspos web. Document root mengekspos hanya `public/`.
- Dependency versi exact, lockfile, security advisory, lisensi, dan fitur premium diverifikasi saat scaffold/release.
- CKEditor 5 dual-license adalah gate sebelum distribusi/produksi. Jangan menggunakan fitur premium tanpa lisensi yang sesuai.
- RPO/RTO, retensi backup/audit, session lifetime, MFA, kapasitas hosting, dan target performa belum menjadi kebijakan final.

### 5.2 Pemisahan keputusan
Arah produk yang disetujui (Editor.js, CKEditor 5, SortableJS, 14 Object, Bootstrap mapping) dibedakan dari rekomendasi teknis (CI4, MySQL, Vite, SSR, storage, RBAC, modular monolith). Status masing-masing mengikuti Technology Decisions dan Architecture Decisions. Jangan menyebut rekomendasi sebagai persetujuan pemilik.

## 6. Model arsitektur V1

Rancangan baseline adalah modular monolith dengan satu deployment CI4 yang melayani management dan public site. Modul utama: Identity, Pages, Navigation, PageBuilder, Objects, Media, Integrations, SiteSettings, Audit, PublicSite.

Prinsip lintas modul:
- Controller tipis; use case/application service menjalankan policy, validasi, transaksi, dan audit.
- Relasi inti memakai FK/constraint relasional. JSON hanya untuk config/payload jenis Object yang tervalidasi.
- Page Block adalah satu-satunya sumber susunan/placement konten di Page.
- Object Type Registry → Object Instance → Object Item (untuk koleksi); Page Block bertipe Object menyimpan FK ke instance.
- PageRenderer digunakan untuk public render dan protected preview. Preview hanya membaca Draft tersimpan, tidak mengubah status publikasi, tidak masuk cache publik, dan tidak dapat diakses publik.
- External Provider dan Storage diakses melalui adapter/allowlist; error provider tidak disamarkan menjadi data kosong.
- Operasi multi-entitas menggunakan transaksi; operasi kritis yang diaudit menulis Audit Event secara konsisten.
- Trash adalah kemampuan lifecycle lintas modul, bukan bounded context terpisah.
- Mutasi sensitif menulis Audit Event dan cache invalidation job dalam transaksi yang sama; invalidasi diproses setelah commit. Jika gagal, job tetap pending dan renderer melewati cache scope terdampak sampai retry berhasil.
- Penghapusan Object/Media memeriksa relasi dan tidak meninggalkan orphan.
- Rendering publik server-side; JS hanya untuk interaksi yang memerlukannya.

Detail: Architecture Decisions, Technical Standards, Module & Component, ERD, Sequence Diagram, dan State Lifecycle.

## 7. Standar UI/UX

- Management desktop-first; public website mobile-first.
- Setiap layar mendefinisikan loading, empty, error, disabled, success, dan unsaved state.
- Drag-and-drop harus memiliki alternatif keyboard/tombol.
- Form gagal simpan tidak menghilangkan input lama.
- Perubahan Object reusable menunjukkan daftar Page terdampak sebelum commit.
- SEO panel menampilkan nilai otomatis dengan override sederhana; OG Image dipilih manual.
- Trash memiliki daftar item, alasan blokir, Restore, dan Permanent Purge sesuai permission.
- Tidak ada data simulasi yang tampil sebagai konten resmi.
- Token warna/typography pada Design System adalah baseline netral untuk prototyping, bukan identitas brand final.
- Viewport pada dokumen responsive/test adalah matriks uji baseline, bukan klaim dukungan perangkat telah diuji.

## 8. Keamanan dan privasi

Baseline keamanan:
- Deny by default; permission diperiksa server-side pada setiap aksi dan resource.
- Authentication/session aman, rate limiting, session ID regeneration, cookie Secure/HttpOnly/SameSite, CSRF untuk mutasi berbasis session.
- Output encoding sesuai konteks; Rich Text/Embed HTML memakai sanitasi allowlist.
- Upload memvalidasi ekstensi, MIME, signature bila relevan, ukuran, path, dan storage isolation.
- External URL/provider memakai allowlist, HTTPS, DNS/IP/redirect validation, timeout, dan response size limit untuk mencegah SSRF.
- Secret hanya di konfigurasi private; tidak masuk repository, browser, audit, atau log.
- Audit append-only untuk tindakan sensitif; tidak mencatat password, token, session ID, secret, atau payload pribadi penuh.
- Draft/preview tidak boleh bocor ke public cache/index.
- Security threat register ditautkan ke test case register.

Detail: Role & Permission Matrix, Security & Access Control, Data & Content Rules, Test Strategy.

## 9. Data, status, dan lifecycle

- Page: Draft/Terbit. Status publikasi tidak identik dengan approval workflow.
- Navigation: Menu dan Submenu; dua tingkat pada baseline rancangan. Keduanya dapat menargetkan Page/internal URL/external URL; Menu parent dapat tanpa target.
- Page Block: Rich Text atau Object; urutan tersimpan atomik.
- Object Instance: reusable; lifecycle Draft/Aktif/Nonaktif; hanya Aktif dapat dipasang. Object yang masih direferensikan tidak dapat di-Trash/purge.
- Object Item: koleksi spesifik jenis Object. Authoring V1: 1 Step untuk CTA Button, Embed Internal, Embed HTML; 2 Step (Pengaturan/Kelola Data) untuk 11 jenis sesuai Object Authoring Specification.
- Media Asset: metadata dan storage key; file persisten disimpan di luar webroot sesuai visibility.
- Integration: status provider/sync/error terpisah dari empty data.
- Account: Administrator Sistem atau Pengelola Konten; satu role utama per akun adalah rekomendasi implementasi V1, bukan keputusan produk tambahan.
- SEO V1: SEO Title otomatis dari judul Page (override manual); Meta Description otomatis dari Summary lalu excerpt teks bersih (override manual); slug auto saat create tetapi editable; canonical dan robots otomatis; OG Title/Description mengikuti SEO; OG Image manual; X Card mengikuti OG.
- Trash: Page, Navigation Menu/Submenu, Object Instance, dan Media Asset memakai deleted_at/deleted_by. Restore memvalidasi konflik. Permanent purge memerlukan permission dan konfirmasi; audit historis tidak dihapus.

## 10. Testing, acceptance, dan evidence

- Test Strategy mendefinisikan lapisan unit, integration, contract, SQL schema verification, HTTP, UI, E2E, security, accessibility, responsive, performance, dan operational.
- Test Case Register berisi 192 skenario unik yang menautkan test ke FR, AC, atau TH; rincian status dan evidence terbaru tercantum pada ringkasan register di bagian ini.
- Status setiap test case mengikuti evidence terbaru pada register; jangan memakai snapshot OA/CI historis sebagai status berjalan. Rekonsiliasi per 26 Desember 2026: 192 ID unik, 104 Pass automated, 1 Not Run (TC-OBJ-057), dan 87 Not Ready. Browser, MariaDB integration, security review, hosting deployment, serta owner acceptance tetap merupakan gate terpisah.
- Not Ready bukan Pass. Hanya Pass dengan evidence aktual dapat dihitung lulus.
- P0 harus diselesaikan sebelum release; P1 perlu diselesaikan atau exception tertulis sesuai kebijakan.
- Acceptance pemilik terpisah dari test pass.
- Tidak ada klaim automated test, browser test, security audit runtime, performance test, deployment, backup/restore drill, atau acceptance yang belum dilakukan.

## 11. Otoritas dokumen dan indeks 36 file

### Root — 7 file
1. [README.md](README.md) — pintu masuk dan ringkasan status.
2. [Master_Dokumen_Utama.md](Master_Dokumen_Utama.md) — dokumen induk dan keputusan normatif.
3. [ATURAN_KERJA.md](ATURAN_KERJA.md) — aturan operasional kolaborasi dan implementasi.
4. [Catatan_Progres.md](Catatan_Progres.md) — jurnal seluruh pekerjaan faktual.
5. [tahapan.md](tahapan.md) — roadmap dan status tahapan.
6. [DAFTAR_ISTILAH.md](DAFTAR_ISTILAH.md) — glosarium.
7. [CHANGELOG.md](CHANGELOG.md) — riwayat perubahan dokumentasi.

### Specifications — 13 file
1. [01 Product Overview](specifications/01-PRODUCT-OVERVIEW.md)
2. [02 Functional Requirements](specifications/02-FUNCTIONAL-REQUIREMENTS.md)
3. [03 UI/UX Guidelines](specifications/03-UI-UX-GUIDELINES.md)
4. [04 Layout Specification](specifications/04-LAYOUT-SPECIFICATION.md)
5. [05 Design System](specifications/05-DESIGN-SYSTEM.md)
6. [06 Workflow Specification](specifications/06-WORKFLOW-SPECIFICATION.md)
7. [07 Role & Permission Matrix](specifications/07-ROLE-PERMISSION-MATRIX.md)
8. [08 Dependency Register](specifications/08-DEPENDENCY-REGISTER.md)
9. [09 Technical Standards](specifications/09-TECHNICAL-STANDARDS.md)
10. [10 Data & Content Rules](specifications/10-DATA-AND-CONTENT-RULES.md)
11. [11 Responsive Specification](specifications/11-RESPONSIVE-SPECIFICATION.md)
12. [12 Acceptance Criteria](specifications/12-ACCEPTANCE-CRITERIA.md)
13. [13 Object Authoring Specification](specifications/13-OBJECT-AUTHORING-SPECIFICATION.md) — pola input dan kontrak pengelolaan 14 jenis Object

### Decisions — 3 file
1. [Architecture Decisions](decisions/ARCHITECTURE-DECISIONS.md)
2. [Technology Decisions](decisions/TECHNOLOGY-DECISIONS.md)
3. [Decision Changelog](decisions/CHANGELOG-DECISIONS.md)

### Diagrams — 10 file
1. [01 System Context](diagrams/01-SYSTEM-CONTEXT.md)
2. [02 System Architecture](diagrams/02-SYSTEM-ARCHITECTURE.md)
3. [03 Module & Component](diagrams/03-MODULE-COMPONENT.md)
4. [04 Entity Relationship](diagrams/04-ENTITY-RELATIONSHIP.md)
5. [05 Information Architecture](diagrams/05-INFORMATION-ARCHITECTURE.md)
6. [06 Activity / Workflow](diagrams/06-ACTIVITY-WORKFLOW.md)
7. [07 Sequence Diagrams](diagrams/07-SEQUENCE-DIAGRAM.md)
8. [08 State Lifecycle](diagrams/08-STATE-LIFECYCLE.md)
9. [09 Deployment & Infrastructure](diagrams/09-DEPLOYMENT-INFRASTRUCTURE.md)
10. [10 Security & Access Control](diagrams/10-SECURITY-ACCESS-CONTROL.md)

### Testing — 2 file
1. [Test Strategy](testing/TEST-STRATEGY.md)
2. [Test Case Register](testing/TEST-CASE-REGISTER.md)

### References — 1 file
1. [Reference Inventory](references/REFERENCE-INVENTORY.md)

**Total: 7 + 13 + 3 + 10 + 2 + 1 = 36 file.** Jika file ditambah/dipindah, update indeks ini dan Reference Inventory dalam commit yang sama.

## 12. Tahapan dan kriteria kesiapan implementasi

- **Tahap 1 — Inventarisasi sumber:** selesai untuk keluaran inventaris; batas bukti sumber dicatat.
- **Tahap 2 — Produk dan kebutuhan:** baseline produk, FR, role/permission, data rules, acceptance tersedia; requirement masih memerlukan approval formal bila belum disetujui.
- **Tahap 3 — Sistem dan arsitektur:** delapan keluaran tersedia; rekomendasi stack/arsitektur tetap berlabel rekomendasi.
- **Tahap 4 — UI/UX dan workflow:** sembilan keluaran baseline desain tersedia; bukan bukti usability test.
- **Tahap 5 — Infrastruktur, keamanan, pengujian:** empat keluaran rancangan tersedia; test case Not Ready.
- **Tahap 6 — Integrasi dan finalisasi dokumentasi:** Master, indeks, glossary, Reference Inventory, dan validasi silang 34 file awal diselesaikan; ATURAN_KERJA menambah satu dokumen tata kelola sehingga total kini 35 file dalam unit ini.
- **Tahap 7 — Implementasi aplikasi:** scaffold, migration, auth/permission, editor, storage, renderer, modul, automated tests, security checks, release rehearsal, dan acceptance.

Implementasi fondasi dimulai dari baseline yang telah tersedia dan dapat dikerjakan tanpa menunggu keputusan yang tidak relevan. Rekomendasi teknis tetap diberi label sesuai statusnya; jalur lisensi CKEditor 5 menjadi gate hanya untuk penggunaan/distribusi CKEditor yang memerlukannya. Perubahan database menggunakan SQL langsung, bukan Migration/Seeder CI4. Keputusan produk yang sudah disetujui tidak perlu ditanyakan ulang.

## 13. Aturan kerja AI dan perubahan

AI wajib:
1. Membaca Master, ATURAN_KERJA, Catatan Progres, tahapan, dan dokumen relevan sebelum bertindak.
2. Memeriksa kondisi repository aktual sebelum menulis.
3. Mengerjakan keluaran konkret; audit harus menghasilkan perbaikan/artefak yang diminta.
4. Tidak meminta ulang keputusan yang telah disetujui.
5. Tidak mengubah scope tanpa alasan dan persetujuan.
6. Tidak mengklaim commit, test, deployment, atau audit tanpa bukti.
7. Memisahkan fakta, keputusan, requirement, analisis, proposal, dan isu terbuka.
8. Menjaga file pengguna dan histori; tidak melakukan force push atau penghapusan destruktif.
9. Memperbarui Master, ATURAN_KERJA, dan Catatan Progres sesuai jenis perubahan; Catatan Progres diperbarui pada setiap unit pekerjaan.
10. Menyediakan SQL langsung untuk perubahan database; tidak membuat Migration atau Seeder CI4.
11. Melaporkan hasil ringkas, file yang berubah, commit, validasi, perintah lokal, dan keterbatasan.

Perubahan requirement memperbarui FR, AC, data rules, diagram, test, glossary, dan Master sesuai dampak. Perubahan keputusan memperbarui ADR/TDR dan Decision Changelog. Jangan menduplikasi sumber kebenaran; dokumen lain menautkan dokumen pemilik konsep.

## 14. Definition of Done dokumentasi

Satu unit dokumentasi selesai bila:
- keluaran sesuai permintaan;
- file indeks dan link internal valid;
- status dan keputusan tidak saling bertentangan;
- diagram konsisten dengan spesifikasi dan ERD;
- istilah konsisten dengan glosarium;
- test case dapat ditelusuri ke FR/AC/threat;
- jumlah dan struktur file terverifikasi;
- changelog/progres mencatat perubahan aktual;
- batas yang belum disetujui/diuji tetap dinyatakan jelas.

**Status akhir Tahap 6:** paket dokumentasi 34 file awal adalah baseline terpadu; satu dokumen aturan kerja ditambahkan pada Tahap 7 sehingga indeks saat ini berjumlah 35 file untuk pedoman implementasi. Status ini tidak berarti seluruh aplikasi telah dibangun atau seluruh teknologi telah disetujui. Verifikasi runtime awal Tahap 7 kini lulus terbatas pada 6 PHPUnit tests / 9 assertions dan CI run #9; hal ini tidak menyatakan modul yang belum dibangun telah diuji.


### Catatan kompatibilitas database — Identity V1 (25 Desember 2026)
- Eksekusi awal `database/sql/001_identity_schema.sql` pada phpMyAdmin pengguna gagal dengan `#1273 - Unknown collation: 'utf8mb4_0900_ai_ci'`, yang menunjukkan server database lokal tidak mengenali collation khusus MySQL 8 tersebut.
- SQL diperbaiki menggunakan `utf8mb4_unicode_ci`, collation lintas MySQL/MariaDB yang sesuai untuk schema ini. Perubahan tidak mengubah struktur tabel, relasi, permission, atau data aplikasi.
- Perbaikan sudah dikirim ke `main`. Eksekusi ulang SQL dan verifikasi tabel/role tetap menunggu pengguna; kompatibilitas runtime belum dinyatakan lulus.


### Penegasan lingkungan lokal XAMPP — 25 Desember 2026
- Lingkungan lokal proyek CMS LT adalah **XAMPP Control Panel v3.3.0** dengan **PHP 8.2.12**. Angka v3.3.0 adalah versi Control Panel XAMPP, bukan versi PHP, MySQL, atau MariaDB.
- Versi server database yang terpasang (MySQL/MariaDB) belum dicatat sebagai fakta terverifikasi pada Master. Jangan menyimpulkan versinya dari versi Control Panel. Untuk memastikan kompatibilitas SQL, pengguna dapat memeriksa halaman utama phpMyAdmin atau menjalankan `SELECT VERSION();` setelah memilih database.
- SQL Identity V1 kini menggunakan `utf8mb4_unicode_ci` agar tidak memakai collation khusus MySQL 8 yang menyebabkan error pada server lokal. Kecocokan seluruh sintaks terhadap server lokal baru dapat dinyatakan setelah SQL berhasil dijalankan.


### Konfirmasi versi database lokal — 25 Desember 2026
- Pengguna menjalankan `SELECT VERSION()` pada database `cms_lt`; hasil aktual: **10.4.32-MariaDB**.
- Baseline lingkungan lokal lengkap: **XAMPP Control Panel v3.3.0 / PHP 8.2.12 / MariaDB 10.4.32**.
- SQL Identity V1 telah menghindari collation `utf8mb4_0900_ai_ci` dan memakai `utf8mb4_unicode_ci`. Ini mengatasi incompatibility collation yang dilaporkan, tetapi belum membuktikan seluruh script berhasil pada MariaDB 10.4.32. Tunggu hasil import ulang sebelum menyatakan schema siap.
- MariaDB lokal 10.4.32 adalah fakta lingkungan development, bukan perubahan otomatis terhadap baseline target production MySQL 8.4 LTS.


### Verifikasi lokal Identity V1 — 25 Desember 2026
- Pengguna melaporkan berhasil membuka `http://localhost/cms_lt/index.php/admin` dan melihat halaman **Area Pengelola** dengan sapaan akun **FajriAR** serta kontrol Keluar.
- Tampilan tersebut membuktikan bahwa pada lingkungan lokal, akun berhasil diautentikasi, sesi dikenali, dan akses ke route admin dengan permission dashboard berhasil diberikan.
- Ini merupakan verifikasi alur login dan akses dasar secara manual. Belum membuktikan seluruh permission, throttling, logout, pengelolaan akun/role, audit log, atau keamanan produksi.
- Eksekusi SQL Identity V1 dan provisioning akun administrator dianggap telah berhasil pada database lokal berdasarkan keberhasilan akses admin; detail seluruh tabel/record belum diaudit secara terpisah.


### Implementasi Manajemen Pengguna dan Hak Akses V1 — 25 Desember 2026
- Menambahkan halaman daftar akun, tambah akun, ubah akun, pengaturan status aktif, penggantian password oleh Administrator Sistem, dan penetapan tepat satu role per akun.
- Menambahkan halaman Hak Akses untuk melihat permission dan mengatur permission Pengelola Konten. Permission administratif (akun, role, konfigurasi, integrasi, audit) dibatasi untuk Administrator Sistem; seluruh permission Administrator Sistem dikunci aktif agar tidak terjadi lockout administratif.
- Semua route dan aksi dilindungi filter permission server-side. Akun yang sedang dipakai tidak dapat dinonaktifkan atau diturunkan role-nya; Administrator Sistem aktif terakhir tidak dapat dinonaktifkan/diturunkan role-nya.
- Tidak ada perubahan schema database dan tidak ada Migration/Seeder. Fitur menggunakan tabel Identity V1 yang sudah dipakai pada login lokal.
- Implementasi sudah di-commit ke `main`; CI terbaru masih berjalan dan verifikasi lokal belum dilakukan.
- Audit event persisten belum tersedia; perubahan akun/permission belum menghasilkan catatan audit tersimpan. Ini tetap menjadi pekerjaan keamanan lanjutan sebelum klaim audit-complete.


### Catatan CI Manajemen Pengguna/Hak Akses — 25 Desember 2026
- CI run #74 pada commit `2162292` gagal pada kedua matrix PHP karena ParseError pada pemanggilan PermissionService di `Users.php`; Composer validation dan dependency installation berhasil.
- Sintaks namespace diperbaiki pada commit `82e751d0e9f3b8bc4afeb4664e891682f1687b55` dengan import class eksplisit.
- CI run #79 untuk commit perbaikan sudah terpicu dan masih berjalan pada saat pencatatan. Status lulus belum diklaim.


### Hasil CI Manajemen Pengguna dan Hak Akses — 25 Desember 2026
- GitHub Actions run #79 pada commit `82e751d0e9f3b8bc4afeb4664e891682f1687b55`: **success**.
- PHP 8.2.37 dan PHP 8.4.29 masing-masing: **9 tests / 20 assertions lulus**; Composer validation dan install lockfile berhasil.
- Hasil ini memverifikasi regresi route terlindungi tanpa autentikasi dan suite yang tersedia; belum menggantikan uji alur CRUD/permission dengan database lokal.


### Verifikasi lokal pembuatan akun Pengelola Konten — 25 Desember 2026
- Pengguna mengonfirmasi berhasil membuat akun baru melalui halaman Manajemen Pengguna.
- Bukti tampilan memperlihatkan notifikasi **Akun berhasil dibuat** dan akun **Operator-1** tercatat dengan role **Pengelola Konten**, status **Aktif**, serta email terisi.
- Ini memverifikasi alur pembuatan akun dan penyimpanan assignment role pada lingkungan lokal. Belum membuktikan login menggunakan akun baru, seluruh operasi edit/nonaktif, atau matriks permission secara menyeluruh.


### Verifikasi lokal Manajemen Pengguna/Hak Akses — 25 Desember 2026
Pengguna mengonfirmasi tiga hasil pengujian berikut pada lingkungan lokal:
1. Login menggunakan akun Pengelola Konten baru berhasil; halaman Area Pengelola menyapa akun Operator-1.
2. Menu/tautan Manajemen Pengguna dan Hak Akses tidak ditampilkan kepada Pengelola Konten.
3. Aktivasi dan nonaktivasi akun melalui Administrator Sistem berhasil.

Status: ketiga skenario tersebut **terverifikasi manual oleh pengguna**. Cakupan ini tidak otomatis membuktikan seluruh permission pada modul konten, audit log persisten, atau acceptance keamanan produksi.


### Audit Log V1 — Implementasi 25 Desember 2026
- Menambahkan SQL langsung `database/sql/002_audit_log.sql` untuk tabel `audit_logs`; harus dijalankan setelah SQL Identity V1. Tidak menggunakan Migration/Seeder dan tidak menghapus/mengubah data yang sudah ada.
- Menambahkan AuditLogger dan pencatatan login sukses/gagal, logout, pembuatan akun, perubahan akun, perubahan status aktif/nonaktif, perubahan role akun, serta perubahan permission role.
- Metadata tidak menyimpan password maupun password hash. Catatan menyimpan identitas pelaku, kode peristiwa, objek, ringkasan, metadata perubahan, IP, user-agent, dan waktu UTC.
- Menambahkan layar Audit Log dengan filter kode aktivitas/username, maksimal 200 catatan terbaru, hanya dapat diakses melalui permission `audit.view` (baseline Administrator Sistem).
- Belum ada hasil CI untuk rangkaian perubahan ini dan SQL 002 belum dilaporkan dieksekusi pada database lokal. Jangan menyatakan Audit Log aktif sebelum SQL dijalankan dan diverifikasi.


### Hasil CI Audit Log V1 — 25 Desember 2026
- GitHub Actions run #105 pada commit `efc15cbc2bef306e8c0554b6e643280da808e3e5`: **success**.
- PHP 8.2.37 dan PHP 8.4.29 masing-masing: **9 tests / 22 assertions lulus**; Composer validation dan install lockfile berhasil.
- Ini membuktikan suite CI dan route protection yang tersedia lulus. Eksekusi SQL 002 dan verifikasi event pada database lokal masih menunggu.


### Penyesuaian akhir Audit Log — 25 Desember 2026
- Waktu pencatatan event ditulis eksplisit oleh aplikasi dalam UTC agar konsisten dengan timestamp login Identity.
- Normalisasi nilai email kosong diperbaiki agar metadata perubahan akun tidak menandai email sebagai berubah ketika tetap kosong.
- Perubahan lanjutan dikirim pada commit `6b7bf94` dan `6b5bae1`; CI untuk commit terakhir masih menunggu.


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


## 2026-12-25 — Rekonsiliasi status implementasi lokal dan CI
- Catatan historis sebelum ini yang menyebut SQL 004/005 belum dijalankan, license key belum tersedia, atau Page Editor belum diuji adalah status pada waktu pencatatan dan telah disupersede oleh bukti setelahnya.
- Pemilik mengonfirmasi Page Editor lokal berhasil membuat blok Rich Text, menulis konten, menyimpan, kembali ke Page Manager, membuka Editor lagi, dan melihat konten tersimpan. Ini memverifikasi alur Rich Text save/reload dan secara operasional mengonfirmasi SQL 004 serta konfigurasi license key database telah tersedia.
- Pemilik mengonfirmasi `/admin/settings` berhasil digunakan dan menetapkannya sebagai pusat pengaturan CMS yang dapat diperluas.
- Management Shell dan Dashboard V1 diimplementasikan: shared shell pada layar admin yang sudah ada (kecuali workspace khusus Page Editor), sidebar permission-aware, topbar, logout POST+CSRF, collapse desktop, drawer mobile; dashboard memuat ringkasan halaman, akun aktif, recent pages, recent audit, dan quick links dari data nyata.
- CI run #256 pada commit `e5d5e4362c816a16901b6279122e200ce290e679`: **success**, PHP 8.2 dan PHP 8.4 masing-masing **14 tests / 45 assertions**. Perubahan quick link Buat Halaman pada commit `2826d98` masih menunggu CI run #263.
- Status Dashboard V1: implementasi repository tersedia; belum diverifikasi visual/browser oleh pemilik. CI #263 adalah gate berikutnya sebelum pull.


## 2026-12-25 — CI terbaru Dashboard V1
- CI run #263 untuk commit `2826d98b9031784584c8f779f7ccd76205bb7413` **success** pada PHP 8.2 dan PHP 8.4, masing-masing 14 tests / 45 assertions.
- Pemeriksaan ulang menemukan quick link Buat Halaman perlu memasukkan permission `pages.create` ke konteks view. Koreksi dilakukan pada commit `e5c11a7`; CI run #268 masih queued.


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

## Standar Konsistensi Semua Menu Manajemen (wajib)
1. **Satu shell untuk semua menu.** Setiap halaman/menu manajemen baru wajib dirender melalui BaseController::renderAdmin() dan app/Views/layouts/admin_shell.php. Jangan membuat sidebar, topbar, breadcrumb, brand header, atau layout halaman manajemen sendiri.
2. **View berupa fragment.** View modul hanya berisi konten di dalam root .admin-module. Dilarang menambahkan doctype, html, head, body, atau CSS global untuk :root, *, body, main, a, dan button pada view yang dirender oleh shell.
3. **Gunakan komponen bersama.** Judul dan aksi halaman memakai pola .head dan .actions; tabel, form, tombol, panel, alert, status, dan empty state memakai primitive/class bersama di admin_shell.php. Jangan membuat varian visual baru tanpa kebutuhan yang jelas dan persetujuan desain.
4. **Hierarki sederhana.** Judul halaman cukup satu kali. Aksi utama berada di area header; gunakan satu tombol primary untuk aksi utama. Jangan mengulang nama aplikasi, nama area, breadcrumb, tombol Dashboard, atau identitas role di isi halaman karena sudah tersedia di shell.
5. **Hilangkan teks yang tidak bekerja.** Jangan menambahkan paragraf pembuka, penjelasan fitur, catatan footer, atau helper text yang hanya mengulang judul/label. Pertahankan hanya instruksi yang diperlukan untuk mencegah kesalahan, menjelaskan aturan input, status integrasi, konsekuensi aksi, atau kebutuhan setup.
6. **Data jujur.** Empty state menyebutkan kondisi secara singkat. Dilarang menampilkan dummy, angka simulasi, atau status yang tidak bersumber dari database/runtime.
7. **Responsif dan aksesibel.** Semua menu baru harus berfungsi pada desktop, tablet, dan mobile; tabel lebar memakai scroll terkontrol atau pola responsif; form tidak boleh overflow; kontrol harus memiliki label, focus-visible, dan alternatif keyboard untuk aksi drag/reorder.
8. **Permission dan navigasi.** Item sidebar hanya ditambahkan setelah route dan permission server-side tersedia. Set active navigation key yang benar; jangan menyembunyikan akses hanya dengan CSS.
9. **Pengecualian terbatas.** Workspace Page Editor boleh berdiri sendiri sesuai LYT-05 karena kebutuhan ruang kerja editor. Pengecualian ini tidak berlaku untuk menu manajemen biasa.
10. **Checklist sebelum commit.** Periksa tampilan dan fungsi Dashboard, Page Manager (list/form/Trash), User Manager (list/form), Hak Akses, Audit Log, Settings, Page Editor, dan Login yang relevan; uji breakpoint desktop/mobile, navigasi, form, empty/setup/error state, serta permission. Catat hasil nyata pada Catatan Progres.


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


## 2026-12-25 — Navigation Manager dan Public Renderer V1
- Navigation Manager kini menghubungkan SortableJS 1.15.6 ke endpoint POST /admin/navigation/tree. Menu dapat diurutkan dengan drag-and-drop; Submenu dapat diurutkan dan dipindahkan lintas Menu. Tombol naik/turun dan ubah parent tetap tersedia sebagai alternatif keyboard/tanpa JavaScript.
- Penyimpanan tree tetap memakai validasi seluruh ID dan transaksi server-side yang sudah tersedia. Tidak ada perubahan schema atau SQL.
- Public Renderer V1 menampilkan halaman berstatus Terbit berdasarkan slug, konten Rich Text yang disanitasi ulang pada sisi server, serta navigasi aktif sesuai urutan database. Target Page hanya ditampilkan bila halaman target sudah Terbit; target internal dan HTTPS eksternal didukung.
- Root website menampilkan halaman dengan slug beranda jika sudah Terbit; jika belum, tampil empty state yang jujur. Tidak ada konten contoh.
- Permanent purge, preview Draft, SEO lanjutan, dan Object renderer tetap di luar unit ini.


## Navigation Manager — Koreksi tombol Simpan Susunan
- Tombol Simpan Susunan selalu aktif ketika daftar navigasi memiliki Menu. Submit selalu menyusun payload dari DOM terbaru dan mengirimkannya ke endpoint tree-save; tidak lagi bergantung pada event SortableJS untuk mengaktifkan tombol.
- Jika CDN SortableJS gagal dimuat, tombol simpan tetap tersedia dan status UI menjelaskan fallback. Perubahan melalui tombol naik/turun, Ubah parent, serta tambah/edit item tetap disimpan langsung oleh aksi masing-masing.


## Page Editor Object Placement V1 — 25 Desember 2026
- Page Editor kini menyediakan blok Reusable Object yang memilih instance berstatus Aktif dari Object Library. Pilihan disimpan sebagai referensi instance, bukan menyalin konfigurasi ke halaman.
- Penyimpanan halaman memvalidasi ulang status instance dan registry type di server, lalu menyimpan block dan relasi `page_block_object_refs` dalam satu transaksi. Rich Text tetap disanitasi; rollback mempertahankan konten sebelumnya jika penyimpanan gagal.
- Public renderer membaca relasi placement dan hanya merender instance yang masih Aktif, belum dihapus, dan jenisnya enabled. Output Object menggunakan escaping HTML; link dibatasi ke HTTPS atau path internal.
- Renderer V1 menyediakan presentasi generik berbasis `title`, `description`, `items`, `url`, `label`, `value`, `question`, dan `answer`. Ini merupakan baseline rendering, bukan editor konfigurasi khusus per 14 jenis. Integrasi Google Drive/API, grafik interaktif, kalender dinamis, dan embed pihak ketiga belum diimplementasikan.
- SQL langsung baru: `database/sql/008_page_object_placement.sql`, untuk memperluas CHECK constraint block type. Harus dijalankan setelah SQL 007. Tidak ada Migration/Seeder dan tidak ada data contoh.
- Automated test ditambah untuk kontrak placement dan renderer. CI setelah commit terakhir menunggu hasil; SQL 008 dan uji browser lokal belum dijalankan.


Regression test PublicObjectRenderer: assertion penolakan CTA diperketat agar memeriksa atribut `class="object-cta"` secara tepat, bukan substring `object-cta` yang juga muncul pada nama class wrapper `public-object-cta_button`.


### Object Configuration Editor V1
- Object Manager memakai form konfigurasi spesifik jenis untuk seluruh 14 jenis Object; tidak lagi meminta pengelola mengedit JSON mentah.
- Konfigurasi umum: judul dan deskripsi. Field khusus mengikuti kontrak `PublicObjectRenderer`: CTA, Datatable (kolom/baris), Grafik (label/seri), Statistik, Kalender, Album Foto Google Drive, Embed Internal, Embed HTML, FAQ, Document Library, Video Gallery, Pengumuman, Testimoni, dan Card Collection.
- Form mengubah input terstruktur menjadi `config_json` dengan nama field yang kompatibel dengan renderer. Data lama dimuat kembali; nilai baris Datatable dipetakan mengikuti urutan kolom.
- Tidak ada perubahan database, Migration, Seeder, dependency, atau integrasi provider. Google Drive tetap berupa URL folder dan daftar URL gambar manual; grafik tetap menyediakan fallback data tabular; HTML Embed tetap melewati sanitizer pada renderer.
- Regression contract test ditambahkan. CI dan pemeriksaan browser lokal menunggu hasil setelah commit.


### Koreksi query daftar halaman terdampak Object — 25 Desember 2026
- Diagnosis pada `Objects::affectedPages()` menemukan `DISTINCT` ditulis sebagai bagian dari string `select()`, sehingga Query Builder melakukan escaping yang menghasilkan SQL tidak valid pada MariaDB lokal.
- Koreksi di `app/Controllers/Objects.php`: gunakan `distinct()` sebagai method Query Builder terpisah dan pilih kolom `p.id, p.title, p.slug, p.status` secara normal. Relasi placement dan filter halaman yang belum dihapus tetap dipertahankan.
- Regression test source-contract ditambahkan pada `tests/unit/ObjectsAffectedPagesQueryTest.php` untuk mencegah pola query lama kembali.
- Commit kode: `c6676b98eb13e48b57575b6c655cfb9cefdfcd10`; commit test: `e0a251441442aad9e4a12bb613d32fe4b39f3706`.
- Status: implementasi berada di `main`; PHPUnit/CI dan uji browser/database lokal belum diverifikasi. Jangan menyatakan bug selesai pada runtime sebelum pemilik menarik perubahan dan menguji `/admin/objects/1/edit` serta aksi yang memakai `affectedPages()`.


## Keputusan normatif — Object Authoring V1 (25 Desember 2026)

Pola authoring 14 jenis Object ditetapkan: **1 Step** untuk CTA Button, Embed Internal, Embed HTML; **2 Step** (Pengaturan Object dan Kelola Data) untuk Datatable, Grafik, Statistik, Kalender, Album Foto Google Drive, FAQ, Document Library, Video Gallery, Pengumuman, Testimoni, dan Card Collection. Detail field, data contract, validasi, UI, workflow, dan acceptance berada pada `specifications/13-OBJECT-AUTHORING-SPECIFICATION.md`.

Pemisahan dua tahap adalah pemisahan ruang kerja, bukan dua Object Instance. `config_json` tetap kontrak penyimpanan yang ada; tidak ada perubahan schema pada keputusan ini. Data item diedit individual dengan validasi server-side, transaksi, version check, audit, dan impact confirmation. Perubahan struktur Datatable wajib menjaga stable key atau meminta pemetaan eksplisit. Implementasi dua tahap belum selesai dan belum accepted; ikuti OA-01 sampai OA-07 pada roadmap.


## Status Object Authoring — 25 Desember 2026

OA-01 telah diimplementasikan pada source: validator kanonis 14 jenis, validasi konfigurasi bertahap untuk Draft dan lengkap untuk aktivasi, normalisasi format Datatable legacy ke stable key, validasi URL/date/struktur koleksi, sanitasi HTML, serta pemulihan input ketika validasi gagal. File utama: `app/Libraries/Objects/ObjectConfigValidator.php`, `app/Controllers/Objects.php`, dan `app/Views/objects/form.php`. Test unit/contract tersedia. CI terakhir pada commit awal OA-01 menemukan parse error namespace exception dan assertion test lama yang menginterpolasi $id; keduanya sudah diperbaiki. CI #521 pada commit test-fix d99f7c18 lulus di PHP 8.2.37 dan PHP 8.4.29 (42 tests / 272 assertions per runtime); verifikasi lokal/browser masih menunggu. OA-02–OA-07 belum dikerjakan. Tidak ada perubahan database/SQL/dependency.


## Status Object Authoring OA-02 — 25 Desember 2026

OA-02 workspace source telah diimplementasikan: 11 jenis two-step memiliki navigasi Pengaturan Object/Kelola Data; tiga jenis one-step tetap satu layar. Create two-step menyimpan Draft lalu membuka Kelola Data. Save parsial menggabungkan konfigurasi tahap aktif dengan konfigurasi tersimpan, menggunakan config_version dan conditional update untuk menolak stale write. Unsaved-change guard mencakup input dan aksi tambah/hapus repeater. Route tetap menggunakan permission objects.create/objects.update. Test kontrak OA-02 ditambahkan; CI dan browser lokal belum diverifikasi. OA-03–OA-07 belum dikerjakan. Tidak ada perubahan database/SQL/dependency.


### Evidence OA-02
CI run #545 sukses pada commit test `f9d28270`: PHP 8.2.37 dan PHP 8.4.29 masing-masing 47 tests / 289 assertions. TC-OBJ-031–035 ditandai Pass berdasarkan suite unit/contract. Belum ada klaim browser/UI acceptance. Pemilik telah mengonfirmasi OA-01 PHPUnit lokal PHP 8.2.12 lulus 42 tests / 273 assertions.


## Status Object Authoring OA-03 — 25 Desember 2026

Datatable authoring menyediakan editor kolom stable key pada Pengaturan dan grid CRUD baris pada Kelola Data. Reorder kolom tidak mengubah pasangan nilai; rename/remove key yang digunakan memerlukan konfirmasi dan menerapkan pemindahan/penghapusan nilai secara eksplisit. Baris disimpan sebagai object berdasarkan stable key. CI #555 lulus pada PHP 8.2.37 dan 8.4.29 (51 tests/307 assertions masing-masing). Pemilik mengonfirmasi OA-02 PHPUnit lokal PHP 8.2.12 lulus 47 tests/290 assertions. Browser/MariaDB acceptance OA-03 masih menunggu. Tidak ada perubahan schema/SQL/dependency.


## Status implementasi OA-04 — Koleksi data

**Source dan contract test tersedia di main; CI dan browser verification pending.**

- Grafik: pengelolaan label kategori dan seri numerik, tambah/hapus/reorder label dan seri; menghapus label juga menghapus nilai pada posisi yang sama di setiap seri.
- Statistik, Kalender, FAQ, Pengumuman, Testimoni, dan Card Collection: editor item terstruktur dengan tambah, edit, hapus berkonfirmasi, serta reorder melalui tombol Naik/Turun.
- Payload tetap menggunakan `config_json` dan key yang telah ditetapkan validator/renderer (`labels`, `series`, `items`); tidak ada tabel baru atau perubahan schema.
- Tidak ada data contoh yang ditambahkan. Empty state menyatakan belum ada item.
- Contract test: `tests/unit/DataCollectionsWorkspaceContractTest.php`. CI belum dijalankan; jangan menandai TC OA-04 Pass sampai hasil workflow tersedia.
- Belum ada klaim browser/MariaDB acceptance atau grafik interaktif. Grafik publik tetap mengikuti fallback renderer yang tersedia.


## Status implementasi OA-05 — Koleksi konten eksternal

**Source dan contract test tersedia di main; CI dan browser verification pending.**

- Album Foto Google Drive: `folder_url` tetap menjadi referensi folder; daftar foto dikelola manual melalui `items` dengan `image_url` dan `caption`.
- Document Library: item terstruktur memakai `title`, `description`, dan `url`.
- Video Gallery: item terstruktur memakai `title`, `description`, dan `video_url`.
- Ketiga jenis memakai CRUD item, konfirmasi hapus, dan kontrol urutan Naik/Turun; data disimpan pada `config_json.items`.
- UI secara eksplisit menyatakan batas integrasi: tidak ada sinkronisasi/pembacaan folder Google Drive, upload Media Library, validasi provider video, atau embed player otomatis.
- Contract test: `tests/unit/ExternalCollectionsWorkspaceContractTest.php`. CI belum diverifikasi; TC-OBJ-044–047 tetap Not Run.
- Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data produksi.


## Status implementasi OA-06 — Single-step Objects

**Source dan contract test tersedia di main; CI dan browser verification pending.**

- CTA Button: field label dan URL tujuan dalam satu layar, dengan pemeriksaan client-side untuk kelengkapan dasar; validasi server tetap otoritatif.
- Embed Internal: field URL/path internal satu layar dengan panduan penggunaan path relatif satu-origin atau HTTPS.
- Embed HTML: editor textarea satu layar dengan keterangan sanitasi server-side; penyimpanan tetap melewati `RichTextSanitizer` pada controller.
- Ketiga jenis tetap one-step dan tidak menampilkan navigasi Pengaturan/Kelola Data.
- Contract test: `tests/unit/SingleStepObjectWorkspaceContractTest.php`. CI pending; TC-OBJ-048–051 tetap Not Run.
- Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data produksi.


## Status implementasi OA-07 — Preview, renderer, audit, accessibility, regression

**Source dan regression contract tests tersedia di main; CI dan browser acceptance pending.**

- Object preview read-only sudah tersedia melalui `PageEditor::objectPreview`; route dilindungi permission `page_blocks.view`, hanya mengambil Object Aktif, belum dihapus, dan jenisnya enabled. Preview memakai `PublicObjectRenderer` yang sama dengan public page.
- Renderer diperkuat: URL harus HTTPS valid atau path relatif satu-origin; menolak protocol-relative URL, skema selain HTTPS, whitespace/control/backslash, host malformed, dan URL dengan user/password. Action links memakai `rel=\"noopener noreferrer\"`.
- Regression tests diperluas untuk structured content pada semua kelompok koleksi dan URL safety. Contract test preview memastikan endpoint read-only, permission-gated, dan active-only.
- Audit trail sudah berada pada save/status lifecycle Objects dan Page Editor; OA-07 tidak menggandakan event audit.
- Tidak ditemukan cache layer khusus public Object/Page pada jalur yang diperiksa; karena itu tidak ada cache invalidation yang ditambahkan atau diklaim. Jika cache diperkenalkan kemudian, perlu kontrak invalidasi terpisah.
- Accessibility yang sudah ada mencakup semantic table headers, details/summary FAQ, lazy image, dan link relationship; browser keyboard/responsive audit masih pending.
- Test baru: `tests/unit/ObjectPreviewContractTest.php`; `tests/unit/PublicObjectRendererTest.php` diperluas. CI pending. Tidak ada schema/SQL/Migration/Seeder/dependency/data change.


### Catatan koreksi OA-07 — 25 Desember 2026
Regression test `ObjectPreviewContractTest` sebelumnya memicu `Undefined variable $html` karena expected string menggunakan interpolasi PHP. Test diperbaiki untuk mencari token literal `$html` (commit `d30bafdaeabfeae0b35c15bcdb515db01fb89403`). Hasil PHPUnit setelah koreksi dan CI masih menunggu bukti; OA-07 belum berstatus Pass.


### OA-07 — status verifikasi otomatis, 25 Desember 2026
Pemilik mengonfirmasi PHPUnit lokal PHP 8.2.12 / PHPUnit 10.5.67 **66 tests / 398 assertions — OK**. GitHub Actions run #610 pada PHP 8.2 dan PHP 8.4 berhasil: https://github.com/Al-Faroz/CMS_LT/actions/runs/51790764629. TC-OBJ-052–056 berstatus Pass; TC-OBJ-057 tetap Not Run sampai acceptance browser untuk keyboard, screen reader, responsive, dan visual selesai. Dengan demikian automated verification OA-07 Pass, tetapi acceptance OA-07 belum ditutup.


### Koreksi runtime Object Workspace — 25 Desember 2026
Pemeriksaan terhadap screenshot Kelola Data menemukan kegagalan JavaScript bersama: fungsi `render()` pada `app/Views/objects/form.php` tidak memiliki penutup sebelum deklarasi `renumber()`. Parser gagal sehingga editor tidak diinisialisasi dan area konfigurasi kosong. Penutup fungsi ditambahkan pada commit `747e6653fd7dfac6b119a26b11b945220eb95259`. Perbaikan source belum dianggap terverifikasi sampai CI, PHPUnit, dan browser acceptance lokal berhasil. Jangan menandai OA-07 selesai berdasarkan test kontrak lama saja.


### Koreksi kedua Object Workspace — 25 Desember 2026
Koreksi pertama hanya menambahkan penutup fungsi render(), tetapi belum mengatasi syntax error utama. Pemeriksaan ulang menemukan satu kurung kurawal berlebih pada akhir object literal defs untuk koleksi (video_gallery) yang menutup cabang render terlalu awal. Terminator dikoreksi menjadi }}; pada commit c1f06c538b0d8c9184fdfb18c6a71b6228d7e141. Script inline kemudian lolos JavaScript parse check. Regression contract ditambahkan pada commit 4745e3b57814c3c0e7cbbcd912822160d2286eae. PHPUnit/CI pasca-koreksi dan browser acceptance masih menunggu; OA-07 tetap terbuka.


### Verifikasi koreksi Object Workspace — 25 Desember 2026
JavaScript parse check Pass setelah koreksi object literal `defs`. Regression contract pada `ObjectWorkspaceContractTest` dan CI run #623 (PHP 8.2 dan PHP 8.4) Pass: https://github.com/Al-Faroz/CMS_LT/actions/runs/51792198492. Browser acceptance lokal tetap wajib sebelum OA-07 ditutup; khususnya `/admin/objects/3/edit?step=settings` dan `?step=data` harus menampilkan editor sesuai jenis Object dan menyimpan konfigurasi.


### Koreksi kompatibilitas konfigurasi Datatable — 25 Desember 2026
Screenshot pengelola menunjukkan submit Kelola Data diblokir validasi client karena konfigurasi kolom lama tidak memiliki stable key kanonis. Normalisasi sebelumnya hanya menangani key kosong bila field `name` tersedia; kolom dengan `label` saja atau key non-kanonis tidak dinormalisasi sebelum dirender. Kini `ObjectConfigValidator::normalize()` membentuk stable key valid dan unik dari label/name/key lama, memetakan ulang nilai baris associative/positional, dan view menormalisasi config sebelum membangun workspace. Regression test mencakup kasus tersebut. CI #638 Pass pada PHP 8.2 dan PHP 8.4 (69 tests / 407 assertions masing-masing). Pemeriksaan source meliputi seluruh 14 tipe Object, tetapi browser acceptance per tipe tetap wajib dan belum diklaim selesai.


## 2026-12-25 — Audit kesenjangan Object Authoring 14 jenis
- Audit statis membandingkan Master, `docs/specifications/13-OBJECT-AUTHORING-SPECIFICATION.md` §2–10, form, validator, controller, renderer, dan contract tests pada `main`.
- Matriks rinci tersedia pada `docs/audits/OBJECT_AUTHORING_GAP_AUDIT_2026-12-25.md`.
- Temuan lintas jenis: field opsi tampilan yang diwajibkan spesifikasi belum tersedia secara merata; Grafik belum memiliki tipe/opsi visualisasi; Statistik belum memiliki format/satuan/definisi metrik; Kalender belum memiliki preferensi tampilan/zona waktu/format dan waktu mulai-selesai; Album belum memiliki opsi tampilan; Embed Internal masih berupa tautan; Document Library, Video Gallery, Pengumuman, Testimoni, dan Card Collection belum mencakup seluruh metadata/pengaturan yang tercantum dalam §6 spesifikasi.
- Batas: detail yang belum ditetapkan (Google Drive provider/picker/sync, provider Video, kebijakan moderasi/status item, perilaku embed, upload sebelum Media Library, recurrence, tipe kolom) tidak boleh direka.
- Audit bersifat statis; bukan browser acceptance. Tidak ada perubahan kode, schema, SQL, dependency, atau data. Commit laporan audit: `327c904205bcd0b644675cf00c636ea8bfe843b9`.


### Object Authoring — konfirmasi penghapusan item
- Kontrak UX spesifikasi OA §4 butir 6 mewajibkan konfirmasi sebelum penghapusan item. Workspace Datatable kini meminta konfirmasi sebelum menghapus baris; repeater pengaturan generik juga meminta konfirmasi sebelum item dihapus.
- Regression contract ditambahkan pada `tests/unit/DatatableWorkspaceContractTest.php` untuk memastikan penghapusan baris Datatable tetap meminta konfirmasi.
- Commit source: `0f83425ac39c2ad0421026493311ad52f5c4f489`; commit test: `93a4d0ea42c179ad017ea5d2a061b5a2201ca076`.
- CI dan browser acceptance pascaperubahan belum diverifikasi. Tidak ada perubahan schema/SQL/Migration/Seeder/dependency/data.


### Object Authoring — pengayaan field Statistik dan Kalender
- Workspace Statistik kini menyediakan field pengaturan `number_format` serta item `unit` dan `source`; renderer menampilkan satuan dan definisi/sumber bila diisi. `number_format` saat ini baru disimpan/ divalidasi sebagai teks; aturan format angka dan perilaku pemformatannya belum ditetapkan, sehingga belum diklaim aktif pada renderer.
- Workspace Kalender kini menyediakan `timezone` (identifier IANA), `date_format`, dan tanggal/waktu selesai opsional pada item. Validator memeriksa identifier zona waktu serta format tanggal; renderer memformat tanggal sesuai konfigurasi dan menampilkan waktu selesai bila tersedia. Data lama dengan `date` tetap kompatibel.
- Regression tests ditambahkan pada DataCollectionsWorkspaceContractTest, ObjectConfigValidatorTest, dan PublicObjectRendererTest.
- Source commits: `d2fee111d3fa1e6467188bb5020f0fed298e6023`, `b9fadeae093845e3a0cf9aae29bc94f3fe8835a2`, `33a9128c324bb902b18fee26459a8a59801cfaed`; test commits: `c9d14a06b05772917013e2ef058ed8d6769fe8b0`, `137c1902398ebe9cd36c845b7c7af183f6f9d54a`, `c0daee964a4c8c25fb2676783b04d6d3cd904853`.
- CI run #660 sedang berjalan saat catatan ini ditulis. Belum ada klaim lulus. Tidak ada perubahan schema/SQL/Migration/Seeder/dependency/data.


### Koreksi renderer Kalender dan status CI — 25 Desember 2026
- CI #660 gagal karena penulisan namespace PHP pada `PublicObjectRenderer.php` menghasilkan backslash ganda (`\\DateTimeZone`, `\\Throwable`, `\\DateTimeImmutable`). Ini kesalahan sintaks, bukan kegagalan assertion/logic.
- Namespace diperbaiki menjadi satu backslash pada commit `83eed7bc6d3b760a81fda2a09adae21b89527203`.
- CI #665 dipicu untuk verifikasi ulang; status masih queued saat catatan dibuat. Jangan menganggap fitur ini lulus sebelum run tersebut selesai.


### Status Object Authoring — pembaruan 25 Desember 2026
- CI run #665 lulus pada PHP 8.2 dan PHP 8.4 setelah koreksi sintaks renderer.
- Penyempurnaan Pengumuman menambahkan tanggal item opsional (`date`), validasi tanggal, tampilan semantik `<time>`, dan regression test. Fitur ini tidak menetapkan status moderasi atau penjadwalan.
- CI untuk perubahan tanggal Pengumuman masih menunggu hasil run terbaru. Browser acceptance dan verifikasi lokal pemilik tetap belum diklaim.


### Koreksi integritas data Object — 25 Desember 2026
- Editor Grafik tidak lagi mengisi nilai `0` otomatis saat kategori/seri baru ditambahkan. Nilai baru dibiarkan kosong sampai pengelola mengisi data aktual; validasi aktivasi tetap menjadi otoritas.
- Regression contract memastikan perilaku tersebut. CI untuk rangkaian perubahan Pengumuman/Grafik masih perlu diperiksa.


### Koreksi validasi Kalender — 25 Desember 2026
- Validasi server-side sekarang memastikan waktu selesai agenda tidak mendahului waktu mulai, dengan mempertimbangkan offset waktu pada ISO datetime dan zona waktu konfigurasi.
- Regression tests mencakup rentang terbalik, waktu sama, dan waktu selesai setelah mulai. Hasil CI pascaperubahan menunggu.


### Renderer Kalender — format tanggal selesai
- Renderer sekarang menerapkan `date_format` ke waktu selesai juga, konsisten dengan waktu mulai. Atribut `datetime` tetap menyimpan ISO original; fallback teks menggunakan input asli jika parsing gagal.
- Regression test diperbarui. CI perubahan ini menunggu.


### Validasi tanggal/waktu Kalender — pemeriksaan komponen ISO
- Validasi kini menolak jam di atas 23, menit/detik di atas 59, dan offset di luar rentang ISO maksimum ±14:00; tanggal kalender tetap diperiksa. Pecahan detik hingga enam digit diterima.
- Regression test mencakup nilai clock/offset invalid dan datetime pecahan detik yang valid. CI menunggu.


### Validasi Statistik — sumber metrik wajib saat aktivasi
- Validator kini mewajibkan `source` pada setiap item Statistik ketika Object diaktifkan. Penyimpanan Draft tetap mengizinkan item parsial.
- Regression test memeriksa perbedaan validasi Draft dan aktivasi. CI menunggu.


### Object Authoring — verifikasi CI lanjutan 25 Desember 2026
- CI #689: Kalender menolak waktu selesai sebelum mulai dan renderer memformat tanggal mulai/selesai; PHP 8.2/8.4 Pass.
- CI #704: validasi komponen ISO date-time Kalender (jam, menit, detik, pecahan detik, offset); PHP 8.2/8.4 Pass.
- CI #711: Statistik mewajibkan definisi/sumber metrik saat aktivasi; seluruh suite PHP 8.2/8.4 Pass, masing-masing 80 tests / 451 assertions.
- TC-OBJ-040–051 tetap Not Run untuk acceptance browser aktual. Contract suite lulus bukan bukti interaksi browser, MariaDB, provider, responsive, atau keyboard acceptance.


### CI #721 — verifikasi dokumentasi dan source terkini
- Push terakhir pada branch `main` menjalankan CMS LT CI #721. PHP 8.2 dan PHP 8.4 keduanya Pass; PHPUnit berhasil pada kedua runtime.
- Bukti ini memverifikasi source yang berada pada commit tersebut. Browser/provider/MariaDB acceptance tetap mengikuti status masing-masing test case.


### Test Case Register — pembaruan 25 Desember 2026
- Empat regression case baru TC-OBJ-060–063 menautkan validasi rentang/komponen ISO Kalender, sumber metrik Statistik saat aktivasi, pencegahan angka sintetis Grafik, dan format tanggal selesai Kalender.
- Total skenario register menjadi 107. Automated tests tersebut tercakup dalam CI #711 (80 tests / 451 assertions per runtime); browser acceptance tetap terpisah.


### CI #727 — regression traceability update
- CI #727 sukses pada PHP 8.2 dan PHP 8.4. Kedua runtime menjalankan 80 tests / 451 assertions.
- TC-OBJ-060–063 tercakup dalam suite tersebut. Browser acceptance tetap belum dilakukan.


### CI #736 — verifikasi terakhir
- CI #736 setelah pembaruan test register: PHP 8.2 dan PHP 8.4 keduanya Pass. Suite PHPUnit selesai pada kedua runtime.


## 2026-12-26 — OA-05 regression fix: empty Object config initialization
- Temuan acceptance pemilik pada pembuatan Album Foto Google Drive: submit ditolak dengan pesan konfigurasi harus berupa JSON object valid.
- Akar masalah: konfigurasi awal PHP berupa array kosong di-encode menjadi JSON `[]`; JavaScript mempertahankannya sebagai Array. Penambahan properti bernama (`title`, `description`, `folder_url`, `items`) pada Array tidak ikut diserialisasi oleh `JSON.stringify`, sehingga payload tetap `[]` dan ditolak backend yang mensyaratkan JSON object.
- Perbaikan: normalisasi konfigurasi awal agar selalu plain object dan pengumpulan payload memakai object spread. Berlaku untuk pembuatan seluruh jenis Object baru, termasuk Album Foto Google Drive.
- Regression contract ditambahkan pada `ExternalCollectionsWorkspaceContractTest`.
- Perubahan tidak menyentuh schema, SQL, Migration, Seeder, dependency, atau data produksi. CI berjalan setelah commit; browser acceptance lokal tetap menunggu pemilik.


## 2026-12-26 — OA-05 koreksi implementasi JSON Object
- Pengujian lokal pemilik membuktikan patch sebelumnya belum mengubah ekspresi PHP `json_encode($configData)`; regression test gagal.
- Perbaikan final dilakukan pada batas PHP-to-JavaScript: `json_encode((object) $configData, ...)` memastikan konfigurasi kosong dikirim sebagai JSON `{}`, bukan `[]`.
- Regression test diselaraskan untuk memverifikasi cast object PHP. Payload collector tetap menggunakan object spread.


### Tahap 1 — stabilisasi fondasi lintas Object (26 Desember 2026)

- Rencana kerja aktif: `docs/OBJECT_IMPLEMENTATION_REMEDIATION_PLAN.md`; matriks baseline: `docs/audits/OBJECT_REMEDIATION_BASELINE_2026-12-26.md`.
- Unit 1.1 memperkuat lifecycle seluruh jenis Object: perubahan status, Trash, Restore, dan Permanent Purge memakai optimistic concurrency berdasarkan `config_version` serta status/deleted state. Permanent Purge juga mengikat DELETE pada status dan versi hasil baca agar tidak menghapus record yang telah berubah lifecycle.
- Setiap transisi menaikkan `config_version` dan mencatat Audit Event dalam transaksi yang sama. Stale request ditolak.
- Save konfigurasi mensyaratkan Object belum berada di Trash.
- Tidak ada perubahan schema/database, SQL, Migration, Seeder, dependency, atau data. Status CI/browser dicatat terpisah.


### Evidence Tahap 1.1 — CI #758 (26 Desember 2026)

- PHP 8.2 dan PHP 8.4: **85 tests / 488 assertions — Pass** per runtime.
- Mencakup kontrak status transition, Trash, Restore, optimistic version, audit transaction wiring, dan stale save guard.
- Evidence: https://github.com/Al-Faroz/CMS_LT/actions/runs/51886717750.
- Batas bukti: belum merupakan integration test transaksi MariaDB atau browser acceptance.


## Fondasi Object — Atomic Create dan Audit

- Create Object Instance Draft dan event `object.created` wajib berada dalam transaksi database yang sama.
- AuditLogger menyediakan mode fail-closed untuk operasi yang mensyaratkan atomicity: kegagalan insert audit harus melempar exception agar mutasi utama ikut rollback.
- Semua mutasi Object yang mencatat audit wajib menggunakan mode ketat, termasuk create, update, perubahan status, Trash, Restore, dan purge.
- Perilaku fail-safe default AuditLogger untuk event non-transaksional yang sudah ada tetap dipertahankan; perubahan tidak boleh diam-diam mengubah alur autentikasi/account yang bergantung pada kebijakan tersebut.
- Tidak ada perubahan schema; transaksi hanya menjamin atomicity pada tabel yang berada dalam transaksi dan storage engine transaksional.


### Status verifikasi atomic Create/Audit — 26 Desember 2026

- CI #771 pada commit `ebaa71995c2198970ea74b04bfb8b4a0321a3f8a`: PHP 8.2 dan PHP 8.4 Pass, masing-masing 89 tests / 513 assertions.
- Cakupan: source/contract untuk atomic create, fail-closed audit, seluruh enam event mutasi Object, dan purge.
- Belum membuktikan transaksi/rollback aktual pada MariaDB atau acceptance browser; verifikasi lokal pemilik setelah pull masih diperlukan.


### Unit 1.3 — Pemeriksaan hasil transaksi Object

- Setiap operasi mutasi Object wajib memeriksa `transStatus()` sebelum commit dan memeriksa hasil balik `transCommit()`.
- Kegagalan status transaksi atau commit tidak boleh menghasilkan respons sukses.
- Regression contract mencakup enam jalur mutasi: Create, Update, status, Trash, Restore, dan Purge.
- PHPUnit lokal pemilik pada commit sebelum Unit 1.3: 89 tests / 514 assertions — Pass. CI Unit 1.3 dan pengujian kegagalan transaksi MariaDB masih menunggu.


### Evidence Unit 1.3 — CI #787

- CI #787: https://github.com/Al-Faroz/CMS_LT/actions/runs/51887742316.
- Commit: `d685b2e21f454f4a06a7c72c9924927dd836cf6c`.
- PHP 8.2 dan PHP 8.4: masing-masing **90 tests / 515 assertions — Pass**.
- PHPUnit lokal pemilik pada baseline sebelum Unit 1.3: PHP 8.2.12, **89 tests / 514 assertions — Pass**.
- Bukti CI memeriksa kontrak source. Pengujian transaksi/commit failure langsung pada MariaDB dan browser acceptance tetap belum dilakukan.
### Unit 1.4 — Pemeriksaan awal transaksi Object

- Enam operasi mutasi Object memeriksa nilai balik `transBegin()` sebelum menjalankan query atau menulis Audit Event.
- Jika transaksi gagal dimulai, jalur operasi berhenti dan mengembalikan respons gagal; tidak melanjutkan mutasi.
- Regression contract menambahkan pemeriksaan untuk keenam jalur.
- PHPUnit lokal pemilik setelah Unit 1.3: PHP 8.2.12, **90 tests / 516 assertions — Pass**. CI Unit 1.4 masih menunggu.
- Bukti ini belum mencakup simulasi kegagalan begin transaksi pada MariaDB.
### Unit 1.5 — Koneksi Audit mengikuti transaksi Object

- AuditLogger menerima koneksi database eksplisit tanpa mengubah perilaku pemanggil lama.
- Semua enam operasi mutasi Object memberikan koneksi transaksi yang sedang digunakan kepada AuditLogger.
- Tujuannya memastikan mutasi bisnis dan INSERT Audit Event benar-benar memakai koneksi yang sama, bukan hanya mengandalkan shared connection default.
- Regression contract memeriksa koneksi eksplisit dan keenam pemanggilan.
- PHPUnit lokal Unit 1.4: PHP 8.2.12, **91 tests / 517 assertions — Pass**. Verifikasi pascaperubahan Unit 1.5 menunggu.

### Tahap 7B.5 — Koneksi Audit mengikuti transaksi Object

- PHPUnit lokal pemilik: PHP 8.2.12 / PHPUnit 10.5.67, **92 tests / 520 assertions — Pass**.
- CI #813 pada commit `2a588bf1dee659ef0e4c1ed839f3cb1a2d299742`: job PHP 8.2 dan PHP 8.4 **success**.
- TC-OBJ-077 Pass pada level source/contract. Uji rollback nyata MariaDB dan browser acceptance tetap terbuka.

### Tahap 7B.6 — Kontrak permission server-side Object

- Regression contract ditambahkan untuk seluruh 10 endpoint Object dan pemeriksaan RequirePermission/PermissionService.
- TC-OBJ-078 masih Not Run sampai PHPUnit dan CI pascaperubahan berhasil.
- Bukti source/contract tidak menggantikan HTTP authorization integration test.

### Tahap 7B.6 — Kontrak permission server-side Object

- CI #815: PHP 8.2 dan PHP 8.4 masing-masing **95 tests / 538 assertions — Pass**.
- TC-OBJ-078 Pass pada level source/contract untuk route, filter, dan PermissionService.
- HTTP authorization integration test dengan akun/role berbeda masih terbuka; browser acceptance juga belum dilakukan.

### Tahap 7B.6 — Kontrak permission server-side Object

- Pemilik mengonfirmasi PHPUnit lokal PHP 8.2.12 / PHPUnit 10.5.67: **95 tests / 539 assertions — Pass**.
- CI #815: PHP 8.2 dan PHP 8.4 masing-masing 95 tests / 538 assertions — Pass.
- TC-OBJ-078 Pass pada level source/contract; HTTP authorization integration test masih terbuka.

### Tahap 7B.7 — Kontrak preservasi input Object

- Menambahkan regression contract untuk seluruh redirect balik pada `Objects::save()` dan pemulihan submitted config/identity/workspace step pada form.
- TC-OBJ-079 menunggu PHPUnit/CI pascaperubahan.
- Pengujian browser untuk input recovery setelah validasi gagal tetap diperlukan.

### Tahap 7B.7 — Kontrak preservasi input Object

- CI #830: PHP 8.2 dan PHP 8.4 masing-masing **98 tests / 550 assertions — Pass**.
- TC-OBJ-079 Pass untuk automated source/contract coverage pada seluruh 14 redirect balik dan pemulihan nilai form.
- Browser validation/recovery acceptance tetap terbuka.


### Tahap 7B.8 — Kontrak empty state Object

- Menambahkan `ObjectEmptyStateContractTest` untuk mengunci empty state Object Library/Trash, koleksi pada workspace, serta kondisi Datatable tanpa kolom atau baris.
- Empty state harus menjelaskan kondisi aktual; tidak boleh menyisipkan item contoh atau data simulasi.
- TC-OBJ-080 menunggu PHPUnit lokal dan CI pascaperubahan.
- Cakupan ini adalah source/contract; browser acceptance tetap terpisah.


### Evidence Unit 1.8 — CI #845

- CI #845: https://github.com/Al-Faroz/CMS_LT/actions/runs/51890505122.
- PHP 8.2 dan PHP 8.4 keduanya sukses; suite berisi **101 tests / 560 assertions** per runtime.
- TC-OBJ-080 Pass untuk automated source/contract coverage.
- PHPUnit lokal pemilik dan browser acceptance masih menunggu.


### Evidence Unit 1.8 — verifikasi lokal pemilik

- PHPUnit lokal PHP 8.2.12 / PHPUnit 10.5.67: **101 tests / 561 assertions — Pass**.
- CI #845: PHP 8.2 dan PHP 8.4 masing-masing **101 tests / 560 assertions — Pass**.
- Selisih satu assertion dicatat sesuai hasil aktual masing-masing environment; keduanya lulus.

### Unit 1.9 — Kontrak keamanan Rich Text Sanitizer

- Menambahkan `RichTextSanitizerSecurityContractTest` untuk mengunci pembuangan elemen aktif/tertanam beserta kontennya, penghapusan atribut event/style tak diizinkan, penolakan skema tautan berbahaya termasuk entity obfuscation, dan retensi tautan yang diizinkan.
- Unit ini menambah regression test; tidak mengubah runtime, database, SQL, Migration, Seeder, dependency, atau data.
- PHPUnit lokal pemilik: PHP 8.2.12 / PHPUnit 10.5.67, **105 tests / 596 assertions — Pass**.
- CI #868 pada commit `62ec77c7e72a57d8b39a125bc26ca48fea4463b2`: job PHP 8.2 dan PHP 8.4 **success**. Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51890924637.
- TC-OBJ-081 Pass pada level automated source/contract. Bukti automated test tidak menggantikan security review dan browser acceptance.

### Unit 1.10 — Validasi sintaks host HTTPS pada Object URL

- Regression test ditambahkan untuk menolak host HTTPS malformed pada CTA Button, Embed Internal, Document Library, dan Video Gallery.
- ObjectConfigValidator kini memakai pemeriksaan sintaks host yang konsisten untuk URL HTTPS, termasuk validasi domain dan IP, pada helper isSafeUrl() dan isHttpsUrl().
- URL path lokal satu-origin tetap dipertahankan; URL HTTPS dengan userinfo tetap ditolak.
- Test commit: 700059e1d5bae057743ec039c60a6e742706fbfc; fix commit: 0719498ca034d3351c6c31072b00c0cf92be370d.
- CI #877 pada commit `0719498ca034d3351c6c31072b00c0cf92be370d`: job PHP 8.2 dan PHP 8.4 **success** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51893085344). PHPUnit lokal pemilik masih menunggu. Security review dan browser acceptance tetap terpisah.
- TC-OBJ-082 Pass untuk automated unit/contract pada CI #877 (PHP 8.2/8.4: masing-masing 106 tests / 599 assertions); PHPUnit lokal pemilik, security review, dan browser acceptance masih menunggu.


### Penutupan gap optimistic concurrency pada Permanent Purge — 26 Desember 2026

- Pemeriksaan source pada `main` menemukan bahwa Permanent Purge sebelumnya hanya membatasi DELETE dengan ID dan `deleted_at IS NOT NULL`; kondisi `status` dan `config_version` hasil baca belum ikut menjadi syarat DELETE.
- `app/Controllers/Objects.php` kini mengikat DELETE pada ID, deleted state, status, dan `config_version` yang sama seperti hasil baca. Jika lifecycle berubah lebih dahulu, jumlah baris terdampak bukan satu dan transaksi/audit dibatalkan.
- Regression test `ObjectLifecycleConcurrencyContractTest::testPurgeUsesOptimisticVersionAndTrashState` ditambahkan. TC-OBJ-083 Pass pada CI #916: PHP 8.2 dan PHP 8.4 masing-masing **107 tests / 605 assertions**.
- Commit implementasi/test: `7925ff3bc32966e2c397f69058fefe4888e918a1` dan perbaikan test `e3e54c21afcee68fcdd72f0788ec448dfe1a098f`. CI #916: https://github.com/Al-Faroz/CMS_LT/actions/runs/51901235852. PHPUnit lokal pemilik, MariaDB concurrency/failure injection, dan browser acceptance tetap menunggu. Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data.


### Evidence PHPUnit lokal pemilik — TC-OBJ-083 (26 Desember 2026)

- Pemilik melakukan `git pull` dari `origin/main`, lalu menjalankan `php vendor/bin/phpunit` pada `E:\xampp\htdocs\cms_lt`.
- Runtime PHP 8.2.12 / PHPUnit 10.5.67: **107 tests / 606 assertions — Pass**; waktu 0,677 detik; memory 20 MB.
- CI #916 dan #917: PHP 8.2 dan PHP 8.4 masing-masing **107 tests / 605 assertions — Pass**. Selisih satu assertion antara lokal dan CI dicatat apa adanya; tidak ada test yang gagal.
- TC-OBJ-083 kini memiliki bukti automated CI dan PHPUnit lokal. Browser acceptance serta MariaDB concurrency/failure injection masih terbuka.


### Page Editor Save — atomicity konten dan Audit Event (26 Desember 2026)

- `PageEditor::save()` sebelumnya tidak memeriksa hasil `transBegin()` maupun `transCommit()`; Audit Event `page.content_saved` dicatat di luar transaksi konten. Kondisi ini memungkinkan hasil simpan konten dan audit tidak konsisten.
- Source diperbaiki: transaksi wajib berhasil dimulai; penggantian Page Block dan Object Placement, update metadata Page, serta Audit Event fail-closed menggunakan koneksi yang sama; status transaksi dan hasil commit wajib sukses sebelum redirect sukses.
- Regression contract `PageEditorSaveAtomicityContractTest` ditambahkan sebagai TC-PAGE-013.
- Commit implementasi/test: `e4d5206169599ec230963b8d48e25ada8b9f0d0c`.
- Status saat pencatatan: menunggu CI dan PHPUnit lokal. Uji rollback/failure injection MariaDB serta browser acceptance belum dilakukan. Tidak ada perubahan schema/SQL.


### Evidence CI — Page Editor Save atomicity (26 Desember 2026)

- Commit perbaikan syntax dan regression contract: `ee75cff07866d85763aa882b072d81844613eb14`.
- CI #921: PHP 8.2 dan PHP 8.4 masing-masing **108 tests / 618 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51902758445).
- TC-PAGE-013 Pass untuk automated source/contract coverage. Uji rollback aktual pada MariaDB dan browser acceptance masih terbuka.


### Evidence terbaru — Page Editor Object Placement

- Commit `bf67aa6f12c955ed563d04dbbe2143e40ff703f7`, CI #923: PHP 8.2 dan PHP 8.4 masing-masing **108 tests / 622 assertions — Pass**.
- TC-PAGE-014 Pass untuk automated source/contract. MariaDB locking/concurrency aktual dan browser acceptance masih terbuka.


### Tahap 2 — Datatable: tipe kolom V1 (26 Desember 2026)

- Implementasi source menambahkan 11 tipe kolom pada workspace: Text, Long Text, Integer, Decimal, Currency, Date, DateTime, Boolean, Email, URL, dan Select.
- Validasi tipe nilai dilakukan server-side; kolom legacy tanpa tipe dipertahankan sebagai Text.
- TC-OBJ-084 ditambahkan untuk kontrak tipe, nilai invalid, Select options, dan Draft/activation. CI pascaperubahan dan browser acceptance belum diverifikasi.
- Currency saat ini menyimpan nilai numerik; simbol/kode mata uang/locale belum diputuskan. Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data produksi.

- Datatable publik menampilkan empty state yang jujur ketika belum ada baris; regression test renderer ditambahkan bersama TC-OBJ-084.


### Evidence — Datatable typed columns (26 Desember 2026)

- TC-OBJ-084 Pass pada CI #930: PHP 8.2 dan PHP 8.4 masing-masing **113 tests / 648 assertions**.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51904245273.
- Browser acceptance dan validasi data lama pada database pemilik tetap diperlukan; Currency masih berupa numeric value sampai format mata uang diputuskan.


### Datatable — representasi nilai Boolean

- Renderer publik menampilkan `true`/`false` secara eksplisit agar nilai false tidak hilang akibat casting PHP.
- Regression test TC-OBJ-085 ditambahkan; CI pascaperubahan menunggu.


### OA-04 — Grafik: tipe visualisasi terstruktur

- Pengaturan menyediakan enum Bar/Column, Line, Pie, dan Doughnut yang divalidasi server-side.
- Renderer menampilkan tipe pilihan dan fallback tabel aksesibel. Visualisasi interaktif belum tersedia; keputusan/dependency terpisah masih diperlukan.
- TC-OBJ-086 ditambahkan; CI pascaperubahan menunggu.


### Evidence — Datatable Boolean dan Grafik visualization type

- TC-OBJ-085 Pass pada CI #932: PHP 8.2 dan PHP 8.4 masing-masing **114 tests / 650 assertions**.
- TC-OBJ-086 Pass pada CI #933: PHP 8.2 dan PHP 8.4 masing-masing **117 tests / 670 assertions**.
- Grafik interaktif belum tersedia; renderer masih menyediakan tabel aksesibel dan label tipe visualisasi. Browser acceptance tetap menunggu.


### FAQ — empty state renderer

- FAQ publik menampilkan empty state jujur saat tidak ada pertanyaan valid dan tidak menghasilkan elemen details kosong.
- TC-OBJ-087 ditambahkan; CI pascaperubahan menunggu.


### Evidence — FAQ empty state

- TC-OBJ-087 Pass pada CI #937: PHP 8.2 dan PHP 8.4 masing-masing **118 tests / 672 assertions**.
- Browser acceptance tetap diperlukan.

### Catatan acceptance terbuka — Embed HTML dan dependency visual

- HTML Embed telah melewati sanitizer server-side, tetapi hasilnya masih dirender inline pada origin aplikasi. Technical Standards mensyaratkan Embed HTML Bridge, asset terisolasi, dan origin/subdomain terpisah dengan sandbox/CSP; bagian ini belum diimplementasikan dan tidak boleh dianggap security acceptance selesai.
- Chart.js 4.6.4 dan CountUp.js 2.10.1 telah dipin dan dibundel lokal melalui Vite 8.4.6; grafik interaktif dan animasi nilai metrik numerik telah diimplementasikan. number_format belum diterapkan karena aturan format/locale/rounding belum disetujui. Browser/hosting acceptance masih terbuka.


### OA-05 — Video Gallery provider validation

- Workspace menyediakan provider YouTube, Google Drive, dan URL eksternal. Validator memeriksa provider serta host yang sesuai.
- Renderer tetap menampilkan tautan aman; player/embed otomatis belum tersedia.
- TC-OBJ-088 ditambahkan; CI pascaperubahan menunggu.


### Evidence — Video Gallery provider validation

- TC-OBJ-088 Pass pada CI #941: PHP 8.2 dan PHP 8.4 masing-masing **121 tests / 691 assertions**.
- Validasi provider/host dan renderer link label teruji pada automated contract; playback otomatis dan browser acceptance belum tersedia.


### Evidence tambahan — Video Gallery legacy compatibility

- CI #943 PHP 8.2 dan PHP 8.4 masing-masing **121 tests / 694 assertions — Pass**.
- Konfigurasi legacy tanpa provider dipertahankan dengan default external.


### Empty state publik lintas Object

- Semua tipe Object sekarang mempunyai empty state eksplisit ketika tidak ada konten/aksi valid yang dapat dirender; FAQ mempertahankan pesan khusus.
- TC-OBJ-089 ditambahkan untuk 13 tipe Object. CI pascaperubahan menunggu.


### Evidence — Public Object empty states

- TC-OBJ-089 Pass pada CI #945: PHP 8.2 dan PHP 8.4 masing-masing **122 tests / 720 assertions**.


### Testimoni — kontrol status publikasi

- Pengelola dapat memilih Ditampilkan/Disembunyikan; item tersembunyi tidak dirender ke publik.
- Konfigurasi legacy tanpa status tetap tampil agar data lama tidak menghilang. UI mengingatkan verifikasi izin publikasi identitas/isi.
- TC-OBJ-090 ditambahkan; CI pascaperubahan menunggu.


### Evidence — Testimoni visibility

- TC-OBJ-090 Pass pada CI #951: PHP 8.2 dan PHP 8.4 masing-masing **125 tests / 731 assertions**.
- Browser acceptance dan pemeriksaan izin publikasi oleh pemilik tetap diperlukan.


### Google Drive Album — Viewer foto

- Setiap foto dapat memiliki URL Google Drive Viewer terpisah yang divalidasi; klik foto membuka viewer pada tab baru.
- Konfigurasi legacy tetap dapat membuka URL gambar. Sinkronisasi folder/API Drive belum tersedia.
- TC-OBJ-091 ditambahkan; CI pascaperubahan menunggu.


### Evidence — Google Drive Album Viewer link

- TC-OBJ-091 Pass pada CI #955: PHP 8.2 dan PHP 8.4 masing-masing **128 tests / 740 assertions**.
- Uji browser Google Drive nyata tetap diperlukan; automated test hanya membuktikan URL validation dan markup link.


### Rekonsiliasi evidence authoring

- TC-OBJ-040–051 dan TC-OBJ-080 Pass pada automated contract CI #956: PHP 8.2 dan 8.4 masing-masing **128 tests / 740 assertions**.
- TC-OBJ-057 tetap Not Run karena memerlukan browser verification keyboard, responsive, dan accessibility.
- Snapshot awal tersebut telah diperbarui; lihat status register terbaru di bawah.


### Status Test Case Register — evidence otomatis per 26 Desember 2026

- Total: **192** skenario unik.
- **104 Pass** pada level unit/contract dengan evidence CI.
- **1 Not Run** (TC-OBJ-057: browser keyboard/responsive/accessibility).
- **87 Not Ready**: memerlukan implementasi/integrasi/E2E/operasional lebih lanjut; angka ini bukan hasil lulus.
- Status ini tidak menyamakan CI PHPUnit dengan browser, MariaDB concurrency, production deployment, atau owner acceptance.
- Commit evidence terbaru: `ce21ce183fccd35a82d9faae5068262b4a329838`; CI #981 PHP 8.2/8.4 masing-masing **135 tests / 775 assertions — Pass**.


### Card Collection — gambar terhubung ke tujuan kartu

- Gambar kartu menjadi tautan ke URL tujuan yang divalidasi; alt text dan accessible label memakai judul.
- TC-OBJ-092 ditambahkan. CI pascaperubahan menunggu.


### Grafik — validasi angka finite

- Nilai seri Grafik yang numerik tetapi non-finite (INF/-INF/NAN/overflow) ditolak server-side.
- TC-OBJ-093 ditambahkan; CI pascaperubahan menunggu.


### Evidence — Grafik finite numeric validation

- TC-OBJ-093 Pass pada CI #961: PHP 8.2/8.4 masing-masing **130 tests / 752 assertions**.


### Google Drive Album — renderer defense in depth

- Public renderer menolak URL folder/viewer yang host-nya bukan `drive.google.com` atau `docs.google.com`, termasuk konfigurasi legacy yang melewati validator save.
- Viewer invalid fallback ke URL gambar aman. TC-OBJ-094 ditambahkan; CI menunggu.


### Evidence — Google Drive Album renderer host validation

- TC-OBJ-094 Pass pada CI #964: PHP 8.2/8.4 masing-masing **131 tests / 755 assertions**.


### Evidence — Google Drive Album renderer host allowlist

- TC-OBJ-094 Pass pada CI #966: PHP 8.2/8.4 masing-masing **131 tests / 755 assertions**.


### Video Gallery — renderer provider host allowlist

- Public renderer menegakkan ulang host allowlist YouTube dan Google Drive; provider external tetap mengikuti safe URL; provider tidak dikenal atau host mismatch tidak ditautkan.
- TC-OBJ-095 ditambahkan; CI menunggu.


### Evidence — Video Gallery renderer provider host allowlist

- TC-OBJ-095 Pass pada CI #968: PHP 8.2/8.4 masing-masing **132 tests / 759 assertions**.


### Grafik — renderer finite value defense-in-depth

- Fallback tabel aksesibel hanya menampilkan angka finite; nilai legacy non-finite/malformed menjadi sel kosong.
- TC-OBJ-096 ditambahkan; CI menunggu.


### Evidence — Grafik renderer finite fallback

- TC-OBJ-096 Pass pada CI #972: PHP 8.2/8.4 masing-masing **133 tests / 763 assertions**.


### Document Library — malformed legacy collection fields

- Public renderer mengabaikan field non-scalar pada item koleksi (judul, deskripsi, URL, gambar) untuk mencegah warning konversi array dan output tidak valid.
- Item scalar yang valid tetap dipertahankan. TC-OBJ-097 ditambahkan; CI menunggu.


### Evidence — Document Library malformed legacy fields

- TC-OBJ-097 Pass pada CI #977: PHP 8.2/8.4 masing-masing **134 tests / 767 assertions**.


### Public Object Renderer — defensive scalar handling lintas jenis

- Field konfigurasi legacy non-scalar pada metadata dan konten CTA, Statistik, FAQ, Datatable, Grafik, Kalender, Album Foto Google Drive, Embed Internal, Embed HTML, dan Pengumuman diabaikan dengan aman.
- Nilai scalar valid tetap dirender. TC-OBJ-098 ditambahkan; CI menunggu.


### Evidence — Public renderer scalar safety across Object types

- TC-OBJ-098 Pass pada CI #981: PHP 8.2/8.4 masing-masing **135 tests / 775 assertions**.


### Document Library — descriptive accessible link labels

- Tautan dokumen menggunakan aria-label berbasis judul untuk membedakan tujuan saat dibaca sebagai daftar tautan oleh assistive technology.
- Label fallback digunakan bila judul kosong. TC-OBJ-099 ditambahkan; CI menunggu.


### Evidence — Document Library accessible link labels

- TC-OBJ-099 Pass pada CI #985: PHP 8.2/8.4 masing-masing **136 tests / 779 assertions**.


### Video Gallery — descriptive accessible link labels

- Tautan video menggunakan aria-label yang menyertakan judul dan provider, sehingga tujuan tautan dapat dibedakan melalui assistive technology.
- Label fallback provider dipertahankan ketika judul kosong. TC-OBJ-100 ditambahkan; CI menunggu.


### Evidence — Video Gallery accessible link labels

- TC-OBJ-100 Pass pada CI #987: PHP 8.2/8.4 masing-masing **137 tests / 783 assertions**.


### Announcement — descriptive accessible link labels

- Link "Baca selengkapnya" memiliki aria-label berdasarkan judul pengumuman; tanggal dan fallback umum digunakan bila judul kosong.
- TC-OBJ-101 ditambahkan; CI menunggu.


### Evidence — Announcement accessible link labels

- TC-OBJ-101 Pass pada CI #989: PHP 8.2/8.4 masing-masing **137 tests / 783 assertions**.


### Embed Internal — descriptive accessible link label

- Link "Buka konten terkait" menggunakan aria-label berbasis judul konfigurasi dan fallback umum.
- Validasi same-origin/path tetap diterapkan. TC-OBJ-102 ditambahkan; CI menunggu.


### Evidence — Embed Internal accessible link label

- TC-OBJ-102 Pass pada CI #993: PHP 8.2/8.4 masing-masing **139 tests / 790 assertions**.


### Card Collection — descriptive accessible link labels

- Tautan kartu menggunakan aria-label berbasis judul dan fallback ketika judul kosong; label gambar dan tautan teks konsisten.
- TC-OBJ-103 ditambahkan; CI menunggu.


### Evidence — Card Collection accessible link labels

- TC-OBJ-103 Pass pada CI #996: PHP 8.2/8.4 masing-masing **140 tests / 793 assertions**.


### Embed HTML — sanitizer regression coverage

- Test sanitizer mengunci penghapusan event handler, script/iframe, javascript URL, dan atribut target; tautan HTTPS aman tetap dipertahankan.
- Ini hanya membuktikan sanitizer markup, bukan isolated origin/Embed HTML Bridge/sandbox/CSP yang masih menjadi gap deployment. TC-OBJ-104 ditambahkan; CI menunggu.


### Evidence — Embed HTML sanitizer regression coverage

- TC-OBJ-104 Pass pada CI #999: PHP 8.2/8.4 masing-masing **140 tests / 798 assertions**.
- Evidence ini tidak menggantikan isolasi origin dan CSP untuk Embed HTML.


### Public renderer — unsafe legacy link regression

- Link renderer memeriksa ulang skema dan path untuk mencegah konfigurasi legacy/corrupt melewati validasi server-side.
- TC-OBJ-105 mengunci penolakan javascript/data/protocol-relative URL pada empat jenis Object; CI menunggu.


### Evidence — Public renderer unsafe legacy links

- TC-OBJ-105 Pass pada CI #1005: PHP 8.2/8.4 masing-masing **141 tests / 814 assertions**.


### Card Collection — align image/text accessible labels

- Accessible label pada tautan gambar dan tautan teks disamakan menjadi "Buka kartu: [judul]".
- TC-OBJ-103 diperluas untuk mengunci konsistensi ini; CI baru menunggu.


### Evidence — Card Collection accessible label consistency

- TC-OBJ-103 Pass pada CI #1010: PHP 8.2/8.4 masing-masing **141 tests / 814 assertions**.
- CI #1008/#1009 gagal akibat assertion lama; test expectation diperbarui, lalu CI #1010 lulus.


### Infrastructure blockers — Media Library dan Embed HTML Bridge

- Source tree terbaru belum memiliki Media module, Storage Adapter, Media routes, Embed HTML Bridge, atau frontend build scaffold.
- Tidak ada migration Media; tidak ada schema/storage contract untuk upload.
- Upload Document Library/Embed Internal tidak boleh dibuat paralel atau dengan asumsi sendiri. Embed HTML isolated origin tetap membutuhkan keputusan deployment dan Bridge.


### Video Gallery — malformed legacy URL validation

- Nilai video_url non-scalar ditolak dan tidak dikonversi menjadi string ketika validator memeriksa host provider.
- TC-OBJ-106 ditambahkan; CI menunggu.


### Evidence — Video Gallery malformed legacy URL guard

- TC-OBJ-106 Pass pada CI #1013: PHP 8.2/8.4 masing-masing **141 tests / 816 assertions**.


### Kalender — malformed legacy scalar validation

- Nilai non-scalar pada timezone, tanggal mulai, dan tanggal selesai ditolak dengan validation error, bukan dikonversi menjadi string.
- TC-OBJ-107 ditambahkan; CI menunggu.


### Evidence — Calendar malformed legacy scalar guard

- TC-OBJ-107 Pass pada CI #1016: PHP 8.2/8.4 masing-masing **142 tests / 821 assertions**.


### Google Drive Album — malformed legacy URL validation

- Nilai non-scalar folder_url dan viewer_url ditolak sebelum pemeriksaan host provider; tidak ada konversi array menjadi string.
- TC-OBJ-108 ditambahkan; CI menunggu.


### Evidence — Google Drive Album malformed legacy URL guard

- TC-OBJ-108 Pass pada CI #1019: PHP 8.2/8.4 masing-masing **143 tests / 824 assertions**.


### Embed Internal — malformed URL validation

- URL non-scalar ditolak sebelum pemeriksaan same-origin/HTTPS; validation error tetap spesifik.
- TC-OBJ-109 ditambahkan; CI menunggu.


### Evidence — Embed Internal malformed URL guard

- TC-OBJ-109 Pass pada CI #1022: PHP 8.2/8.4 masing-masing **144 tests / 826 assertions**.


### Embed HTML — malformed content validation

- Field html non-scalar ditolak sebelum sanitasi/pemeriksaan konten; tidak dikonversi menjadi string.
- TC-OBJ-110 Pass pada CI #1026.


### Grafik dan Pengumuman — malformed legacy scalar validation

- chart_type dan nama seri Grafik serta tanggal Pengumuman non-scalar ditolak dengan validation error.
- TC-OBJ-111 Pass pada CI #1028: PHP 8.2/8.4 masing-masing **146 tests / 833 assertions**.


### Evidence — scalar validation for Calendar, Google Drive Album, Embed Internal, Embed HTML

- TC-OBJ-107 Pass pada CI #1016 (142 tests / 821 assertions), TC-OBJ-108 pada CI #1019 (143 / 824), TC-OBJ-109 pada CI #1027 (146 / 833), dan TC-OBJ-110 pada CI #1026 (145 / 828), PHP 8.2/8.4.
- TC-OBJ-111 menguji Chart/Announcement malformed scalar; CI #1028 Pass.


### Evidence — TC-OBJ-111 Chart / Announcement malformed scalar guard

- CI #1028 PHP 8.2/8.4 masing-masing **146 tests / 833 assertions — Pass**.


### Datatable — malformed legacy column scalar validation

- Kolom legacy dengan key/label/type non-scalar tidak memicu warning konversi; key fallback tetap stabil, label/type ditolak secara validasi.
- TC-OBJ-112 Pass pada CI #1033 (147 tests / 837 assertions).


### Evidence — TC-OBJ-112 Datatable malformed legacy column scalar guard

- CI #1033 PHP 8.2/8.4 masing-masing **147 tests / 837 assertions — Pass**.
- CI #1031/#1032 gagal karena label array masih tertinggal; normalizer diperbaiki dan CI #1033 lulus.


### Datatable — defensive rendering nilai Boolean legacy

- Renderer tidak mengasumsikan nilai malformed sebagai false. Hanya nilai Boolean eksplisit (true/false/1/0) ditampilkan; nilai legacy lain dikosongkan.
- TC-OBJ-113 ditambahkan; CI PHP 8.2/8.4 menunggu.


### Evidence — TC-OBJ-113 Datatable defensive Boolean rendering

- CI #1044 PHP 8.2/8.4 masing-masing **148 tests / 840 assertions — Pass**.


### Evidence — TC-OBJ-012 workspace type split

- CI #1044 PHP 8.2/8.4 masing-masing **148 tests / 840 assertions — Pass**.
- Pengujian mengunci 3 jenis one-step dan 11 jenis two-step pada workspace/controller.
- Tidak menggantikan acceptance E2E browser.


### Grafik — caption tabel fallback aksesibel

- Tabel data fallback Grafik memiliki caption deskriptif yang mengaitkan tabel dengan judul grafik.
- TC-OBJ-114 ditambahkan; CI menunggu.


### Evidence — TC-OBJ-114 Grafik accessible fallback caption

- CI #1048 PHP 8.2/8.4 masing-masing **149 tests / 842 assertions — Pass**.


### Datatable — caption tabel aksesibel

- Tabel Datatable memiliki caption deskriptif yang mengaitkan tabel dengan judul Object.
- TC-OBJ-115 ditambahkan; CI menunggu.


### Evidence — TC-OBJ-115 Datatable accessible caption

- CI #1051 PHP 8.2/8.4 masing-masing **150 tests / 844 assertions — Pass**.


### Datatable — empty state untuk baris legacy malformed

- Baris legacy non-object diabaikan sebelum menentukan apakah tabel memiliki data valid.
- Jika seluruh baris malformed, renderer menampilkan empty state.
- TC-OBJ-116 ditambahkan; CI menunggu.


### Evidence — TC-OBJ-116 Datatable malformed legacy row empty state

- CI #1054 PHP 8.2/8.4 masing-masing **151 tests / 846 assertions — Pass**.


### Grafik — empty state untuk seri legacy malformed

- Renderer memfilter entri seri non-array sebelum membangun tabel fallback.
- Jika semua entri tidak valid, empty state Grafik ditampilkan.
- TC-OBJ-117 ditambahkan; CI menunggu.


### Evidence — TC-OBJ-117 Grafik malformed legacy series

- CI #1058 PHP 8.2/8.4 masing-masing **152 tests / 848 assertions — Pass**.


### Datatable — empty state untuk definisi kolom legacy malformed

- Definisi kolom non-scalar atau key/label tidak valid tidak dipakai untuk membangun tabel.
- Jika tidak ada kolom valid, renderer menampilkan empty state.
- TC-OBJ-118 ditambahkan; CI menunggu.


### Evidence — TC-OBJ-118 Datatable malformed legacy column definitions

- CI #1061 PHP 8.2/8.4 masing-masing **153 tests / 850 assertions — Pass**.


### Verifikasi PHPUnit lokal pemilik dan kelanjutan CI (26 Desember 2026)

- Setelah fast-forward ke commit `a06555a`, pemilik menjalankan PHPUnit lokal PHP 8.2.12 / PHPUnit 10.5.67: **151 tests / 847 assertions — OK**.
- CI #1054 untuk commit tersebut mencatat **151 tests / 846 assertions** pada PHP 8.2 dan PHP 8.4. Selisih satu assertion dicatat apa adanya; tidak ada test gagal.
- Perbaikan lanjutan TC-OBJ-117 dan TC-OBJ-118 lulus CI #1058 dan #1061. CI terbaru #1063 pada PHP 8.2/8.4 masing-masing **153 tests / 850 assertions — Pass**.
- Verifikasi lokal 151-test dilakukan sebelum dua regression test lanjutan; tidak dinyatakan sebagai verifikasi lokal untuk commit terbaru. Browser, MariaDB integration, dan owner acceptance tetap terpisah.


### Grafik — defensive filtering kategori dan seri legacy

- Kategori malformed difilter tanpa mengubah indeks asal, sehingga nilai seri tetap terhubung ke kategori yang benar.
- Seri tanpa nama scalar non-kosong atau tanpa data array tidak dirender.
- TC-OBJ-119 ditambahkan; CI menunggu.


### Evidence — TC-OBJ-119 Grafik malformed legacy category and series filtering

- CI #1065 PHP 8.2/8.4 masing-masing **154 tests / 855 assertions — Pass**.


### Evidence follow-up — TC-OBJ-119 Grafik legacy shape alignment

- CI #1068 PHP 8.2/8.4 masing-masing **154 tests / 856 assertions — Pass**.
- Renderer dan validator kini konsisten pada bentuk data seri list.


### Video Gallery — provider embed dasar (26 Desember 2026)

- YouTube: renderer menghasilkan privacy-enhanced iframe dari host allowlist dan video ID yang valid.
- Google Drive: renderer menghasilkan URL preview dari file ID pada URL Drive yang diizinkan.
- External provider tetap link-only; malformed URL/ID tidak membuat iframe. Link asli dipertahankan.
- TC-OBJ-120 Pass; CI #1071 PHP 8.2/8.4 masing-masing 156 tests / 865 assertions.
- Browser playback, permission sharing Google Drive, mobile/responsive, dan provider terms acceptance masih terbuka.


### Video Gallery — thumbnail opsional (26 Desember 2026)

- Workspace menyediakan field thumbnail opsional untuk setiap video.
- Validator menolak URL thumbnail berbahaya; renderer menampilkan URL aman sebagai gambar lazy-loaded dengan alt text judul.
- TC-OBJ-121 Pass; CI #1074 PHP 8.2/8.4 masing-masing 158 tests / 870 assertions.
- Browser sizing, image availability, provider permission, dan acceptance visual tetap terbuka.


### Video Gallery — responsive embed dan thumbnail (26 Desember 2026)

- Wrapper player memakai rasio 16:9 dan iframe mengisi kontainer.
- Thumbnail/gambar item memakai max-width 100% dan height auto.
- TC-OBJ-122 Pass; CI #1076 PHP 8.2/8.4 masing-masing 159 tests / 873 assertions.
- Hasil contract test tidak menggantikan pemeriksaan visual pada browser target.


### Testimoni — foto opsional dan consent (26 Desember 2026)

- Workspace menyediakan URL foto opsional per testimoni.
- Foto divalidasi sebagai URL aman dan dirender lazy-loaded dengan alt berdasarkan atribusi. Item berstatus hidden tetap tidak ditampilkan.
- Panduan pengelola mencakup izin publikasi identitas, foto, dan isi.
- TC-OBJ-123 Pass; CI #1079 PHP 8.2/8.4 masing-masing 162 tests / 881 assertions.
- Verifikasi consent nyata, hak penggunaan foto, dan acceptance browser masih wajib.


### Card Collection — URL safety regression (26 Desember 2026)

- TC-OBJ-124 mengunci validasi URL gambar dan tujuan kartu; URL dengan skema berbahaya ditolak.
- Renderer tidak menghasilkan elemen gambar/tautan dari URL tidak aman dan tetap menampilkan teks kartu.
- CI #1081 PHP 8.2/8.4 masing-masing **165 tests / 894 assertions — Pass**.
- Layout options dan Media Library reference masih terbuka; belum ada enum layout atau mekanisme upload paralel.


### Card Collection — responsive public rendering (26 Desember 2026)

- Public renderer menampilkan item kartu dalam responsive CSS grid dengan kolom adaptif dan gambar rasio 16:9.
- Empty state tetap muncul ketika koleksi tidak memiliki item valid.
- TC-OBJ-125 Pass; CI #1085 PHP 8.2/8.4 masing-masing 167 tests / 898 assertions.
- Baseline grid tidak menyelesaikan opsi layout terkonfigurasi yang masih memerlukan keputusan; Media Library reference dan browser visual acceptance tetap terbuka.


### Testimoni — responsive public scroller (26 Desember 2026)

- Item testimoni berstatus visible ditampilkan dalam horizontal scroller responsif; wrapper dapat difokuskan keyboard, menggunakan scroll snap, dan menghormati prefers-reduced-motion.
- Empty state tetap dipertahankan saat tidak ada item visible.
- TC-OBJ-126 Pass; CI #1087 PHP 8.2/8.4 masing-masing 168 tests / 902 assertions.
- Browser visual acceptance dan keputusan apakah Swiper.js tetap diperlukan belum ditutup.


### Google Drive Album — responsive photo grid (26 Desember 2026)

- Foto manual ditampilkan dalam responsive grid dengan kolom adaptif dan thumbnail rasio 4:3; caption dan tautan viewer tetap tersedia.
- Empty state untuk foto kosong/tidak valid tetap dipertahankan.
- TC-OBJ-127 Pass; CI #1089 PHP 8.2/8.4 masing-masing 169 tests / 906 assertions.
- Sinkronisasi folder/API Google Drive dan browser visual acceptance masih terbuka.


### Grafik interaktif — fondasi frontend (26 Desember 2026)

- Vite 8.4.6 dan Chart.js 4.6.4 dipin dengan npm lockfile; asset dibangun lokal ke public/assets/build.
- Public renderer menyediakan canvas berlabel dan tabel aksesibel. JS membangun Bar/Line/Pie/Doughnut dari tabel yang dihasilkan server. Pie/Doughnut memakai seri pertama; tabel memuat semua seri.
- Public page membaca entry manifest lokal dengan path guard; tanpa build output, tabel fallback tetap berfungsi.
- CI #1094: PHP 8.2/8.4 masing-masing 171 tests / 913 assertions — Pass; npm ci, npm audit high+ (0 vulnerabilities), dan Vite production build — Pass.
- Browser acceptance, pengujian visual/responsive, dan deployment pipeline pada hosting belum dilakukan.


### Status Statistik dan pemuatan frontend — 26 Desember 2026

- CountUp.js 2.10.1 dipin untuk animasi nilai metrik numerik. Server-rendered value tetap tersedia; prefers-reduced-motion menonaktifkan animasi.
- Chart.js dan CountUp.js dimuat secara dinamis hanya pada halaman yang menggunakan fitur terkait. TC-OBJ-129 lulus CI #1101 (PHP 8.2/8.4: 173 tests / 921 assertions; npm audit high+ 0 vulnerabilities; production build Pass).
- number_format masih menunggu aturan enum/locale/rounding yang disetujui. Tahap browser dan hosting acceptance belum selesai.


### Video Gallery — pembatasan izin iframe (26 Desember 2026)

- Provider iframe dibatasi pada encrypted-media dan picture-in-picture; autoplay, kamera, mikrofon, geolocation, dan clipboard tidak diberikan. Lazy loading dan strict-origin referrer policy dipertahankan.
- TC-OBJ-130 lulus CI #1104: PHP 8.2/8.4 masing-masing 174 tests / 928 assertions; frontend audit/build Pass. Browser provider acceptance tetap terbuka.


### Testimoni dan Card Collection — dependency native CSS (26 Desember 2026)

- Audit source menunjukkan Testimoni sudah memakai horizontal overflow, keyboard focus, CSS scroll-snap, dan reduced-motion; Card Collection memakai responsive CSS grid.
- Tidak ada import Swiper.js. DEP-017 dan pemetaan Object diperbarui: Swiper.js tidak diperlukan/dipasang pada V1; keputusan teknis dicatat pada ADR-025.
- TC-OBJ-126 tetap menjadi automated evidence untuk struktur scroller; browser keyboard, visual, dan responsive acceptance belum ditutup. Perubahan ini tidak mengubah kontrak produk.


### Evidence — dependency review dan rekonsiliasi Object Authoring Specification

- CI #1108 memverifikasi keputusan dependency native CSS (ADR-025) pada PHP 8.2/8.4 dan frontend audit/build — seluruh job Pass.
- CI #1109 memverifikasi pembaruan status Object Authoring Specification pada PHP 8.2/8.4 dan frontend audit/build — seluruh job Pass.
- Dua CI ini memverifikasi source tree dan dokumentasi pada commit terkait; bukan browser/MariaDB/hosting/owner acceptance.
