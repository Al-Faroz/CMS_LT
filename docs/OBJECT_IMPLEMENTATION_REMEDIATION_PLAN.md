# Rencana Perbaikan Bug & Gap Implementasi Object — CMS LT

**Versi:** 1.1 | **Tanggal:** 26 Desember 2026  
**Status:** Aktif; acuan kerja Tahap 1–5.

## Aturan kerja
- Master, spesifikasi, dan persetujuan eksplisit pemilik adalah acuan. Jangan membuat keputusan produk dari asumsi.
- Selesaikan satu unit, jalankan PHPUnit dan CI PHP 8.2/8.4, perbarui dokumentasi, laporkan bukti, lalu tunggu persetujuan sebelum unit berikutnya.
- Bedakan Implemented, Automated Test Pass, Browser Verified, dan Owner Accepted.
- Jangan menghapus/merusak data lama; jangan menambah konten dummy produksi.
- Perubahan database hanya melalui SQL script dan persetujuan tersendiri; tanpa Migration/Seeder.
- Browser/provider/MariaDB acceptance tidak boleh diklaim dari audit source atau contract tests.

## Tahap 0 — Baseline
Matriks source, bug, gap, keputusan, TBD, test, CI, browser, acceptance tersimpan pada `docs/audits/OBJECT_REMEDIATION_BASELINE_2026-12-26.md`.

## Tahap 1 — Fondasi lintas Object
1. Konfigurasi JSON konsisten sebagai object; Draft parsial dan aktivasi tervalidasi.
2. Simpan Pengaturan/Kelola Data tanpa menghilangkan key tahap lain.
3. Optimistic concurrency/version check menolak stale writes pada save dan lifecycle.
4. Create/update/status/Trash/Restore dan Audit Event atomik dalam transaksi.
5. Permission server-side, input preservation, empty state jujur, sanitasi/URL safety, dan renderer aman.
6. Regression test mencakup seluruh kontrak bersama sebelum browser acceptance.

Fondasi lifecycle Unit 1.1: status transition, Trash, dan Restore menggunakan ID + status + deleted state + config_version sebagai kondisi update; setiap transisi menaikkan config_version; audit dicatat dalam transaksi; save konfigurasi menolak Object yang sudah di-Trash. Pemeriksaan lanjutan menemukan Permanent Purge belum mengikat DELETE pada status dan config_version hasil baca; gap ini ditutup pada commit `7925ff3bc32966e2c397f69058fefe4888e918a1` dan dikunci oleh TC-OBJ-083.

## Tahap 2 — 13 Object non-Pengumuman
Selesaikan satu per satu sesuai urutan; acceptance setiap Object harus lulus sebelum berpindah:
1. CTA Button — satu langkah; label/tujuan wajib saat aktivasi; URL aman.
2. Datatable — tipe kolom Text, Long Text, Integer, Decimal, Currency, Date, DateTime, Boolean, Email, URL, Select; stable key dan CRUD; search/pagination opsional client-side saja.
3. Grafik — Bar/Column, Line, Pie, Doughnut; opsi visual relevan per tipe; nilai numerik; fallback tabel aksesibel.
4. Statistik — format angka yang benar-benar berfungsi, satuan, definisi/sumber.
5. Kalender — timezone, format tanggal, validasi rentang dan renderer.
6. Album Foto Google Drive — folder Drive ditampilkan sebagai galeri; klik foto membuka Google Drive Viewer pada tab/window baru. Verifikasi mekanisme teknis; jangan mengklaim API/sinkronisasi.
7. Embed Internal — keputusan pemilik: unggah satu file HTML; validasi, penyimpanan, dan penyajian mengikuti kontrak keamanan.
8. Embed HTML — sanitasi server-side; tolak markup berbahaya.
9. FAQ — CRUD, reorder, empty state, accessibility.
10. Document Library — metadata dan URL/file mengikuti kontrak Media Library; jangan membuat upload paralel.
11. Video Gallery — YouTube prioritas, external video URL, Google Drive; verifikasi provider/playback, jangan menjanjikan yang belum terbukti.
12. Testimoni — dikelola Pengelola Konten, tanpa form publik/workflow berjenjang; Ditampilkan/Disembunyikan; nama/foto opsional; pengelola memastikan consent jika identitas dipublikasikan.
13. Card Collection — layout dan CRUD kartu; gambar/tautan opsional mengikuti Media Library.

## Tahap 3 — Integrasi dan acceptance 13 Object
Uji create/edit/activate, dua workspace, persist/reload, placement reusable pada beberapa Page, halaman terdampak, preview/public renderer, permission, audit/transaksi, version conflict, data lama, responsive, keyboard, accessibility, dan browser console. Tahap ini wajib selesai sebelum Pengumuman.

## Tahap 4 — Pengumuman Popup/Modal (PALING AKHIR)
Pengumuman adalah popup/modal yang muncul saat website dibuka, bukan Post, daftar berita, atau kumpulan artikel. Konten dapat berisi gambar, teks/informasi, tombol/CTA; pengunjung dapat menutup manual; popup dapat menutup otomatis setelah durasi tertentu.

Baru dikerjakan setelah Tahap 2 dan 3 selesai. Sebelum coding, tetapkan rincian yang masih TBD: komposisi komponen, timer dan kapan mulai, kemunculan ulang setelah ditutup, aturan banyak popup Aktif, desktop/mobile dan accessibility. Jangan mengasumsikan. Implementasi daftar-item lama dan datanya tidak boleh dihapus/dikonversi tanpa strategi kompatibilitas yang disetujui.

## Tahap 5 — Final acceptance 14 Object
Regression seluruh Object, placement, preview/public renderer, permission/audit/concurrency, kompatibilitas data lama, responsive, keyboard, accessibility, dan browser console.

## Kriteria selesai per unit
Kebutuhan yang disetujui tersedia; Form/Validator/Controller/storage/Renderer konsisten; Draft/aktivasi benar; regression lulus; CI PHP 8.2 dan 8.4 lulus; browser verified; data lama aman; tanpa dummy; dokumentasi dan Test Case Register lengkap; pemilik menerima hasil.


### Unit 1.2 — Create dan Audit atomik

