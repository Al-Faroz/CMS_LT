# Audit Kesenjangan Object Authoring — 25 Desember 2026

**Basis pemeriksaan:** `main` pada saat pemeriksaan.  
**Sumber normatif:** `docs/Master_Dokumen_Utama.md` §4, §6, §9–10; `docs/specifications/13-OBJECT-AUTHORING-SPECIFICATION.md` §2–10.  
**Source diperiksa:** `app/Views/objects/form.php`, `app/Libraries/Objects/ObjectConfigValidator.php`, `app/Controllers/Objects.php`, `app/Libraries/Pages/PublicObjectRenderer.php`, dan contract tests Object Authoring.

## 1. Hasil matriks 14 Object

| Object | Pola disetujui | Yang tersedia pada source | Kesenjangan terhadap spesifikasi |
|---|---|---|---|
| CTA Button | 1 Step | Field label/URL; server-side safe URL validator; renderer link | Opsi tampilan tambahan belum didefinisikan rinci; jangan menambah enum tanpa keputusan. |
| Datatable | 2 Step | Definisi kolom stable key, rename/remap, 11 tipe kolom tervalidasi, CRUD baris, renderer semantic table | Kontrak tipe kolom dan nilai telah diimplementasikan; reorder/rename/remove yang membutuhkan mapping masih memerlukan acceptance browser/integration. |
| Grafik | 2 Step | Enum Bar/Column, Line, Pie, Doughnut; seri numerik tervalidasi; Chart.js lokal dari Vite; canvas visual dan tabel aksesibel | Browser visual acceptance dan deployment build hosting belum dibuktikan; Pie/Doughnut memvisualisasikan seri pertama jika multi-seri. |
| Statistik | 2 Step | CRUD label/nilai/satuan/sumber; renderer nilai numerik dengan CountUp.js 2.10.1; reduced-motion dan SSR fallback | number_format tersimpan tetapi belum diterapkan; format/locale/rounding rules belum disetujui. Browser visual acceptance masih terbuka. |
| Kalender | 2 Step | CRUD tanggal mulai/selesai, judul/deskripsi; IANA timezone/date format/range validation; renderer agenda | Browser timezone, responsive, dan visual acceptance masih diperlukan; recurrence/lokasi tetap di luar kontrak baseline. |
| Album Foto Google Drive | 2 Step | URL folder, foto manual, caption, URL Google Drive Viewer per item; renderer host allowlist dan responsive grid foto 4:3 | Tidak ada folder sync/API; URL Viewer nyata belum diuji dan opsi tampilan tambahan belum ditetapkan. |
| Embed Internal | 1 Step | URL/path same-origin atau HTTPS; renderer link aman dengan accessible label | HTML upload masih menunggu Media Library/storage contract; tidak diasumsikan iframe atau arbitrary embed. |
| Embed HTML | 1 Step | Field HTML; server-side RichTextSanitizer dan regression untuk event/script/iframe/unsafe URL | Sanitizer masih render inline di app origin; isolated asset/origin, Embed HTML Bridge, sandbox/CSP wajib dari Technical Standards belum tersedia. |
| FAQ/Tanya Jawab | 2 Step | CRUD pertanyaan/jawaban/reorder; semantic details/summary; empty state | Opsi tampilan tambahan belum ditetapkan; keyboard/screen-reader/browser acceptance tetap diperlukan. |
| Document Library | 2 Step | CRUD judul/deskripsi/URL; safe URL renderer dan accessible link label | Tipe/ukuran/file metadata dan upload menunggu Media Library contract; tidak ada upload paralel. |
| Video/Video Gallery | 2 Step | CRUD judul/deskripsi/provider/URL; provider enum YouTube/Google Drive/external; host allowlist; YouTube privacy-enhanced player, Google Drive preview, thumbnail opsional, external link-only | Browser playback/provider acceptance, Drive permission cases, dan provider compliance belum dilakukan. |
| Pengumuman | 2 Step | CRUD judul/isi/tanggal opsional/URL; renderer `<time>` dan accessible link label | Status/publishing lifecycle per item belum disepakati; automatic scheduling tidak termasuk. |
| Testimoni/Ulasan | 2 Step | CRUD atribusi/isi; foto opsional dengan safe URL; status Ditampilkan/Disembunyikan; horizontal scroller responsif keyboard-focusable dengan scroll snap/reduced-motion | Consent identitas/foto/isi, hak penggunaan foto, serta audit moderasi tetap perlu dipastikan sebelum acceptance publik. |
| Card Collection | 2 Step | CRUD judul/deskripsi/gambar URL/URL tujuan; image/text link; responsive CSS grid, gambar 16:9, accessible label | Layout selector/varian terkonfigurasi belum memiliki enum/aturan; referensi Media Library belum terintegrasi. |

