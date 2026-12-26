# Object Authoring Specification — CMS LT

**Versi:** 1.0.0 | **Tanggal:** 25 Desember 2026  
**Status:** Baseline desain V1 disetujui pemilik; OA-01–OA-07 telah diimplementasikan pada source dan automated CI. Browser, MariaDB, provider, serta owner acceptance tetap terbuka sesuai test case.  
**Cakupan:** pola authoring, konfigurasi, pengelolaan data, validasi, preview, dan pemeliharaan 14 jenis Object.

## 1. Tujuan dan prinsip

Memisahkan pengaturan Object dari pekerjaan mengelola konten/item ketika keduanya memiliki kebutuhan berbeda. Pola ditentukan karakteristik data, bukan keseragaman UI. Semua Object tetap satu Object Instance reusable dengan lifecycle Draft/Aktif/Nonaktif. Step bukan Object, Page, atau status bisnis baru.

## 2. Matriks pola authoring

| No. | Jenis Object | Pola | Tahap 1 | Tahap 2 |
|---:|---|---|---|---|
| 1 | CTA Button | 1 Step | Konfigurasi tombol | — |
| 2 | Datatable | 2 Step | Identitas, tampilan, definisi kolom | Kelola baris data |
| 3 | Grafik | 2 Step | Identitas, tipe/opsi grafik, struktur kategori dan seri | Kelola label kategori dan nilai seri |
| 4 | Statistik | 2 Step | Identitas, format, satuan, definisi/sumber metrik | Kelola nilai dan item metrik |
| 5 | Kalender | 2 Step | Identitas, tampilan, zona waktu dan preferensi kalender | Kelola agenda/event |
| 6 | Album Foto Google Drive | 2 Step | Identitas, referensi folder/sumber, opsi tampilan | Kelola item foto/metadata galeri |
| 7 | Embed Internal | 1 Step | URL internal dan opsi tampilan | — |
| 8 | Embed HTML | 1 Step | Konten HTML dan opsi penyajian | — |
| 9 | FAQ / Tanya Jawab | 2 Step | Identitas dan opsi tampilan FAQ | Kelola pertanyaan/jawaban |
| 10 | Document Library | 2 Step | Identitas dan opsi tampilan pustaka | Kelola dokumen, metadata, dan tautan/file |
| 11 | Video / Video Gallery | 2 Step | Identitas dan opsi tampilan galeri | Kelola video, metadata, dan urutan |
| 12 | Pengumuman | 2 Step | Identitas dan opsi tampilan daftar | Kelola item pengumuman |
| 13 | Testimoni / Ulasan | 2 Step | Identitas dan opsi tampilan | Kelola item testimoni |
| 14 | Card Collection | 2 Step | Identitas dan opsi tampilan koleksi | Kelola kartu |

**Ringkasan: 3 jenis 1 Step dan 11 jenis 2 Step.**

## 3. Definisi Step

### 3.1 One-step authoring

Satu layar/form menyimpan semua field yang diperlukan. Berlaku untuk CTA Button, Embed Internal, dan Embed HTML. Field umum (nama instance, judul tampilan, deskripsi bila relevan) berada bersama konfigurasi spesifik.

### 3.2 Two-step authoring

Dua ruang kerja yang terhubung pada satu instance:

- **Tahap 1 — Pengaturan Object:** nama/identitas, judul, deskripsi, opsi tampilan, sumber, struktur, dan definisi yang relatif stabil.
- **Tahap 2 — Kelola Data:** CRUD item/record individual, pengurutan, dan aksi relevan untuk jenis data.

Untuk instance baru, Tahap 1 menyimpan instance Draft terlebih dahulu. Setelah berhasil, pengelola diarahkan ke Tahap 2. Instance tidak otomatis Aktif dan tidak otomatis ditempatkan pada Page. Pengelola dapat kembali ke Tahap 1 tanpa kehilangan item yang telah disimpan. Untuk instance yang sudah ada, workspace menyediakan navigasi jelas antara Pengaturan dan Kelola Data dengan aksi simpan dan feedback terpisah.