- Pembuatan Object Instance Draft kini menjalankan INSERT dan pencatatan `object.created` dalam satu transaksi.
- `AuditLogger::record()` memiliki mode fail-closed opsional. Pada pemanggil transaksional, kegagalan INSERT audit dilempar kembali sehingga transaksi bisnis di-rollback; pemanggil lama yang tidak meminta mode ketat tetap mempertahankan perilaku fail-safe.
- Seluruh enam event write Object (created, updated, status_changed, trashed, restored, purged) menggunakan mode audit ketat.
- Purge memeriksa hasil delete dan jumlah baris terdampak; kegagalan delete atau audit membatalkan transaksi.
- Regression contract baru memeriksa create, strict audit, seluruh event Object, dan purge.
- Belum ada perubahan schema/SQL/Migration/Seeder/dependency/data.
- CI #771 Pass pada PHP 8.2 dan PHP 8.4: masing-masing 89 tests / 513 assertions. Contract test lulus; MariaDB transaction-failure acceptance dan browser acceptance masih belum dilakukan.


### Unit 1.3 — Pemeriksaan hasil transaksi

- Semua enam operasi mutasi Object (Create, Update, perubahan status, Trash, Restore, Purge) kini memeriksa `transStatus()` sebelum commit.
- Semua enam operasi memeriksa nilai balik `transCommit()`; commit yang gagal diperlakukan sebagai kegagalan operasi dan masuk ke jalur penanganan exception/rollback.
- Regression contract tambahan mengunci enam pemeriksaan status transaksi dan enam hasil commit.
- Belum ada perubahan schema/SQL/Migration/Seeder/dependency/data.
- PHPUnit lokal pemilik pada baseline sebelum Unit 1.3: 89 tests / 514 assertions — Pass. CI #787 untuk Unit 1.3: PHP 8.2 dan PHP 8.4 Pass, masing-masing 90 tests / 515 assertions.
- Batas bukti: pemeriksaan source/contract bukan simulasi kegagalan commit pada MariaDB; integration acceptance masih diperlukan.
### Unit 1.4 — Pemeriksaan awal transaksi

- Seluruh enam jalur mutasi Object kini memeriksa hasil `transBegin()` sebelum menjalankan query mutasi.
- Jika transaksi tidak berhasil dimulai, operasi langsung dihentikan dengan pesan gagal; query Object dan Audit Event tidak dijalankan.
- Regression contract `testEveryObjectWriteChecksTransactionBeginResult` memeriksa keenam jalur.
- Tidak ada perubahan schema/SQL/Migration/Seeder/dependency/data.
- PHPUnit lokal pemilik setelah Unit 1.3: PHP 8.2.12, **90 tests / 516 assertions — Pass**. CI Unit 1.4 menunggu.
- Batas bukti: automated source/contract test belum mensimulasikan kegagalan `transBegin()` pada MariaDB.
### Unit 1.5 — Ikatan koneksi Audit dengan transaksi Object

- `AuditLogger::record()` kini menerima koneksi database eksplisit opsional; pemanggil lama tetap menggunakan koneksi default.
- Keenam operasi mutasi Object meneruskan instance koneksi transaksi yang sama ke AuditLogger.
- Dengan demikian, INSERT Audit Event tidak bergantung pada asumsi bahwa pemanggilan `db_connect()` terpisah selalu mengambil koneksi transaksi yang sama.
- Regression contract memeriksa dukungan koneksi eksplisit dan seluruh enam pemanggilan Object.
- Tidak ada perubahan schema/SQL/Migration/Seeder/dependency/data.
- PHPUnit lokal pemilik setelah Unit 1.5: PHP 8.2.12 / PHPUnit 10.5.67, **92 tests / 520 assertions — Pass**.
- CI #813 pada commit `2a588bf1dee659ef0e4c1ed839f3cb1a2d299742`: PHP 8.2 dan PHP 8.4 jobs **success**.
- Batas bukti: source/contract tests saja; rollback aktual pada MariaDB dan browser acceptance belum dilakukan.


### Unit 1.6 — Kontrak permission server-side Object

- Menambahkan `ObjectPermissionContractTest` untuk mengunci permission pada seluruh 10 endpoint Object: view, create, update, delete, restore, dan purge.
- Test juga memeriksa bahwa RequirePermission menolak permission kosong/tidak cocok dengan HTTP 403, serta PermissionService membatasi pemeriksaan pada user aktif dan permission code yang diminta.
- Unit ini menambah automated source/contract coverage; tidak mengubah permission runtime, route, schema, SQL, Migration, Seeder, dependency, atau data.
- CI #815 pada PHP 8.2 dan PHP 8.4: masing-masing **95 tests / 538 assertions — Pass**.
- Batas bukti: source/contract test; pengujian HTTP authorization langsung dengan role/permission berbeda tetap diperlukan.


### Unit 1.7 — Kontrak preservasi input Object

- PHPUnit lokal pemilik setelah Unit 1.6: PHP 8.2.12 / PHPUnit 10.5.67, **95 tests / 539 assertions — Pass**.
- Menambahkan `ObjectInputPreservationContractTest` untuk memeriksa semua jalur redirect balik pada `Objects::save()` meneruskan `withInput()`, serta view memulihkan konfigurasi JSON, identitas Object, dan workspace step dari input sebelumnya.
- Unit ini mengunci perilaku preservasi input yang sudah ada; tidak mengubah alur runtime, database, SQL, Migration, Seeder, dependency, atau data.
- CI #830 pada PHP 8.2 dan PHP 8.4: masing-masing **98 tests / 550 assertions — Pass**.
- Batas bukti: source/contract test; pengujian browser atas kegagalan validasi dan pemulihan form tetap diperlukan.


### Unit 1.8 — Kontrak empty state Object

- Menambahkan `ObjectEmptyStateContractTest` untuk empty state Object Library/Trash, koleksi pada workspace, dan Datatable tanpa kolom/baris.
- Kontrak mencegah item contoh atau data simulasi muncul sebagai data aktual.
- Tidak mengubah runtime aplikasi, schema, SQL, Migration, Seeder, dependency, atau data.
- PHPUnit lokal dan CI pascaperubahan masih menunggu; browser acceptance tetap diperlukan.


### Evidence Unit 1.8 — CI #845

- PHP 8.2 dan PHP 8.4: masing-masing **101 tests / 560 assertions — Pass**.
- TC-OBJ-080 Pass untuk automated source/contract coverage.
- PHPUnit lokal pemilik dan browser acceptance masih diperlukan.


### Unit 1.9 — Kontrak keamanan Rich Text Sanitizer

- Menambahkan `RichTextSanitizerSecurityContractTest` untuk elemen aktif/embedded, atribut event/style, skema URL berbahaya termasuk entity obfuscation, dan tautan yang diizinkan.
- Tidak mengubah runtime aplikasi, schema, SQL, Migration, Seeder, dependency, atau data.
- PHPUnit lokal pemilik PHP 8.2.12 / PHPUnit 10.5.67: **105 tests / 596 assertions — Pass**.
- CI #868: job PHP 8.2 dan PHP 8.4 **success** (run https://github.com/Al-Faroz/CMS_LT/actions/runs/51890924637).
- Automated source/contract Pass; security review dan browser acceptance tetap diperlukan.

