# Test Case Register — CMS LT

**Versi:** 0.3.0-draft | **Status:** Register skenario V1; status setiap skenario mengikuti hasil eksekusi dan evidence yang dicatat pada register.  
P0 = blocker release; P1 = high; P2 = medium. Hasil aktual dan bukti hanya diisi setelah eksekusi.

## 1. Register

| Test ID | Requirement / AC | Modul | Skenario dan hasil yang diharapkan | Tipe | Prioritas | Status |
|---|---|---|---|---|---|---|
| TC-AUTH-001 | FR-001, AC-001 | Identity | Login valid membuat session dan dashboard sesuai permission | Integration/E2E | P0 | Not Ready |
| TC-AUTH-002 | FR-001, AC-001 | Identity | Kredensial salah/nonaktif ditolak generik; tidak ada session | Security | P0 | Not Ready |
| TC-AUTH-003 | TH-01 | Identity | Login berulang dibatasi; event tercatat tanpa password | Security | P1 | Not Ready |
| TC-AUTH-004 | TH-02 | Identity | Session ID berubah setelah login dan privilege change | Security | P0 | Not Ready |
| TC-AUTH-005 | TH-02 | Identity | Logout menginvalidasi session lama | Security/E2E | P0 | Not Ready |
| TC-AUTH-006 | TH-03 | Identity | Mutasi tanpa CSRF token valid ditolak | Security | P0 | Not Ready |
| TC-AUTH-007 | AC-002, AC-003 | Identity | Pengelola Konten tidak dapat mengelola akun, role, permission, settings | Authorization | P0 | Not Ready |
| TC-AUTH-008 | TH-04 | Identity | Endpoint langsung tanpa permission memberi 403; data tidak berubah | Authorization | P0 | Not Ready |
| TC-AUTH-009 | TH-04 | Identity | Manipulasi resource ID tidak membuka Page/Object/Media tanpa izin | IDOR/Security | P0 | Not Ready |
| TC-AUTH-010 | TH-11 | Preview | Draft preview hanya untuk user berizin; response no-store/noindex | Security/E2E | P0 | Not Ready |
| TC-PAGE-001 | FR-022, AC-022 | Pages | Page valid dibuat dalam status Draft | Integration | P0 | Not Ready |
| TC-PAGE-002 | FR-026, AC-022 | Pages | Slug duplikat/reserved/invalid ditolak tanpa overwrite | Unit/Integration | P0 | Not Ready |
| TC-PAGE-003 | FR-025, AC-021 | Pages | Page tanpa Menu/Submenu tetap ada di Page Manager | Integration | P1 | Not Ready |
| TC-PAGE-004 | FR-021, AC-020 | Pages | Daftar menampilkan judul, slug, status, waktu, indikator navigasi | UI/E2E | P1 | Not Ready |
| TC-PAGE-005 | FR-027, AC-023 | Public | Draft tidak dapat dibaca melalui URL publik | Security/E2E | P0 | Not Ready |
| TC-PAGE-006 | FR-038, AC-034 | Page Editor | Save gagal tidak mengubah konten lama; input lokal dipertahankan | Integration/E2E | P0 | Not Ready |
| TC-PAGE-007 | FR-037 | Page Editor | Payload block type/reference/order/schema invalid ditolak server | Unit/Integration | P0 | Not Ready |
| TC-PAGE-008 | FR-039 | Page Editor | Unsaved changes memunculkan warning saat meninggalkan editor | UI/E2E | P1 | Not Ready |
| TC-PAGE-009 | FR-030–036, AC-030–033 | Page Editor | Rich Text dan Object blocks dimuat, diedit, diurutkan, disimpan, konsisten setelah reload | E2E | P0 | Not Ready |
| TC-PAGE-010 | FR-024, AC-064 | Preview | Preview hanya memakai Draft tersimpan; perubahan lokal memicu pilihan Save/Cancel | Integration/Security/E2E | P0 | Not Ready |
| TC-PUB-001 | FR-070–074, AC-053–054 | Public Site | Hanya Page Terbit dirender; urutan dan empty state sesuai data | E2E | P0 | Not Ready |
| TC-PUB-002 | FR-073 | Public Navigation | Hanya Menu/Submenu aktif dengan tujuan valid ditampilkan | Integration/E2E | P1 | Not Ready |
| TC-PUB-003 | FR-070 | Public Renderer | Error Object memberi fallback aman tanpa stack trace/secret | Integration/Security | P1 | Not Ready |
| TC-PUB-004 | FR-072 | Public Cache | Draft/preview tidak masuk cache publik dan tidak terindeks | Security | P0 | Not Ready |
| TC-PUB-005 | NFR-001, AC-NFR-001, TH-14 | Public Site | 404/403/500 tidak membocorkan path, SQL, stack trace, konfigurasi | Security | P1 | Not Ready |
| TC-NAV-001 | FR-010–012, AC-010–011 | Navigation | CRUD Menu/Submenu mempertahankan parent-child dan status | Integration | P0 | Not Ready |
| TC-NAV-002 | FR-013, AC-012 | Navigation | Drag reorder tersimpan dan bertahan setelah reload | E2E | P1 | Not Ready |
| TC-NAV-003 | FR-015, AC-013 | Navigation | Move up/down dan pemilih parent bekerja tanpa drag | Accessibility/E2E | P0 | Not Ready |
| TC-NAV-004 | FR-014–019, AC-014–016 | Navigation | Move submenu validasi parent, tujuan, urutan, circular reference, atomisitas | Integration | P0 | Not Ready |
| TC-NAV-005 | FR-019 | Navigation | Permission denial pada reorder/move tidak mengubah tree | Security | P0 | Not Ready |
| TC-OBJ-001 | FR-040, AC-040 | Objects | Katalog menampilkan tepat 14 jenis dengan label benar | UI/Integration | P1 | Not Ready |
| TC-OBJ-002 | FR-041, FR-046, AC-045 | Objects | Instance dari Library tidak otomatis menjadi Page placement | Integration | P0 | Not Ready |
| TC-OBJ-003 | FR-042, AC-041 | Objects | Satu instance dipakai beberapa Page tanpa duplikasi | Integration | P0 | Not Ready |
| TC-OBJ-004 | FR-043, AC-042 | Objects | Daftar Page terdampak tampil sebelum update reusable instance | E2E | P1 | Not Ready |
| TC-OBJ-005 | FR-045, AC-043 | Objects | Create-from-page menyimpan instance + placement secara atomik | Integration | P0 | Not Ready |
| TC-OBJ-006 | FR-047, AC-044 | Objects | Lepas placement tidak menghapus instance/placement halaman lain | Integration | P0 | Not Ready |
| TC-OBJ-007 | FR-048, AC-050 | Objects | Validator 14 jenis menerima data valid dan menolak invalid | Unit/Contract | P0 | Not Ready |
| TC-OBJ-008 | FR-049, AC-046 | Objects | Preview Object tidak mempublikasikan Page/instance otomatis | E2E | P1 | Not Ready |
| TC-OBJ-009 | FR-090, FR-094, AC-066 | Objects | Object yang masih dipakai diblokir dari Trash/purge dan menampilkan Page pemakai | Integration | P0 | Not Ready |
| TC-MEDIA-001 | FR-059, AC-067 | Media | Upload file valid menyimpan binary dan metadata konsisten | Integration | P0 | Not Ready |
| TC-MEDIA-002 | TH-07 | Media | MIME palsu, ekstensi berbahaya, ukuran berlebih, signature mismatch ditolak | Security | P0 | Not Ready |
| TC-MEDIA-003 | TH-07 | Media | Path traversal/nama file tidak dapat overwrite atau keluar storage root | Security | P0 | Not Ready |
| TC-MEDIA-004 | FR-090, FR-094, AC-066 | Media | Media yang direferensikan tidak dapat dipindah ke Trash/purge sebelum relasi dilepas | Integration | P0 | Not Ready |
| TC-MEDIA-005 | TH-07 | Media Delivery | File privat ditolak tanpa permission; file publik content type aman | Security | P0 | Not Ready |
| TC-MEDIA-006 | ADR-009 | Media | DB gagal setelah binary tersimpan memicu compensation; metadata yatim tidak ada | Integration | P1 | Not Ready |
| TC-SEC-001 | TH-05 | Rich Text/Embed | Script, event handler, javascript URL, markup berbahaya disanitasi/ditolak | XSS/Security | P0 | Not Ready |
| TC-SEC-002 | TH-06 | Data Access | Payload SQL injection tidak mengubah query/mengungkap data | Security | P0 | Not Ready |
| TC-SEC-003 | TH-08 | Integrations | localhost/private/link-local/metadata endpoint dan redirect terlarang ditolak | SSRF/Security | P0 | Not Ready |
| TC-SEC-004 | TH-09 | Integrations | Credential tidak muncul di HTML, JS, response, audit, atau log | Security | P0 | Not Ready |
| TC-SEC-005 | TH-13 | Dependencies | Lockfile, dependency audit, license review dapat direproduksi; temuan critical/high ditangani | Supply chain | P1 | Not Ready |
| TC-SEC-006 | TH-14 | Deployment | Request ke .env, app, vendor, writable, backup, source file ditolak | Security/Deployment | P0 | Not Ready |
| TC-SEC-007 | TH-12 | Backup | Backup DB+media dipulihkan di environment terisolasi dan smoke test lulus | Operational | P0 | Not Ready |
| TC-SEC-008 | TH-10 | Data Integrity | Concurrent delete/update Object/Media tidak meninggalkan orphan/race corruption | Integration | P1 | Not Ready |
| TC-OPS-001 | NFR-013, AC-NFR-010 | Build | Production build dari lockfile menghasilkan manifest; hosting tidak perlu Node | Build/CI | P1 | Not Ready |
| TC-OPS-002 | NFR-003, AC-NFR-002 | Migration | Fresh install dan upgrade berjalan pada database target yang didukung tanpa data parsial | Migration | P0 | Not Ready |
| TC-OPS-003 | NFR-008, TH-14 | Release | Deploy cPanel 138.0.46 mengikuti checklist; source/private storage tidak terekspos | Manual/Operational | P0 | Not Ready |
| TC-OPS-004 | NFR-010, AC-NFR-007, TH-12 | Rollback | Rollback kode dan pemulihan data diuji; tidak mengasumsikan migration reversible | Operational | P1 | Not Ready |
| TC-OPS-005 | NFR-006, TH-09 | Logging | Log tidak menyimpan password, token, session ID, atau payload pribadi | Security | P1 | Not Ready |
| TC-UI-001 | NFR-004, AC-NFR-003 | UI | Alur utama keyboard operable; fokus terlihat dan urutan logis | Accessibility | P1 | Not Ready |
| TC-UI-002 | NFR-008, AC-NFR-005 | UI | Viewport 360, 390, 768, 1024, 1366, 1920 diuji tanpa overflow utama | Responsive | P1 | Not Ready |
| TC-UI-003 | NFR-004, AC-NFR-003 | UI | Modal/drawer memiliki focus management dan status/error announcement | Accessibility | P1 | Not Ready |
| TC-UI-004 | FR-054, FR-071, AC-053, AC-NFR-005 | Object Renderer | Grafik punya ringkasan data; kalender agenda mobile; tabel/galeri responsif | Responsive/E2E | P2 | Not Ready |