## 2. Kontrak lintas Object

- Matriks 3 jenis 1 Step dan 11 jenis 2 Step sesuai dengan Master dan source.
- Satu Object Instance tetap memiliki lifecycle Draft/Aktif/Nonaktif; tahap workspace bukan entitas/status baru.
- Konfigurasi saat ini disimpan di `object_instances.config_json`; tidak ditemukan kebutuhan untuk membuat tabel per jenis hanya demi UI.
- Draft parsial, validasi aktivasi, optimistic version check, permission route, sanitizer HTML, dan URL validation tersedia pada source.
- Reusable placement dan preview aktif/read-only merupakan bagian terpisah dari authoring; status acceptance browser tetap perlu bukti.
- Renderer memiliki cabang untuk 14 jenis. Grafik kini memiliki visualisasi interaktif Chart.js lokal dengan tabel aksesibel. Album Google Drive belum melakukan pembacaan folder/provider. Jangan menyatakan integrasi tersebut tersedia.
- Contract test yang diperiksa membuktikan struktur source melalui assertion, bukan acceptance visual/browser.

## 3. Keputusan yang sudah jelas vs belum ditetapkan

**Dapat dikerjakan tanpa keputusan produk baru:** melengkapi field authoring yang sudah secara eksplisit diwajibkan spesifikasi dan tidak membutuhkan perilaku provider baru, setelah nama/key/validasi kontraknya ditetapkan konsisten pada form, validator, renderer, dan tests. Kandidat paling jelas: konfigurasi tampilan dasar Grafik, Statistik, Kalender, FAQ, Pengumuman, Testimoni, dan Card Collection.

**Tidak boleh diasumsikan atau dibangun dengan desain rekaan:** pemilihan/otorisasi Google Drive dan cara membaca foto folder; provider Video dan format video ID; upload file Document Library sebelum Media Library; perilaku Embed Internal (tautan vs iframe/embedded content); kebijakan status/moderasi Testimoni dan Pengumuman; recurrence Kalender; tipe kolom Datatable; serta detail opsi visual yang belum memiliki nilai/enum/aturan pada spesifikasi.

## 4. Batas pemeriksaan dan status

Ini adalah pemeriksaan statis source dan kontrak dokumen. Bukan browser acceptance, uji aksesibilitas, uji responsive, uji provider, atau acceptance pemilik. Tidak ada perubahan kode, schema, SQL, dependency, atau data pada audit ini.

## 5. Referensi source

- `docs/Master_Dokumen_Utama.md` — katalog 14 Object, arsitektur, lifecycle, status OA.
- `docs/specifications/13-OBJECT-AUTHORING-SPECIFICATION.md` — §2–10, kontrak pola dan field setiap Object.
- `app/Views/objects/form.php` — workspace dan field aktual.
- `app/Libraries/Objects/ObjectConfigValidator.php` — normalisasi dan validasi server-side.
- `app/Controllers/Objects.php` — save, version guard, activation, affected pages.
- `app/Libraries/Pages/PublicObjectRenderer.php` — presentasi publik aktual.
- `tests/unit/*Object*Test.php` — contract/regression coverage.


## 6. Perubahan setelah audit — 25 Desember 2026
- Pengumuman: tanggal opsional `date` telah ditambahkan pada form, validator, renderer, dan regression test.
- Grafik: sel nilai baru tidak lagi diisi `0` otomatis; nilai aktual wajib dimasukkan sebelum aktivasi.
- Kalender: validasi rentang mulai/selesai ditambahkan; waktu selesai tidak boleh mendahului waktu mulai.
- Ketiga perubahan tersebut telah masuk `main`. CI #686 Pass untuk perubahan Pengumuman dan pencegahan nilai sintetis Grafik. CI khusus perubahan validasi rentang Kalender masih menunggu.


## 7. Verifikasi lanjutan setelah audit — 26 Desember 2026

