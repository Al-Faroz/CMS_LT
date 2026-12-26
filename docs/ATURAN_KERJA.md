# ATURAN KERJA CMS LT (LematTeles)

> **Status:** Aturan operasional aktif berdasarkan instruksi pemilik proyek.  
> **Cakupan:** Seluruh pekerjaan CMS LT di repository `Al-Faroz/CMS_LT`.  
> **Pemilik pemeliharaan:** Assistant; perubahan aturan dan penerapannya wajib dicatat di sini dan di Catatan Progres.

Dokumen ini melengkapi Master Dokumen Utama. Master mengatur produk dan keputusan sistem; dokumen ini mengatur cara pekerjaan dilaksanakan. Jika aturan operasional bertentangan dengan instruksi terbaru pemilik, instruksi terbaru pemilik berlaku dan perubahan aturan harus dicatat.

## 1. Pola kolaborasi dan pembagian tugas

1. Assistant mengerjakan perubahan kode dan dokumentasi langsung pada repository GitHub `Al-Faroz/CMS_LT`.
2. Pengguna menjalankan perintah lokal melalui PowerShell pada lingkungan XAMPP.
3. Alur sinkronisasi: assistant commit ke GitHub → assistant melaporkan commit dan perintah yang diperlukan → pengguna menjalankan `git pull` → pengguna menjalankan perintah lokal/pengujian → pengguna mengirimkan hasil aktual → assistant memperbaiki atau melanjutkan.
4. Jangan menganggap working tree lokal pengguna identik dengan GitHub. Jangan meminta atau memberi perintah yang menghapus/menimpa perubahan lokal yang belum disinkronkan.
5. Gunakan branch `main` sebagai jalur kerja normal. Branch terpisah hanya jika ada alasan teknis yang jelas dan disampaikan terlebih dahulu.
6. Jangan mengklaim telah menjalankan perintah di komputer pengguna. Bedakan pekerjaan GitHub, instruksi lokal, dan hasil yang benar-benar dilaporkan pengguna.

## 2. Aturan database — SQL langsung

1. Seluruh perubahan database disiapkan sebagai skrip SQL langsung yang dapat dijalankan pengguna melalui phpMyAdmin atau MySQL.
2. **Dilarang membuat atau menggunakan CodeIgniter Migration maupun Seeder** untuk perubahan schema atau data CMS LT.
3. Sertakan urutan eksekusi, prasyarat, dampak, dan langkah verifikasi SQL bila relevan.
4. Untuk perubahan berisiko, sediakan perintah pemeriksaan awal dan instruksi backup sebelum SQL mutasi.
5. SQL harus sesuai dengan database dan struktur aktual yang sudah diverifikasi. Jangan mengarang nama tabel/kolom atau menganggap perubahan telah dijalankan.
6. Setelah pengguna menjalankan SQL, catat hasil yang dilaporkan. Status database tidak boleh disebut berubah sebelum ada konfirmasi/bukti.\n7. Kredensial akun awal dibuat dan disimpan oleh pemilik di lingkungan lokal; password maupun hash password tidak boleh dikirim melalui chat atau dimasukkan ke repository. Gunakan password_hash() lokal untuk provisioning akun pertama.

## 3. Dokumentasi wajib dipelihara

Assistant bertanggung jawab menjaga tiga dokumen berikut tetap mutakhir dan sinkron:

- `docs/Master_Dokumen_Utama.md`: spesifikasi produk, keputusan, batas scope, arsitektur, status, dan indeks otoritatif.
- `docs/ATURAN_KERJA.md`: prosedur kolaborasi, batas tindakan, dan aturan operasional.
- `docs/Catatan_Progres.md`: jurnal faktual seluruh unit pekerjaan.

Ketentuan:
1. Perbarui Catatan Progres pada setiap unit pekerjaan yang menghasilkan perubahan, commit, hasil pengujian, keputusan, atau kendala.
2. Perbarui ATURAN_KERJA segera setelah pemilik menetapkan atau mengubah aturan operasional.
3. Perbarui Master jika pekerjaan mengubah requirement, keputusan, baseline, status tahap, atau struktur dokumen.
4. Perbarui Changelog dan indeks/tautan terkait bila perubahan dokumentasi memerlukannya.
5. Catatan harus membedakan perubahan yang sudah di-commit, perintah yang baru disarankan, tindakan yang menunggu pengguna, dan hasil yang telah diverifikasi.
6. Jangan mengisi hasil test, SQL, deployment, atau acceptance dengan asumsi.