## 4. Kontrak UX lintas jenis

1. Jangan meminta pengelola mengedit JSON mentah.
2. Pertahankan input saat validasi gagal; kegagalan simpan tidak boleh menghapus data lama atau input yang sedang diedit.
3. Aksi tambah/edit/hapus item berada di konteks daftar item; tidak mengharuskan pengelola mengulang konfigurasi.
4. Pengelolaan item mendukung urutan bila urutan memengaruhi presentasi.
5. Empty state menjelaskan bahwa belum ada item dan menyediakan aksi tambah; jangan memasukkan contoh produksi.
6. Konfirmasi diperlukan untuk penghapusan item dan perubahan struktur yang berpotensi menghilangkan atau mengubah pemetaan data.
7. Tampilkan indikator jumlah item bila berguna, status simpan, error, dan perubahan belum tersimpan.
8. Form responsif dan memiliki alternatif keyboard; jangan mengandalkan drag-and-drop saja.
9. Perubahan instance reusable menampilkan halaman terdampak sebelum mutasi konfigurasi maupun data.
10. Preview menggunakan konfigurasi dan data tersimpan; preview tidak mengubah lifecycle atau memasang Object ke Page.

## 5. Kontrak data dan penyimpanan

- Object Instance tetap pemilik konfigurasi dan data. Page Block hanya menyimpan referensi instance.
- Implementasi saat ini menyimpan konfigurasi dalam `object_instances.config_json`. Key harus kompatibel dengan `PublicObjectRenderer`.
- Tidak ada tabel per jenis Object yang otomatis dibuat hanya karena UI dipisah menjadi dua tahap.
- CRUD item pada implementasi JSON membaca konfigurasi tersimpan terbaru, memvalidasi payload, menerapkan perubahan pada key terkait, menaikkan `config_version`, dan menyimpan secara atomik.
- Mutasi dilindungi permission server-side, transaksi, optimistic concurrency/version check, dan Audit Event. Audit tidak mencatat payload pribadi atau secret secara penuh.
- Perubahan bersamaan tidak boleh menimpa konfigurasi/item lain. Konflik versi harus ditampilkan dan pengguna diminta memuat ulang/menggabungkan, bukan last-write-wins diam-diam.
- Batas ukuran, jumlah item, strategi pagination, dan pemisahan ke tabel relasional diputuskan berdasarkan pengukuran; jangan mengklaim pagination server-side bila seluruh data masih berada dalam satu JSON.
- Perubahan penyimpanan/schema wajib memiliki ADR, SQL langsung (bukan Migration/Seeder), strategi kompatibilitas data lama, backup/rollback, serta update ERD dan test.

## 6. Kontrak spesifik per jenis

### 6.1 CTA Button — 1 Step
Field: label, URL/tujuan, dan opsi tampilan. Validasi label wajib dan URL HTTPS atau path relatif satu-origin sesuai kebijakan. Tidak memerlukan koleksi item.

### 6.2 Datatable — 2 Step
Tahap 1: judul/deskripsi, definisi kolom (stable key dan label), urutan kolom, opsi tampilan tabel. Tahap 2: daftar baris; tambah/edit/hapus satu baris, dan urutkan bila bermakna. Nilai baris disimpan sebagai object berdasarkan stable key kolom, bukan string TAB yang bergantung urutan kolom.

Aturan perubahan kolom:
- Reorder kolom tidak mengubah pasangan nilai dengan key.
- Mengubah label tidak mengubah key.
- Mengubah/menghapus key yang sudah dipakai baris memerlukan pemetaan eksplisit atau penanganan data terdampak yang ditinjau dan dikonfirmasi.
- Validasi setiap baris terhadap definisi kolom dan tipe nilainya.
- Tabel publik memakai semantic table dan empty state jujur.

