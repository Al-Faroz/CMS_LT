# PLAN PERBAIKAN BUG & GAP IMPLEMENTASI OBJECT — CMS LT

**Versi:** 1.0 | **Tanggal:** 26 Desember 2026  
**Status:** Rencana kerja aktif. Baseline source: branch main, commit `e7881424b36fe05e1e223c7d2b7ffcfaca489763`.

## Tujuan
Menuntaskan 14 jenis Object secara bertahap, konsisten, aman, dan terbukti melalui pengujian. Satu Object harus selesai dan diterima sebelum berpindah ke Object berikutnya.

## 1. Aturan pelaksanaan
1. Master, spesifikasi, dan persetujuan eksplisit pemilik menjadi acuan; persetujuan pemilik mengungguli rekomendasi.
2. Jangan membuat perilaku/keputusan produk berdasarkan asumsi.
3. Pisahkan Bug, Gap Implementasi, Belum Diputuskan, dan Perlu Verifikasi.
4. Jangan menghapus atau merusak konfigurasi/data Object yang sudah ada.
5. Perubahan kontrak harus konsisten pada Form, Validator, Controller, penyimpanan, Renderer, dan Test.
6. Tidak boleh ada data dummy di produksi.
7. Perubahan database hanya melalui SQL script dan persetujuan tersendiri; tanpa Migration/Seeder.
8. Setiap unit wajib memiliki regression test.
9. Selesaikan satu Object sampai acceptance terpenuhi sebelum beralih.
10. Jangan menyisipkan integrasi provider, Media Library, atau keputusan yang belum disetujui.
11. Setiap unit: PHPUnit, CI PHP 8.2/8.4, browser verification, dokumentasi/Test Case Register, laporan bukti, lalu tunggu persetujuan pemilik sebelum unit berikutnya.
12. CI Pass tidak sama dengan Browser Verified atau Owner Accepted.

## 2. Tahap 0 — Baseline dan audit source
Periksa branch/commit/working tree yang terlihat, CI terakhir, Form, Validator, Controller, penyimpanan JSON, Renderer, preview, permission, transaksi, audit, version check, regression tests, Test Case Register, kompatibilitas konfigurasi lama, dan bukti browser yang benar-benar ada.

**Output:** Matriks Baseline 14 Object: kebutuhan/kontrak, keputusan pemilik, implementasi source, bug, gap, hal belum diputuskan, test, CI, browser, acceptance. Audit statis bukan browser acceptance. Tanpa bukti, status tetap Not Run/Not Verified.

## 3. Tahap 1 — Fondasi lintas Object
- Konfigurasi JSON selalu object yang benar.
- Draft parsial; aktivasi memvalidasi seluruh konfigurasi dan item.
- Save Pengaturan tidak merusak Kelola Data dan sebaliknya.
- Input dipertahankan saat validasi gagal.
- Optimistic concurrency/version check menolak stale update.
- CRUD, konfirmasi hapus, dan reorder konsisten.
- Permission server-side, transaksi, dan audit konsisten.
- Empty state jujur tanpa data sintetis.
- Renderer melakukan escaping, sanitasi, dan validasi URL sesuai kontrak.

## 4. Tahap 2 — 13 Object non-Pengumuman
Urutan wajib; setiap Object harus lulus acceptance sendiri sebelum berpindah.

### 1. CTA Button — 1 Step
Lengkapi opsi tampilan yang disetujui; label dan tujuan wajib saat aktivasi; validasi URL; uji renderer tombol/tautan, Draft parsial, dan data lama.

### 2. Datatable — 2 Step
Tipe kolom disetujui: Text, Long Text, Integer, Decimal, Currency, Date, DateTime, Boolean, Email, URL, Select. Verifikasi stable key, CRUD/validasi per tipe, reorder tanpa mengubah pasangan nilai, rename/remove key dengan pemetaan/penghapusan eksplisit dan konfirmasi, semantic table, empty state. Search dan pagination opsional serta seluruhnya client-side; jangan menambahkan server-side search/pagination.

### 3. Grafik — 2 Step
Tipe disetujui: Bar/Column, Line, Pie, Doughnut. Verifikasi kategori/seri, jumlah nilai, validasi numerik, nilai baru kosong (bukan nol), opsi hanya relevan dengan tipe, dan fallback tabel aksesibel. Chart library interaktif adalah keputusan/dependency terpisah.

### 4. Statistik — 2 Step
Lengkapi format angka dan perilaku formatting, satuan, sumber/definisi. Sumber/definisi wajib saat aktivasi. Renderer konsisten.

### 5. Kalender — 2 Step
Lengkapi preferensi tampilan, zona waktu, format tanggal, validasi mulai/selesai, dan renderer. Lokasi, tautan, recurrence tidak ditambahkan tanpa keputusan.

### 6. Album Foto Google Drive — 2 Step
Perilaku disetujui: pengelola memasukkan tautan folder; website menampilkan isi folder sebagai galeri; pengunjung memilih foto; foto terbuka di tab/window baru melalui Google Drive Viewer. Verifikasi mekanisme teknis yang benar-benar dapat menampilkan isi folder, caption, urutan, URL, renderer, empty/error state. Jangan mengklaim URL folder otomatis terbaca/sinkron. API, picker, atau sync bukan scope otomatis; jika diperlukan, minta keputusan dahulu.