### Unit 1.10 — Kontrak sintaks host HTTPS Object URL

- Selaraskan validasi host pada ObjectConfigValidator::isSafeUrl() dan isHttpsUrl() agar URL HTTPS dengan host malformed ditolak sebelum disimpan/diaktifkan.
- Host domain mengikuti sintaks DNS; IP valid tetap diperbolehkan. URL userinfo ditolak. Path lokal satu-origin tetap diperbolehkan sesuai kontrak.
- Regression test mencakup CTA Button, Embed Internal, Document Library, dan Video Gallery.
- Test commit 700059e1d5bae057743ec039c60a6e742706fbfc; fix commit 0719498ca034d3351c6c31072b00c0cf92be370d.
- CI #877: job PHP 8.2 dan PHP 8.4 **success** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51893085344). PHPUnit lokal pemilik menunggu; browser/security acceptance tetap diperlukan.


### Evidence — TC-OBJ-083 Permanent Purge concurrency

- Regression contract memastikan DELETE Permanent Purge memakai ID, deleted state, status, dan `config_version` hasil baca.
- CI #916 pada commit `e3e54c21afcee68fcdd72f0788ec448dfe1a098f`: PHP 8.2 dan PHP 8.4 masing-masing **107 tests / 605 assertions — Pass**.
- PHPUnit lokal pemilik, MariaDB concurrency/failure injection, dan browser acceptance masih menunggu. Automated source/contract Pass tidak menggantikan acceptance tersebut.


### Evidence — verifikasi PHPUnit lokal pemilik untuk TC-OBJ-083

- Pemilik menjalankan `git pull` lalu `php vendor/bin/phpunit` pada XAMPP lokal Windows.
- Runtime PHP 8.2.12 / PHPUnit 10.5.67: **107 tests / 606 assertions — Pass**, waktu 0,677 detik, memory 20 MB.
- Selisih satu assertion dari CI (605) dicatat apa adanya; kedua environment lulus seluruh test.
- Browser acceptance serta MariaDB concurrency/failure injection masih belum diverifikasi.


### Page Editor Object Placement — revalidation race closure

- Pemeriksaan awal Object Aktif sebelum transaksi dipertahankan sebagai validasi input cepat.
- Sebelum mengganti Page Block, seluruh target Object kini diperiksa ulang dan dikunci dalam transaksi dengan `SELECT ... FOR UPDATE`; urutan ID numerik deterministik.
- Target yang tidak lagi Aktif, telah dihapus, atau jenisnya tidak enabled menyebabkan rollback.
- TC-PAGE-014 menutup automated source/contract gap ini. Uji concurrency aktual pada MariaDB dan browser acceptance tetap wajib sebelum unit dianggap sepenuhnya diterima.


### Evidence — TC-PAGE-014

- CI #923 pada commit `bf67aa6f12c955ed563d04dbbe2143e40ff703f7`: PHP 8.2 dan PHP 8.4 masing-masing **108 tests / 622 assertions — Pass**.
- Automated source/contract Pass; uji locking/concurrency MariaDB dan browser acceptance belum dilakukan.


### Tahap 2 — Datatable: tipe kolom V1 (source implemented; CI pending)

- Pengaturan kolom menyediakan seluruh 11 tipe yang diwajibkan: Text, Long Text, Integer, Decimal, Currency, Date, DateTime, Boolean, Email, URL, Select.
- Grid Kelola Data menggunakan kontrol input sesuai tipe; opsi Select dikonfigurasi per kolom.
- Server tetap menjadi otoritas: tipe tak dikenal dan nilai invalid ditolak; URL mengikuti safe URL contract; opsi Select harus cocok; Long Text dibatasi 5.000 karakter.
- Kolom legacy tanpa metadata tipe dinormalisasi menjadi Text tanpa mengubah stable key atau nilai baris.
- Currency disimpan sebagai nilai numerik; format simbol/kode/locale belum ditambahkan karena spesifikasi belum menetapkan kebijakan mata uang.
- TC-OBJ-084 mencakup seluruh tipe, nilai invalid, Select options, dan Draft/activation. CI #930 PHP 8.2/8.4 masing-masing 113 tests / 648 assertions — Pass; browser acceptance dan data lama pada database pemilik tetap menunggu.

- Renderer publik menampilkan empty state saat kolom tersedia tetapi belum ada baris; kontrak ini ditutup oleh `PublicObjectRendererTest::testDatatableRendersHonestEmptyStateWhenNoRowsExist`.


### Evidence — TC-OBJ-084 Datatable typed columns

- CI #930 pada commit `0a184702d0f54d2c407c131d0da17457a44c5b87`: PHP 8.2 dan PHP 8.4 masing-masing **113 tests / 648 assertions — Pass**.
- Automated unit/contract Pass. Browser acceptance, data lama pada database pemilik, dan keputusan simbol/kode/locale Currency tetap terbuka.


### Datatable — Boolean renderer correction

- Typed Boolean cells kini dirender eksplisit sebagai `true` atau `false`; casting false menjadi string kosong telah dihindari.
- TC-OBJ-085 menguji native bool dan string bool. CI #932 PHP 8.2/8.4 masing-masing **114 tests / 650 assertions — Pass**.


### Tahap 2 — Grafik: tipe visualisasi dan interactive rendering (source implemented; browser acceptance pending)

- Pengaturan Grafik menyediakan empat tipe yang ditetapkan: Bar/Column, Line, Pie, Doughnut.
- Validator menolak enum lain dan menormalisasi konfigurasi legacy tanpa tipe menjadi Bar/Column.
- Renderer menyediakan canvas berlabel dan tabel aksesibel. Vite 8.4.6 + Chart.js 4.6.4 dibundel lokal; modul frontend membangun Bar/Line/Pie/Doughnut dari tabel server-rendered. Pie/Doughnut memakai seri pertama, sementara tabel memuat semua seri.
- TC-OBJ-086 mencakup form, validator, dan renderer; CI #933 PHP 8.2/8.4 masing-masing 117 tests / 670 assertions — Pass.


### Evidence — TC-OBJ-085 dan TC-OBJ-086

- CI #932: PHP 8.2/8.4 masing-masing **114 tests / 650 assertions — Pass** untuk Boolean renderer.
- CI #933: PHP 8.2/8.4 masing-masing **117 tests / 670 assertions — Pass** untuk tipe visualisasi Grafik.
- Grafik interaktif lulus production build CI; browser visual/responsive acceptance dan deployment hosting masih belum diverifikasi.