### 6.3 Grafik — 2 Step
Tahap 1: tipe/opsi visualisasi, judul, deskripsi, definisi kategori dan seri. Tahap 2: kelola label kategori dan nilai setiap seri. Jumlah nilai harus konsisten dengan kategori; nilai numerik divalidasi. Public renderer menyediakan canvas aksesibel dan tabel fallback. Chart.js 4.6.4 dibundel lokal oleh Vite 8.4.6. Bar/Line memakai seluruh seri; Pie/Doughnut menampilkan seri pertama ketika input multi-seri, sementara tabel tetap memuat semua seri.

### 6.4 Statistik — 2 Step
Tahap 1: format angka, satuan, label, definisi/sumber metrik. Tahap 2: kelola item metrik dan nilai aktualnya. Nilai numerik dirender server-side sebagai fallback dan dianimasikan dengan CountUp.js 2.10.1 yang dibundel lokal; library dimuat hanya bila metrik numerik ada dan animasi dihormati sesuai prefers-reduced-motion. Jangan menghasilkan angka otomatis atau data contoh. number_format masih tersimpan sebagai konfigurasi tetapi belum diterapkan karena enum/locale/rounding rules belum disetujui. Nilai harus memiliki sumber/definisi yang dapat dijelaskan.

### 6.5 Kalender — 2 Step
Tahap 1: preferensi tampilan, zona waktu, format tanggal. Tahap 2: CRUD agenda dengan judul, tanggal/waktu mulai-selesai, deskripsi, dan lokasi/tautan bila disepakati. Validasi rentang waktu dan zona waktu; recurrence di luar baseline sampai disetujui.

### 6.6 Album Foto Google Drive — 2 Step
Tahap 1: referensi folder/sumber dan opsi tampilan. Tahap 2: kelola foto/metadata/caption/urutan. Implementasi saat ini hanya URL folder dan URL gambar manual; jangan mengklaim sinkronisasi/API Google Drive sebelum integrasi dibangun dan diuji.

### 6.7 Embed Internal — 1 Step
Field URL/path internal dan opsi penyajian. Validasi same-origin/allowlist dan cegah open redirect/SSRF. Tidak memerlukan koleksi item.

### 6.8 Embed HTML — 1 Step
Editor konten HTML dan opsi penyajian dalam satu layar. Seluruh HTML wajib melewati sanitizer server-side; larang script, event handler, dan URL berbahaya.

### 6.9 FAQ — 2 Step
Tahap 1: judul/deskripsi dan opsi tampilan. Tahap 2: CRUD pertanyaan/jawaban, urutan, validasi field, dan empty state.

### 6.10 Document Library — 2 Step
Tahap 1: identitas pustaka dan opsi tampilan. Tahap 2: CRUD dokumen, judul, deskripsi, tipe, file/URL, ukuran/metadata, urutan. Upload mengikuti kontrak Media Library; tautan tidak otomatis berarti file tersimpan ke Media Library.

### 6.11 Video Gallery — 2 Step
Tahap 1: identitas dan opsi tampilan. Tahap 2: CRUD video, judul, deskripsi, provider, URL/video ID, thumbnail/metadata yang didukung, dan urutan. Provider wajib allowlist.

### 6.12 Pengumuman — 2 Step
Tahap 1: identitas dan opsi daftar/tampilan. Tahap 2: CRUD item pengumuman, judul, isi, tanggal, tautan terkait, dan status item sesuai lifecycle yang kelak disepakati. Penjadwalan otomatis belum termasuk.

### 6.13 Testimoni — 2 Step
Tahap 1: identitas dan opsi tampilan. Tahap 2: CRUD isi, atribusi/nama opsional, foto opsional melalui URL aman, urutan, dan status Ditampilkan/Disembunyikan. Pengelola wajib memastikan izin publikasi identitas, foto, dan isi sebelum ditampilkan. Jangan mengarang identitas atau testimoni.

### 6.14 Card Collection — 2 Step
Tahap 1: identitas dan opsi layout/tampilan koleksi. Tahap 2: CRUD kartu, judul, deskripsi, gambar opsional, tautan, dan urutan. Validasi URL dan referensi Media.

