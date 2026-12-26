# Architecture Decisions — CMS LT

**Versi:** 0.4.0-draft | **Tanggal:** 22 Desember 2026  
**Status:** keputusan domain yang telah disetujui dipisahkan dari baseline arsitektur yang direkomendasikan. Proposal teknis di bawah menjadi rancangan kerja Tahap 3; tidak diklaim sebagai persetujuan eksplisit pemilik.

## ADR-001 — Single-site boundary
- Status: **Disetujui pemilik**
- Satu instalasi CMS mengelola satu website. Tidak ada tenant selector atau tenant_id lintas tabel.
- Slug Page unik dalam website.

## ADR-002 — Modular monolith
- Status: **Rekomendasi baseline**
- Pilihan: modular monolith, microservices, serverless composition.
- Keputusan rancangan: satu aplikasi CI4 yang dapat di-deploy sebagai satu unit, dibagi ke modul domain dengan kontrak dan kepemilikan data yang jelas.
- Alasan: Page, Navigation, Block, Object, Media, Auth, dan Audit memerlukan transaksi dan konsistensi lintas domain; skala/tim belum memberi alasan untuk microservices.
- Konsekuensi: batas modul harus dijaga; komunikasi antarmodul melalui application service/contract, bukan akses tabel silang sembarang.
- Microservices ditolak sebagai baseline V1 karena menambah deployment, observability, jaringan, dan distributed transaction tanpa kebutuhan terukur.

## ADR-003 — Satu backend untuk management dan public site
- Status: **Rekomendasi baseline**
- CI4 melayani area management dan public site pada satu deployment.
- Route group, layout, autentikasi, permission, cache, dan error boundary dipisahkan.
- Public renderer tidak memuat session manager jika tidak diperlukan; halaman publik dapat di-cache terpisah.
- Headless API + frontend terpisah bukan baseline V1 karena tidak ada kebutuhan multi-client yang disetujui.

## ADR-004 — Page dan Navigation terpisah
- Status: **Disetujui pemilik**
- Page Manager mengelola seluruh halaman. Navigation Manager mengelola Menu/Submenu dalam tree.
- Menghapus/menonaktifkan node navigasi tidak menghapus Page.

## ADR-005 — Object Instance reusable dan placement terpisah
- Status: **Disetujui pemilik**
- Object Type adalah katalog/registry; Object Instance adalah data/config yang reusable; Page Block adalah placement pada halaman.
- Melepas placement tidak menghapus instance. Perubahan instance reusable harus menunjukkan seluruh halaman pemakai sebelum disimpan.

## ADR-006 — Draft/Terbit tanpa approval berjenjang
- Status: **Disetujui pemilik**
- Lifecycle publikasi V1: Draft dan Terbit. Pengelola Konten yang memiliki izin dapat publish/unpublish dan menghapus langsung. Tidak ada approval queue.

## ADR-007 — Object registry + konfigurasi tervalidasi
- Status: **Rekomendasi baseline**
- Gunakan Object Type Registry, Object Instance, Object Item, dan JSON config tervalidasi per jenis.
- Relasi inti tetap relational/FK; JSON tidak menggantikan Page, placement, media, user, atau audit relation.
- Setiap jenis memiliki schema_version/config_version, validator, form, dan renderer.
- Tabel khusus per jenis hanya ditambahkan bila query, constraint, atau volume nyata menuntutnya.

## ADR-008 — Adapter untuk provider eksternal dan storage
- Status: **Rekomendasi baseline**
- Domain berkomunikasi dengan kontrak internal; adapter menangani Google Drive, YouTube, filesystem, dan kelak S3-compatible storage.
- Adapter mengelola kredensial, quota, timeout, retry terbatas, validasi URL/host, dan pemetaan error provider.
- Provider outage tidak boleh disamarkan sebagai data kosong.

## ADR-009 — Transaksi dan audit atomik
- Status: **Rekomendasi baseline**
- Setiap operasi multi-entitas memiliki application use case dan transaksi DB yang eksplisit.
- Mutasi yang wajib diaudit menulis Audit Event dalam transaksi yang sama; jika audit gagal, mutasi dibatalkan.
- Reorder Navigation, simpan Page layout, create-from-page, publish/unpublish, dan delete Object menggunakan transaksi.
- Gunakan lock pada baris induk saat memeriksa referensi Object/Media untuk mencegah race condition.

## ADR-010 — Preview draft terproteksi
- Status: **Rekomendasi baseline**
- Preview memakai PageRenderer yang sama dengan public site, tetapi mengambil draft dan melewati cache publik.
- Akses memakai session terautentikasi + permission preview; token bertanda tangan/expiry hanya jika preview lintas sesi diperlukan.
- Preview tidak mengubah status publikasi.