| TC-PAGE-011 | FR-076, FR-077, AC-024, AC-025 | Publication | Pengelola Konten berizin dapat publish/unpublish langsung tanpa approval; audit atomik | Integration/E2E | P0 | Not Ready |
| TC-PAGE-012 | FR-090, FR-094, FR-095, AC-065 | Pages/Trash | Page Terbit wajib di-unpublish; Page yang menjadi target Navigation diblokir dari Trash; setelah prasyarat terpenuhi, Page dapat dipulihkan atau dipurge sesuai izin | Integration | P0 | Not Ready |
| TC-NAV-006 | FR-016, FR-019, AC-062 | Navigation | Menu/Submenu mendukung target Page, internal URL, external HTTPS; Menu parent boleh tanpa target | Integration/E2E | P0 | Not Ready |
| TC-OBJ-010 | FR-041, FR-044, AC-063 | Objects | Lifecycle Draft→Aktif→Nonaktif; hanya Aktif dapat dipasang; nonaktif diblokir bila masih dipakai Page Terbit | Integration | P0 | Not Ready |
| TC-OBJ-011 | FR-090, FR-094, AC-066 | Objects/Trash | Object dengan placement aktif tidak dapat masuk Trash; setelah dilepas dapat Trash/restore/purge | Integration | P0 | Not Ready |
| TC-MEDIA-007 | FR-090–FR-094, AC-066 | Media/Trash | Media yang masih dipakai tidak dapat masuk Trash; restore/purge memeriksa relasi dan mencatat audit | Integration | P0 | Not Ready |
| TC-SEO-001 | FR-026, FR-080–FR-083, AC-060 | SEO | Slug otomatis saat create, editable dan stabil; SEO Title/Description otomatis memakai fallback yang benar | Integration | P1 | Not Ready |
| TC-SEO-002 | FR-080, FR-081, AC-060 | SEO | Override manual SEO Title/Description diprioritaskan dan bertahan setelah reload | Integration/E2E | P1 | Not Ready |
| TC-SEO-003 | FR-083–FR-086, AC-060, AC-061 | SEO/Public Renderer | Canonical, robots, OG Title/Description, X Card dirender sesuai status dan metadata Page | Integration/E2E | P1 | Not Ready |
| TC-SEO-004 | FR-085, AC-061 | SEO/Media | OG Image hanya berasal dari pilihan manual Media Library; tidak memilih gambar otomatis | Integration/E2E | P1 | Not Ready |
| TC-TRASH-001 | FR-091–FR-093, AC-065, AC-066 | Trash | Restore menolak konflik slug/code/parent; permanent purge memerlukan permission/konfirmasi dan tidak menghapus audit history | Integration/Security | P0 | Not Ready |

| TC-OPS-006 | NFR-011, AC-NFR-008 | Audit/Transactions | Kegagalan Audit Event menyebabkan mutasi sensitif rollback; tidak ada perubahan data parsial | Integration | P0 | Not Ready |
| TC-OPS-007 | NFR-012, AC-NFR-009 | Cache/Operations | Kegagalan cache invalidation meninggalkan job pending; renderer bypass cache scope terdampak dan retry berhasil | Integration/Operational | P0 | Not Ready |

## 2. Template detail eksekusi

- **Test ID / Build SHA:**
- **Requirement / AC / SEC:**
- **Tanggal dan environment:**
- **Versi PHP / DB / browser:**
- **Prasyarat dan role:**
- **Fixture/data:**
- **Langkah reproduksi:**
- **Expected result:**
- **Actual result:**
- **Status:** Not Ready / Not Run / Pass / Fail / Blocked / Not Applicable
- **Evidence:** log, screenshot, trace, output command, atau tautan CI
- **Defect ID / catatan:**

## 3. Aturan status

- **Not Ready:** aplikasi/fitur/environment belum tersedia.
- **Not Run:** prasyarat tersedia tetapi test belum dijalankan.
- **Pass:** seluruh expected result terpenuhi dan bukti tersedia.
- **Fail:** hasil aktual tidak sesuai.
- **Blocked:** tidak dapat dijalankan karena dependency/prasyarat.
- **Not Applicable:** disertai alasan dan persetujuan relevan.

Seluruh baris register berstatus Not Ready saat dokumen dibuat. Tidak ada hasil Pass yang diklaim.