- **Datatable:** gap 11 tipe kolom telah ditutup pada source. Server memvalidasi tipe dan nilai; renderer memiliki empty state dan mempertahankan nilai Boolean false. TC-OBJ-084/085 Pass pada CI #930/#932 (PHP 8.2/8.4).
- **Grafik:** pengaturan enum Bar/Column, Line, Pie, Doughnut divalidasi; Chart.js 4.6.4 dibundel melalui Vite 8.4.6 dan membangun visualisasi dari tabel server-rendered. Tabel aksesibel tetap tersedia. TC-OBJ-128 Pass pada CI #1094; browser/deployment acceptance masih terbuka.
- **Statistik:** field `number_format` tetap belum berfungsi di renderer. Format angka belum memiliki enum/aturan format yang disetujui; tidak diimplementasikan dengan asumsi locale atau pemisah.
- **Kalender:** field zona waktu dan format tanggal, validasi IANA/time range, serta renderer tanggal/waktu tersedia pada source; browser acceptance masih menunggu.
- **Album Google Drive:** item gambar manual, caption, dan URL Google Drive Viewer per foto tersedia; renderer memeriksa host dan menyediakan fallback aman. Sinkronisasi folder/API tidak tersedia; URL Viewer file nyata belum diuji.
- **Embed Internal:** renderer menghasilkan tautan aman dan accessible label. Upload satu file HTML masih memerlukan kontrak Media Library/storage, validasi file, dan penyajian aman; tidak diganti dengan asumsi iframe.
- **Embed HTML:** sanitizer server-side dan regression markup tersedia, tetapi konten masih dirender inline pada app origin. Isolated asset/origin, Embed HTML Bridge, sandbox/CSP tetap belum tersedia sesuai Technical Standards.
- **FAQ:** CRUD/reorder dan markup details/summary tersedia; opsi tampilan tambahan belum ditetapkan.
- **Document Library:** judul/deskripsi/URL tersedia. Metadata tipe/ukuran dan upload menunggu kontrak Media Library; tidak membuat upload paralel.
- **Video Gallery:** provider enum dan host allowlist; YouTube privacy-enhanced embed; Google Drive preview; external tetap link-only; thumbnail opsional dengan URL aman dan alt text. TC-OBJ-120/121 lulus CI #1071/#1074. Browser playback, responsive, akses Drive, dan provider compliance masih perlu acceptance.
- **Testimoni:** CRUD isi/atribusi dan status Ditampilkan/Disembunyikan telah tersedia; renderer menyembunyikan item hidden. Consent/identitas dan audit moderasi tetap memerlukan kebijakan/acceptance.
- **Card Collection:** CRUD kartu/gambar/tautan tersedia; layout options belum ditetapkan.
- Ini tetap audit source/contract. Browser, MariaDB, provider, responsive/accessibility visual, dan owner acceptance belum dibuktikan oleh CI.


### Koreksi FAQ setelah audit — 26 Desember 2026

- FAQ public renderer kini memiliki empty state eksplisit ketika tidak ada pertanyaan valid. TC-OBJ-087 menutup automated source/contract gap untuk kondisi kosong.
- Opsi tampilan FAQ yang belum ditetapkan tetap tidak direka.


- CI #937 pada commit FAQ empty-state renderer: PHP 8.2 dan PHP 8.4 masing-masing **118 tests / 672 assertions — Pass**. Bukti automated contract tidak menggantikan browser acceptance.

### Catatan security dan dependency yang masih terbuka — 26 Desember 2026

- **Embed HTML isolation:** source saat ini menjalankan hasil RichTextSanitizer inline pada halaman publik. Ini menutup markup aktif yang diketahui oleh sanitizer, tetapi belum memenuhi Technical Standards §5/§9 yang mensyaratkan asset Embed HTML terisolasi dan disajikan dari origin/subdomain terpisah melalui Embed HTML Bridge dengan sandbox/CSP. Jangan menandai Embed HTML security acceptance selesai sebelum bridge dan origin isolation tersedia serta diuji.
- **Grafik interaktif:** Chart.js 4.6.4 dan Vite 8.4.6 telah dipin dalam package.json/package-lock; MIT license tercatat, npm audit high+ lulus tanpa vulnerability, dan production build CI berhasil. Tabel aksesibel tetap tersedia. Browser visual acceptance dan hosting build/deployment masih terbuka.
- **Statistik:** CountUp.js 2.10.1 telah dipin dan digunakan untuk animasi metrik numerik; dynamic import hanya saat metrik ada, menghormati reduced-motion, dan mempertahankan nilai SSR sebagai fallback. number_format tetap TBD dan belum diterapkan.