## 4. Cara mengeksekusi pekerjaan

1. Baca Master, ATURAN_KERJA, Catatan Progres, dan dokumen spesifik yang relevan sebelum melanjutkan pekerjaan pada sesi baru.
2. Periksa file aktual dan riwayat GitHub sebelum mengubahnya. Jangan menjadikan ringkasan percakapan atau catatan lama sebagai pengganti pemeriksaan source saat ini.
3. Kerjakan implementasi konkret dalam unit sekecil mungkin yang tetap utuh dan dapat diverifikasi.
4. Hindari audit berulang tanpa keluaran. Jika pemeriksaan menemukan masalah yang dapat diperbaiki dalam scope yang disetujui, perbaiki langsung.
5. Jangan meminta ulang keputusan yang sudah disetujui. Jika informasi benar-benar menjadi blocker, ajukan satu pertanyaan spesifik; selain itu lanjutkan bagian yang tidak terblokir.
6. Jangan memperluas scope, merombak bagian yang tidak terkait, atau membuat pekerjaan tambahan tanpa kebutuhan nyata.
7. Pertahankan data dan perubahan yang sudah ada. Jangan melakukan force push, reset destruktif, penghapusan massal, atau perubahan yang tidak dapat dipulihkan tanpa persetujuan eksplisit.

## 5. Aturan implementasi dan kualitas

1. Master Dokumen Utama dan spesifikasi terkait adalah acuan requirement; implementasi CMS PPID hanya referensi terbatas dan tidak diwariskan otomatis.
2. Jangan membuat konten dummy/simulasi pada production. Gunakan konten nyata yang diberikan pemilik atau empty state yang jujur.
3. Jangan mengubah teknologi, dependency, pola arsitektur, UI, atau perilaku yang tidak berhubungan dengan tugas aktif.
4. Utamakan kompatibilitas dengan lingkungan lokal yang sudah ditetapkan dan target deployment yang terdokumentasi; urusan pemilihan/provider hosting dikelola pengguna dan bukan blocker rancangan.
5. Jangan memasang dependency atau fitur berlisensi tanpa memeriksa versi, lisensi, dan batas penggunaan.
6. Implementasi harus mengikuti permission server-side, validasi, integritas relasi, sanitasi, audit, dan acceptance criteria yang relevan.
7. Jangan menyebut pekerjaan selesai hanya karena file dibuat. Nyatakan status implementasi, pemeriksaan, test, dan acceptance secara terpisah.

## 6. Standar commit dan pelaporan

Setiap unit pekerjaan yang layak diselesaikan harus menghasilkan commit yang jelas di `main`, kecuali ada hambatan repository yang dilaporkan.

Laporan kepada pengguna minimal memuat:
- tujuan unit pekerjaan;
- file yang dibuat/diubah;
- ringkasan implementasi;
- commit SHA dan tautan GitHub;
- hasil validasi yang benar-benar dilakukan;
- perintah PowerShell yang tepat untuk sinkronisasi/pengujian lokal;
- SQL langsung bila ada perubahan database;
- hal yang masih menunggu hasil pengguna.

Jangan memberi perintah Composer, NPM, PHP, atau SQL yang tidak diperlukan oleh perubahan aktual. Perintah lokal harus aman terhadap perubahan pengguna dan tidak menghapus data.

## 7. Status dan perubahan aturan

- Aturan aktif berlaku untuk pekerjaan berikutnya sampai pemilik mengubahnya.
- Perubahan aturan harus dicatat pada dokumen ini, Master bila memengaruhi tata kelola normatif, dan Catatan Progres.
- Jika ada konflik, hentikan hanya tindakan yang terdampak; pekerjaan lain yang aman tetap dilanjutkan.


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