### Rekonsiliasi jumlah Test Case Register — 26 Desember 2026

- Pemeriksaan ulang seluruh baris skenario unik pada `docs/testing/TEST-CASE-REGISTER.md` menemukan **148 skenario**, bukan 112 sebagaimana angka ringkas yang sebelumnya tercatat pada Master.
- Angka Master dikoreksi menjadi 148. Tidak ada test case yang dihapus atau digabung; seluruh ID unik.
- Header register diperbarui agar tidak menyatakan seluruh test masih Not Ready ketika sebagian sudah memiliki bukti automated Pass.


### Tahap 2 — FAQ public empty state

- Renderer FAQ menampilkan empty state jika tidak ada pertanyaan valid; item kosong tidak menghasilkan markup details/summary.
- TC-OBJ-087 menguji kondisi tersebut. CI #937 PHP 8.2/8.4 masing-masing **118 tests / 672 assertions — Pass**.


### Evidence — TC-OBJ-087 FAQ empty state

- CI #937 PHP 8.2 dan PHP 8.4 masing-masing **118 tests / 672 assertions — Pass**.
- Automated renderer contract Pass; browser acceptance tetap terbuka.

### Security/dependency gate — Embed HTML, Grafik, Statistik

- Embed HTML sanitizer inline tidak menggantikan persyaratan isolated asset/origin pada Technical Standards. Embed HTML Bridge + sandbox/CSP terpisah tetap wajib sebelum acceptance keamanan.
- Chart.js 4.6.4, CountUp.js 2.10.1, dan Vite 8.4.6 telah dipin dengan npm lockfile dan production build CI. Grafik interaktif dan animasi angka Statistik sudah tersedia pada source/build; browser dan hosting acceptance tetap terbuka.
- Statistik number_format belum memiliki aturan enum/locale yang disetujui; jangan mengarang format.


### Tahap 2 — Video Gallery provider allowlist (source implemented; playback pending)

- Pengelola memilih provider YouTube, Google Drive, atau URL eksternal.
- Validator menolak provider tak dikenal dan memeriksa host YouTube/Drive; URL eksternal tetap melalui safe URL validation.
- Renderer menampilkan tautan dengan label provider; tidak mengklaim playback/player otomatis.
- Konfigurasi lama tanpa provider dinormalisasi sebagai external.
- TC-OBJ-088 mencakup validator, workspace, dan renderer. CI #943 PHP 8.2/8.4 masing-masing **121 tests / 694 assertions — Pass**.


### Evidence — TC-OBJ-088 Video Gallery provider validation

- CI #941 PHP 8.2 dan PHP 8.4 masing-masing **121 tests / 691 assertions — Pass**.
- Automated provider validation Pass; player integration dan browser acceptance tetap terbuka.


### Evidence tambahan — TC-OBJ-088 legacy provider

- CI #943 PHP 8.2/8.4 masing-masing **121 tests / 694 assertions — Pass** untuk default provider legacy dan penolakan provider non-string.


### Tahap 2 — Empty state publik lintas Object

- PublicObjectRenderer kini menampilkan pesan empty state sesuai tipe ketika tidak ada konten/aksi valid yang dirender, bukan section kosong.
- FAQ mempertahankan pesan khusus yang diuji terpisah; TC-OBJ-089 menguji 13 tipe lainnya.
- CI #945 PHP 8.2/8.4 masing-masing **122 tests / 720 assertions — Pass**.


### Evidence — TC-OBJ-089 public empty states

- CI #945 PHP 8.2 dan PHP 8.4 masing-masing **122 tests / 720 assertions — Pass**.
- Automated empty-state renderer contracts Pass; browser verification tetap diperlukan.


### Tahap 2 — Testimoni: Ditampilkan/Disembunyikan

- Item Testimoni memiliki enum visibility `visible`/`hidden`; validator memeriksa tipe dan enum.
- Renderer menekan item hidden; legacy tanpa visibility tetap visible agar kompatibel dengan data yang sebelumnya telah dipublikasikan.
- UI menyertakan pengingat izin publikasi. Tidak ditambahkan form publik atau workflow moderasi berjenjang.
- TC-OBJ-090 menguji validator, workspace, dan renderer. CI #951 PHP 8.2/8.4 masing-masing **125 tests / 731 assertions — Pass**.


### Evidence — TC-OBJ-090 Testimoni visibility

- CI #951 PHP 8.2 dan PHP 8.4 masing-masing **125 tests / 731 assertions — Pass**.
- Automated validator/workspace/renderer contracts Pass; browser dan owner acceptance masih terbuka.


### Tahap 2 — Google Drive Album Viewer link

- Item foto menyediakan `viewer_url` opsional yang hanya menerima host Google Drive; `image_url` tetap menjadi sumber gambar.
- Renderer membuka viewer pada tab baru dengan `noopener noreferrer`. Konfigurasi legacy tanpa viewer URL fallback ke image URL.
- Ini memenuhi navigasi viewer berbasis URL, bukan integrasi API atau sinkronisasi folder. TC-OBJ-091 menguji validator, workspace, dan renderer. CI #955 PHP 8.2/8.4 masing-masing **128 tests / 740 assertions — Pass**.


### Evidence — TC-OBJ-091 Google Drive Album Viewer link

- CI #955 PHP 8.2 dan PHP 8.4 masing-masing **128 tests / 740 assertions — Pass**.
- Automated viewer-link contract Pass; verifikasi browser dengan akun/berkas Drive nyata tetap terbuka.


### Evidence rekonsiliasi TC-OBJ-040–051 dan TC-OBJ-080

- Seluruh automated workspace/validator/sanitizer/empty-state contracts yang dirujuk pada skenario tersebut lulus pada CI #956: PHP 8.2/8.4 masing-masing **128 tests / 740 assertions**.
- TC-OBJ-057 tetap terbuka untuk browser accessibility, responsive, dan keyboard verification.


### Snapshot evidence register — 26 Desember 2026

- Snapshot sebelumnya 153 skenario telah diperbarui. Register terbaru berisi 160 skenario: 71 Pass, 1 Not Run, 88 Not Ready. CI #981: PHP 8.2/8.4 masing-masing 135 tests / 775 assertions — Pass.
- TC-OBJ-057 tetap membutuhkan browser verification; Not Ready lainnya membutuhkan implementasi/integrasi/E2E/operasional.
- CI #957 PHP 8.2/8.4 masing-masing 128 tests / 740 assertions — Pass.


### Tahap 2 — Card Collection image destination link

- Gambar kartu ditautkan ke URL tujuan aman bila tersedia; alt text dan accessible label memakai judul kartu.
- Tautan teks yang sudah ada dipertahankan. TC-OBJ-092 menguji renderer. CI #957 PHP 8.2/8.4 masing-masing **128 tests / 740 assertions — Pass**.