### Video Gallery provider validation — 26 Desember 2026

- Provider YouTube, Google Drive, dan URL eksternal kini dipilih eksplisit dan divalidasi server-side; host YouTube/Drive diperiksa sesuai provider.
- Pada perubahan awal provider, renderer masih link-only. Implementasi lanjutan kini menyediakan YouTube privacy-enhanced player dan Google Drive preview; external URL tetap link-only. Browser/provider acceptance tetap terbuka.


- TC-OBJ-088 lulus pada CI #941: PHP 8.2/8.4 masing-masing **121 tests / 691 assertions — Pass**. Playback/provider browser acceptance belum diverifikasi.


- Regression lanjutan CI #943: PHP 8.2/8.4 masing-masing **121 tests / 694 assertions — Pass**, termasuk kompatibilitas video legacy tanpa provider.


### Empty state public renderer — 26 Desember 2026

- Semua tipe Object selain FAQ kini mendapat fallback empty state eksplisit ketika renderer tidak menghasilkan konten/aksi valid. FAQ memiliki pesan khusus dari TC-OBJ-087.
- TC-OBJ-089 menguji 13 tipe lainnya; CI menunggu.


- TC-OBJ-089 lulus pada CI #945: PHP 8.2/8.4 masing-masing **122 tests / 720 assertions — Pass** untuk 13 tipe Object.


### Testimoni visibility — 26 Desember 2026

- Status Ditampilkan/Disembunyikan tersedia per item; renderer tidak mempublikasikan item hidden.
- Legacy tanpa status tetap visible untuk menjaga kompatibilitas. UI memberi pengingat izin publikasi.
- TC-OBJ-090 ditambahkan; CI/browser acceptance menunggu.


- TC-OBJ-090 lulus pada CI #951: PHP 8.2/8.4 masing-masing **125 tests / 731 assertions — Pass** untuk kontrol visibilitas Testimoni dan kompatibilitas legacy.


### Google Drive Album Viewer link — 26 Desember 2026

- URL Viewer per foto tersedia dan divalidasi host Google Drive; klik foto membuka URL tersebut pada tab baru dengan rel aman.
- URL gambar tetap sumber tampilan. Legacy fallback tersedia. API/sinkronisasi folder tidak diklaim.
- TC-OBJ-091 ditambahkan; CI/browser acceptance menunggu.


- TC-OBJ-091 lulus pada CI #955: PHP 8.2/8.4 masing-masing **128 tests / 740 assertions — Pass**. Uji viewer terhadap file Google Drive nyata belum dilakukan.


### Rekonsiliasi status test case — 26 Desember 2026

- TC-OBJ-040–051 dan TC-OBJ-080 telah memiliki automated contract coverage yang dijalankan pada CI #956; status diperbarui menjadi Pass.
- TC-OBJ-057 tidak diubah karena membutuhkan pengujian browser nyata.


### Card Collection image link — 26 Desember 2026

- Gambar kartu kini dapat membuka URL tujuan aman yang sama dengan tautan teks; aksesibilitas menggunakan alt/aria label berbasis judul kartu.
- TC-OBJ-092 ditambahkan; CI/browser acceptance menunggu.


### Grafik finite numeric validation — 26 Desember 2026

- Validasi seri Grafik menolak nilai numerik non-finite, termasuk INF/-INF/NAN/overflow.
- TC-OBJ-093 ditambahkan; CI/browser acceptance tetap dibedakan.


- TC-OBJ-093 lulus pada CI #961: PHP 8.2/8.4 masing-masing **130 tests / 752 assertions — Pass**.


### Google Drive Album renderer host allowlist — 26 Desember 2026

- URL folder/viewer diperiksa ulang di renderer untuk mencegah legacy/corrupted config melewati host allowlist; fallback viewer memakai image URL aman.
- TC-OBJ-094 ditambahkan; CI/browser acceptance menunggu.


- TC-OBJ-094 lulus pada CI #964: PHP 8.2/8.4 masing-masing **131 tests / 755 assertions — Pass**.


- TC-OBJ-094 lulus pada CI #966: PHP 8.2/8.4 masing-masing **131 tests / 755 assertions — Pass**.


### Video Gallery renderer provider host allowlist — 26 Desember 2026

- Host URL diperiksa ulang di renderer berdasarkan provider; host mismatch/provider tak dikenal tidak menjadi tautan.
- TC-OBJ-095 ditambahkan; CI/browser acceptance menunggu.