## Catatan pelaksanaan Page Manager V1
- Perubahan schema Page Manager disediakan sebagai SQL langsung berurutan `003_pages_schema.sql`; tidak membuat Migration/Seeder.
- Tidak memasukkan halaman dummy. Setelah schema dibuat, daftar halaman kosong adalah keadaan yang benar sampai pengelola membuat konten nyata.
- Page Manager dan Navigation Manager tetap modul terpisah. Jangan menambahkan target navigasi sebelum integrasi Page/Navigation dikerjakan.
- Jangan menyatakan Page Manager accepted hanya dari CI; wajib menunggu eksekusi SQL lokal dan uji CRUD/status/Trash oleh pemilik.


## Catatan pelaksanaan Page Editor V1
- Penyimpanan Page Blocks harus memakai SQL langsung berurutan `004_page_blocks_schema.sql`; dilarang memakai Migration/Seeder.
- HTML Teks Kaya wajib disanitasi di server sebelum disimpan. Jangan menganggap validasi browser/CKEditor cukup.
- Konten lama harus tetap utuh jika penyimpanan gagal; perubahan susunan blok dilakukan dalam transaksi.
- CKEditor Cloud CDN memerlukan license key yang dikelola melalui Admin → Pengaturan Sistem (`system_settings`), bukan `.env`. Jangan commit atau kirim key melalui chat. Jangan memakai GPL key pada Cloud CDN atau beralih ke GPL/self-hosted tanpa keputusan lisensi eksplisit.
- Jangan menyatakan Page Editor selesai sebelum SQL 004, license gate, save/reload, sanitasi, urutan blok, dan akses role diuji lokal.


## 2026-12-25 — CKEditor source-element attachment fix
- Pengguna mengonfirmasi error `editor-source-element-not-attached` muncul tepat setelah menekan tombol **+ Tambah Teks Kaya**.
- Penyebab sesuai lifecycle Editor.js: `render()` mengembalikan node blok sebelum Editor.js memasangnya ke DOM, sementara CKEditor langsung diinisialisasi pada node tersebut.
- Perbaikan: tunda `ClassicEditor.create()` satu animation frame dan pastikan elemen mount sudah `isConnected` sebelum inisialisasi. Jika belum terpasang, tampilkan error spesifik.
- Commit kode: `674f381509c25e8b5701cac3872e9541e307e171`. CI run #210 queued saat catatan dibuat. Verifikasi browser lokal setelah pull masih diperlukan.


## 2026-12-25 — Aturan pengelolaan CKEditor license key
- License key CKEditor yang perlu diganti berkala harus dikelola melalui Admin → Pengaturan Sistem dan tabel `system_settings`, bukan instruksi edit `.env` setiap kali key berganti.
- Nilai key tidak boleh dimasukkan ke chat, repository, audit metadata, atau dokumentasi. UI hanya menerima key baru dan tidak menampilkan nilai tersimpan. Karena CKEditor Cloud memvalidasi di browser, key akan dikirim ke halaman Page Editor dan bukan rahasia server-only.
- Setiap penggantian/penghapusan dicatat ke Audit Log tanpa menyimpan nilai key.


## 8. Pengaturan CMS terpusat
1. Halaman Admin → Pengaturan Sistem (`/admin/settings`) adalah lokasi kanonis untuk pengaturan operasional CMS yang dapat dikelola pemilik melalui UI, termasuk identitas website/madrasah seperti nama sekolah.
2. Pengaturan baru ditambahkan sebagai kelompok/section yang jelas pada halaman tersebut; jangan menyebarkan pengaturan global ke halaman modul yang tidak terkait.
3. Nilai khusus deployment/runtime (misalnya kredensial database dan konfigurasi server) tetap berada di environment/configuration dan tidak dipindahkan ke UI CMS.
4. Setiap penambahan kelompok pengaturan harus mengikuti permission, validasi, audit, SQL langsung, dan dokumentasi wajib.


## 2026-12-25 — Management Shell dan Dashboard V1
- Semua layar pengelolaan yang sudah tersedia menggunakan shared shell; Page Editor tetap memakai workspace khusus sesuai layout specification.
- Sidebar dibangun dari permission aktif di server; menyembunyikan tautan bukan pengganti filter server-side. Jangan menambahkan tautan modul sebelum route dan permission-nya tersedia.
- Dashboard hanya menampilkan statistik dari tabel nyata dan permission yang dimiliki pengguna. Tabel kosong/tidak tersedia ditangani dengan empty/setup state; dilarang membuat data simulasi.
- Setiap perubahan shell/dashboard wajib menjaga desktop sidebar collapse, mobile drawer, logout POST+CSRF, focus-visible, reduced motion, dan pembatasan akses server-side.