### Tahap 2 — Grafik finite numeric validation

- Validator seri Grafik kini mensyaratkan angka finite dan menolak INF, -INF, NAN, serta overflow.
- TC-OBJ-093 mengunci perilaku tersebut. CI #961 PHP 8.2/8.4 masing-masing **130 tests / 752 assertions — Pass**.


### Evidence — TC-OBJ-093 Grafik finite numeric validation

- CI #961 PHP 8.2 dan PHP 8.4 masing-masing **130 tests / 752 assertions — Pass**.


### Tahap 2 — Google Drive Album renderer host allowlist

- Renderer memvalidasi ulang URL folder dan viewer dengan allowlist host Drive/Docs; URL legacy dari host lain tidak dirender.
- Viewer invalid fallback ke image URL aman. TC-OBJ-094 mengunci perilaku; CI #966 PHP 8.2/8.4 masing-masing **131 tests / 755 assertions — Pass**.


### Evidence — TC-OBJ-094 Google Drive Album renderer host allowlist

- CI #964 PHP 8.2 dan PHP 8.4 masing-masing **131 tests / 755 assertions — Pass**.


### Evidence — TC-OBJ-094 Google Drive Album host allowlist

- CI #966 PHP 8.2 dan PHP 8.4 masing-masing **131 tests / 755 assertions — Pass**.


### Tahap 2 — Video Gallery renderer provider allowlist

- Renderer memeriksa ulang host URL berdasarkan provider, termasuk konfigurasi legacy yang tidak melalui validator saat save.
- TC-OBJ-095 mengunci YouTube, Google Drive, external, dan provider tak dikenal; CI #968 PHP 8.2/8.4 masing-masing **132 tests / 759 assertions — Pass**.


### Evidence — TC-OBJ-095 Video Gallery renderer provider host allowlist

- CI #968 PHP 8.2 dan PHP 8.4 masing-masing **132 tests / 759 assertions — Pass**.


### Tahap 2 — Grafik renderer finite value check

- Public renderer mengosongkan nilai seri legacy non-finite/malformed, sejalan dengan validator.
- TC-OBJ-096 mengunci fallback tabel aksesibel; CI #972 PHP 8.2/8.4 masing-masing **133 tests / 763 assertions — Pass**.


### Evidence — TC-OBJ-096 Grafik renderer finite fallback

- CI #972 PHP 8.2 dan PHP 8.4 masing-masing **133 tests / 763 assertions — Pass**.


### Status integrasi provider dan embed — rekonsiliasi 26 Desember 2026

- Google Drive Album: URL Viewer per foto dan renderer host allowlist tersedia; folder sync/API belum ada.
- Video Gallery: provider allowlist, host validation, YouTube privacy-enhanced player, Google Drive preview, dan thumbnail opsional tersedia; external provider tetap link-only. Browser playback/provider acceptance masih terbuka.
- Embed HTML: sanitizer tersedia, tetapi inline origin aplikasi belum memenuhi isolated origin/Embed HTML Bridge/sandbox/CSP.
- Automated CI tidak menggantikan browser/provider acceptance.


### Tahap 2 — Document Library renderer defensive scalar handling

- Public renderer mengabaikan field non-scalar dari konfigurasi legacy pada koleksi; nilai valid tetap dirender.
- TC-OBJ-097 mengunci perilaku untuk judul, deskripsi, URL, dan gambar; CI #977 PHP 8.2/8.4 masing-masing **134 tests / 767 assertions — Pass**.


### Evidence — TC-OBJ-097 Document Library malformed legacy fields

- CI #977 PHP 8.2 dan PHP 8.4 masing-masing **134 tests / 767 assertions — Pass**.


### Tahap 2 — Public renderer defensive scalar handling across Object types

- Konversi nilai scalar dipusatkan pada helper renderer; field array/object dari konfigurasi lama tidak dikonversi ke string.
- Regression test lintas tipe mengunci tidak adanya output "Array" dan mempertahankan item scalar valid. TC-OBJ-098; CI #981 PHP 8.2/8.4 masing-masing **135 tests / 775 assertions — Pass**.


### Evidence — TC-OBJ-098 public renderer scalar safety

- CI #981 PHP 8.2 dan PHP 8.4 masing-masing **135 tests / 775 assertions — Pass**.


### Tahap 2 — Document Library accessible link labels

- Tautan dokumen memiliki aria-label berbasis judul, dengan fallback untuk item tanpa judul.
- TC-OBJ-099 mengunci perilaku aksesibilitas; CI #985 PHP 8.2/8.4 masing-masing **136 tests / 779 assertions — Pass**.


### Evidence — TC-OBJ-099 Document Library accessible link labels

- CI #985 PHP 8.2 dan PHP 8.4 masing-masing **136 tests / 779 assertions — Pass**.


### Tahap 2 — Video Gallery accessible link labels

- Tautan video diberi accessible label berbasis judul dan provider; item tanpa judul memakai label provider.
- TC-OBJ-100 mengunci perilaku ini; CI #987 PHP 8.2/8.4 masing-masing **137 tests / 783 assertions — Pass**.


### Evidence — TC-OBJ-100 Video Gallery accessible link labels

- CI #987 PHP 8.2 dan PHP 8.4 masing-masing **137 tests / 783 assertions — Pass**.


### Tahap 2 — Announcement accessible link labels

- Link pengumuman memiliki accessible label berdasarkan judul/tanggal dengan fallback.
- TC-OBJ-101 mengunci perilaku; CI #989 PHP 8.2/8.4 masing-masing **137 tests / 783 assertions — Pass**.


### Evidence — TC-OBJ-101 Announcement accessible link labels

- CI #989 PHP 8.2 dan PHP 8.4 masing-masing **137 tests / 783 assertions — Pass**.


### Tahap 2 — Embed Internal accessible link labels

- Link Embed Internal memiliki accessible label berdasarkan judul konfigurasi dengan fallback.
- TC-OBJ-102 mengunci perilaku tanpa mengubah kontrak URL; CI #993 PHP 8.2/8.4 masing-masing **139 tests / 790 assertions — Pass**.


### Evidence — TC-OBJ-102 Embed Internal accessible link label

- CI #993 PHP 8.2 dan PHP 8.4 masing-masing **139 tests / 790 assertions — Pass**.


### Tahap 2 — Card Collection accessible link labels

- Link kartu diberi accessible label berbasis judul dan fallback.
- TC-OBJ-103 mengunci perilaku untuk tautan gambar dan tautan teks; CI #1010 PHP 8.2/8.4 masing-masing **141 tests / 814 assertions — Pass**.