## 7. Validasi dan lifecycle

- Draft dapat disimpan bertahap selama konfigurasi minimum valid untuk penyimpanan.
- Aktivasi memvalidasi konfigurasi dan seluruh item sesuai kontrak jenis; konfigurasi tidak lengkap tidak dapat Aktif.
- Hanya Object Aktif dapat dipasang pada Page baru dan dirender publik.
- Perubahan data pada Object Aktif melalui pemeriksaan halaman terdampak dan konfirmasi; update atomik dan cache scope terkait diinvalidasi setelah commit.
- Kegagalan validasi/penyimpanan mempertahankan versi tersimpan sebelumnya.
- Trash/restore/purge tetap mengikuti Object lifecycle dan aturan relasi yang sudah ada.

## 8. Tahapan implementasi Object Authoring

1. **OA-01 — Kontrak dan validator:** schema per jenis, normalisasi, server-side validation, kompatibilitas config lama.
2. **OA-02 — Workspace authoring:** one-step dan two-step navigation, state, permission, unsaved handling.
3. **OA-03 — Datatable:** definisi kolom, grid CRUD baris, key mapping, concurrency.
4. **OA-04 — Data collections:** Grafik, Statistik, Kalender, FAQ, Pengumuman, Testimoni, Card Collection.
5. **OA-05 — External/content collections:** Album Foto Google Drive, Document Library, Video Gallery; integrasi provider tetap unit terpisah.
6. **OA-06 — Single-step objects:** CTA Button, Embed Internal, Embed HTML.
7. **OA-07 — Preview, renderer, audit, cache, accessibility, regression:** uji semua 14 jenis dan seluruh alur.

Urutan teknis dapat disesuaikan bila dependency aktual mengharuskan; perubahan urutan dicatat. Jangan mengerjakan integrasi provider sebagai bagian implisit dari UI collection.

## 9. Acceptance criteria

- Tepat 3 jenis memakai 1 Step dan 11 jenis memakai 2 Step sesuai matriks §2.
- Semua jenis mempunyai field terstruktur, tanpa editor JSON mentah.
- Two-step Object dapat dibuat, disimpan sebagai Draft, dibuka kembali, berpindah tahap, dan mengelola item tanpa kehilangan data.
- CRUD item tidak mengharuskan konfigurasi Object diisi ulang.
- Validasi dilakukan di browser untuk usability dan di server sebagai otoritas.
- Perubahan kolom Datatable menjaga pemetaan data atau meminta pemetaan eksplisit.
- Konflik update tidak menimpa perubahan pihak lain secara diam-diam.
- Aktivasi memvalidasi konfigurasi dan data; hanya Aktif yang dapat dipasang/render.
- Halaman terdampak, audit, transaksi, dan cache invalidation mengikuti kontrak reusable Object.
- Empty state tidak berisi data dummy.
- Seluruh alur keyboard dan responsive diuji; bukti dicatat per test case.

## 10. Batas dan isu lanjutan

Integrasi API Google Drive, sinkronisasi album, embed interaktif, chart library interaktif, recurring calendar, penjadwalan pengumuman, moderasi/consent testimoni, file upload khusus, dan pagination server-side untuk dataset besar bukan otomatis bagian pemisahan step. Perubahan dari JSON ke tabel relasional tidak boleh dilakukan tanpa ADR dan SQL langsung terpisah. Field rinci/provider allowlist/limit item dapat berkembang melalui versi spesifikasi dan test terkait.

## 11. Status implementasi OA-01

**Implemented in repository; automated CI Pass; local/browser verification pending.**