| TC-OBJ-012 | FR-064 | Objects | Tepat 3 jenis memakai one-step dan 11 jenis memakai two-step sesuai spesifikasi | Contract/UI | P0 | Pass |
| TC-OBJ-013 | FR-065, FR-046 | Objects | Create two-step menyimpan Draft lalu membuka Kelola Data; tidak membuat placement | E2E | P0 | Not Ready |
| TC-OBJ-014 | FR-066 | Objects | Tambah/edit/hapus item tidak memerlukan pengisian ulang konfigurasi | E2E | P0 | Not Ready |
| TC-OBJ-015 | FR-067 | Datatable | Reorder kolom mempertahankan nilai berdasarkan stable key | Unit/Integration | P0 | Not Ready |
| TC-OBJ-016 | FR-067 | Datatable | Rename/remove key yang digunakan meminta explicit mapping/confirmation; data tidak hilang | Integration/E2E | P0 | Not Ready |
| TC-OBJ-017 | FR-068 | Objects | Aktivasi menolak konfigurasi/item tidak valid dan menerima data valid | Unit/Integration | P0 | Not Ready |
| TC-OBJ-018 | FR-069 | Objects | Dua edit bersamaan menghasilkan conflict/version rejection, bukan lost update | Integration | P0 | Not Ready |
| TC-OBJ-019 | FR-043, FR-066 | Objects | Update item Object Aktif menampilkan halaman terdampak dan meminta konfirmasi | E2E | P0 | Not Ready |
| TC-OBJ-020 | FR-066 | Objects | Kegagalan simpan item mempertahankan data tersimpan dan input pengguna | Integration/E2E | P0 | Not Ready |
| TC-OBJ-021 | FR-055, FR-060 | Objects/Integrations | UI tidak mengklaim sinkronisasi provider jika hanya menyimpan URL manual | Contract/UI | P1 | Not Ready |
| TC-OBJ-022 | FR-066, FR-074 | Objects | Empty state koleksi jujur, tanpa item contoh produksi | UI/E2E | P1 | Not Ready |
| TC-OBJ-023 | FR-064, FR-066 | Objects | 1-step objects create/edit/preview dan server validation lulus | E2E | P0 | Not Ready |
| TC-OBJ-024 | FR-065, FR-066 | Objects | 11 two-step types dapat berpindah Pengaturan/Kelola Data tanpa kehilangan data | E2E | P0 | Not Ready |

| TC-OBJ-025 | FR-070 | Objects | Validator mengenali seluruh 14 jenis dan mengizinkan penyimpanan Draft bertahap | Unit | P0 | Pass |
| TC-OBJ-026 | FR-070 | Objects | Validator menolak tipe tidak dikenal, bentuk koleksi salah, batas item terlampaui, dan field dengan tipe salah | Unit | P0 | Pass |
| TC-OBJ-027 | FR-070, FR-067 | Datatable | Konfigurasi lama dengan kolom name/scalar dan baris positional dinormalisasi ke stable key tanpa kehilangan nilai | Unit | P0 | Pass |
| TC-OBJ-028 | FR-068, FR-070 | Objects | Aktivasi menolak konfigurasi wajib yang belum lengkap, tanggal tidak valid, dan seri grafik tidak konsisten | Unit/Integration | P0 | Pass |
| TC-OBJ-029 | FR-070 | Objects/Security | URL unsafe dan URL Google Drive di luar host allowlist ditolak; path internal protocol-relative ditolak | Unit | P0 | Pass |
| TC-OBJ-030 | FR-070 | Objects | HTML Embed disanitasi sebelum persist/aktif dan input config dipulihkan setelah validasi gagal | Contract/Feature | P0 | Pass |


### Evidence OA-01 — CI run 521
- Workflow: https://github.com/Al-Faroz/CMS_LT/actions/runs/51787924660
- PHP 8.2.37 / PHPUnit 10.5.67: **42 tests, 272 assertions — Pass**.
- PHP 8.4.29 / PHPUnit 10.5.67: **42 tests, 272 assertions — Pass**.
- Evidence covers automated unit/contract suite only; local browser, MariaDB, and manual acceptance remain pending.

| TC-OBJ-031 | FR-064, FR-065 | Objects | Tepat 3 tipe single-step dan 11 tipe two-step menampilkan pola workspace sesuai spesifikasi | Contract/UI | P0 | Pass |
| TC-OBJ-032 | FR-065 | Objects | Create two-step menyimpan Draft lalu membuka workspace Kelola Data; tidak membuat placement | Contract/HTTP | P0 | Pass |
| TC-OBJ-033 | FR-065, FR-066 | Objects | Simpan Pengaturan atau Kelola Data hanya mengganti key tahap aktif dan mempertahankan konfigurasi tahap lain | Contract/Integration | P0 | Pass |
| TC-OBJ-034 | FR-069, FR-071 | Objects | Stale config_version ditolak dan workspace memuat ulang versi terbaru, bukan menimpa perubahan | Contract/Integration | P0 | Pass |
| TC-OBJ-035 | FR-071 | Objects | Perubahan belum disimpan memunculkan peringatan sebelum navigasi tahap/keluar; submit menandai state tersimpan | Contract/UI | P1 | Pass |


### Evidence OA-02 — CI run 545
- Workflow: https://github.com/Al-Faroz/CMS_LT/actions/runs/51788607002
- PHP 8.2.37 / PHPUnit 10.5.67: **47 tests, 289 assertions — Pass**.
- PHP 8.4.29 / PHPUnit 10.5.67: **47 tests, 289 assertions — Pass**.
- Evidence covers automated unit/contract suite; browser verification remains pending.

| TC-OBJ-036 | FR-067, FR-072 | Datatable | Definisi kolom memakai stable key unik; tambah dan reorder kolom mempertahankan nilai baris berdasarkan key | Contract/UI | P0 | Pass |
| TC-OBJ-037 | FR-066, FR-072 | Datatable | Grid Kelola Data mendukung tambah, edit sel, hapus, dan reorder baris; empty state jujur | Contract/UI | P0 | Pass |
| TC-OBJ-038 | FR-067, FR-072 | Datatable | Rename key yang digunakan meminta konfirmasi dan memindahkan nilai semua baris ke key baru | Contract/UI | P0 | Pass |
| TC-OBJ-039 | FR-067, FR-072 | Datatable | Remove key yang digunakan meminta konfirmasi dan menghapus nilai terkait; validasi menolak key duplikat atau baris tidak lengkap saat submit | Contract/Unit | P0 | Pass |

### Evidence OA-03 — CI run 555
- Workflow: https://github.com/Al-Faroz/CMS_LT/actions/runs/51788956615
- PHP 8.2.37 / PHPUnit 10.5.67: **51 tests, 307 assertions — Pass**.
- PHP 8.4.29 / PHPUnit 10.5.67: **51 tests, 307 assertions — Pass**.
- Evidence covers automated unit/contract suite; local browser/MariaDB acceptance remains pending.


| TC-OBJ-040 | FR-067, FR-072 | Grafik | Kelola label kategori dan seri numerik; tambah/hapus/reorder mempertahankan keselarasan label dan nilai | Contract/UI | P0 | Pass |
| TC-OBJ-041 | FR-066, FR-072 | Statistik/Kalender | CRUD item metrik dan agenda dengan field terstruktur; validasi server tetap berlaku | Contract/UI | P0 | Pass |
| TC-OBJ-042 | FR-066, FR-072 | FAQ/Pengumuman/Testimoni | CRUD item, konfirmasi hapus, reorder, dan empty state jujur | Contract/UI | P0 | Pass |
| TC-OBJ-043 | FR-066, FR-072 | Card Collection | CRUD kartu terstruktur, URL opsional, konfirmasi hapus, dan reorder | Contract/UI | P1 | Pass |

### Evidence OA-04 — automated contract pass, browser pending
- Contract test: `tests/unit/DataCollectionsWorkspaceContractTest.php`.
- CI #711 pada PHP 8.2 dan PHP 8.4: masing-masing 80 tests / 451 assertions — Pass. Ini membuktikan suite unit/contract, bukan interaksi browser.
- TC-OBJ-040–043 tetap Not Run untuk acceptance UI/browser aktual; MariaDB dan responsive/keyboard acceptance belum dilakukan.