- TC-OBJ-095 lulus pada CI #968: PHP 8.2/8.4 masing-masing **132 tests / 759 assertions — Pass**.


### Grafik renderer finite value validation — 26 Desember 2026

- Fallback tabel aksesibel tidak merender angka non-finite/malformed dari konfigurasi legacy.
- TC-OBJ-096 ditambahkan; CI/browser acceptance menunggu.


- TC-OBJ-096 lulus pada CI #972: PHP 8.2/8.4 masing-masing **133 tests / 763 assertions — Pass**.


### Document Library — defensive legacy scalar handling (26 Desember 2026)

- Renderer mengabaikan field non-scalar dari legacy/corrupt config pada label, deskripsi, URL, dan gambar untuk mencegah warning/output "Array".
- Item valid tetap dirender; TC-OBJ-097 ditambahkan. CI/browser acceptance menunggu.


- TC-OBJ-097 lulus pada CI #977: PHP 8.2/8.4 masing-masing **134 tests / 767 assertions — Pass**.


### Public renderer scalar safety across Object types — 26 Desember 2026

- Konversi defensif scalar diperluas ke metadata dan item lintas tipe Object; malformed non-scalar legacy fields diabaikan.
- TC-OBJ-098 ditambahkan; CI/browser acceptance menunggu.


- TC-OBJ-098 lulus pada CI #981: PHP 8.2/8.4 masing-masing **135 tests / 775 assertions — Pass**.


### Document Library accessible link labels — 26 Desember 2026

- Link dokumen memiliki accessible label berdasarkan judul; item tanpa judul menggunakan fallback.
- TC-OBJ-099 ditambahkan; CI/browser acceptance menunggu.


- TC-OBJ-099 lulus pada CI #985: PHP 8.2/8.4 masing-masing **136 tests / 779 assertions — Pass**.


### Video Gallery accessible link labels — 26 Desember 2026

- Link video memiliki accessible label yang mencantumkan judul dan provider; item tanpa judul memakai fallback.
- TC-OBJ-100 ditambahkan; CI/browser acceptance menunggu.


- TC-OBJ-100 lulus pada CI #987: PHP 8.2/8.4 masing-masing **137 tests / 783 assertions — Pass**.


### Announcement accessible link labels — 26 Desember 2026

- Link pengumuman memiliki accessible label berbasis judul/tanggal; fallback tersedia.
- TC-OBJ-101 ditambahkan; CI/browser acceptance menunggu.


- TC-OBJ-101 lulus pada CI #989: PHP 8.2/8.4 masing-masing **137 tests / 783 assertions — Pass**.


### Embed Internal accessible link labels — 26 Desember 2026

- Link Embed Internal memiliki accessible label berbasis judul konfigurasi; fallback tersedia.
- TC-OBJ-102 ditambahkan; CI/browser acceptance menunggu.


- TC-OBJ-102 lulus pada CI #993: PHP 8.2/8.4 masing-masing **139 tests / 790 assertions — Pass**.


### Card Collection accessible link labels — 26 Desember 2026

- Link kartu memiliki accessible label berdasarkan judul; fallback tersedia.
- TC-OBJ-103 ditambahkan; CI/browser acceptance menunggu.


- TC-OBJ-103 lulus pada CI #996: PHP 8.2/8.4 masing-masing **140 tests / 793 assertions — Pass**.


### Embed HTML sanitizer regression coverage — 26 Desember 2026

- Test mencakup event handler, javascript URL, script/iframe, target attribute, dan safe HTTPS link.
- TC-OBJ-104 ditambahkan; isolated origin/Bridge/sandbox/CSP tetap gap terpisah.


- TC-OBJ-104 lulus pada CI #999: PHP 8.2/8.4 masing-masing **140 tests / 798 assertions — Pass**. Isolated origin/Bridge/sandbox/CSP tetap belum diimplementasikan.- TC-OBJ-104 lulus pada CI #999: PHP 8.2/8.4 masing-masing **140 tests / 798 assertions — Pass**. Isolated origin/Bridge/sandbox/CSP tetap belum diimplementasikan.


### Public renderer unsafe legacy link defense-in-depth — 26 Desember 2026

- Regression test mengunci penolakan javascript/data/protocol-relative URL pada empat jenis Object.
- TC-OBJ-105 ditambahkan; CI/browser acceptance menunggu.


- TC-OBJ-105 lulus pada CI #1005: PHP 8.2/8.4 masing-masing **141 tests / 814 assertions — Pass**.