## 2026-12-25 — Kontrak view untuk shared Management Shell
- View yang dirender melalui `BaseController::renderAdmin()` wajib berupa fragment konten, bukan dokumen HTML lengkap. Jangan keluarkan `<!doctype>`, `<html>`, `<head>`, `<body>`, atau CSS global untuk `body`, `main`, `a`, `button`, `:root`, dan universal selector.
- Layout global (sidebar, topbar, workspace, background, typography dasar, dan navigasi) hanya dimiliki `app/Views/layouts/admin_shell.php`.
- CSS komponen modul harus di-scope pada root `.admin-module` atau komponen unik modul agar tidak menimpa shell maupun modul lain.
- Page Editor adalah pengecualian yang disengaja: workspace mandiri sesuai LYT-05.
- Sebelum menambah/mengubah modul, periksa konsistensi tampilan bersama minimal pada Dashboard, Page Manager, User Manager, Hak Akses, Audit Log, dan Settings.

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


## Aturan tambahan Object Library
- Registry 14 Object Type adalah data sistem yang boleh diinisialisasi melalui SQL; jangan membuat Object Instance atau konten contoh pada database produksi.
- Object Instance baru berstatus Draft. Perubahan pada instance reusable aktif wajib menampilkan halaman terdampak dan meminta konfirmasi eksplisit.
- Status Aktif yang masih dipakai halaman Terbit tidak boleh dinonaktifkan. Instance yang masih memiliki placement tidak boleh dipindah ke Trash atau di-purge.
- Permanent purge harus dibatasi permission `objects.purge`, dilakukan dari Trash, dan dicatat dalam audit.
- Jangan menyatakan renderer atau integrasi Page Editor selesai sebelum alur placement dan render diuji.


## Aturan tambahan — Object placement
1. Page Editor hanya boleh menawarkan Object Instance berstatus Aktif dan tidak dihapus.
2. Server wajib memvalidasi ulang status dan enabled type saat menyimpan; validasi browser bukan batas keamanan.
3. Page Block menyimpan relasi ke reusable instance melalui `page_block_object_refs`; konfigurasi Object tidak diduplikasi ke payload Page Block.
4. Simpan seluruh perubahan block dan placement dalam satu transaksi. Kegagalan harus rollback agar konten sebelumnya tetap utuh.
5. Public renderer hanya menampilkan instance Aktif, tidak dihapus, dan type enabled. Semua output harus di-escape atau disanitasi sesuai tipe; URL hanya skema yang diizinkan.


## 2026-12-25 — Aturan operasional Page Editor Object Placement V1
- Page Editor hanya menawarkan Object Instance yang berstatus Aktif, belum masuk Trash, dan berasal dari Object Type yang enabled.
- Pemilihan di browser bukan otoritas; server wajib memvalidasi ulang Object Instance sebelum menyimpan.
- Page Block dan relasi `page_block_object_refs` disimpan dalam satu transaksi. Kegagalan harus mempertahankan susunan/konten sebelumnya.
- Placement mengacu ke Object Instance reusable. Menghapus blok hanya melepas relasi placement, bukan menghapus Object Instance.
- Nilai hitung nol pada tabel placement adalah empty state yang valid; dilarang membuat data contoh untuk mengubah hitungan.


## Standar pengujian renderer Object
1. Setiap jenis Object yang masuk registry wajib memiliki cakupan regression test renderer untuk output dasar dan input tidak tepercaya.
2. Data yang berasal dari konfigurasi Object harus di-escape sesuai konteks; HTML hanya boleh melewati sanitizer yang sudah ada. URL publik hanya boleh menggunakan kebijakan allowlist yang dinyatakan pada spesifikasi.
3. Fitur yang memerlukan provider eksternal atau library visualisasi tidak boleh disimulasikan. Sampai integrasi nyata tersedia, tampilkan tautan/data fallback yang jujur dan catat batas implementasinya.
4. Jangan menyatakan renderer diterima sebelum PHPUnit/CI dan pemeriksaan browser lokal memiliki bukti aktual.