### Evidence — TC-OBJ-103 Card Collection accessible link labels

- CI #996 PHP 8.2 dan PHP 8.4 masing-masing **140 tests / 793 assertions — Pass**.


### Tahap 2 — Embed HTML sanitizer regression coverage

- TC-OBJ-104 menguji stripping event handler/unsafe URL dan preservasi HTTPS link aman.
- Automated sanitizer test tidak menutup kebutuhan isolated origin/Bridge/sandbox/CSP; CI #999 PHP 8.2/8.4 masing-masing **140 tests / 798 assertions — Pass**.


### Evidence — TC-OBJ-104 Embed HTML sanitizer regression coverage

- CI #999 PHP 8.2 dan PHP 8.4 masing-masing **140 tests / 798 assertions — Pass**.
- Isolated origin/Bridge/sandbox/CSP tetap terbuka.


### Tahap 2 — Public renderer unsafe legacy links

- TC-OBJ-105 mengunci defense-in-depth safe URL pada Document Library, Announcement, Card Collection, dan Embed Internal.
- Skema javascript/data dan protocol-relative URL tidak boleh menghasilkan link publik; CI #1005 PHP 8.2/8.4 masing-masing **141 tests / 814 assertions — Pass**.


### Evidence — TC-OBJ-105 public renderer unsafe legacy links

- CI #1005 PHP 8.2 dan PHP 8.4 masing-masing **141 tests / 814 assertions — Pass**.


### Tahap 2 — Card Collection image/text accessible label consistency

- Label link gambar dan teks menggunakan pola yang sama. TC-OBJ-103 diperluas; CI #1010 PHP 8.2/8.4 masing-masing **141 tests / 814 assertions — Pass**.


### Evidence — TC-OBJ-103 Card Collection accessible label consistency

- CI #1010 PHP 8.2 dan PHP 8.4 masing-masing **141 tests / 814 assertions — Pass**.
- CI #1008/#1009 failure berasal dari assertion lama yang belum disesuaikan; telah diperbaiki.


### Infrastructure gate — Media Library and Embed HTML Bridge (26 Desember 2026)

- Source tree main tidak memiliki Media module/controller/model, Storage Adapter, Media Asset route, Embed HTML Bridge, atau frontend build scaffold.
- Migration folder hanya .gitkeep; tidak ada schema Media yang boleh diasumsikan.
- Document Library upload dan Embed Internal HTML-file handling tetap blocked sampai kontrak Storage Adapter, DB metadata/ACL, safe delivery, retention/cleanup, serta approval tersedia.
- Embed HTML isolated-origin Bridge/sandbox/CSP juga memerlukan deployment/origin contract. Sanitizer tests tidak memenuhi syarat isolasi.


### Tahap 2 — Video Gallery malformed legacy URL guard

- Validator memeriksa host provider hanya terhadap nilai scalar video_url; malformed non-scalar tetap menghasilkan validation error tanpa warning.
- TC-OBJ-106 ditambahkan; CI #1013 PHP 8.2/8.4 masing-masing **141 tests / 816 assertions — Pass**.


### Evidence — TC-OBJ-106 Video Gallery malformed legacy URL guard

- CI #1013 PHP 8.2 dan PHP 8.4 masing-masing **141 tests / 816 assertions — Pass**.


### Tahap 2 — Calendar malformed legacy scalar guard

- TC-OBJ-107 mengunci penanganan non-scalar pada timezone/date/end/title tanpa warning konversi.
- CI #1016 PHP 8.2/8.4 masing-masing **142 tests / 821 assertions — Pass**.


### Evidence — TC-OBJ-107 Calendar malformed legacy scalar guard

- CI #1016 PHP 8.2 dan PHP 8.4 masing-masing **142 tests / 821 assertions — Pass**.


### Tahap 2 — Google Drive Album malformed legacy URL guard

- TC-OBJ-108 mengunci penanganan non-scalar folder_url/viewer_url; pemeriksaan host hanya berjalan pada scalar URL.
- CI #1019 PHP 8.2/8.4 masing-masing **143 tests / 824 assertions — Pass**.


### Evidence — TC-OBJ-108 Google Drive Album malformed legacy URL guard

- CI #1019 PHP 8.2 dan PHP 8.4 masing-masing **143 tests / 824 assertions — Pass**.


### Tahap 2 — Embed Internal malformed URL guard

- TC-OBJ-109 mengunci penolakan URL non-scalar sebelum parsing path/HTTPS.
- CI #1022 PHP 8.2/8.4 masing-masing **144 tests / 826 assertions — Pass**.


### Evidence — TC-OBJ-109 Embed Internal malformed URL guard

- CI #1022 PHP 8.2 dan PHP 8.4 masing-masing **144 tests / 826 assertions — Pass**.


### Tahap 2 — Embed HTML malformed content guard

- TC-OBJ-110 mengunci penolakan konten HTML non-scalar sebelum pemeriksaan panjang/isi.
- CI #1026 PHP 8.2/8.4 masing-masing **145 tests / 828 assertions — Pass**.


### Tahap 2 — Chart / Announcement malformed scalar guard

- TC-OBJ-111 mengunci penanganan non-scalar pada chart_type, nama seri, dan tanggal Pengumuman.
- CI #1028 PHP 8.2/8.4 masing-masing **146 tests / 833 assertions — Pass**.


### Evidence — scalar validation follow-up (TC-OBJ-107–111)

- TC-OBJ-107–110 memiliki evidence CI pass: #1016, #1019, #1027, dan #1026 pada PHP 8.2/8.4.
- TC-OBJ-111 (Chart/Announcement) Pass pada CI #1028.


### Evidence — TC-OBJ-111 Chart / Announcement malformed scalar guard

- CI #1028 PHP 8.2 dan PHP 8.4 masing-masing **146 tests / 833 assertions — Pass**.


### Tahap 2 — Datatable malformed legacy column scalar guard

- TC-OBJ-112 mengunci safe normalization untuk key/label/type non-scalar dan mempertahankan key fallback yang deterministik.
- CI #1033 PHP 8.2/8.4 masing-masing **147 tests / 837 assertions — Pass**.


### Evidence — TC-OBJ-112 Datatable malformed legacy column scalar guard

- CI #1033 PHP 8.2 dan PHP 8.4 masing-masing **147 tests / 837 assertions — Pass**.
- Perbaikan setelah failure #1031/#1032 diverifikasi ulang pada kedua runtime.


### Tahap 2 — Datatable malformed legacy Boolean display

- TC-OBJ-113 mengunci agar nilai malformed/non-scalar tidak salah disajikan sebagai Boolean false; CI #1044 lulus PHP 8.2/8.4 masing-masing 148 tests / 840 assertions.