- Validator server-side: `app/Libraries/Objects/ObjectConfigValidator.php`.
- Integrasi penyimpanan Draft/edit dan aktivasi: `app/Controllers/Objects.php`.
- HTML Embed melewati `RichTextSanitizer` sebelum disimpan; hasil sanitasi divalidasi ulang ketika aktivasi.
- Konfigurasi Datatable lama dengan kolom `name`/scalar dan baris positional dinormalisasi ke stable key. Key tak dikenal pada baris ditolak; nilai dan key legacy lain dipertahankan.
- Validasi mencakup 14 type, struktur koleksi, batas item, teks, URL HTTPS/path lokal, host Google Drive, pasangan data, tanggal kalender, serta persyaratan aktivasi.
- Form memulihkan `config_json` dari old input ketika validasi gagal.
- Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data.
- Unit/contract test ditambahkan pada `tests/unit/ObjectConfigValidatorTest.php` dan `tests/unit/ObjectConfigControllerContractTest.php`; TC-OBJ-025–030 lulus pada CI #521 (PHP 8.2.37 dan 8.4.29; masing-masing 42 tests/272 assertions); uji lokal/browser tetap menunggu.

## 12. Riwayat
- 25-12-2026: baseline pola authoring 3 jenis 1 Step dan 11 jenis 2 Step disetujui pemilik.
- 25-12-2026: OA-01 validator dan kompatibilitas konfigurasi lama diimplementasikan; automated CI #521 Pass, local/browser verification pending.
- 26-12-2026: OA-02–OA-07 dilanjutkan dengan contract regression dan CI; status acceptance rinci mengikuti §13–§18 dan Test Case Register.


## 13. Status implementasi OA-02 — Workspace authoring

**Source implemented; automated CI Pass; browser verification pending.**

- Workspace edit menyediakan navigasi Pengaturan Object dan Kelola Data untuk 11 jenis two-step; tiga jenis one-step tetap menggunakan satu layar Pengaturan.
- Form menampilkan field identitas/konfigurasi pada tahap Pengaturan dan repeater koleksi pada tahap Kelola Data.
- Create two-step menyimpan Object sebagai Draft terlebih dahulu, lalu mengarahkan ke Kelola Data. Tidak ada placement otomatis.
- Penyimpanan satu tahap menggabungkan field yang dikirim dengan konfigurasi tersimpan sehingga tahap lain tidak hilang.
- Form membawa `config_version`; server menolak versi stale dan menggunakan conditional update untuk mencegah lost update.
- Perubahan belum tersimpan diperingatkan pada navigasi tahap dan saat meninggalkan halaman. Tambah/hapus repeater ikut menandai state dirty.
- Route GET/POST workspace tetap menggunakan permission `objects.update`; create tetap memakai `objects.create`.
- Belum mengklaim CRUD item final per jenis, grid Datatable, pemetaan perubahan kolom, concurrency merge UI, maupun integrasi provider; pekerjaan tersebut tetap pada OA-03–OA-05.
- Test kontrak OA-02: `tests/unit/ObjectWorkspaceContractTest.php`; TC-OBJ-031–035 lulus pada CI #545 (PHP 8.2.37 dan 8.4.29; masing-masing 47 tests/289 assertions). Browser verification tetap menunggu.
- Tidak ada perubahan schema, SQL, Migration, Seeder, dependency, atau data.


## 14. Status implementasi OA-03 — Datatable

**Implemented in repository; automated CI Pass; local/browser acceptance pending.**

- Tahap Pengaturan menyediakan definisi kolom dengan stable key dan label, tambah/hapus kolom, reorder kolom, serta rename key melalui konfirmasi eksplisit.
- Rename stable key memindahkan nilai seluruh baris dari key lama ke key baru; remove key yang sudah digunakan meminta konfirmasi dan menghapus nilai terkait.
- Tahap Kelola Data menggunakan grid semantik dengan edit nilai sel inline, tambah/hapus baris, dan reorder baris melalui tombol keyboard-accessible.
- Baris disimpan sebagai object berdasarkan stable key; tidak lagi bergantung pada urutan input TAB.
- Client memvalidasi keunikan/format key, label kolom, dan kelengkapan nilai per baris sebelum submit; validator server tetap menjadi otoritas saat simpan/aktivasi.
- Reorder kolom hanya mengubah urutan definisi kolom; data baris tetap dipasangkan berdasarkan key.
- Implementasi tidak mengubah schema/config_json contract dan tidak menambah SQL, Migration, Seeder, dependency, atau data.
- Test kontrak: `tests/unit/DatatableWorkspaceContractTest.php`; TC-OBJ-036–039 Pass pada CI #555, PHP 8.2.37 dan 8.4.29 masing-masing 51 tests/307 assertions.
- Belum ada klaim uji browser lokal, integrasi MariaDB, uji dua pengguna bersamaan, atau acceptance visual. Konflik stale `config_version` ditolak oleh mekanisme OA-02; penyelesaian konflik secara otomatis bukan bagian OA-03.