### 7. Embed Internal — 1 Step
Keputusan pemilik: unggah satu file HTML. Verifikasi form, validasi file, storage, penyajian, dan keamanan. Selaraskan dengan Media Library/Storage. Jangan mengubah menjadi tautan biasa atau mengasumsikan script bebas boleh dieksekusi.

### 8. Embed HTML — 1 Step
Lengkapi opsi penyajian yang disetujui; HTML melalui RichTextSanitizer; uji script, event handler, URL berbahaya, dan request langsung.

### 9. FAQ / Tanya Jawab — 2 Step
Lengkapi opsi tampilan; CRUD pertanyaan/jawaban, validasi, reorder, struktur aksesibel, dan empty state.

### 10. Document Library — 2 Step
Lengkapi opsi tampilan dan metadata; validasi tipe/URL/urutan; renderer. Upload internal mengikuti Media Library; jangan mengklaim upload yang belum ada atau membuat upload paralel.

### 11. Video Gallery — 2 Step
Arah provider disetujui: YouTube prioritas, external video URL, Google Drive. Verifikasi metadata, provider, format identifikasi, URL, thumbnail, playback. Jangan mengubah URL sembarang menjadi embed atau menjanjikan playback Drive yang belum terbukti.

### 12. Testimoni / Ulasan — 2 Step
Arah disetujui: dikelola Pengelola Konten, tanpa form publik dan tanpa workflow moderasi berjenjang; status Ditampilkan/Disembunyikan; nama/atribusi dan foto opsional; pengelola memastikan persetujuan publikasi jika identitas/foto seseorang digunakan. Uji CRUD, status, urutan, renderer. Jangan membuat identitas/testimoni contoh.

### 13. Card Collection — 2 Step
Lengkapi opsi layout/tampilan; CRUD kartu, judul, deskripsi, gambar/tautan opsional, validasi, reorder, renderer. Media Library mengikuti kontraknya; jangan membuat upload paralel.

## 5. Tahap 3 — Integrasi dan acceptance 13 Object
Setelah seluruh 13 Object selesai: uji create sampai aktivasi, Pengaturan/Kelola Data, save/reload/edit/delete, satu instance di beberapa Page, Page terdampak, preview/public renderer, permission/audit/transaksi/version conflict, kompatibilitas data lama, keyboard, responsive, accessibility, browser console, dan ketiadaan data dummy. Tahap ini wajib selesai sebelum Pengumuman dimulai.

## 6. Tahap 4 — Pengumuman Popup/Modal (PALING AKHIR)
Instruksi pemilik: Pengumuman dikerjakan setelah seluruh 13 Object lain dan integrasi/acceptance 13 Object selesai. Jangan menyisipkannya di unit lain.

Pengumuman adalah **popup/modal**, bukan Post, daftar berita, atau kumpulan artikel. Perilaku tingkat tinggi yang disampaikan pemilik:
- popup muncul ketika website dibuka;
- konten dapat memuat gambar, teks/informasi, tombol/CTA;
- pengunjung dapat menutup secara manual;
- popup dapat menutup otomatis setelah durasi tertentu.

Sebelum implementasi, tetapkan hanya rincian yang belum diputuskan: struktur/kombinasi komponen; durasi dan awal hitung mundur; kemunculan ulang setelah ditutup; aturan banyak popup Aktif; detail desktop/mobile dan aksesibilitas. Jangan menebak.

Implementasi daftar-item Pengumuman saat ini adalah perilaku lama, bukan acceptance konsep popup. Jangan menghapus atau mengonversi data lama sebelum strategi kompatibilitas disetujui. Setelah keputusan rinci tersedia, revisi FR-061 dan §6.12, lalu implementasikan Form, Validator, Controller, penyimpanan, Renderer, dan Test. Uji muncul, Close manual, auto-close, lifecycle, responsive, aksesibilitas, dan kemunculan ulang sesuai keputusan final.

## 7. Tahap 5 — Final integration 14 Object
Setelah Pengumuman selesai, ulangi regression seluruh 14 Object, Page placement/reusable, preview/public renderer, permission/audit/concurrency, data lama, responsive, keyboard, accessibility, dan browser console.

## 8. Dokumentasi wajib
Setiap unit memperbarui dokumen relevan: Master, Object Authoring Specification, Functional Requirements jika berubah, Catatan Progres, Changelog, tahapan, dan Test Case Register. Catat commit, file, PHPUnit, CI PHP 8.2/8.4, browser evidence, runtime, isu terbuka, dan acceptance. Jangan mengisi hasil yang belum dilakukan.

## 9. Kriteria selesai
Object selesai hanya jika kebutuhan disetujui tersedia; tidak ada bug alur utama; Form/Validator/storage/Renderer konsisten; Draft/aktivasi benar; regression lulus; CI PHP 8.2 dan 8.4 lulus; browser verified; data lama aman; tanpa dummy; dokumentasi/register lengkap; dan pemilik menerima hasil.

Status dipisahkan: **Implemented**, **Automated Test Pass**, **Browser Verified**, **Owner Accepted**. CI Pass saja tidak cukup.