### Evidence — TC-OBJ-113 Datatable defensive Boolean rendering

- CI #1044 PHP 8.2 dan PHP 8.4 masing-masing **148 tests / 840 assertions — Pass**.


### TC-OBJ-012 — workspace type split

- Kontrak 3 jenis one-step dan 11 jenis two-step lulus pada CI #1044 (PHP 8.2/8.4: 148 tests / 840 assertions).
- E2E browser tetap belum dinyatakan lulus.


### Tahap 2 — Grafik accessible fallback caption

- Renderer menambahkan `caption` deskriptif pada tabel fallback Grafik.
- TC-OBJ-114 ditambahkan; CI PHP 8.2/8.4 menunggu.


### Evidence — TC-OBJ-114 Grafik accessible fallback caption

- CI #1048 PHP 8.2 dan PHP 8.4 masing-masing **149 tests / 842 assertions — Pass**.


### Tahap 2 — Datatable accessible table caption

- Renderer menambahkan caption deskriptif pada tabel Datatable tanpa mengubah schema data.
- TC-OBJ-115 ditambahkan; CI PHP 8.2/8.4 menunggu.


### Evidence — TC-OBJ-115 Datatable accessible caption

- CI #1051 PHP 8.2 dan PHP 8.4 masing-masing **150 tests / 844 assertions — Pass**.


### Tahap 2 — Datatable malformed legacy row empty state

- Renderer memfilter row non-array sebelum evaluasi empty state agar data corrupt tidak menghasilkan tabel tanpa baris.
- TC-OBJ-116 ditambahkan; CI PHP 8.2/8.4 menunggu.


### Evidence — TC-OBJ-116 Datatable malformed legacy row empty state

- CI #1054 PHP 8.2 dan PHP 8.4 masing-masing **151 tests / 846 assertions — Pass**.


### Tahap 2 — Grafik malformed legacy series empty state

- Renderer tidak lagi membuat tabel fallback tanpa kolom seri valid ketika konfigurasi legacy berisi entri seri malformed.
- TC-OBJ-117 ditambahkan; CI PHP 8.2/8.4 menunggu.


### Evidence — TC-OBJ-117 Grafik malformed legacy series

- CI #1058 PHP 8.2 dan PHP 8.4 masing-masing **152 tests / 848 assertions — Pass**.


### Tahap 2 — Datatable malformed legacy column definitions

- Renderer memfilter definisi kolom legacy yang tidak memenuhi bentuk minimum untuk key dan label.
- TC-OBJ-118 ditambahkan; CI PHP 8.2/8.4 menunggu.


### Evidence — TC-OBJ-118 Datatable malformed legacy column definitions

- CI #1061 PHP 8.2 dan PHP 8.4 masing-masing **153 tests / 850 assertions — Pass**.


### Tahap 2 — Grafik malformed legacy category and series filtering

- Renderer memfilter kategori dan seri malformed sebelum membangun tabel fallback.
- Indeks label dipertahankan agar nilai kategori tidak bergeser saat filtering.
- TC-OBJ-119 ditambahkan; CI PHP 8.2/8.4 menunggu.


### Evidence — TC-OBJ-119 Grafik malformed legacy category and series filtering

- CI #1065 PHP 8.2 dan PHP 8.4 masing-masing **154 tests / 855 assertions — Pass**.


### Tahap 2 — Grafik legacy category/series shape alignment

- Public renderer memfilter label malformed sambil mempertahankan key indeks dan hanya menerima seri dengan nama valid serta data list.
- Bentuk data seri list selaras dengan validator server-side; seri associative/non-list tidak ditampilkan.
- TC-OBJ-119 mencakup kategori malformed di tengah daftar, seri tanpa nama/data, dan seri dengan data non-list.
- Follow-up pada commit `7aaa5f5b4e3fc279f55a77a199ffad6913a5b0d4`; CI #1068 menunggu.


### Evidence — TC-OBJ-119 follow-up legacy shape alignment

- CI #1068 PHP 8.2 dan PHP 8.4 masing-masing **154 tests / 856 assertions — Pass**.


### Tahap 2 — Video Gallery provider embeds

- Renderer membuat iframe YouTube privacy-enhanced hanya dari URL/ID yang tervalidasi.
- Renderer membuat Google Drive preview hanya dari URL Drive/Docs allowlist dengan file ID yang dikenali.
- Provider external tetap link-only; URL malformed tidak menghasilkan iframe. Link tetap disediakan.
- TC-OBJ-120 lulus CI #1071: PHP 8.2/8.4 masing-masing 156 tests / 865 assertions.
- Acceptance browser dan verifikasi akses sharing/provider belum selesai.


### Tahap 2 — Video Gallery thumbnail metadata

- Field `image_url` opsional ditambahkan pada workspace Video Gallery.
- Validator memeriksa URL aman; renderer menampilkan thumbnail dengan alt text dan lazy loading.
- TC-OBJ-121 lulus CI #1074 PHP 8.2/8.4 masing-masing 158 tests / 870 assertions.
- CI #1073 gagal pada tiga assertion workspace yang stale setelah perubahan; assertion diperbarui dan #1074 lulus.


### Tahap 2 — Video Gallery responsive embed presentation

- Public page menambahkan wrapper aspect-ratio 16:9, iframe fluid, serta image max-width 100%/height auto.
- TC-OBJ-122 lulus CI #1076 pada PHP 8.2/8.4 masing-masing 159 tests / 873 assertions.
- Desktop/mobile visual acceptance masih terbuka.


### Tahap 2 — Testimoni: foto opsional

- Mengikuti kebutuhan unit 13 Object pada remediation plan: nama/atribusi dan foto bersifat opsional; publikasi identitas/foto/isi memerlukan izin pengelola.
- Workspace menambahkan field foto opsional. Validator memeriksa URL aman. Renderer menampilkan foto hanya untuk testimoni visible, dengan lazy loading dan alt text berbasis atribusi.
- TC-OBJ-123 lulus CI #1079 pada PHP 8.2/8.4: masing-masing 162 tests / 881 assertions.
- Acceptance consent, hak penggunaan foto, responsive, dan browser tetap terbuka.


### Tahap 2 — Card Collection: URL safety regression

- Menambah regression test validasi URL gambar dan tujuan kartu yang opsional.
- Memastikan renderer menghilangkan gambar/tautan dengan URL tidak aman tanpa membuang teks kartu yang valid.
- TC-OBJ-124 lulus CI #1081 pada PHP 8.2/8.4: masing-masing 165 tests / 894 assertions.
- Layout options masih menunggu enum/aturan yang disetujui; Media Library reference belum terintegrasi. Browser acceptance tetap terbuka.