## 15. Status implementasi OA-04 — Data collections

**Source implemented; automated CI Pass; browser verification pending.**

- Chart Kelola Data menyediakan editor label kategori dan seri numerik, termasuk tambah/hapus/reorder. Penghapusan label menyelaraskan panjang seri dengan menghapus nilai pada indeks yang sama.
- Statistic, Calendar, FAQ, Announcement, Testimonial, dan Card Collection menyediakan editor item terstruktur dengan add/edit/delete confirmation/reorder controls.
- Pengaturan Object dan konfigurasi tersimpan lainnya tetap dipertahankan melalui payload konfigurasi awal; key data tetap `labels`, `series`, dan `items`.
- Validasi server tetap menggunakan `ObjectConfigValidator`; client editor tidak menggantikan validasi jumlah label/nilai, tipe numerik, tanggal, teks, dan URL.
- Contract test: `tests/unit/DataCollectionsWorkspaceContractTest.php`. Perubahan lanjutan Grafik/Statistik tercakup pada CI #1104: PHP 8.2/8.4 masing-masing 174 tests / 928 assertions; frontend audit dan production build Pass. Browser visual/responsive acceptance tetap pending.
- Tidak ada schema/SQL/Migration/Seeder/dependency/data change. Tidak ada provider sync atau chart library interaktif yang ditambahkan.


## 16. Status implementasi OA-05 — External/content collections

**Source implemented; automated CI Pass; browser/provider verification pending.**

- Google Drive Album settings retain `folder_url` as a folder reference. Kelola Data provides manual photo entries with `image_url` and `caption`.
- Document Library provides structured entries with `title`, `description`, and `url`.
- Video Gallery provides structured entries with `title`, `description`, and `video_url`.
- All three collections support add/edit, delete confirmation, and accessible up/down ordering; payload remains `config_json.items`.
- UI provides optional thumbnail URL per video, provider allowlist, and provider-specific playback note. Drive folder sync and Media Library upload remain unimplemented. YouTube privacy-enhanced embed and Google Drive preview iframe are implemented in the public renderer.
- Server-side validation remains `ObjectConfigValidator`; no provider/API integration is implied.
- Contract test: `tests/unit/ExternalCollectionsWorkspaceContractTest.php`; renderer tests include TC-OBJ-120. CI #1071 passed PHP 8.2/8.4 (156 tests / 865 assertions each); browser/provider permission and MariaDB acceptance remain pending.
- No schema/SQL/Migration/Seeder/dependency/production-data changes.


## 17. Status implementasi OA-06 — Single-step Objects

**Source implemented; automated CI Pass; browser verification pending.**

- CTA Button: dedicated one-screen label and destination URL fields, with basic client-side required-field feedback.
- Internal Embed: dedicated one-screen URL/path field and same-origin/HTTPS guidance.
- HTML Embed: one-screen HTML textarea and explicit server-sanitization guidance; controller continues to sanitize through `RichTextSanitizer` before persistence.
- The three types remain one-step and do not expose the two-step workspace navigation.
- Contract test: `tests/unit/SingleStepObjectWorkspaceContractTest.php`; automated suite termasuk pada CI #1104 (PHP 8.2/8.4 masing-masing 174 tests / 928 assertions — Pass). Browser acceptance tetap pending.
- Server-side `ObjectConfigValidator` and `RichTextSanitizer` remain authoritative. No schema/SQL/Migration/Seeder/dependency/production-data changes.