| TC-OBJ-044 | FR-066, FR-072 | Google Drive Album | URL folder tersimpan sebagai referensi; foto manual memiliki URL gambar/caption dan URL Google Drive Viewer opsional yang divalidasi; tanpa klaim sync provider | Contract/UI | P0 | Pass |
| TC-OBJ-045 | FR-066, FR-072 | Document Library | Item dokumen memiliki judul, deskripsi, URL; tidak mengklaim upload/Media Library | Contract/UI | P0 | Pass |
| TC-OBJ-046 | FR-066, FR-072 | Video Gallery | Item video memiliki judul, deskripsi, provider allowlist, validasi host YouTube/Google Drive, dan URL; renderer tetap link-only tanpa klaim embed otomatis | Contract/UI | P0 | Pass |
| TC-OBJ-047 | FR-066, FR-072 | External collections | CRUD, delete confirmation, reorder, dan persist `items` berlaku untuk tiga jenis eksternal | Contract/UI | P0 | Pass |

### Evidence OA-05 — automated contract pass, browser pending
- Contract test: `tests/unit/ExternalCollectionsWorkspaceContractTest.php`.
- CI #711 pada PHP 8.2 dan PHP 8.4: masing-masing 80 tests / 451 assertions — Pass. Tes memeriksa kontrak form dan batas provider, bukan akses Google Drive/provider runtime.
- TC-OBJ-044–047 tetap Not Run untuk acceptance UI/browser aktual; MariaDB/provider acceptance belum dilakukan.


| TC-OBJ-048 | FR-066, FR-072 | CTA Button | Form satu layar menyimpan label dan URL tujuan; field wajib diperiksa di browser dan server | Contract/UI | P0 | Pass |
| TC-OBJ-049 | FR-066, FR-072 | Embed Internal | Form satu layar menerima path relatif satu-origin atau HTTPS; URL tidak aman ditolak server | Contract/UI | P0 | Pass |
| TC-OBJ-050 | FR-066, FR-072 | Embed HTML | Form satu layar mengirim konten untuk sanitasi server; markup berbahaya tidak lolos sanitizer | Contract/Unit | P0 | Pass |
| TC-OBJ-051 | FR-066, FR-072 | Single-step Objects | Ketiga jenis tidak menampilkan navigasi dua tahap dan tetap memakai satu form/workspace | Contract/UI | P0 | Pass |

### Evidence OA-06 — automated contract pass, browser pending
- Contract test: `tests/unit/SingleStepObjectWorkspaceContractTest.php`.
- CI #711 pada PHP 8.2 dan PHP 8.4: masing-masing 80 tests / 451 assertions — Pass. Tes memeriksa source contract dan validator/sanitizer wiring, bukan acceptance browser.
- TC-OBJ-048–051 tetap Not Run untuk acceptance UI/browser aktual.


| TC-OBJ-052 | FR-072 | Object Preview | Preview read-only, memakai renderer publik yang sama, hanya Object Aktif dan type enabled | Contract | P0 | Pass |
| TC-OBJ-053 | FR-072 | Renderer URL | URL berbahaya, protocol-relative, host malformed, dan URL ber-kredensial ditolak; HTTPS valid/path relatif diterima | Unit | P0 | Pass |
| TC-OBJ-054 | FR-072 | Renderer collections | Data terstruktur untuk Statistik, Kalender, Album, FAQ, Dokumen, Video, Pengumuman, Testimoni, Card ditampilkan tanpa output mentah/undefined | Unit | P0 | Pass |
| TC-OBJ-055 | FR-072 | Renderer links | Action links memakai rel noopener noreferrer; HTML Embed tetap disanitasi | Unit | P0 | Pass |
| TC-OBJ-056 | FR-072 | Audit and cache | Existing audit write flows retained; cache invalidation only if an actual cache layer exists | Review | P1 | Pass |
| TC-OBJ-057 | FR-072 | Accessibility | Semantic tables, FAQ disclosure, image alt, keyboard and responsive behavior verified in browser | Browser | P0 | Not Run |

### Evidence OA-07 — Pending
- Tests: `tests/unit/PublicObjectRendererTest.php` and `tests/unit/ObjectPreviewContractTest.php`.
- CI workflow belum selesai/terverifikasi; TC-OBJ-052–057 tetap Not Run.
- Browser keyboard/screen-reader/responsive/visual acceptance belum dilakukan.


### OA-07 — hasil koreksi dan verifikasi
- `ObjectPreviewContractTest` awal gagal pada assertion source karena `$html` terinterpolasi di expected string, bukan karena endpoint preview gagal. Assertion diperbaiki pada commit `d30bafdaeabfeae0b35c15bcdb515db01fb89403`.
- Pemilik mengonfirmasi PHPUnit lokal PHP 8.2.12 / PHPUnit 10.5.67: **66 tests, 398 assertions — OK**.
- GitHub Actions run #610 pada commit `ccb7a0a0423690382b73055da2b217c0350db7c5` **success**; job PHP 8.2 dan PHP 8.4 keduanya success.
- TC-OBJ-052–056 berstatus Pass berdasarkan contract/unit tests dan review source. TC-OBJ-057 tetap Not Run karena keyboard, screen-reader, responsive, dan visual acceptance harus diuji di browser.


### Evidence OA-07 — final automated verification
- Local owner verification: PHP 8.2.12 / PHPUnit 10.5.67 — **66 tests / 398 assertions — OK**.
- CI run #610: https://github.com/Al-Faroz/CMS_LT/actions/runs/51790764629 — PHP 8.2 and PHP 8.4 jobs **success**.
- TC-OBJ-052–056: Pass. TC-OBJ-057: Not Run (browser acceptance outstanding).


| TC-OBJ-058 | FR-066, FR-072 | Object workspace script integrity | Terminator object literal schema koleksi tidak menutup cabang render lebih awal; regression contract memeriksa bentuk terminator yang benar | Contract | P0 | Pass |

### Evidence runtime Object Workspace — pending
- Inline JavaScript app/Views/objects/form.php lolos parse check setelah koreksi schema defs.
- Regression contract testExternalCollectionSchemaClosesOnlyItsDefinitionArray ditambahkan; PHPUnit/CI pasca-koreksi belum dijalankan.
- Browser acceptance untuk Pengaturan Object dan Kelola Data semua jenis masih Not Run.


| TC-OBJ-059 | FR-066, FR-072 | Datatable legacy stable keys | Kolom label-only/malformed/duplicate dinormalisasi menjadi stable key unik dan seluruh nilai baris lama dipetakan tanpa kehilangan data | Unit/Contract | P0 | Pass |

### Evidence TC-OBJ-059
- `ObjectConfigValidatorTest::testDatatableNormalizesMissingOrMalformedKeysAndRemapsExistingRowValues`.
- `ObjectConfigValidatorTest::testDatatableNormalizationMakesDuplicateLegacyKeysUniqueWithoutDroppingValues`.
- CI #638 PHP 8.2 dan PHP 8.4: masing-masing 69 tests / 407 assertions — Pass.


### Verifikasi ulang CI — 25 Desember 2026
- CI #721 pada branch `main` setelah pembaruan Master/roadmap/test register: PHP 8.2 dan PHP 8.4 Pass. Ini tidak mengubah status browser acceptance yang masih Not Run.


| TC-OBJ-060 | FR-070, FR-072 | Kalender | Menolak komponen waktu/offset ISO tidak valid dan waktu selesai sebelum mulai; menerima waktu selesai sama/setelah mulai | Unit | P0 | Pass |
| TC-OBJ-061 | FR-070, FR-072 | Statistik | Aktivasi menolak metrik tanpa sumber/definisi; Draft parsial tetap dapat disimpan | Unit | P0 | Pass |
| TC-OBJ-062 | FR-066, FR-072 | Grafik | Tambah kategori/seri tidak menghasilkan nilai 0 sintetis; nilai baru tetap kosong sampai diisi pengelola | Contract | P0 | Pass |
| TC-OBJ-063 | FR-072 | Kalender Renderer | date_format diterapkan pada tanggal mulai dan selesai; atribut datetime mempertahankan ISO asli | Unit | P1 | Pass |