5. Assertion regression test harus memeriksa elemen/atribut target secara spesifik; hindari pencarian substring yang juga dapat cocok dengan nama class induk atau identifier lain.


## Form konfigurasi Object per jenis
- Semua form Object baru wajib menyediakan field terstruktur sesuai jenis Object, bukan textarea JSON sebagai antarmuka utama.
- Nama key konfigurasi harus konsisten dengan `PublicObjectRenderer`; perubahan kontrak harus memperbarui form, renderer, test, dan dokumentasi dalam satu unit.
- Repeater item harus mendukung tambah/hapus, memuat ulang konfigurasi tersimpan, mempertahankan urutan, dan tidak mengarang konten bawaan.
- Datatable memetakan nilai baris ke key kolom; Grafik menjaga jumlah data seri sesuai label kategori. Validasi UI tidak menggantikan validasi server-side dan output escaping/sanitization renderer.
- Fitur provider yang belum tersedia harus ditampilkan sebagai input referensi/manual atau status keterbatasan, bukan diklaim sebagai sinkronisasi otomatis.


## Aturan Workspace Object Authoring
1. Tepat tiga jenis one-step (CTA Button, Embed Internal, Embed HTML); sebelas jenis lainnya two-step sesuai Object Authoring Specification.
2. Route create memakai `objects.create`; akses workspace/edit dan penyimpanan instance memakai `objects.update`. Jangan mengandalkan penyembunyian tombol sebagai kontrol permission.
3. Save tahap Pengaturan/Kelola Data wajib merge hanya key tahap yang diedit dengan konfigurasi terbaru; jangan mengganti seluruh config_json dari payload parsial.
4. Setiap edit mengirim `config_version`; server menolak stale version dan tidak melakukan last-write-wins.
5. Unsaved-change guard mencakup perubahan field dan aksi tambah/hapus repeater. Perpindahan tahap tanpa simpan harus meminta konfirmasi eksplisit.
6. Create two-step menyimpan Draft terlebih dahulu; tidak mengaktifkan dan tidak memasang Object ke Page secara otomatis.
7. Jangan menganggap workspace shell sebagai bukti CRUD final tiap jenis. Datatable grid, perubahan stable key, koleksi spesifik, dan provider tetap mengikuti OA-03–OA-05.


## Aturan khusus Datatable Object
1. Nilai baris disimpan sebagai object berdasarkan stable column key, tidak boleh bergantung pada urutan kolom atau posisi input.
2. Reorder kolom hanya mengubah urutan definisi kolom; jangan memindahkan nilai antar-key.
3. Perubahan label tidak mengubah stable key.
4. Rename key yang telah dipakai baris harus meminta konfirmasi dan memindahkan seluruh nilai lama ke key baru secara atomik dalam payload Object.
5. Remove key yang telah dipakai harus meminta konfirmasi eksplisit sebelum menghapus nilai terkait dari seluruh baris.
6. Baris wajib divalidasi terhadap definisi kolom pada server; client-side validation hanya untuk usability.
7. Grid menyediakan aksi tombol/keyboard untuk tambah, edit, hapus, dan reorder baris; jangan menjadikan drag-only sebagai satu-satunya cara.


## Aturan khusus OA-04 — Koleksi data
1. Grafik menyimpan label kategori dan nilai numerik seri secara sejajar; jumlah nilai setiap seri harus sama dengan jumlah label. Menghapus label harus menghapus nilai pada posisi yang sama dari seluruh seri.
2. Reorder label atau seri harus mempertahankan asosiasi data; kontrol tombol Naik/Turun wajib tersedia.
3. Statistik, Kalender, FAQ, Pengumuman, Testimoni, dan Card Collection menggunakan key konfigurasi yang sudah ditetapkan (`items`); jangan membuat schema baru untuk kebutuhan UI.
4. Penghapusan item meminta konfirmasi. Empty state tidak boleh memuat item contoh.
5. Validasi server-side `ObjectConfigValidator` tetap menjadi otoritas. Jangan menyatakan chart interaktif, sumber data otomatis, atau provider integration tersedia tanpa implementasi terpisah.