## 18. Status implementasi OA-07 — Preview, renderer, audit, accessibility, regression

**Source implemented; regression contract tests added; automated CI Pass; browser acceptance pending.**

- Existing `PageEditor::objectPreview` is read-only, permission-gated (`page_blocks.view`), active-only, excludes deleted/disabled types, and uses the same `PublicObjectRenderer` as public pages.
- `PublicObjectRenderer::safeUrl` now accepts only valid HTTPS URLs with a valid host or same-origin relative paths; it rejects protocol-relative URLs, unsafe schemes, whitespace/control/backslash characters, malformed hosts, and embedded credentials.
- Rendered action links use `rel="noopener noreferrer"`; HTML Embed continues through `RichTextSanitizer`.
- Existing audit events on Object/Page write flows are retained; no duplicate audit event was introduced.
- No dedicated public Object/Page cache layer was found in the reviewed rendering path; cache invalidation is therefore not claimed or introduced.
- Regression tests: expanded `tests/unit/PublicObjectRendererTest.php`; new `tests/unit/ObjectPreviewContractTest.php`. CI #1104 memverifikasi suite PHP 8.2/8.4 masing-masing 174 tests / 928 assertions — Pass; frontend audit/build Pass.
- Semantic table/FAQ markup and lazy image behavior remain; browser keyboard, screen-reader, responsive, and visual acceptance pending.
- No schema/SQL/Migration/Seeder/dependency/production-data changes.


### Revisi OA-04 — tanggal Pengumuman
- Item Pengumuman kini mendukung field tanggal opsional `date` dengan format `YYYY-MM-DD` atau ISO datetime.
- Tanggal divalidasi server-side; tanggal kalender yang tidak mungkin ditolak. Renderer menampilkan tanggal melalui elemen `<time datetime>` dan mempertahankan tautan terkait yang aman.
- Tanggal bersifat metadata publikasi; tidak mengubah status item, tidak menambahkan penjadwalan, dan tidak mengubah lifecycle Object.


### Revisi OA-04 — pencegahan nilai sintetis Grafik
- Aksi tambah kategori dan tambah seri tidak lagi mengisi angka `0` secara otomatis. Sel baru dikosongkan agar pengelola memasukkan nilai aktual.
- Validasi numerik server-side tetap menolak nilai kosong saat konfigurasi diaktifkan; tidak ada angka contoh yang tersimpan sebagai data.


### OA-04 — validasi rentang waktu Kalender
- Bila agenda memiliki waktu mulai dan selesai, validator membandingkan keduanya dengan zona waktu yang dikonfigurasi (UTC bila tidak diisi). Waktu selesai yang lebih awal ditolak; waktu yang sama atau setelahnya diterima.


### OA-04 — konsistensi format waktu Kalender
- Format tanggal yang dikonfigurasi diterapkan pada tanggal mulai dan selesai. Nilai atribut `datetime` tetap menggunakan nilai ISO asli agar metadata mesin tetap akurat.


### OA-04 — validasi ISO date-time Kalender
- Parser tanggal/waktu memvalidasi tanggal kalender, jam, menit, detik, pecahan detik, dan offset UTC. Format yang diterima adalah `YYYY-MM-DD` atau ISO date-time `YYYY-MM-DDTHH:MM[:SS[.fraction]][Z|±HH:MM]` (spasi sebagai pemisah juga diterima).


### OA-04 — kelengkapan sumber metrik Statistik
- Pada aktivasi, setiap metrik Statistik wajib memiliki definisi/sumber (`source`) selain label dan nilai. Draft tetap dapat disimpan parsial.


### OA-05 follow-up — Video Gallery provider embeds (26 Desember 2026)