### Card Collection image/text accessible label consistency — 26 Desember 2026

- Accessible label pada image link dan text link disamakan; TC-OBJ-103 diperluas dan CI baru menunggu.


- TC-OBJ-103 lulus pada CI #1010: PHP 8.2/8.4 masing-masing **141 tests / 814 assertions — Pass**. CI #1008/#1009 gagal karena assertion lama; diperbaiki sebelum #1010.


### Repository infrastructure inventory — Media Library / Embed HTML Bridge — 26 Desember 2026

- Pemeriksaan tracked tree main menemukan **tidak ada** app/Modules/Media, Media controller/model, MediaAsset, Storage Adapter, atau route Media.
- Tidak ditemukan source Embed HTML Bridge, package/build scaffold (package.json, lockfile, Vite config), resources/js, atau public/assets/build.
- app/Database/Migrations hanya berisi .gitkeep; tidak ada migration Media yang dapat dijadikan kontrak aktif.
- Implikasi: Document Library upload dan Embed Internal HTML file belum dapat dibangun secara aman di atas abstraksi Media yang tersedia; jangan membuat upload paralel atau menebak schema/storage policy. Embed HTML isolated-origin Bridge juga belum dapat diselesaikan hanya dengan sanitizer inline.
- Ini adalah inventory source tree, bukan bukti runtime/deployment; keputusan Storage Adapter, metadata, ACL, serving, cleanup, dan isolated origin tetap memerlukan kontrak arsitektur serta persetujuan yang sesuai.


### Video Gallery malformed legacy URL guard — 26 Desember 2026

- Non-scalar video_url tidak lagi dipaksa menjadi string setelah itemUrl menghasilkan error.
- TC-OBJ-106 ditambahkan; CI/browser acceptance menunggu.


- TC-OBJ-106 lulus pada CI #1013: PHP 8.2/8.4 masing-masing **141 tests / 816 assertions — Pass**.


### Calendar malformed legacy scalar guard — 26 Desember 2026

- Timezone, date/start, end, dan title non-scalar diuji sebagai input malformed; validator harus mengembalikan error tanpa warning.
- TC-OBJ-107 ditambahkan; CI/browser acceptance menunggu.


- TC-OBJ-107 lulus pada CI #1016: PHP 8.2/8.4 masing-masing **142 tests / 821 assertions — Pass**.


### Google Drive Album malformed legacy URL guard — 26 Desember 2026

- Folder URL dan Viewer URL non-scalar menghasilkan validation error tanpa warning konversi string.
- TC-OBJ-108 ditambahkan; CI/browser acceptance menunggu.


- TC-OBJ-108 lulus pada CI #1019: PHP 8.2/8.4 masing-masing **143 tests / 824 assertions — Pass**.


### Embed Internal malformed URL guard — 26 Desember 2026

- URL non-scalar menghasilkan validation error tanpa warning konversi string.
- TC-OBJ-109 ditambahkan; CI/browser acceptance menunggu.


- TC-OBJ-109 lulus pada CI #1022: PHP 8.2/8.4 masing-masing **144 tests / 826 assertions — Pass**.


### Embed HTML malformed content guard — 26 Desember 2026

- Konten HTML non-scalar menghasilkan validation error sebelum sanitasi.
- TC-OBJ-110 lulus pada CI #1026 (PHP 8.2/8.4: 145 tests / 828 assertions).


### Chart / Announcement malformed scalar guard — 26 Desember 2026

- Input non-scalar chart_type, series.name, dan announcement.date ditolak sebelum konversi string.
- TC-OBJ-111 lulus pada CI #1028 (PHP 8.2/8.4: 146 tests / 833 assertions).


- TC-OBJ-107–110 lulus pada CI #1016/#1019/#1027/#1026 (PHP 8.2/8.4); TC-OBJ-111 Pass pada CI #1028.


- TC-OBJ-111 lulus pada CI #1028: PHP 8.2/8.4 masing-masing **146 tests / 833 assertions — Pass**.


### Datatable malformed legacy column scalar guard — 26 Desember 2026

- Normalisasi kolom legacy tidak lagi meng-cast array/object menjadi string; key fallback deterministik dipertahankan dan type malformed ditolak.
- TC-OBJ-112 lulus pada CI #1033 (PHP 8.2/8.4: 147 tests / 837 assertions).