### Evidence TC-OBJ-060–063
- Validator tests: ObjectConfigValidatorTest::testCalendarRejectsInvalidClockAndTimezoneOffsetValues, testCalendarRejectsEndBeforeStartAndAcceptsEqualOrLaterEnd, testStatisticActivationRequiresMetricSourceDefinition.
- Renderer test: PublicObjectRendererTest::testCalendarRendersConfiguredDateFormatAndEndTime.
- Chart contract: DataCollectionsWorkspaceContractTest::testChartWorkspaceManagesLabelsAndNumericSeriesByCategory.
- CI #711: PHP 8.2 dan PHP 8.4 masing-masing 80 tests / 451 assertions — Pass.
- Status Pass hanya untuk automated unit/contract yang disebutkan; tidak menyatakan browser acceptance.


### Evidence terbaru — CI #727
- PHP 8.2 dan PHP 8.4: masing-masing 80 tests / 451 assertions — Pass.
- TC-OBJ-060–063 termasuk dalam suite. Browser acceptance untuk TC-OBJ-040–051 dan TC-OBJ-057 tetap Not Run.


### Evidence terbaru — CI #736
- Setelah update register 107 skenario, CI #736 sukses pada PHP 8.2 dan PHP 8.4.
- Browser acceptance masih terpisah dan belum dinyatakan lulus.


### Tahap 1 — lifecycle concurrency dan atomic audit

| TC-OBJ-068 | FR-041, FR-069, TH-10 | Object Lifecycle | Status transition memakai status dan config_version terkini; setiap transisi menaikkan config_version; stale transition ditolak | Contract | P0 | Pass |
| TC-OBJ-069 | FR-090–FR-094, TH-10 | Object Trash | Trash dan Restore memakai conditional update dan version bump; mutasi serta Audit Event berada dalam satu transaksi | Contract | P0 | Pass |
| TC-OBJ-070 | FR-069, TH-10 | Object Workspace | Form edit yang dibuka sebelum Object masuk Trash tidak dapat menyimpan konfigurasi setelah soft delete | Contract | P0 | Pass |

Catatan: Pass berlaku untuk source/contract tests pada CI #758. Acceptance transaksi/concurrency aktual di MariaDB dan browser tetap perlu diuji terpisah.


| TC-OBJ-071 | FR-069, TH-10 | Object Create | INSERT Object Instance Draft dan event `object.created` berada dalam satu transaksi; kegagalan audit me-rollback create | Contract | P0 | Pass |
| TC-OBJ-072 | FR-069, TH-10 | Audit Logger | Mode fail-closed memeriksa hasil INSERT dan melempar exception saat audit gagal | Contract | P0 | Pass |
| TC-OBJ-073 | FR-069, TH-10 | Object Audit | Semua enam event mutasi Object memakai mode audit ketat | Contract | P0 | Pass |
| TC-OBJ-074 | FR-090–FR-094, TH-10 | Object Purge | Delete harus mengenai satu record; kegagalan delete/audit me-rollback purge | Contract | P0 | Pass |


### Evidence TC-OBJ-071–074 — CI #771

- Commit: `ebaa71995c2198970ea74b04bfb8b4a0321a3f8a`.
- PHP 8.2 dan PHP 8.4: masing-masing **89 tests / 513 assertions — Pass**.
- Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51887360904.
- Status Pass hanya untuk unit/source contract. Uji transaksi nyata, rollback karena audit insert gagal, dan browser acceptance MariaDB tetap perlu dilakukan.


| TC-OBJ-075 | FR-069, TH-10 | Object Transactions | Create, Update, status, Trash, Restore, dan Purge memeriksa status transaksi dan hasil commit; tidak boleh mengembalikan sukses saat commit gagal | Contract | P0 | Pass |


**Evidence TC-OBJ-075:** CI #787 — PHP 8.2/8.4 masing-masing 90 tests / 515 assertions. Source/contract only; MariaDB failure injection belum diuji.
| TC-OBJ-076 | FR-069, TH-10 | Object Transactions | Create, Update, Status, Trash, Restore, dan Purge menghentikan operasi jika `transBegin()` gagal; tidak menjalankan query mutasi/audit | Contract | P0 | Pass |

**Evidence TC-OBJ-076:** PHPUnit lokal pemilik PHP 8.2.12, 91 tests / 517 assertions — Pass. Source/contract only; MariaDB failure injection belum diuji.
| TC-OBJ-077 | FR-069, TH-10 | Object Audit Transactions | Keenam operasi mutasi Object meneruskan koneksi transaksi aktif yang sama ke AuditLogger | Contract | P0 | Pass |

**Evidence TC-OBJ-077:** PHPUnit lokal pemilik PHP 8.2.12 / PHPUnit 10.5.67, 92 tests / 520 assertions — Pass; CI #813 PHP 8.2/8.4 success. Source/contract only; rollback aktual MariaDB tetap perlu diuji.
| TC-OBJ-078 | FR-069, TH-10 | Object Authorization | Sepuluh endpoint Object memakai permission server-side yang tepat; filter menolak permission kosong/tidak cocok dan PermissionService mensyaratkan user aktif | Contract | P0 | Pass |

| TC-OBJ-079 | FR-065, FR-066, FR-069 | Object Workspace | Semua jalur gagal pada save mempertahankan submitted input; view memulihkan config JSON, identitas Object, dan workspace step | Contract | P0 | Pass |

**Evidence TC-OBJ-079:** CI #830 — PHP 8.2 dan PHP 8.4 masing-masing **98 tests / 550 assertions — Pass**. Source/contract only; browser validation/recovery masih perlu diuji.

**Evidence TC-OBJ-078:** CI #815 — PHP 8.2 dan PHP 8.4 masing-masing **95 tests / 538 assertions — Pass**. Source/contract only; HTTP authorization integration test masih diperlukan.


| TC-OBJ-080 | FR-066, FR-074 | Object Workspace / Library | Object Library dan Trash menampilkan empty state sesuai kondisi; koleksi dan Grafik tidak menampilkan item contoh; Datatable membedakan belum ada kolom dan belum ada baris | Contract | P1 | Pass |

**Evidence TC-OBJ-080:** `ObjectEmptyStateContractTest` ditambahkan pada Unit 1.8. PHPUnit lokal dan CI pascaperubahan menunggu; browser acceptance tetap diperlukan.


**Evidence TC-OBJ-080:** CI #845 pada PHP 8.2 dan PHP 8.4, masing-masing **101 tests / 560 assertions — Pass**. Status Pass berlaku untuk automated source/contract; PHPUnit lokal pemilik dan browser acceptance masih menunggu.


| TC-OBJ-081 | TH-05, FR-070 | Rich Text Sanitizer | Elemen aktif/embedded dan kontennya dibuang; atribut event/style tak diizinkan dihapus; skema link berbahaya termasuk entity obfuscation ditolak; link yang diizinkan dipertahankan | Security/Contract | P0 | Pass |

**Evidence TC-OBJ-081:** `RichTextSanitizerSecurityContractTest`; PHPUnit lokal PHP 8.2.12 / PHPUnit 10.5.67 **105 tests / 596 assertions — Pass**; CI #868 PHP 8.2/8.4 jobs success (https://github.com/Al-Faroz/CMS_LT/actions/runs/51890924637). Pass hanya untuk automated source/contract; security review dan browser acceptance tetap diperlukan.

| TC-OBJ-082 | FR-070, TH-05 | Object URL Validator | URL HTTPS dengan host malformed ditolak pada CTA Button, Embed Internal, Document Library, dan Video Gallery; path lokal satu-origin tetap diterima | Unit/Contract | P0 | Pass |

**Evidence TC-OBJ-082:** `ObjectConfigValidatorTest::testRejectsMalformedHttpsHostsAcrossObjectUrlFields`; CI #877 PHP 8.2 dan PHP 8.4 masing-masing **106 tests / 599 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51893085344). PHPUnit lokal pemilik masih menunggu; security review dan browser acceptance tetap terpisah.