## ADR-011 — Media storage abstraction
- Status: **Rekomendasi baseline**
- Storage Adapter dengan provider V1 filesystem lokal persisten di luar webroot.
- Database menyimpan metadata dan storage key. Akses file melewati Media Delivery yang memeriksa visibility.
- Adapter dapat ditambah S3-compatible tanpa mengubah domain.

## ADR-012 — Page Block sebagai sumber tunggal susunan halaman
- Status: **Rekomendasi baseline**
- Satu Page memiliki urutan Page Block. Blok Teks Kaya menyimpan konten native; blok Object hanya menyimpan FK Object Instance.
- Tidak ada tabel placement kedua atau duplikasi urutan pada Object Instance.
- Penyimpanan seluruh susunan halaman atomik.

## ADR-013 — Rendering server-side
- Status: **Rekomendasi baseline**
- HTML dasar halaman dan metadata dihasilkan server-side.
- JS hanya mengaktifkan interaksi komponen yang memerlukannya.
- Semua jenis Objek memiliki renderer terdaftar dan fallback error yang tidak membocorkan detail internal.

## ADR-014 — Penghapusan dan lifecycle data
- Status: **Rekomendasi baseline**
- Page yang terbit tidak dihapus diam-diam; aksi delete meminta konfirmasi dan memeriksa referensi Navigation.
- Object Instance yang direferensikan Page Block tidak dapat dihapus.
- Media yang masih digunakan tidak dapat dihapus.
- Audit Event append-only; akun yang dihapus dinonaktifkan/anonymized sesuai kebijakan, bukan menghapus jejak historis.

## ADR-015 — Single-role V1 dengan skema extensible
- Status: **Rekomendasi baseline**
- Setiap akun memiliki satu role utama pada V1 (Administrator Sistem atau Pengelola Konten).
- Skema user_roles tetap disiapkan agar evolusi multi-role tidak memerlukan redesign, tetapi unique constraint satu user aktif satu role diterapkan pada service sampai kebutuhan berubah.

## ADR-016 — Tidak ada konten dummy produksi
- Status: **Aturan proyek**
- Seed produksi hanya membuat data sistem minimum yang diperlukan (role, permission, settings default kosong).
- Fixture sintetis hanya pada database test terisolasi. Website baru menampilkan empty state sampai konten resmi dimasukkan.

## Aturan perubahan
Keputusan yang telah disetujui pemilik tidak diubah diam-diam. Rekomendasi baseline yang belum disetujui tetap diberi status rekomendasi; persetujuan dapat dicatat kemudian tanpa menulis ulang riwayat. CMS LT tidak mewarisi schema atau requirement PPID secara otomatis.


## ADR-017 — Navigation target types
- Status: **Disetujui pemilik (22-12-2026)**
- Menu maupun Submenu dapat menjadi tujuan ke Page, internal URL, atau external URL. Hanya Menu parent yang boleh tanpa target sebagai grouping node.
- Model target eksplisit: `none`, `page`, `internal_url`, `external_url`; hanya field yang sesuai dengan target_type boleh terisi.
- Page target memakai FK; internal URL harus berupa path relatif pada origin situs; external URL wajib HTTPS dan melewati validasi URL.
- Target Page yang Draft/di Trash tidak ditampilkan sebagai tautan publik aktif.

## ADR-018 — Object lifecycle
- Status: **Disetujui pemilik (22-12-2026)**
- Object Instance memiliki status Draft → Aktif → Nonaktif.
- Hanya Object Aktif yang dapat dipasang pada Page baru dan dirender pada halaman publik.
- Object Draft tidak tersedia untuk pengunjung publik. Preview Object hanya untuk pengelola berizin.
- Object yang digunakan pada Page Terbit tidak dapat dinonaktifkan sebelum placement pada Page Terbit diselesaikan/dilepas; UI wajib menampilkan daftar pemakai.

## ADR-019 — Saved-draft preview
- Status: **Disetujui pemilik (22-12-2026)**
- Preview Page hanya merender snapshot Draft yang sudah tersimpan.
- Jika editor memiliki perubahan belum tersimpan, pengguna harus menyimpan terlebih dahulu atau membatalkan preview; preview tidak mengambil state lokal browser.
- Preview terproteksi, noindex/no-store, tidak mengubah status publikasi.

## ADR-020 — Trash, restore, and permanent purge
- Status: **Disetujui pemilik (22-12-2026)**
- Delete melalui Trash terlebih dahulu; item dapat dipulihkan sebelum permanent purge.
- Trash bukan status publikasi/lifecycle aktif; implementasi menggunakan soft-delete metadata pada entitas yang mendukung Trash.
- Page yang masih menjadi target Navigation, Object yang masih ditempatkan, dan Media yang masih direferensikan tidak dapat dipindah ke Trash sebelum relasi diselesaikan.
- Menu yang dipindah ke Trash membawa Submenu di bawahnya ke Trash dalam satu transaksi.
- Restore memeriksa konflik slug/code/parent/position dan tidak menimpa data aktif. Permanent purge memerlukan permission, konfirmasi, pemeriksaan relasi, dan audit; audit event tidak ikut dihapus.