- TC-OBJ-112 lulus pada CI #1033: PHP 8.2/8.4 masing-masing **147 tests / 837 assertions — Pass**. CI #1031/#1032 gagal akibat label array belum ternormalisasi; diperbaiki sebelum #1033.


### Datatable malformed legacy Boolean display — 26 Desember 2026

- Renderer mempertahankan nilai Boolean valid dan mengosongkan nilai legacy yang tidak dikenal/non-scalar, bukan memaksanya menjadi false.
- TC-OBJ-113 ditambahkan; CI/browser acceptance menunggu.


- TC-OBJ-113 lulus pada CI #1044: PHP 8.2/8.4 masing-masing **148 tests / 840 assertions — Pass**.


### Grafik — defensive filtering kategori dan seri legacy (26 Desember 2026)

- Renderer memfilter label kategori yang bukan scalar/non-empty dan seri yang tidak memiliki nama scalar non-empty serta data list.
- Filtering kategori mempertahankan indeks asal, sehingga nilai seri tetap dipetakan ke kategori yang tepat setelah kategori malformed dilewati.
- Seri dengan data associative/non-list diabaikan konsisten dengan kontrak validator yang mensyaratkan daftar numerik.
- Regression TC-OBJ-119 ditambahkan. CI #1065 pada implementasi awal lulus PHP 8.2/8.4 masing-masing 154 tests / 855 assertions; follow-up menyelaraskan guard renderer dengan kontrak list dan menunggu CI #1068.


- Follow-up renderer pada commit `7aaa5f5b4e3fc279f55a77a199ffad6913a5b0d4` menyelaraskan validasi seri dengan kontrak data list. CI #1068 PHP 8.2/8.4 masing-masing **154 tests / 856 assertions — Pass**. TC-OBJ-119 Pass.


### Video Gallery — provider playback implementation (26 Desember 2026)

- **Implemented:** YouTube privacy-enhanced embed dan Google Drive preview iframe dari provider URL allowlist.
- **Implemented:** video/file ID parsing dan guard; external URL tetap link-only; iframe tidak dihasilkan dari malformed ID.
- **Automated evidence:** TC-OBJ-120, CI #1071 PHP 8.2/8.4 masing-masing 156 tests / 865 assertions — Pass.
- **Still open:** browser playback, responsive sizing, keyboard/accessibility, Drive permission cases, provider compliance. Folder sync dan thumbnail/metadata belum termasuk.


### Video Gallery — optional thumbnail (26 Desember 2026)

- Workspace menambahkan `image_url` sebagai thumbnail opsional item video.
- Validator menggunakan URL safety check; renderer mengeluarkan image lazy-loaded dengan alt text judul.
- TC-OBJ-121 lulus CI #1074 (PHP 8.2/8.4: 158 tests / 870 assertions).


### Video Gallery — responsive embed presentation (26 Desember 2026)

- CSS public page memastikan embed provider memakai rasio 16:9 dan iframe fluid; thumbnail responsif terhadap lebar kontainer.
- TC-OBJ-122 lulus CI #1076 PHP 8.2/8.4 masing-masing 159 tests / 873 assertions.
- Browser acceptance tetap belum dilakukan.


### Testimoni — foto opsional (26 Desember 2026)

- **Implemented:** field `image_url` opsional pada workspace, safe URL validation, lazy-loaded rendering dengan alt berbasis atribusi.
- **Implemented:** renderer tetap menyembunyikan item hidden; legacy items tanpa foto tetap didukung.
- **Automated evidence:** TC-OBJ-123 lulus CI #1079 PHP 8.2/8.4 (162 tests / 881 assertions).
- **Still open:** consent dan hak penggunaan foto harus diverifikasi oleh pengelola; browser/responsive acceptance dan audit moderasi belum dibuktikan.


### Card Collection URL safety — 26 Desember 2026

- **Automated coverage:** URL gambar dan tujuan yang tidak aman ditolak validator; renderer menghilangkan elemen gambar/tautan berbahaya dan mempertahankan teks kartu.
- **Evidence:** TC-OBJ-124 lulus CI #1081 PHP 8.2/8.4 (165 tests / 894 assertions).
- **Still open:** layout enum/aturan belum ditetapkan; referensi Media Library belum terintegrasi; responsive/browser acceptance belum dilakukan.


### Card Collection responsive layout — 26 Desember 2026

