# Baseline Audit Implementasi 14 Object — 26 Desember 2026

**Repository:** `Al-Faroz/CMS_LT`  
**Branch/source baseline:** `main`, commit `e7881424b36fe05e1e223c7d2b7ffcfaca489763`  
**Basis:** Master Dokumen Utama, Object Authoring Specification §2–10, Object Authoring Gap Audit 25 Desember 2026, source Form/Validator/Controller/Renderer, regression tests, dan keputusan eksplisit pemilik.  
**Jenis pemeriksaan:** source/document/test review. Bukan browser acceptance atau verifikasi provider runtime.

## 1. Ringkasan baseline

- Registry dan renderer mengenali 14 jenis Object.
- Authoring workspace memiliki pola 3 jenis 1 Step dan 11 jenis 2 Step.
- Penyimpanan memakai `object_instances.config_json`; kontrak Draft parsial, aktivasi, version check, permission, dan sanitasi server-side sudah memiliki implementasi/test coverage, tetapi acceptance browser belum dibuktikan.
- Source terbaru memperbaiki konfigurasi awal kosong agar dikirim sebagai JSON object, bukan JSON array.
- Regression tests lama masih memiliki dua assertion yang mengharapkan pola clone konfigurasi sebelumnya. Assertion diselaraskan dengan object spread yang sekarang dipakai source.
- CI #751 pada commit `563b75a12c0e049955b9d86974b84da515bcba54`: PHP 8.2 dan PHP 8.4 Pass, masing-masing 81 tests / 454 assertions. CI #752 untuk commit dokumentasi berikutnya masih berjalan saat baseline ini dicatat.
- Browser acceptance per Object, responsive, keyboard, accessibility, dan Owner Accepted tetap belum dibuktikan.

## 2. Matriks baseline 14 Object

| Object | Source yang tersedia pada baseline | Bug terkonfirmasi | Gap implementasi terhadap keputusan/spesifikasi | Belum diputuskan / batas | Status awal |
|---|---|---|---|---|---|
| CTA Button | Form satu langkah; field label/URL; validator; renderer tautan/tombol | Belum ada bug runtime yang dibuktikan dari audit statis | Opsi tampilan perlu dicocokkan dengan kontrak yang disetujui; browser test label, URL, dan renderer | Detail opsi tampilan yang tidak ada di keputusan tidak boleh direka | Implemented sebagian; browser Not Run |
| Datatable | Definisi kolom stable key; grid CRUD baris; reorder; pemetaan rename/remove; renderer semantic table | Tidak ada bug baru yang dibuktikan oleh baseline statis | Tipe kolom yang disetujui (11 tipe) belum menjadi kontrak lengkap; validasi/format per tipe; search dan pagination client-side opsional | Tidak boleh menambah server-side search/pagination | Implemented sebagian; type contract gap |
| Grafik | Editor kategori/seri; validasi jumlah nilai; nilai baru kosong; renderer fallback tabel aksesibel | Perilaku nilai otomatis nol telah diperbaiki sebelum baseline ini | Pilihan Bar/Column, Line, Pie, Doughnut dan opsi visual spesifik tipe belum lengkap | Chart library interaktif tetap dependency/keputusan terpisah | Implemented sebagian; chart options gap |
| Statistik | CRUD metrik; field format angka, satuan, sumber; sumber wajib saat aktivasi; renderer menampilkan nilai/satuan/sumber | Belum ada bug baru yang dibuktikan | Perilaku formatting angka belum lengkap; perlu verifikasi semua format dan output renderer | Jangan menyamakan konfigurasi format yang tersimpan dengan formatting yang sudah berjalan | Implemented sebagian; formatting gap |
| Kalender | CRUD agenda; timezone, date_format, waktu selesai; validasi tanggal/rentang/ISO; renderer format mulai/selesai | Bug validasi rentang dan format selesai sudah memiliki regression fix | Verifikasi opsi tampilan dan alur browser; pastikan konfigurasi lama tetap kompatibel | Lokasi, tautan, recurrence tidak ditambahkan tanpa keputusan | Implemented sebagian; browser Not Run |
| Album Foto Google Drive | Referensi folder URL; editor foto manual (URL gambar/caption); renderer galeri/link item | Belum ada bug runtime yang dibuktikan | Belum memenuhi perilaku disetujui: website menampilkan isi folder Drive; klik foto membuka Google Drive Viewer pada tab/window baru | Mekanisme teknis untuk membaca isi folder perlu diverifikasi; jangan menganggap URL folder otomatis berarti sync/API | Gap produk/teknis utama |
| Embed Internal | Form satu langkah URL/path; validator HTTPS/path relatif; renderer menghasilkan tautan | Belum ada bug runtime yang dibuktikan | Keputusan pemilik adalah upload satu file HTML; source saat ini masih model URL/path/link | Cara penyajian dan batas eksekusi file harus mengikuti keputusan keamanan/Storage | Gap terhadap keputusan pemilik |
| Embed HTML | Form HTML satu langkah; RichTextSanitizer di server; renderer sanitasi | Belum ada bug keamanan runtime yang dibuktikan dari audit statis | Opsi penyajian perlu diperiksa terhadap spesifikasi; browser test sanitasi dan output | Script/event handler/URL berbahaya tidak boleh diizinkan tanpa keputusan keamanan khusus | Implemented sebagian; security/browser test pending |
| FAQ / Tanya Jawab | CRUD pertanyaan/jawaban; reorder; renderer disclosure semantic | Belum ada bug baru yang dibuktikan | Opsi tampilan dan browser accessibility/responsive perlu diverifikasi | Jangan menambahkan opsi yang belum ditetapkan | Implemented sebagian; browser Not Run |
| Document Library | CRUD judul/deskripsi/URL; renderer daftar tautan | Belum ada bug baru yang dibuktikan | Metadata dan opsi tampilan belum lengkap; upload internal belum tersedia | Upload mengikuti Media Library; tidak boleh membuat upload paralel | Implemented sebagian; Media Library dependency |
| Video Gallery | CRUD judul/deskripsi/video_url; renderer tautan | Belum ada bug baru yang dibuktikan | Provider allowlist, metadata/thumbnail, dan playback belum tersedia lengkap | YouTube prioritas; external video URL dan Google Drive sesuai kemampuan yang diverifikasi. Jangan auto-embed URL sembarang | Implemented sebagian; provider/playback gap |
| Pengumuman Popup/Modal | Source lama berupa koleksi item pengumuman dan renderer daftar/article | Ketidaksesuaian konsep terkonfirmasi: source lama bukan popup yang dimaksud pemilik | Perlu desain dan implementasi ulang sebagai popup/modal; jangan menganggap CRUD daftar sebagai acceptance | Dikerjakan paling akhir setelah 13 Object lain dan integrasi/acceptance-nya. Rincian timer, kemunculan ulang, dan banyak popup Aktif TBD | Ditunda; bukan bagian unit berjalan |
| Testimoni / Ulasan | Editor koleksi item dan renderer testimoni | Belum ada bug baru yang dibuktikan | Lengkapi status Ditampilkan/Disembunyikan dan verifikasi CRUD/atribusi/foto opsional sesuai keputusan pemilik | Tidak ada form publik atau workflow moderasi berjenjang; pengelola memastikan consent untuk identitas/foto | Implemented sebagian; visibility gap |
| Card Collection | CRUD kartu dengan judul/deskripsi/gambar URL/tautan; renderer card | Belum ada bug baru yang dibuktikan | Opsi layout/tampilan dan browser test; validasi referensi gambar/URL | Media Library mengikuti kontraknya; jangan membuat upload paralel | Implemented sebagian; layout gap |