## ADR-021 — SEO V1 sederhana dan otomatis
- Status: **Disetujui pemilik (22-12-2026)**
- SEO metadata Page dihasilkan otomatis dengan opsi override sederhana.
- SEO Title default dari judul Page; Meta Description default dari Summary, lalu teks awal konten bersih bila Summary kosong.
- Slug dibuat otomatis dari judul saat pembuatan dan tetap dapat diedit; perubahan judul berikutnya tidak mengubah slug otomatis.
- Canonical URL dihitung dari URL kanonis situs + slug; tidak ada editor canonical manual pada V1.
- Page Terbit default `index,follow`; Draft/Trash/preview selalu `noindex` dan preview memakai `no-store`.
- Open Graph Title/Description mengikuti SEO Title/Description; Open Graph Image dipilih manual dari Media Library.
- Twitter/X Card menggunakan metadata Open Graph. Sitemap bukan bagian dari scope keputusan SEO V1 ini.

## ADR-022 — Object authoring dipisah menurut karakteristik data

**Status:** Accepted — keputusan UX/functional owner, 25 Desember 2026.  
**Konteks:** Form Object V1 saat ini menampilkan konfigurasi umum, field spesifik, repeater, kolom, dan seluruh baris pada satu halaman. Untuk koleksi yang sering diperbarui, pola tersebut membebani pengelola dan membuat edit satu item bergantung pada submit seluruh konfigurasi.

**Keputusan:**
- 1 Step: CTA Button, Embed Internal, Embed HTML.
- 2 Step: Datatable, Grafik, Statistik, Kalender, Album Foto Google Drive, FAQ, Document Library, Video Gallery, Pengumuman, Testimoni, Card Collection.
- Two-step adalah dua area kerja untuk satu Object Instance: Pengaturan dan Kelola Data; bukan dua entity atau lifecycle baru.
- `config_json` tetap storage contract implementasi saat ini. Pemisahan UI tidak mengizinkan perubahan schema/tabel otomatis.
- Mutasi item menggunakan type validation, transaction, config_version concurrency check, audit, dan impact confirmation sesuai aturan reusable Object.
- Datatable menggunakan stable column key; rename/remove key yang telah dipakai membutuhkan pemetaan eksplisit.

**Konsekuensi:** Object Authoring Specification menjadi acuan field, pola UI, dan acceptance. Perubahan schema/normalisasi data memerlukan ADR terpisah dan SQL langsung. Integrasi provider tidak dianggap selesai hanya karena UI authoring tersedia.

**Alternatif ditolak:** memaksa 14 jenis ke satu form panjang dengan repeater generik; membuat dua Object Instance terpisah untuk konfigurasi dan data.


## ADR-023 — Media Library storage, metadata, and delivery

- Status: **Proposed — belum disetujui pemilik; implementation gate.**
- Konteks: Document Library, Embed Internal (upload satu file HTML), gambar Card Collection/Testimoni, dan Open Graph Image memerlukan satu sumber Media yang dapat direferensikan dan diperiksa hak aksesnya. Saat ini belum ada Media module, schema metadata, Storage Adapter, atau Media Delivery route.
- Arah yang direkomendasikan mengikuti TDR-008 dan Technical Standards: binary disimpan pada persistent filesystem di luar webroot melalui Storage Adapter; database menyimpan metadata dan storage key; akses file melewati Media Delivery, bukan URL filesystem statis. Abstraksi harus memungkinkan provider storage lain tanpa mengubah Page/Object.
- Kontrak minimum yang perlu disetujui sebelum coding:
  1. Kategori file dan MIME allowlist berdasarkan MIME aktual (fileinfo), bukan ekstensi saja.
  2. Batas ukuran per kategori dan batas jumlah upload per request; nilainya belum ditetapkan.
  3. Model visibility (public/private) dan permission untuk upload, lihat, ubah metadata, Trash, restore, serta purge.
  4. Metadata minimum yang diperlukan (misalnya nama asli, storage key acak, MIME, ukuran byte, checksum, uploader, waktu, visibility, dan status Trash); daftar final dan indeks menunggu keputusan/schema review.
  5. Bentuk referensi Media dari Page/Object/SEO. URL lama yang tersimpan pada config Object harus tetap kompatibel sampai strategi transisi disetujui.
  6. Kebijakan nama file, download Content-Disposition, cache, retention, cleanup orphan, backup/restore database dan binary yang terkoordinasi.
  7. Aturan penghapusan: Media yang masih direferensikan tidak dapat di-Trash/purge; pemeriksaan relasi dan Audit Event harus atomik.