- YouTube URL host allowlist and exact 11-character video ID parsing generate privacy-enhanced `youtube-nocookie.com/embed/{id}`.
- Google Drive/Docs allowlist plus recognized file ID generate `drive.google.com/file/d/{id}/preview`.
- External provider remains a regular safe link; malformed or unrecognized IDs do not generate iframe.
- Iframe has descriptive title, lazy loading, strict-origin referrer policy, and restricted allow permissions. Original provider link remains available.
- TC-OBJ-120 passed CI #1071 on PHP 8.2/8.4 (156 tests / 865 assertions). Browser playback and provider access acceptance remain open.


### OA-05 follow-up — Video Gallery thumbnail (26 Desember 2026)

- Field `image_url` opsional tersedia pada editor Video Gallery.
- URL thumbnail divalidasi melalui safe URL contract; malformed/unsafe URL tidak dirender.
- Public renderer menampilkan thumbnail dengan `loading="lazy"` dan alt berdasarkan judul video.
- TC-OBJ-121 lulus CI #1074 pada PHP 8.2/8.4 (158 tests / 870 assertions). Browser image loading/responsive acceptance tetap terbuka.


### OA-05 follow-up — Video Gallery responsive player (26 Desember 2026)

- Wrapper embed provider memiliki rasio 16:9; iframe mengisi wrapper dengan lebar/tinggi penuh dan border dihilangkan.
- Thumbnail dan gambar item memakai max-width 100% dan height auto.
- TC-OBJ-122 lulus CI #1076 PHP 8.2/8.4 masing-masing 159 tests / 873 assertions. Visual acceptance desktop/mobile tetap terbuka.


### Testimoni — foto opsional (26 Desember 2026)

- Editor item menyediakan atribusi/nama opsional dan URL foto opsional.
- URL foto mengikuti safe URL validation. Public renderer menampilkan foto aman dengan lazy loading dan alt text berbasis atribusi; item hidden tetap tidak dirender.
- Pengelola wajib memastikan izin publikasi identitas, foto, dan isi.
- TC-OBJ-123 lulus CI #1079 pada PHP 8.2/8.4 (162 tests / 881 assertions). Consent/hak foto dan browser acceptance masih terbuka.


### Card Collection — validasi tautan dan gambar

URL gambar dan tujuan kartu bersifat opsional, tetapi jika diisi harus melewati safe URL validation. Public renderer tidak boleh menghasilkan elemen gambar atau tautan dari URL yang tidak aman; teks kartu lain yang valid tetap dapat ditampilkan. Opsi layout dan integrasi referensi Media Library harus mengikuti kontrak terpisah yang disetujui dan tidak boleh diasumsikan dari field URL manual.


### Grafik — implementasi interaktif (26 Desember 2026)

- Chart.js 4.6.4 dan Vite 8.4.6 dipin di package.json/package-lock.
- Public renderer menghasilkan canvas berlabel dan tabel aksesibel. Modul frontend membaca data dari tabel server-rendered, sehingga tidak ada JSON mentah yang disisipkan ke script inline.
- Bar/Line menampilkan seluruh seri; Pie/Doughnut menampilkan seri pertama jika ada beberapa seri, dengan catatan yang jelas dan tabel lengkap tetap tersedia.
- Asset dimuat dari manifest Vite lokal; fallback tabel tidak bergantung pada JavaScript.
- CI #1094: npm ci, npm audit high+ (0 vulnerabilities), npm run build, PHPUnit PHP 8.2/8.4 Pass. Browser acceptance masih diperlukan.


- CountUp.js 2.10.1 kini dipin dalam package lock dan digunakan untuk animasi nilai metrik numerik. Nilai SSR tetap menjadi fallback; reduced-motion dihormati. Format number_format masih TBD dan tidak diinterpretasikan otomatis.


**Evidence status OA-01–OA-07 (26 Desember 2026):** CI #1109 pada PHP 8.2/8.4 dan frontend audit/production build seluruhnya Pass. Browser, MariaDB, provider, dan owner acceptance tetap pending sesuai skenario terkait.