## 3. Fondasi lintas Object

| Area | Bukti source/test yang ditemukan | Tindak lanjut |
|---|---|---|
| JSON object kosong | Form encode konfigurasi awal sebagai object; regression test eksternal mengunci perilaku | CI #751 Pass; browser create/save/reload tetap perlu diuji |
| Draft/aktivasi | Validator dipanggil untuk save dan aktivasi | Audit tiap jenis dan uji browser |
| Pemisahan Pengaturan/Kelola Data | Merge key konfigurasi dan workspace_step ada di Controller | Uji tidak kehilangan data lintas tahap |
| Version check | config_version dibandingkan sebelum update | Uji konflik dua sesi |
| Input gagal validasi | Old input/config dipulihkan pada form | Uji browser dengan input invalid |
| CRUD/reorder | Repeater dan grid mendukung operasi koleksi | Uji tiap Object, konfirmasi hapus, dan persist reload |
| Permission/audit/transaksi | Route permission, transaksi, dan event audit ditemukan pada alur utama | Verifikasi failure path dan audit browser |
| Sanitasi/URL | RichTextSanitizer dan safeUrl tersedia | Regression/security/browser tests |
| Empty state | Tidak ada fixture dummy yang ditetapkan sebagai data produksi | Verifikasi setiap renderer tanpa item |

## 4. Pemisahan Bug, Gap, dan TBD

- **Bug:** hanya dicatat jika ada reproduksi atau bukti source/test yang menunjukkan perilaku salah. Tidak ada bug runtime browser baru yang dapat diklaim dari audit statis ini.
- **Gap:** kebutuhan yang sudah disetujui tetapi belum tersedia, terutama tipe kolom Datatable, tipe/opsi Grafik, formatting Statistik, perilaku folder Album Drive, upload file Embed Internal, visibility Testimoni, dan layout Card Collection.
- **Belum diputuskan:** rincian yang tidak boleh diasumsikan, termasuk provider integration yang membutuhkan mekanisme tambahan, kebijakan timer/kemunculan ulang Pengumuman, dan rincian opsi visual yang belum ditetapkan.
- **Perlu Verifikasi:** seluruh perilaku browser, responsive, keyboard, accessibility, dan provider runtime.

## 5. Evidence dan batas klaim

- CI #751: [GitHub Actions](https://github.com/Al-Faroz/CMS_LT/actions/runs/51885729990) — PHP 8.2 dan PHP 8.4 Pass; masing-masing 81 tests / 454 assertions.
- CI #752 berjalan untuk commit dokumentasi setelah #751 ketika baseline ini disusun.
- Test Case Register berisi 107 skenario sebelum tambahan TC-OBJ-064–067 untuk konsep popup.
- Source review tidak membuktikan browser acceptance, MariaDB runtime, Google Drive folder access, YouTube/Drive playback, screen-reader, keyboard, atau responsive acceptance.
- Tidak ada perubahan schema/database/SQL/Migration/Seeder/dependency/data produksi pada baseline.