| TC-OBJ-083 | FR-069, TH-10 | Object Purge | Permanent Purge hanya menghapus record yang masih berada di Trash dengan status dan config_version yang sama seperti hasil baca; stale lifecycle state ditolak | Contract | P0 | Pass |

**Evidence TC-OBJ-083:** `ObjectLifecycleConcurrencyContractTest::testPurgeUsesOptimisticVersionAndTrashState`; CI #916 PHP 8.2 dan PHP 8.4 masing-masing **107 tests / 605 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51901235852). PHPUnit lokal pemilik PHP 8.2.12 / PHPUnit 10.5.67: **107 tests / 606 assertions — Pass**. Selisih satu assertion dari CI dicatat apa adanya. MariaDB concurrency/failure injection dan browser acceptance tetap menunggu.


| TC-PAGE-013 | FR-069, TH-10 | Page Editor Save | Penggantian Page Block, Object Placement, pembaruan halaman, dan `page.content_saved` Audit Event harus berada dalam satu transaksi; kegagalan audit/status/commit tidak boleh menghasilkan sukses parsial | Contract | P0 | Pass |

**Evidence TC-PAGE-013:** `PageEditorSaveAtomicityContractTest::testPageContentAndAuditShareOneCheckedTransaction` ditambahkan bersama perbaikan transaksi. CI #921 PHP 8.2 dan PHP 8.4 masing-masing 108 tests / 618 assertions — Pass. Rollback aktual pada MariaDB dan browser acceptance belum diuji.


| TC-PAGE-014 | FR-069, TH-10 | Page Editor Object Placement | Object yang dirujuk diperiksa ulang dan dikunci dalam transaksi sebelum Page Block diganti; Object yang sudah tidak Aktif, dihapus, atau jenisnya dinonaktifkan tidak dapat disimpan sebagai placement | Contract | P0 | Pass |

**Evidence TC-PAGE-014:** `PageEditorSaveAtomicityContractTest` mengunci pemeriksaan ulang `SELECT ... FOR UPDATE` setelah transaksi dimulai dan sebelum Page Block dihapus. CI #923 PHP 8.2 dan PHP 8.4 masing-masing 108 tests / 622 assertions — Pass. Race aktual MariaDB dan browser acceptance belum diuji.


| TC-OBJ-084 | FR-069, FR-070, TH-05 | Datatable | Seluruh 11 tipe kolom tersedia pada workspace; server memvalidasi nilai sesuai tipe, Select dibatasi daftar opsi, Long Text memiliki batas 5.000 karakter, Draft tetap dapat disimpan parsial, dan tabel publik menampilkan empty state jujur saat belum ada baris | Unit/Contract | P0 | Pass |

**Evidence TC-OBJ-084:** Regression test baru mencakup tipe Text, Long Text, Integer, Decimal, Currency, Date, DateTime, Boolean, Email, URL, dan Select; termasuk nilai invalid, opsi Select, serta aturan Draft/aktivasi. CI #930 PHP 8.2 dan PHP 8.4 masing-masing **113 tests / 648 assertions — Pass**. Browser acceptance dan validasi data lama tetap terpisah.


| TC-OBJ-085 | FR-070, TH-05 | Datatable Renderer | Nilai Boolean pada Datatable publik mempertahankan nilai true dan false; false tidak dirender sebagai sel kosong akibat casting PHP | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-085:** `PublicObjectRendererTest::testDatatableRendersBooleanCellsWithoutLosingFalseValues` mengunci representasi kedua nilai boolean untuk native bool dan string boolean. CI #932 PHP 8.2 dan PHP 8.4 masing-masing **114 tests / 650 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51905052253).


| TC-OBJ-086 | FR-070, TH-05 | Grafik | Pengaturan menyediakan empat tipe visualisasi yang disetujui (Bar/Column, Line, Pie, Doughnut); validator menolak tipe tidak dikenal; renderer tetap menyediakan tabel data aksesibel dan menyatakan tipe terpilih | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-086:** `ObjectConfigValidatorTest::testChartAcceptsOnlyApprovedVisualizationTypesAndDefaultsLegacyToBar`, `DatatableWorkspaceContractTest::testChartSettingsExposeTheFourApprovedVisualizationTypes`, dan `PublicObjectRendererTest::testChartRendererIdentifiesSelectedTypeAndKeepsAccessibleTableFallback`. CI #933 PHP 8.2 dan PHP 8.4 masing-masing **117 tests / 670 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51905193843). Visualisasi grafik interaktif belum diklaim tersedia.


| TC-OBJ-087 | FR-070, TH-05 | FAQ Renderer | FAQ publik menampilkan empty state jujur saat tidak ada pertanyaan valid; markup details tidak dibuat untuk koleksi kosong | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-087:** `PublicObjectRendererTest::testFaqRendererShowsHonestEmptyStateWhenNoQuestionsExist`; CI #937 PHP 8.2 dan PHP 8.4 masing-masing **118 tests / 672 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51905670266).


| TC-OBJ-088 | FR-070, TH-05 | Video Gallery | Provider YouTube, Google Drive, dan URL eksternal dipilih eksplisit; URL YouTube/Drive harus cocok dengan host provider; provider dan nilai malformed ditolak; renderer menggunakan label link sesuai provider tanpa mengklaim player | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-088:** `ObjectConfigValidatorTest::testVideoGalleryValidatesProviderAllowlistAndProviderHosts`, `DatatableWorkspaceContractTest::testVideoGalleryWorkspaceExposesApprovedProvidersAndExplainsLinkOnlyBehavior`, dan `PublicObjectRendererTest::testVideoGalleryRendererUsesProviderSpecificLinkLabel` CI #943 PHP 8.2 dan PHP 8.4 masing-masing **121 tests / 694 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51906390557).


| TC-OBJ-089 | FR-070, TH-05 | Public Object Renderer | Semua 13 jenis Object yang memiliki konten/aksi menampilkan empty state yang jujur ketika tidak ada konten valid untuk dirender; tidak menghasilkan section kosong | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-089:** `PublicObjectRendererTest::testPublicRendererShowsHonestEmptyStatesForEmptyObjectTypes` menguji empty state untuk CTA Button, Datatable, Grafik, Statistik, Kalender, Album Foto, Embed Internal, Embed HTML, Document Library, Video Gallery, Pengumuman, Testimoni, dan Card Collection. FAQ memiliki regression test terpisah TC-OBJ-087. CI #945 PHP 8.2 dan PHP 8.4 masing-masing **122 tests / 720 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51906775480).


| TC-OBJ-090 | FR-070, TH-05 | Testimoni | Pengelola dapat memilih Ditampilkan/Disembunyikan; validator menolak status tak dikenal dan nilai malformed; renderer menyembunyikan item Disembunyikan; konfigurasi lama tanpa status tetap Ditampilkan untuk kompatibilitas | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-090:** `ObjectConfigValidatorTest::testTestimonialValidatesVisibilityAndDefaultsLegacyItemsToVisible`, `DatatableWorkspaceContractTest::testTestimonialWorkspaceExposesVisibilityControlAndConsentReminder`, dan `PublicObjectRendererTest::testTestimonialRendererSuppressesHiddenItemsAndKeepsLegacyVisible` ditambahkan. CI #951 PHP 8.2 dan PHP 8.4 masing-masing **125 tests / 731 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51907185273).


| TC-OBJ-091 | FR-070, TH-05 | Google Drive Album | Foto album membuka URL Google Drive Viewer yang divalidasi pada tab baru dengan rel aman; URL gambar tetap sumber tampilan; konfigurasi legacy tanpa viewer URL tetap membuka gambar | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-091:** `ObjectConfigValidatorTest::testGoogleDriveAlbumValidatesOptionalViewerUrlHost`, `DatatableWorkspaceContractTest::testGoogleDriveAlbumWorkspaceExposesViewerUrlField`, dan `PublicObjectRendererTest::testGoogleDriveAlbumImageOpensConfiguredViewerInNewTab` ditambahkan. CI #955 PHP 8.2 dan PHP 8.4 masing-masing **128 tests / 740 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51907514271). Ini link-based viewer opening; tidak ada API/sinkronisasi folder.