### Tahap 2 — Card Collection: responsive public rendering

- Implementasi renderer membungkus kartu dalam CSS grid responsif, dengan kolom adaptif, jarak antar-kartu, dan gambar 16:9.
- Empty state tetap tersedia saat koleksi kosong/tidak memiliki item valid.
- TC-OBJ-125 lulus CI #1085 PHP 8.2/8.4: masing-masing 167 tests / 898 assertions.
- Opsi layout terkonfigurasi dan Media Library integration belum selesai; browser/responsive acceptance aktual masih wajib.


### Tahap 2 — Testimoni: responsive public presentation

- Implementasi public renderer menampilkan item visible dalam horizontal scroller responsif, keyboard-focusable, dengan CSS scroll snap dan reduced-motion fallback.
- Item hidden tetap tidak ditampilkan; empty state tetap tampil ketika daftar visible kosong.
- TC-OBJ-126 lulus CI #1087 PHP 8.2/8.4: masing-masing 168 tests / 902 assertions.
- Browser visual acceptance dan keputusan dependency Swiper.js tetap terbuka.


### Tahap 2 — Google Drive Album: responsive manual photo grid

- Public renderer menampilkan foto manual dalam responsive grid dengan crop 4:3, caption, dan tautan viewer.
- Tautan folder tetap terpisah; tidak ada klaim sinkronisasi otomatis.
- TC-OBJ-127 lulus CI #1089 PHP 8.2/8.4: masing-masing 169 tests / 906 assertions.
- Google Drive API/folder synchronization dan browser acceptance masih terbuka.


### Tahap 2 — Grafik interaktif: Vite + Chart.js (26 Desember 2026)

- Menambahkan Vite 8.4.6, Chart.js 4.6.4, dan package-lock exact; Node build runtime 22.16.0.
- Public renderer menyediakan canvas aksesibel plus tabel; modul JS memetakan tabel ke Bar, Line, Pie, dan Doughnut.
- Pie/Doughnut memvisualisasikan seri pertama jika beberapa seri tersedia; tabel lengkap tidak dipangkas.
- Public page memuat entry JS dari manifest lokal yang telah divalidasi path-nya; bila manifest/build tidak tersedia, tabel fallback tetap tampil.
- CI #1094: PHP 8.2/8.4 masing-masing 171 tests / 913 assertions — Pass; npm ci, npm audit high+ (0 vulnerabilities), dan npm run build — Pass.
- Browser visual acceptance dan deployment build di hosting tetap wajib.


### Tahap 2 — Statistik: animasi metrik CountUp.js dan lazy loading (26 Desember 2026)

- CountUp.js 2.10.1 dipin sebagai dependency lokal.
- Nilai numerik tetap dirender server-side; CountUp hanya meningkatkan presentasi bila chunk tersedia.
- Library dimuat secara dinamis hanya jika halaman memiliki metrik numerik; prefers-reduced-motion menonaktifkan animasi.
- TC-OBJ-129 lulus CI #1101: PHP 8.2/8.4 masing-masing 173 tests / 921 assertions; npm audit high+ 0 vulnerabilities dan Vite production build Pass.
- number_format belum diterapkan karena enum/locale/rounding rules belum disetujui; browser visual acceptance dan hosting deployment tetap terbuka.
- Chart.js juga diubah menjadi dynamic import sehingga halaman tanpa grafik tidak mengunduh library grafik.


### Tahap 2 — Video Gallery: least-privilege iframe permissions (26 Desember 2026)

- Regression test memastikan provider iframe hanya memperoleh izin encrypted-media dan picture-in-picture.
- Iframe tetap lazy-loaded dan memakai strict-origin-when-cross-origin referrer policy; izin autoplay, kamera, mikrofon, geolocation, dan clipboard tidak diberikan.
- TC-OBJ-130 lulus CI #1104: PHP 8.2/8.4 masing-masing 174 tests / 928 assertions; frontend audit dan build Pass.
- Ini adalah automated source/contract evidence; browser playback/provider acceptance tetap terbuka.


### Decision gate — Media Library dan Embed HTML Bridge (26 Desember 2026)

- ADR-023 dan ADR-024 ditambahkan sebagai proposal implementasi, bukan keputusan yang dianggap telah disetujui.
- ADR-023 merinci kontrak yang perlu diputuskan untuk Storage Adapter, metadata, visibility/ACL, referensi Media, upload security, delivery, retention, backup, dan relasi Trash/purge.
- ADR-024 merinci kebutuhan origin HTTPS terpisah, cookie isolation, child/parent CSP, iframe sandbox, deployment DNS/TLS, dan kompatibilitas konten lama.
- Tidak ada schema, SQL, upload route, storage path, atau Embed HTML Bridge yang dibuat sebelum keputusan pemilik dan approval SQL yang diwajibkan.


### Evidence — ADR decision gate dan status register (26 Desember 2026)

- CI #1106 pada commit proposal ADR-023/ADR-024 selesai sukses: job PHPUnit PHP 8.2, PHPUnit PHP 8.4, serta frontend audit/production build seluruhnya Pass.
- Rekonsiliasi Test Case Register menemukan 192 ID unik: 104 Pass, 1 Not Run, 87 Not Ready. Snapshot ringkasan awal Master diselaraskan.
- ADR-023 dan ADR-024 tetap Proposed; tidak ada schema/SQL, upload route, Storage Adapter, atau Embed HTML Bridge yang dibuat sebelum keputusan/approval terkait.
- Browser, MariaDB, hosting deployment, dan owner acceptance tidak digantikan oleh CI.


### Tahap 2 — Testimoni dan Card Collection: dependency review

- Audit source/package memastikan tidak ada penggunaan/import Swiper.js. Testimoni memakai native CSS horizontal scroller/scroll-snap; Card Collection memakai responsive CSS grid.
- DEP-017 dan pemetaan dependency diperbarui; Swiper.js tidak diperlukan/dipasang pada V1 (ADR-025). Tidak ada perubahan perilaku produk atau dependency lockfile.
- TC-OBJ-126 tetap automated evidence; browser visual, keyboard, dan responsive acceptance belum selesai.


### Evidence — dependency review dan status OA-01–OA-07

- CI #1108: PHP 8.2, PHP 8.4, frontend audit, dan production build seluruhnya Pass setelah ADR-025/DEP-017 diperbarui.
- CI #1109: seluruh job yang sama Pass setelah status Object Authoring Specification diselaraskan dengan implementasi/evidence aktual.
- Browser acceptance dan integration tests aktual pada MariaDB tetap merupakan gate terpisah.