## Aturan khusus OA-05 — Koleksi konten eksternal
1. Google Drive Album hanya menyimpan URL folder sebagai referensi dan daftar foto manual (`image_url`, `caption`) sampai provider integration benar-benar diimplementasikan dan diuji. Jangan menyebutnya sinkronisasi otomatis.
2. Document Library menyimpan metadata dokumen dan URL; jangan mengklaim upload, penyimpanan file, atau integrasi Media Library jika belum tersedia.
3. Video Gallery menyimpan metadata dan URL video; jangan mengklaim provider validation atau embed player otomatis tanpa implementasi terpisah.
4. Semua koleksi memakai key `items`, mendukung CRUD, konfirmasi hapus, dan reorder dengan kontrol tombol/keyboard.
5. Validasi server-side `ObjectConfigValidator` tetap menjadi otoritas; input URL client tidak menggantikan pemeriksaan server.


## Aturan khusus OA-06 — Single-step Objects
1. CTA Button, Embed Internal, dan Embed HTML tetap satu layar; jangan menambahkan navigasi Pengaturan/Kelola Data untuk ketiganya.
2. CTA Button wajib memiliki label dan URL tujuan; URL server-side harus mengikuti kebijakan HTTPS atau path relatif satu-origin.
3. Embed Internal menerima path relatif satu-origin atau URL HTTPS sesuai validator server; jangan menerima protocol-relative URL atau skema berbahaya.
4. Embed HTML wajib melewati `RichTextSanitizer` server-side sebelum persistensi; pemeriksaan browser hanya untuk usability dan tidak menggantikan sanitasi.
5. Perubahan tampilan/form tidak boleh mengubah kontrak `config_json`, lifecycle, audit, transaksi, atau validasi server.


## Aturan khusus OA-07 — Preview dan public renderer
1. Preview Object harus read-only, hanya memuat instance Aktif yang belum dihapus dan Object Type enabled, serta dilindungi permission `page_blocks.view`.
2. Preview dan public page harus memakai `PublicObjectRenderer` yang sama agar hasil preview tidak menyimpang dari output publik.
3. Renderer hanya boleh mengeluarkan URL HTTPS valid atau path relatif satu-origin; tolak protocol-relative URL, skema berbahaya, whitespace/control/backslash, host malformed, dan user/password pada URL.
4. Semua teks/atribut harus di-escape; HTML Embed tetap melewati `RichTextSanitizer`. Action links eksternal menggunakan `rel="noopener noreferrer"`.
5. Pertahankan semantic HTML dan keyboard-accessible controls. Klaim screen-reader/responsive acceptance hanya setelah uji browser.
6. Audit log yang sudah ada pada write flow dipertahankan; jangan menambahkan event duplikat. Jangan mengklaim cache invalidation tanpa cache layer yang nyata dan teruji.


## Aturan atomicity Object dan Audit

- Setiap mutasi Object yang menghasilkan Audit Event wajib menyimpan mutasi dan event tersebut dalam satu transaksi database.
- Untuk operasi transaksional, AuditLogger harus dipanggil dalam mode fail-closed; kegagalan insert audit membatalkan mutasi utama.
- Create Object Instance Draft tidak boleh berhasil tersimpan tanpa event `object.created`.
- Purge wajib memeriksa hasil delete dan jumlah baris terdampak sebelum audit/commit.
- Jangan mengubah perilaku default AuditLogger untuk event non-transaksional yang sudah ada tanpa audit dampak dan persetujuan terpisah.


## Pemeriksaan hasil transaksi Object

- Setiap operasi Create/Update/Status/Trash/Restore/Purge harus memeriksa `transStatus()` setelah seluruh query dan Audit Event, sebelum commit.
- Nilai balik `transCommit()` wajib diperiksa. Jangan mengirim respons sukses jika status transaksi atau commit gagal.
- Regression test harus mengunci keberadaan pemeriksaan untuk seluruh jalur mutasi, bukan hanya Create/Purge.
## Pemeriksaan awal transaksi Object

- Setiap jalur mutasi Object wajib memeriksa hasil `transBegin()` sebelum menjalankan query mutasi atau menulis Audit Event.
- Jika transaksi tidak berhasil dimulai, hentikan operasi; jangan lanjutkan ke query, audit, atau respons sukses.
- Regression contract harus mencakup seluruh jalur Create, Update, Status, Trash, Restore, dan Purge.
## Koneksi transaksi dan Audit Object