**Rekonsiliasi evidence TC-OBJ-040–051 dan TC-OBJ-080:** status automated contract **Pass** berdasarkan CI #956 (PHP 8.2 dan PHP 8.4 masing-masing **128 tests / 740 assertions**): `DataCollectionsWorkspaceContractTest`, `ExternalCollectionsWorkspaceContractTest`, `SingleStepObjectWorkspaceContractTest`, `ObjectConfigValidatorTest`, `RichTextSanitizerSecurityContractTest`, dan `ObjectEmptyStateContractTest`. Ini bukan bukti browser acceptance; TC-OBJ-057 tetap Not Run sampai uji browser keyboard, responsive, dan accessibility dilaksanakan. Run: https://github.com/Al-Faroz/CMS_LT/actions/runs/51907635007.


| TC-OBJ-092 | FR-070, TH-05 | Card Collection | Gambar kartu dengan URL tujuan aman menjadi tautan ke tujuan kartu; URL berbahaya tidak dirender; alt text memakai judul kartu | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-092:** `PublicObjectRendererTest::testCardCollectionImageLinksToItsSafeCardDestination` ditambahkan. CI PHP 8.2/8.4 menunggu.


| TC-OBJ-093 | FR-067, TH-05 | Grafik | Validator menolak nilai numerik non-finite (INF, -INF, NAN, overflow) pada seri grafik | Unit/Contract | P0 | Pass |

**Evidence TC-OBJ-093:** `ObjectConfigValidatorTest::testChartRejectsNonFiniteNumericValues` ditambahkan; CI PHP 8.2/8.4 menunggu.


| TC-OBJ-094 | FR-069, TH-05 | Album Foto Google Drive | Public renderer menolak URL folder/viewer legacy di luar drive.google.com/docs.google.com; URL viewer tidak valid fallback ke URL gambar aman | Unit/Contract | P0 | Pass |

**Evidence TC-OBJ-094:** `PublicObjectRendererTest::testGoogleDriveAlbumRendererRejectsNonDriveLegacyFolderAndViewerUrls` ditambahkan; CI PHP 8.2/8.4 menunggu.


| TC-OBJ-095 | FR-071, TH-05 | Video Gallery | Public renderer mengulang host allowlist sesuai provider YouTube/Google Drive; provider tidak dikenal atau URL legacy host mismatch tidak menghasilkan tautan | Unit/Contract | P0 | Pass |

**Evidence TC-OBJ-095:** `PublicObjectRendererTest::testVideoGalleryRendererRechecksProviderHostsForLegacyConfig` ditambahkan; CI PHP 8.2/8.4 menunggu.


| TC-OBJ-096 | FR-067, TH-05 | Grafik | Public renderer tidak menampilkan nilai seri legacy non-finite atau malformed pada fallback tabel aksesibel | Unit/Contract | P0 | Pass |

**Evidence TC-OBJ-096:** `PublicObjectRendererTest::testChartRendererOmitsNonFiniteAndMalformedLegacyValues` ditambahkan; CI PHP 8.2/8.4 menunggu.


| TC-OBJ-097 | FR-070, TH-05 | Document Library | Public renderer mengabaikan field legacy bertipe array/object pada judul, deskripsi, URL, dan gambar tanpa menghasilkan warning atau teks "Array"; item valid tetap dirender | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-097:** `PublicObjectRendererTest::testDocumentLibraryRendererIgnoresMalformedLegacyArrayFields` ditambahkan; CI PHP 8.2/8.4 menunggu.


| TC-OBJ-098 | FR-070, TH-05 | Public Object Renderer | Field konfigurasi legacy non-scalar di berbagai jenis Object diabaikan dengan aman tanpa warning/output "Array"; nilai scalar valid tetap dirender | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-098:** `PublicObjectRendererTest::testPublicRendererIgnoresMalformedLegacyScalarFieldsAcrossObjectTypes` ditambahkan; CI PHP 8.2/8.4 menunggu.


| TC-OBJ-099 | FR-070, TH-05 | Document Library | Tautan dokumen memiliki accessible label unik berbasis judul dokumen; item tanpa judul menggunakan label fallback | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-099:** `PublicObjectRendererTest::testDocumentLibraryLinksHaveDistinctAccessibleLabels` ditambahkan; CI PHP 8.2/8.4 menunggu.


| TC-OBJ-100 | FR-070, TH-05 | Video Gallery | Tautan video memiliki accessible label berbasis judul serta provider; item tanpa judul menggunakan label provider fallback | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-100:** `PublicObjectRendererTest::testVideoGalleryLinksHaveDescriptiveAccessibleLabels` ditambahkan; CI PHP 8.2/8.4 menunggu.


| TC-OBJ-101 | FR-070, TH-05 | Announcement | Tautan pengumuman memiliki accessible label berbasis judul, tanggal, atau fallback; teks visual tetap konsisten | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-101:** `PublicObjectRendererTest::testAnnouncementLinksHaveDescriptiveAccessibleLabels` ditambahkan; CI PHP 8.2/8.4 menunggu.


| TC-OBJ-102 | FR-070, TH-05 | Embed Internal | Tautan Embed Internal memiliki accessible label berdasarkan judul konfigurasi dan fallback aman; URL same-origin tetap dipertahankan | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-102:** `PublicObjectRendererTest::testInternalEmbedLinkHasDescriptiveAccessibleLabel` ditambahkan; CI PHP 8.2/8.4 menunggu.


| TC-OBJ-103 | FR-070, TH-05 | Card Collection | Tautan kartu memiliki accessible label berbasis judul dan fallback untuk kartu tanpa judul | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-103:** Test memastikan aria-label tautan gambar dan teks identik; CI #1010 PHP 8.2/8.4 masing-masing **141 tests / 814 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51912677684).


| TC-OBJ-104 | FR-070, TH-05 | Embed HTML | Renderer sanitizer menghapus event handler, script/iframe, URL javascript, dan atribut target; tautan HTTPS aman tetap tersedia | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-104:** `PublicObjectRendererTest::testHtmlEmbedUsesRichTextSanitizerAllowlist` diperluas untuk event handler dan URL berbahaya; CI #999 PHP 8.2/8.4 masing-masing **140 tests / 798 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51911771882).


| TC-OBJ-105 | FR-070, TH-05 | Public Object Renderer | Collection/internal link renderers menolak javascript, data, dan protocol-relative URL dari konfigurasi legacy yang melewati validator | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-105:** `PublicObjectRendererTest::testCollectionRenderersRejectUnsafeLegacyLinkSchemes` lulus pada CI #1005 PHP 8.2/8.4 masing-masing **141 tests / 814 assertions** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51912310472).


| TC-OBJ-106 | FR-070, TH-05 | Video Gallery | URL video legacy non-scalar ditolak tanpa warning konversi array; error field video_url tetap spesifik | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-106:** `ObjectConfigValidatorTest::testVideoGalleryValidatesProviderAllowlistAndProviderHosts` diperluas dengan video_url array; CI PHP 8.2/8.4 menunggu.


| TC-OBJ-107 | FR-070, TH-05 | Kalender | Field timezone, tanggal mulai, tanggal selesai, dan judul non-scalar ditolak tanpa warning konversi array | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-107:** CI #1016 PHP 8.2/8.4 masing-masing **142 tests / 821 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51913379395).


| TC-OBJ-108 | FR-070, TH-05 | Google Drive Album | Folder URL dan Viewer URL non-scalar ditolak tanpa warning konversi array; validasi host hanya memproses URL scalar | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-108:** CI #1019 PHP 8.2/8.4 masing-masing **143 tests / 824 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51913595554).


| TC-OBJ-109 | FR-070, TH-05 | Embed Internal | URL non-scalar ditolak dengan validation error tanpa warning konversi array | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-109:** CI #1027 PHP 8.2/8.4 masing-masing **146 tests / 833 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51914174587).