- Keamanan wajib: nama storage acak; tidak memakai nama/path upload sebagai lokasi; MIME dan ukuran diverifikasi server-side; cegah path traversal dan eksekusi; private file tidak memiliki URL statis; permission diperiksa pada setiap delivery; rate limit upload; audit metadata tanpa menyimpan isi file/secret.
- Perubahan schema hanya melalui SQL langsung setelah approval terpisah, dengan backup, rollback, ERD, strategi kompatibilitas, dan integration tests. Tidak ada Migration/Seeder dan tidak ada upload paralel pada Document Library/Embed Internal.
- Keputusan pemilik yang dibutuhkan: setujui atau tolak arah TDR-008; tetapkan tipe/ukuran file, visibility/permission, referensi Media, retensi/backup, serta urutan implementasi. Sampai disetujui, Media upload dan Media schema tetap blocked.

## ADR-024 — Embed HTML isolated-origin Bridge

- Status: **Proposed — belum disetujui pemilik; security/deployment gate.**
- Konteks: RichTextSanitizer saat ini mengeluarkan HTML inline pada origin aplikasi. Technical Standards §5 dan §8 mewajibkan konten Embed HTML sebagai asset terisolasi pada origin/subdomain berbeda, dengan sandbox dan CSP. Sanitizer saja tidak memenuhi isolasi.
- Arah yang direkomendasikan: simpan konten yang telah disanitasi sebagai asset melalui kontrak Media (ADR-023); sajikan hanya dari HTTPS origin khusus tanpa session cookie aplikasi, tanpa akses ke endpoint management, dan tanpa CORS credential. Halaman utama memuat asset melalui iframe yang dibatasi ke origin tersebut.
- Origin embed yang tepat belum dipilih. Pilihan yang perlu disepakati: subdomain khusus pada domain website atau domain terpisah. Keduanya memerlukan DNS, TLS, routing, deployment, dan konfigurasi cPanel yang dapat diuji. Cookie aplikasi harus host-only dan tidak dibagikan ke origin embed.
- Kebijakan child document yang diusulkan: CSP default-src none; script-src none; connect-src none; object-src none; base-uri none; form-action none; frame-ancestors hanya origin website; izin resource tambahan (mis. gambar HTTPS) ditetapkan eksplisit. Iframe sandbox dimulai dari pembatasan paling ketat; token yang dibutuhkan untuk link/fitur konten harus diuji dan disetujui, bukan dibuka secara umum.
- Parent CSP harus mengizinkan frame hanya dari origin Embed HTML yang dipilih dan provider video yang sudah di-allowlist. Tidak boleh menggunakan unsafe-eval, script inline, atau fallback render inline di origin utama.
- Kompatibilitas: konten lama tetap tersimpan; tidak ada migrasi massal atau perubahan renderer otomatis sampai strategi fallback/konversi dan rollback disetujui.
- Keputusan pemilik yang dibutuhkan: origin/domain, kepemilikan DNS/TLS dan proses deployment, kebijakan resource yang boleh dimuat konten, perilaku link/form, sandbox tokens, dan strategi kompatibilitas konten lama. Jika hosting tidak mendukung origin terisolasi, Embed HTML tetap nonaktif untuk publik; jangan menurunkan keamanan menjadi inline rendering.



## ADR-025 — Native CSS presentation for Testimoni and Card Collection

- Status: **Technical implementation baseline — no new dependency; browser acceptance remains open.**
- Konteks: Dependency register lama memetakan Swiper.js untuk Testimoni dan Card Collection. Implementasi yang sudah ada menggunakan horizontal overflow + CSS scroll-snap untuk Testimoni dan responsive CSS grid untuk Card Collection; tidak ada kode yang mengimpor Swiper.js.
- Keputusan implementasi: V1 mempertahankan primitive browser/CSS native. Tidak memasang Swiper.js dan tidak menambah Bootstrap carousel hanya untuk dua Object ini. Testimoni tetap keyboard-focusable, memiliki scroll snap, dan menghormati prefers-reduced-motion; Card Collection tetap grid adaptif dengan empty state.
- Alasan: kebutuhan struktur yang disepakati sudah dipenuhi oleh implementasi native yang lebih ringan dan tidak menambah dependency/runtime surface. Dependency tidak dipasang hanya karena pernah tercantum dalam rancangan.
- Batas: keputusan ini tidak menyatakan visual/responsive/browser acceptance selesai. Jika browser test menemukan kebutuhan aksesibilitas/interaction yang tidak dapat dipenuhi native CSS, ajukan evaluasi ulang dengan evidence dan perbandingan biaya.