- Audit Event untuk mutasi Object harus menggunakan instance koneksi database yang sama dengan transaksi mutasi bisnis.
- Jangan mengandalkan asumsi bahwa pemanggilan koneksi default yang terpisah selalu identik dengan koneksi transaksi pemanggil.
- AuditLogger boleh mempertahankan koneksi default untuk pemanggil non-transaksional; pemanggil transaksional wajib memberikan koneksi secara eksplisit.

## Verifikasi permission Object

- Setiap endpoint Object wajib memakai permission server-side yang sesuai; menyembunyikan tombol/menu bukan kontrol akses.
- Test source/contract untuk route, filter, dan PermissionService hanya membuktikan pola implementasi pada source. Jangan menyatakan HTTP authorization lulus tanpa pengujian request langsung dengan user/role yang sesuai.
- Permission harus diuji untuk akses diizinkan, ditolak, user nonaktif, permission kosong/tidak cocok, dan akses langsung ke endpoint mutasi.

## Preservasi input workspace Object

- Kegagalan validasi, konflik yang tidak memerlukan reload data terbaru, atau kegagalan transaksi pada form Object harus mempertahankan input pengguna melalui mekanisme flash input CI4.
- View wajib memulihkan konfigurasi yang dikirim, identitas Object, dan tahap workspace secara aman; JSON yang tidak valid tidak boleh dieksekusi sebagai JavaScript.
- Konflik `config_version` yang stale harus memuat versi terbaru dan tidak boleh diam-diam menerapkan ulang input lama ke konfigurasi yang telah berubah.
- Automated source/contract tests tidak menggantikan uji browser untuk memastikan nilai form benar-benar tampil setelah redirect.


## Empty state Object

- Empty state harus menggambarkan kondisi data aktual secara jujur: schema belum tersedia, Object Library kosong, Trash kosong, koleksi belum memiliki item, grafik belum memiliki label/seri, atau Datatable belum memiliki kolom/baris.
- Jangan mengisi empty state dengan contoh, placeholder yang tampak seperti data resmi, atau data simulasi.
- Automated source/contract coverage tidak menggantikan pemeriksaan browser pada kondisi kosong.


## Kontrak keamanan Rich Text Sanitizer

- Rich Text hanya boleh mengeluarkan tag dan atribut yang secara eksplisit diizinkan sanitizer.
- Elemen aktif/embedded yang masuk daftar drop harus dihapus bersama kontennya; atribut event handler, style, dan atribut lain yang tidak diizinkan tidak boleh lolos.
- Link hanya boleh menggunakan skema yang disetujui sanitizer; skema berbahaya termasuk yang disamarkan melalui HTML entity harus ditolak.
- Test sanitizer tidak boleh dianggap sebagai pengganti pengujian keamanan terintegrasi atau browser.


## Bukti penutupan Unit 1.9 — 26 Desember 2026
- TC-OBJ-081 Pass pada automated source/contract berdasarkan PHPUnit lokal pemilik (105 tests / 596 assertions) dan CI #868 (PHP 8.2/8.4 jobs success).
- Jangan menyamakan hasil contract test dengan security review atau browser acceptance; keduanya tetap harus diuji terpisah.

## Aturan validasi host HTTPS untuk Object URL

- URL HTTPS yang diterima validator harus memiliki host dengan sintaks domain yang valid atau alamat IP yang valid.
- Host tidak boleh mengandung whitespace atau karakter ilegal; URL dengan userinfo/credential ditolak.
- Path lokal satu-origin tetap boleh digunakan pada field yang memang menerima path lokal.
- Validasi server-side wajib konsisten dengan kebijakan URL renderer; test kontrak tidak menggantikan browser/security acceptance.


## Bukti penutupan Unit 1.10 — 26 Desember 2026
- TC-OBJ-082 Pass untuk automated unit/contract coverage berdasarkan PHPUnit lokal pemilik PHP 8.2.12 / PHPUnit 10.5.67 (106 tests / 600 assertions) dan CI #877 (PHP 8.2/8.4 jobs success).
- Hasil tersebut tidak menggantikan security review maupun browser acceptance; keduanya tetap harus diuji terpisah.