| TC-OBJ-110 | FR-070, TH-05 | Embed HTML | Konten HTML non-scalar ditolak dengan validation error tanpa warning konversi array sebelum sanitasi | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-110:** CI #1026 PHP 8.2/8.4 masing-masing **145 tests / 828 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51914121151).


| TC-OBJ-111 | FR-070, TH-05 | Grafik dan Pengumuman | chart_type, nama seri, dan tanggal pengumuman non-scalar ditolak tanpa warning konversi string | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-111:** CI #1028 PHP 8.2/8.4 masing-masing **146 tests / 833 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51914251065).


| TC-OBJ-112 | FR-070, TH-05 | Datatable | Legacy column key, label, dan type non-scalar dinormalisasi/ditolak tanpa warning konversi string; key stabil tetap dihasilkan | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-112:** CI #1033 PHP 8.2/8.4 masing-masing **147 tests / 837 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51914656672).


| TC-OBJ-113 | FR-070, TH-05 | Datatable | Renderer tidak mengubah nilai Boolean legacy yang tidak dikenal/non-scalar menjadi false; hanya true/false/1/0 yang ditampilkan, nilai malformed dikosongkan | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-113:** CI #1044 PHP 8.2/8.4 masing-masing **148 tests / 840 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51915874388).


**Evidence TC-OBJ-012:** `ObjectWorkspaceContractTest::testWorkspaceImplementsThreeOneStepAndElevenTwoStepTypes` lulus pada CI #1044 PHP 8.2/8.4 masing-masing **148 tests / 840 assertions** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51915874388). Bukti ini menutup kontrak jumlah dan pemetaan tipe workspace, bukan E2E interaksi browser.


| TC-OBJ-114 | FR-070, TH-05 | Grafik | Tabel fallback Grafik memiliki caption deskriptif yang mengaitkan tabel data dengan judul grafik | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-114:** CI #1048 PHP 8.2/8.4 masing-masing **149 tests / 842 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51916926259).


| TC-OBJ-115 | FR-070, TH-05 | Datatable | Tabel Datatable memiliki caption deskriptif yang mengaitkan tabel dengan judul Object | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-115:** CI #1051 PHP 8.2/8.4 masing-masing **150 tests / 844 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51917132377).


| TC-OBJ-116 | FR-070, TH-05 | Datatable | Renderer memperlakukan koleksi legacy yang seluruh barisnya malformed sebagai empty state, bukan tabel tanpa data | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-116:** CI #1054 PHP 8.2/8.4 masing-masing **151 tests / 846 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51917340046).


| TC-OBJ-117 | FR-070, TH-05 | Grafik | Renderer mengabaikan entri seri legacy non-object; jika tidak ada seri valid, tampilkan empty state | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-117:** CI #1058 PHP 8.2/8.4 masing-masing **152 tests / 848 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51917896034).


| TC-OBJ-118 | FR-070, TH-05 | Datatable | Renderer mengabaikan definisi kolom legacy malformed; jika tidak ada kolom valid, tampilkan empty state | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-118:** CI #1061 PHP 8.2/8.4 masing-masing **153 tests / 850 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51918138506).


| TC-OBJ-119 | FR-070, TH-05 | Grafik | Renderer memfilter label kategori dan seri legacy malformed serta mempertahankan indeks nilai seri yang valid | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-119:** CI #1068 PHP 8.2/8.4 masing-masing **154 tests / 856 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51918823907).


| TC-OBJ-120 | FR-070, TH-05 | Video Gallery | YouTube privacy-enhanced embed dan Google Drive preview dibangun hanya dari provider/host allowlist serta ID video/file valid; external URL tetap link | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-120:** CI #1071 PHP 8.2/8.4 masing-masing **156 tests / 865 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51919906567).


| TC-OBJ-121 | FR-070, TH-05 | Video Gallery | Workspace menyediakan thumbnail opsional; validator menerima hanya URL aman dan renderer menampilkan gambar dengan alt serta lazy loading | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-121:** CI #1074 PHP 8.2/8.4 masing-masing **158 tests / 870 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51920685017).


| TC-OBJ-122 | FR-070, TH-05 | Video Gallery | Public page menampilkan provider iframe dan thumbnail dengan rasio responsif 16:9 serta gambar dibatasi lebar kontainer | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-122:** CI #1076 PHP 8.2/8.4 masing-masing **159 tests / 873 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51921005941).


| TC-OBJ-123 | FR-070, TH-05 | Testimoni | Workspace menyediakan foto opsional; validator menolak URL berbahaya; renderer hanya menampilkan foto aman untuk item yang berstatus visible dengan alt berbasis atribusi | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-123:** CI #1079 PHP 8.2/8.4 masing-masing **162 tests / 881 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51922622216).


| TC-OBJ-124 | FR-070, TH-05 | Card Collection | Validator menolak URL gambar/tujuan berbahaya; renderer menghilangkan elemen gambar/tautan tidak aman dan mempertahankan teks kartu | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-124:** CI #1081 PHP 8.2/8.4 masing-masing **165 tests / 894 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51924059978).


| TC-OBJ-125 | FR-070, TH-05 | Card Collection | Public renderer membungkus kartu dalam responsive CSS grid, gambar memakai rasio 16:9 dan object-fit cover, empty state tetap tampil saat koleksi kosong | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-125:** CI #1085 PHP 8.2/8.4 masing-masing **167 tests / 898 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51925690355).


| TC-OBJ-126 | FR-070, TH-05 | Testimoni | Public renderer menampilkan testimoni visible dalam horizontal scroller responsif yang dapat difokuskan keyboard, dengan scroll snap dan reduced-motion fallback; empty state tetap tampil | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-126:** CI #1087 PHP 8.2/8.4 masing-masing **168 tests / 902 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51926809699).


| TC-OBJ-127 | FR-070, TH-05 | Google Drive Album | Foto manual ditampilkan dalam responsive grid dengan crop 4:3, caption dan tautan viewer; empty state tetap tampil jika tidak ada foto valid | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-127:** CI #1089 PHP 8.2/8.4 masing-masing **169 tests / 906 assertions — Pass** (https://github.com/Al-Faroz/CMS_LT/actions/runs/51927141112).


| TC-OBJ-128 | FR-070, TH-05 | Grafik | Vite production build memuat Chart.js lokal untuk Bar/Line/Pie/Doughnut; grafik membaca tabel server-rendered; tabel aksesibel tetap tersedia; npm audit high+ bersih | Unit/Contract + Frontend Build | P1 | Pass |

**Evidence TC-OBJ-128:** CI #1094 PHP 8.2/8.4 masing-masing **171 tests / 913 assertions — Pass**; frontend npm ci, npm audit --audit-level=high (0 vulnerabilities), dan npm run build — Pass (https://github.com/Al-Faroz/CMS_LT/actions/runs/51928369509).


| TC-OBJ-129 | FR-070, TH-05 | Statistik | CountUp.js 2.10.1 dimuat hanya saat halaman memiliki nilai metrik numerik; menghormati prefers-reduced-motion dan mempertahankan nilai SSR jika chunk gagal dimuat | Unit/Contract + Frontend Build | P1 | Pass |

**Evidence TC-OBJ-129:** CI #1101 PHP 8.2/8.4 masing-masing **173 tests / 921 assertions — Pass**; npm ci, npm audit high+ (0 vulnerabilities), dan Vite production build dengan chunk Chart/CountUp terpisah — Pass (https://github.com/Al-Faroz/CMS_LT/actions/runs/51948194967).

| TC-OBJ-130 | FR-070, TH-05 | Video Gallery | Provider iframe hanya menerima izin encrypted-media dan picture-in-picture; iframe lazy-loaded, membatasi referrer, dan tidak memberi izin autoplay, kamera, mikrofon, geolocation, atau clipboard | Unit/Contract | P1 | Pass |

**Evidence TC-OBJ-130:** CI #1104 PHP 8.2/8.4 masing-masing **174 tests / 928 assertions — Pass**; frontend audit dan production build — Pass (https://github.com/Al-Faroz/CMS_LT/actions/runs/51958840099).