- **Implemented:** responsive CSS grid pada public renderer; kolom adaptif, kartu berbingkai, gambar rasio 16:9.
- **Regression:** empty state koleksi kosong tetap muncul; TC-OBJ-125 lulus CI #1085 PHP 8.2/8.4 (167 tests / 898 assertions).
- **Still open:** opsi layout yang dapat dipilih belum memiliki enum/aturan disetujui; Media Library reference belum terintegrasi; visual/browser acceptance belum dilakukan.


### Testimoni — responsive public scroller (26 Desember 2026)

- **Implemented:** horizontal scroller native dengan scroll snap, keyboard focus, focus-visible outline, dan reduced-motion handling.
- **Regression:** item hidden tidak dirender; empty state tetap muncul jika tidak ada item visible.
- **Evidence:** TC-OBJ-126 lulus CI #1087 PHP 8.2/8.4 (168 tests / 902 assertions).
- **Still open:** browser/responsive acceptance aktual; apakah native scrolling memenuhi kebutuhan atau perlu Swiper.js.


### Google Drive Album responsive grid — 26 Desember 2026

- **Implemented:** responsive grid untuk foto manual, thumbnail 4:3, caption, dan viewer link.
- **Regression:** empty state tetap muncul jika tidak ada foto valid; TC-OBJ-127 lulus CI #1089 PHP 8.2/8.4 (169 tests / 906 assertions).
- **Still open:** folder sync/API Google Drive dan browser visual acceptance.


### Grafik interaktif — 26 Desember 2026

- **Implemented:** Vite 8.4.6 + Chart.js 4.6.4 dengan lockfile; public renderer menghasilkan canvas aksesibel dan tabel data; JS membangun empat tipe grafik dari tabel.
- **Build/security evidence:** CI #1094 npm ci, npm audit --audit-level=high (0 vulnerabilities), dan npm run build lulus; PHP 8.2/8.4 masing-masing 171 tests / 913 assertions.
- **Accessibility:** tabel server-rendered tetap tersedia jika JS/build gagal; Pie/Doughnut memakai seri pertama saat input multi-seri.
- **Still open:** browser visual/responsive acceptance dan proses build/deploy di hosting.


### Statistik — CountUp.js 2.10.1 dan lazy loading (26 Desember 2026)

- CountUp.js dipin dalam lockfile dan dipakai untuk animasi nilai metrik numerik. prefers-reduced-motion dihormati dan nilai SSR tetap tampil jika chunk gagal dimuat.
- Chart.js dan CountUp.js kini dynamic import, sehingga halaman tanpa grafik/metrik tidak memuat dependency fitur tersebut.
- TC-OBJ-129 lulus CI #1101: PHP 8.2/8.4 masing-masing 173 tests / 921 assertions; npm audit high+ 0 vulnerabilities; Vite build menghasilkan chunk terpisah.
- number_format belum diterapkan karena aturan format/locale/rounding belum disetujui. Browser visual acceptance masih terbuka.


### Rekonsiliasi status presentasi Object — 26 Desember 2026

- **Video Gallery:** koreksi audit awal: renderer tidak lagi link-only untuk semua provider. YouTube memakai privacy-enhanced embed, Google Drive memakai preview, dan external provider tetap berupa tautan. Thumbnail opsional dan rasio responsif telah diimplementasikan; browser playback/provider acceptance masih wajib.
- **Google Drive Album:** foto manual sudah disajikan dalam responsive grid dengan caption dan tautan viewer. Sinkronisasi folder/API belum tersedia.
- **Testimoni:** item visible ditampilkan dalam horizontal scroller yang dapat difokuskan keyboard; item hidden tetap dikecualikan; reduced-motion dihormati.
- **Card Collection:** responsive grid dan crop gambar 16:9 tersedia; opsi layout yang dapat dipilih dan integrasi Media Library tetap terbuka.
- **Grafik/Statistik:** Chart.js 4.6.4 dan CountUp.js 2.10.1 dipin; keduanya dynamic import. TC-OBJ-128/129 lulus CI #1094/#1101. Browser visual dan hosting acceptance belum dilakukan.


### Video Gallery — least-privilege provider iframe (26 Desember 2026)

- Iframe YouTube/Google Drive hanya diberi izin encrypted-media dan picture-in-picture, lazy-load, serta strict-origin-when-cross-origin referrer policy. Izin autoplay, kamera, mikrofon, geolocation, dan clipboard tidak diberikan.
- TC-OBJ-130 lulus CI #1104 (174 tests / 928 assertions pada PHP 8.2/8.4). Ini bukan browser/provider acceptance.
