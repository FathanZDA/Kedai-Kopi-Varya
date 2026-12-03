# HANDOFF.md — Titik Lanjut Pengerjaan

Dokumen ini adalah **ringkasan serah-terima antar sesi**. `AGENTS.md` tetap aturan kerja utama dan `PRD.md` tetap sumber kebenaran. File ini hanya menjawab tiga hal: *di mana kita sekarang*, *apa yang belum*, dan *apa langkah berikutnya*.

**Terakhir diperbarui:** 3 Des 2026 — **ekspor laporan CSV bulanan selesai (E1–E5, §5.29): `GET /admin/laporan/export`, `App\Support\LaporanCsv`, tombol Export CSV di halaman Laporan, 12 test baru, dan dokumen tersinkron; baseline 270 passed (1459 assertions)**. **Status commit: E1–E4 di `8744a6f`, perbaikan kolom Tanggal/Jam (§5.29.9) di `8fb7862`, dokumen handoff di `3a81338`, dan semuanya sudah di-merge ke `main` di `706583e`.** **E5 selesai 3 Des 2026:** berkas CSV dibuka di Excel desktop dan Google Sheets, QA lolos — kolom Tanggal (`01/12/26`) dan Jam (`10:00`) tampil utuh, `007` dan kode pesanan tetap teks, dan tidak ada kolom bergeser.** Verifikasi 3 Des 2026 (dijalankan ulang saat merapikan file ini): 270 passed (1459 assertions), Pint PASS 118 files, `npm.cmd run build` berhasil. Sebelumnya 2 Des 2026, **perbaikan pasca-deploy PD1–PD9 selesai di branch `perbaikan-pasca-deploy` (§5.28, sudah di-merge ke `main` lewat PR #2), termasuk PD4: command reset sandi dan seeder yang tidak lagi menimpa sandi akun lama**; **slice P1–P5 selesai**: dump database + prosedur backup (§7.1, §5.26.5, commit `94af792`), `PelangganASeeder` memakai foto promo/Tentang Kami yang dilacak git (§5.26.6, `c9adca1`), tanggal promo dibuat relatif terhadap `now('Asia/Jakarta')` sehingga ketiga banner selalu aktif (§5.26.7, `d3149f2`), lalu 7 berkas gambar yatim dihapus setelah dipastikan duplikat/tidak dirujuk (§5.26.8, commit `e619408`). Setelah itu user mengganti foto *Ngopi Sore Varya* dan *Matcha Season* lewat halaman admin, sehingga `PromoService` menghapus berkas lama; seeder disamakan ke nama berkas baru dan diverifikasi lewat seed ulang database test (§5.26.9). Sebelumnya 1 Des 2026, rencana pemulihan data dan seeder pasca `migrate:fresh` (slice P1–P5) dicatat di §5.26. Sebelumnya 12 Nov 2026, rencana revisi dashboard/kasir/admin (R1–R7) disetujui user dan dicatat di §5.25; branch `perbaikan-s9-animasi-frontend` sudah digabung ke branch R7 (§5.25.8). R5, R4, R6, dan R3 sudah di-commit di branch `perbaikan-revisi-ui-r3-r6` (dua commit: kode + dokumen); **R1 grafik penjualan** sudah di-commit di branch `perbaikan-r1-grafik-penjualan` (dua commit: kode + dokumen); **R2 kartu terlaris selesai dan sudah di-commit** di branch `perbaikan-r2-kartu-terlaris` (dua commit: kode + dokumen) setelah direvisi sesuai Prompt 3 (kartu keempat tanpa gambar, slide 2 detik, grafik lebar penuh); **R1 direvisi menjadi grafik garis** dengan tinggi 300/360px dan sudah di-commit di branch `perbaikan-r1-grafik-garis` (`a01c0c6` kode, `b398806` dokumen). **R7 (regression + dokumen) selesai 12 Nov 2026**: 247 passed (1385 assertions), Pint bersih, build berhasil, QA grafik lolos; hasilnya ada di working tree branch yang sama dan **belum di-commit**. Sebelumnya: slice `perbaikan-ui-terlaris` (T1–T8) **sudah di-commit** di branch `perbaikan-pelanggan-dan-fitur-terlaris` (`34d5035`), di atas `main` yang memuat PR #1 `perbaikan-s8-regression-dokumen`. Slice ini mencakup: keterbacaan tipografi/kontras, banner promo (foto tetap terlihat, label “Wajib Coba! 🔥” berjarak di samping chip jam, judul tinta, indikator slide hijau), latar login tanpa garis diagonal, penanda **Terlaris** manual (`menus.terlaris`, F-75) beserta badge-nya, dan Tentang Kami dua panel **landscape** dengan bayangan keras kanan-bawah. S1–S8 tetap seperti sebelumnya; dashboard memakai periode default hari, minggu Senin-Minggu; navbar Pelanggan A mengikuti pola responsif Pelanggan B (`lg`); urutan promo memakai nomor unik dan form memakai `max(urutan) + 1`.

---

## 1. Status repo

| Item | Nilai |
|---|---|
| Branch aktif | `main`, tip `706583e` (merge `fitur-ekspor-laporan`: E1–E5 ekspor CSV bulanan). **Working tree bersih** dari berkas terlacak; branch `fitur-ekspor-laporan` sengaja **tidak dihapus** user dan berhenti di `3a81338` (0 commit di luar `main`) — merge `main` dulu sebelum melanjutkan di sana. Untracked milik user: `design/menu/`, `design/perlu-perbaikan/`, `docs/DOKUMENTASI-FITUR.md` (dipakai pribadi, **tidak** ikut commit fitur ini) |
| Baseline test | `php artisan test` → **270 passed** (1459 assertions) pada 3 Des 2026 setelah E1–E5 ekspor CSV dan perbaikan tanggal Excel; sebelumnya 258 passed (1433 assertions) saat baseline fitur |
| Pint | `php vendor/bin/pint --test` → passed |
| Build frontend | `npm.cmd run build` → berhasil |
| Database aplikasi | `kedai_varya` (MySQL, berisi data uji user); migration kategori tiga baris (7 Nov 2026) dan `menus.terlaris` (10 Nov 2026) sudah dijalankan |
| Database test | `kedai_varya_test` (MySQL, bukan SQLite) |

Tumpukan branch bersifat **linear**. Branch baru selalu dipotong dari ujung terbaru, bukan dari `main`:

| Branch | Tip | Isi |
|---|---|---|
| `main` | `706583e` | Setup project, PR #1 (`perbaikan-s8-regression-dokumen`), PR #2 (`perbaikan-pasca-deploy`: PD1–PD3, PD5–PD9), lalu merge `fitur-ekspor-laporan` (E1–E5, ekspor CSV bulanan) |
| `pelanggan-a` | `a3ca7e2` | Halaman publik Pelanggan A |
| `pelanggan-b` | `bfc4a00` | Front-end Pelanggan B |
| `kasir` | `96d4228` | Front-end kasir |
| `admin` | `501113f` | Front-end admin |
| `login` | `896168e` | Auth manual + middleware role |
| `database` | `7a3b362` | Skema transaksi, model, enum |
| `kasir-backend` | `b1cbb96` | Backend kasir: order tunai, pesanan masuk, polling, ketersediaan menu |
| `qris-checkout` | `450036c` | Checkout QRIS + transaksi Snap + `throttle:checkout` |
| `qris-webhook` | `a9d04ab` | Webhook Midtrans, popup Snap, halaman status, pembayaran ulang |
| `kasir-qris-ops` | `2fb738f` | Pembatalan QRIS + Cek Status kasir |
| `auto-expire-reconcile` | `28e78ff` | Rekonsiliasi terjadwal + penutupan otomatis 24 jam |
| `kasir-cancel-snap-session` + `admin-menu-crud` | `6a8cb0d` | Pembatalan QRIS lewat sesi Snap + CRUD menu admin |
| `admin-promo-crud` | `cd07b7a` | CRUD promosi admin + unggah gambar + status aktif |
| `admin-store-settings` | `5acfb66` | Informasi Toko (profil + jam operasional 7 hari) |
| `admin-reports` | `f212512` | Laporan Transaksi dari DB + filter bulan + rincian transaksi |
| `admin-dashboard` | `5a406c4` | Dashboard dari DB: ringkasan, menu terlaris, transaksi terbaru |
| `kasir-pesanan-detail` | `9e7dfc0` | Detail pesanan kasir dari DB (`GET /kasir/pesanan/{order}`) |
| `docs-readme` | `0af5014` | README proyek, `.env.example` Midtrans, catatan SQLite |
| `keputusan-tertunda` | `aae928d` | Kebijakan keranjang, foto Tentang Kami, `409` harga checkout, hapus SQLite |
| `perbaikan-test-fitur` | `9d907c2` | Rencana perbaikan temuan uji fitur (S1–S8) |
| `perbaikan-s2-jam-operasional` | `c5387f4` | S1 foto Tentang Kami + S2 jam operasional lewat dropdown jam/menit (sudah di-commit) |
| `perbaikan-s3-katalog-beranda` | `dec88cf` + `83554b7` | S3 pratinjau katalog 4 menu, tata letak 4 kolom terpusat, kelompok filter publik, dan kategori tiga baris (sudah di-commit) |
| `perbaikan-s4-navbar-beranda` | `76536ca` | S4 navigasi beranda satu halaman dengan anchor + scroll-spy (sudah di-commit) |
| `perbaikan-s5-pil-aktif-pelanggan-b` | `3d1a812` | S5 pil aktif Pelanggan B + responsive navbar A mengikuti B (sudah di-commit) |
| `perbaikan-s6-periode-dashboard` | `9cfe908` | S6 dashboard tiga periode: Hari Ini/Minggu Ini/Bulan Ini (sudah di-commit) |
| `perbaikan-s7-urutan-promo` | `483770c` | S7 urutan promo 5+: diagnosis, UI posisi/urutan, validasi unik, default `max(urutan)+1` (sudah di-commit) |
| `perbaikan-s8-regression-dokumen` | `ad1e377` | S8 regression final, penutupan status temuan, dan dokumentasi rilis (sudah di-merge ke `main` lewat PR #1) |
| `perbaikan-pelanggan-dan-fitur-terlaris` | `34d5035` | T1–T8: tipografi/kontras, banner promo, latar login, penanda Terlaris manual + badge, Tentang Kami landscape |
| `perbaikan-revisi-ui-r3-r6` | `18b21c6` | R3–R6: font kasir/admin lantai 12px, Terlaris hanya lewat form, konfirmasi kosongkan keranjang, cursor pointer |
| `perbaikan-r1-grafik-penjualan` | `c59c566` | R1: tabel Pesanan Masuk Terbaru diganti grafik penjualan |
| `perbaikan-r2-kartu-terlaris` | `a646e37` | R2: kartu “Paling Banyak Terjual” jadi kartu keempat tanpa gambar, bergilir 2 detik, grafik lebar penuh |
| `perbaikan-r1-grafik-garis` | `b398806` | Revisi R1: grafik batang diganti grafik garis SVG, area plot 300px/360px |
| `perbaikan-db-pasca-fresh` | `e619408` | P1–P5: prosedur dump/pulihkan, seeder memakai foto yang dilacak git, tanggal promo relatif, pembersihan 7 gambar yatim (masuk `main` lewat PR #2) |
| `fitur-ekspor-laporan` | `3a81338` | E1–E5: ekspor CSV bulanan (F-76) — route `admin.reports.export`, `LaporanCsv`, tombol Export CSV, 12 test, perbaikan Tanggal/Jam, QA Excel + Google Sheets **(sudah di-merge ke `main` `706583e`; branch dipertahankan)** |

---

## 2. Peta status per area

| Area | Status | Keterangan |
|---|---|---|
| Publik Pelanggan A | **Selesai** | Semua data dari database |
| Pelanggan B | **Selesai** | Menu/toko dari DB; keranjang browser sesuai F-69; checkout → order QRIS + Snap dengan konflik harga `409`; webhook menandai lunas; halaman status, tiket antrean, polling, dan bayar lagi sudah ada |
| Kasir | **Selesai** | Buat Pesanan, Pesanan Masuk, detail pesanan dari DB, pembatalan QRIS, Cek Status, dan Kelola Menu |
| Admin | **Selesai** | CRUD menu (+ penanda Terlaris), CRUD promosi, Informasi Toko, foto Tentang Kami, Laporan Transaksi, dan Dashboard sudah dari DB |
| Login/role | **Selesai** | `/login` dengan latar gradien lembut + panel informasi, redirect per role, `role` middleware, rate limit |
| Keterbacaan UI | **Selesai** | Lantai teks kasir/admin 12px dan teks isi 13px (R3), pelanggan 11px/12–14px; token abu-abu digelapkan (≥4.5:1); banner promo dan badge Terlaris (T1–T4) |
| Database transaksi | **Selesai** | `orders`, `order_items`, `payments`, `payment_notifications`, `queue_counters` |
| Pembayaran Midtrans | **Selesai** | Snap create + webhook + nomor antrean + popup + halaman status/bayar lagi + pembatalan + cek status + rekonsiliasi terjadwal + penutupan otomatis 24 jam + pembatalan sesi Snap |

---

## 3. Yang sudah selesai di area kasir

Route aktif (`routes/web.php`, semua `auth` + `role:kasir`):

| Method | URI | Nama |
|---|---|---|
| GET | `/kasir/pesanan/baru` | `kasir.pesanan.baru` |
| POST | `/kasir/pesanan` | `kasir.pesanan.store` |
| GET | `/kasir/pesanan` | `kasir.pesanan.index` |
| GET | `/kasir/pesanan/poll` | `kasir.pesanan.poll` (`throttle:120,1`) |
| GET | `/kasir/pesanan/{order}` | `kasir.pesanan.show` |
| PATCH | `/kasir/pesanan/{order}/status` | `kasir.pesanan.status` |
| POST | `/kasir/pesanan/{order}/cancel` | `kasir.pesanan.cancel` (`throttle:30,1`) |
| POST | `/kasir/pesanan/{order}/check-status` | `kasir.pesanan.check-status` (`throttle:30,1`) |
| GET | `/kasir/menu` | `kasir.menu.index` |
| PATCH | `/kasir/menu/{menu}/availability` | `kasir.menu.availability` |

Test terkait:

- `tests/Feature/KasirOrderTest.php` — order tunai, nomor antrean, validasi
- `tests/Feature/KasirPesananMasukTest.php` — daftar dari DB, transisi status
- `tests/Feature/KasirPesananPollTest.php` — snapshot, `sejak`, role, validasi
- `tests/Feature/KasirMenuAvailabilityTest.php` — toggle ketersediaan
- `tests/Feature/KasirQrisOpsTest.php` — pembatalan, fallback status Midtrans, Cek Status, idempotensi nomor antrean, role
- `tests/Feature/KasirPesananDetailTest.php` — detail dari DB, ID Midtrans terakhir, batas hari ini, order batal, role

Tidak ada route kasir yang belum dibuat.

Catatan: tombol **Batalkan** hanya dirender untuk order `menunggu_pembayaran` yang belum lunas. Tombol **Cek Status** tampil untuk QRIS yang belum dibayar dan memanggil API Midtrans dari server. Pesanan yang dibatalkan tidak ditampilkan di daftar/polling, tetapi tetap tersimpan untuk laporan admin.

---

## 4. Webhook QRIS dan Cek Status server-side (`qris-webhook`)

Route aktif:

| Method | URI | Nama | Middleware |
|---|---|---|---|
| POST | `/api/midtrans/notification` | `midtrans.notification` | Publik, tanpa CSRF, tanpa throttle ketat |

Berkas utama:

- `app/Http/Controllers/MidtransNotificationController.php` — validasi payload minimum, cek konfigurasi, verifikasi signature, pemetaan respons `200`/`403`/`500`.
- `app/Services/MidtransNotificationService.php` — verifikasi `SHA512`, pencatatan audit, pemrosesan idempoten dalam `DB::transaction`, pemetaan status, transisi order, deteksi pembayaran ganda; `terapkanStatus()` dipakai juga oleh Cek Status kasir.
- `app/Services/QueueNumberService.php` — ekstraksi penomoran antrean dari `OrderService`; dipakai order tunai dan webhook.
- `app/Models/PaymentNotification.php` — model `payment_notifications` tanpa timestamps.
- `app/Models/Order.php` — relasi `notifications()`.
- `app/Services/OrderService.php` — memakai `QueueNumberService`; tidak lagi punya `ambilNomorAntrean()`.
- `bootstrap/app.php` — `validateCsrfTokens(except: ['api/midtrans/notification'])`.
- `routes/web.php` — route webhook di `routes/web.php`, bukan `routes/api.php`.
- `tests/Feature/MidtransNotificationTest.php` — 17 test.
- `docs/MIDTRANS-SETUP.md` — panduan sandbox + ngrok + troubleshooting.

Perilaku penting:

- Signature: `hash_equals(sha512(order_id . status_code . gross_amount . server_key))`, memakai `gross_amount` mentah dari payload.
- Payload tidak lengkap → `200` + log, tanpa baris audit. `server_key` kosong → `500` + log. Signature salah → `403` + log, payload **tidak** disimpan.
- `order_id` tidak dikenal → `200`, dicatat `gagal`.
- Nominal tidak cocok → `200`, order `perlu_diperiksa` (kecuali sudah lunas), tanpa nomor antrean, dicatat `diabaikan`.
- `settlement` / `capture+accept` → `lunas`, `waktu_lunas`, `status_pesanan = antre`, nomor antrean dibuat bila belum ada.
- Notifikasi ganda dari percobaan yang sama → idempoten; nomor antrean dan `queue_counters` tidak bertambah.
- `settlement` dari percobaan **berbeda** pada order yang sudah lunas → `perlu_diperiksa`, nomor antrean lama dipertahankan.
- `settlement` setelah pembatalan lokal → `perlu_diperiksa`, tanpa nomor antrean.
- `refund`/`partial_refund`/`chargeback`/`partial_chargeback` dan status tak dikenal → `perlu_diperiksa`, tidak pernah `lunas`.
- `pending` tidak menurunkan status yang sudah `gagal`/`kedaluwarsa`/`perlu_diperiksa`.
- `payments.raw_response` (respons Snap) tidak ditimpa; payload webhook ada di `payment_notifications.payload`.

Acceptance criteria terpenuhi: lunas + nomor antrean, notifikasi ganda, nominal salah, signature salah, `expire`/`deny`, pembayaran kedua, pembatalan lokal, audit. Kasir melihat perpindahan ke tab Antre lewat polling yang sudah ada.

---

## 5. Yang baru selesai: `pesanan-status`, `kasir-qris-ops`, `auto-expire-reconcile`, `kasir-cancel-snap-session`, `admin-menu-crud`, `admin-promo-crud`, `admin-store-settings`, `admin-reports`, `admin-dashboard`, dan `kasir-pesanan-detail`

### 5.1 `pesanan-status`

**Status:** selesai dan sudah di-commit bersama `qris-webhook` @ `a9d04ab`.

**Kontrak:** `docs/ROUTES.md` §4.1–4.3, PRD §6.2 langkah 9–11, §8.4.3–6, §11.6.

**Yang sudah ada:**

1. Checkout QRIS membuka **popup Snap.js** (`snap.pay`) memakai `MIDTRANS_CLIENT_KEY` publik. Browser tidak lagi diarahkan ke `snap_redirect_url`. Setelah popup selesai/ditutup, pelanggan diarahkan ke halaman status di website ini.
2. `GET /pesanan/{order:kode_pesanan}` (`pesanan.status`) — halaman Blade server-side, tanpa login, kode acak 8 karakter. Menampilkan status, rincian item, total, dan tiket bernomor antrean setelah lunas.
3. `GET /pesanan/{order:kode_pesanan}/status` (`pesanan.status.json`) — JSON polling 5 detik, `throttle:order-status` 60/menit per IP. Hanya order `sumber = qr`; kode salah/order kasir → `404`.
4. `POST /pesanan/{order:kode_pesanan}/bayar-lagi` (`pesanan.bayar-lagi`) — memakai token percobaan aktif yang belum 15 menit; setelah gagal/kedaluwarsa membuat `payments` baru `-P{n+1}`. Order lunas/dibatalkan/perlu diperiksa → `409`.
5. `callbacks.finish` sudah dikirim ke `route('pesanan.status', $order)` sebagai fallback.
6. Route demo `GET /pesan/pembayaran` dan `GET /pesan/berhasil` sudah dihapus; `resources/views/pelanggan-b/berhasil.blade.php` sekarang menjadi halaman status. `pembayaran.blade.php` lama tidak dipakai.
7. Test baru: `tests/Feature/PesananStatusTest.php` (12 test) dan pengujian popup/client key di `PelangganBCheckoutTest`. Baseline setelah slice ini **114 passed** (515 assertions).

**Perilaku penting:**

- Nomor antrean tetap `null` sampai webhook menyatakan lunas; UI menampilkan `#--` dan "Menunggu Pembayaran" tanpa nomor.
- Parameter `finish`/`onSuccess` Snap tidak pernah menandai lunas. Status hanya berubah lewat webhook atau Cek Status server-side kasir; halaman status melakukan polling sampai berubah lalu reload.
- Snap gagal saat checkout (`500`) tetap menyimpan order; browser diarahkan ke halaman status yang menampilkan tombol **Coba Bayar Lagi**.
- `MIDTRANS_CLIENT_KEY` kosong → checkout/bayar lagi menjawab `503`; `MIDTRANS_SERVER_KEY` kosong tetap membuat webhook `500` untuk dicoba ulang.
- Setelah 24 jam, pesanan yang belum dibayar otomatis `dibatalkan` (PRD §8.7.6) — sudah diimplementasikan di §5.3 (`qris:reconcile`).

### 5.2 `kasir-qris-ops`

**Status:** selesai dan sudah di-commit di `kasir-qris-ops` @ `2fb738f`.

**Kontrak:** `docs/ROUTES.md` §4.9–4.10, PRD §7.4 K-02e/K-02g, §8.4.9–10, §8.4.10, §11.4–11.5, §7.6 PG-07.

**Yang sudah ada:**

1. `POST /kasir/pesanan/{order}/cancel` (`kasir.pesanan.cancel`, `throttle:30,1`) — membatalkan order QRIS yang belum dibayar. Percobaan `pending` dibatalkan lewat API Midtrans `/cancel`; bila ditolak, backend membaca `/status` untuk memastikan hasil akhirnya. Percobaan yang sudah terminal lokal dibatalkan tanpa HTTP.
2. `POST /kasir/pesanan/{order}/check-status` (`kasir.pesanan.check-status`, `throttle:30,1`) — membaca API status Midtrans dari server dan menerapkan hasilnya lewat jalur yang sama dengan webhook, tanpa menulis `payment_notifications`.
3. `MidtransService` diperluas dengan `ambilStatus()`, `batalkanTransaksi()`, dan pembacaan respons API; `MidtransNotificationService` mendapat `terapkanStatus()` yang dipakai bersama webhook dan Cek Status.
4. `OrderService` mendapat `batalkanPesananQris()` dan `periksaStatusPembayaran()` dengan `DB::transaction` + `lockForUpdate`, pengecekan idempotensi, dan perlindungan balapan `settlement`.
5. UI Pesanan Masuk mengirim pembatalan ke server, menampilkan toast hasil Cek Status, menangani `409` dengan menyegarkan daftar, serta menampilkan state loading/error pada tombol.
6. Route config layout kasir dan filter daftar order sudah diperbarui; order `dibatalkan` tidak tampil di Pesanan Masuk maupun polling.
7. Test baru: `tests/Feature/KasirQrisOpsTest.php` (18 test) mencakup pembatalan, respons cancel yang masih pending, fallback kedaluwarsa, balapan settlement, kegagalan jaringan, respons Midtrans untuk order lain, nominal hilang, idempotensi, keamanan nomor antrean, Cek Status, dan proteksi role. Baseline total **132 passed** (611 assertions).

**Perilaku penting:**

- Pembatalan tidak pernah membuat nomor antrean. Order tunai, order lunas, order `perlu_diperiksa`, atau order tanpa percobaan pembayaran ditolak `409`.
- Respons `200` dari API cancel tidak langsung dipercaya: status harus terminal, atau `settlement`/`capture` untuk ditolak sebagai konflik. Status yang masih `pending` membuat order tetap menunggu.
- Bila Midtrans melaporkan `settlement`, pembatalan ditolak `409` dan status pembayaran diterapkan lebih dulu (dapat menjadi `lunas` + nomor antrean).
- `settlement` yang datang setelah pembatalan lokal menjadi `perlu_diperiksa` tanpa nomor antrean; order tetap `dibatalkan`.
- Respons status wajib membawa `order_id` yang cocok; bila tidak, respons ditolak tanpa mengubah data. `gross_amount` yang hilang/tidak cocok menandai pembayaran `perlu_diperiksa` tanpa nomor antrean.
- Midtrans tidak dapat dihubungi → `502`; `MIDTRANS_SERVER_KEY` kosong → `503`; order tetap `menunggu_pembayaran`.
- Cek Status tidak menimpa `payments.raw_response` dan tidak menulis audit webhook. Tombol ini hanya ada di area kasir, bukan halaman pelanggan.

### 5.3 `auto-expire-reconcile`

**Status:** selesai dan sudah di-commit di `auto-expire-reconcile` @ `28e78ff`.

**Kontrak:** PRD §11.7, §8.7.6, §7.6 PG-08; `docs/ROUTES.md` §4.11; `docs/DATABASE.md` §7.5; `docs/DECISIONS.md` F-59/F-60.

**Yang sudah ada:**

1. `app/Services/QrisReconciliationService.php` — dua pekerjaan per putaran: memeriksa pembayaran `pending` berumur > 2 menit ke Midtrans, dan menutup order QRIS berumur > 24 jam. Penutupan memakai `DB::transaction` + `lockForUpdate`, tidak pernah membuat nomor antrean, dan melewati order yang punya bukti `settlement`/`capture` lokal atau percobaan `pending` < 15 menit.
2. `app/Console/Commands/ReconcileQrisPayments.php` — command `qris:reconcile`, mencetak `N diperiksa, N ditutup, N gagal`.
3. `routes/console.php` — `Schedule::command('qris:reconcile')->everyFiveMinutes()->withoutOverlapping(10)`.
4. `bootstrap/app.php` — `->withCommands()` agar command di `app/Console/Commands` terdaftar.
5. `MidtransService` — `retry(2, 250ms)` untuk `ConnectionException`/5xx dan `status_code = 407` + `transaction_status = expire` diperlakukan sebagai hasil sah.
6. `OrderService` — log `warning`/`error` pada kegagalan pembatalan/pemeriksaan, dan pesan 409 diubah menjadi "…akan ditutup otomatis setelah 24 jam".
7. Test: `tests/Feature/QrisReconciliationTest.php` (9 test) + 4 test tambahan di `KasirQrisOpsTest` (407 expire, retry 5xx, 5xx berulang).

**Perilaku penting:**

- Rekonsiliasi memakai `MidtransNotificationService::terapkanStatus`, jalur yang sama dengan webhook, sehingga `settlement` tetap memberi nomor antrean secara idempoten dan `perlu_diperiksa` tetap terbentuk bila nominal tidak cocok.
- Rekonsiliasi **tidak** menulis `payment_notifications` dan tidak menimpa `payments.raw_response`.
- Pesanan yang ditutup otomatis: `status_pesanan = dibatalkan`, `status_pembayaran = dibatalkan`, `nomor_antrean` tetap `null`, `queue_counters` tidak bertambah.
- Order yang punya bukti pembayaran (`payments.status_transaksi = settlement`/`capture`) tidak pernah ditutup meskipun status order sempat tidak sinkron.
- Kegagalan Midtrans tidak mengubah order; putaran berikutnya mencoba lagi.
- Penanganan lanjutan `perlu_diperiksa` **bukan** bagian slice ini: `admin.md` dan PRD §126 menyatakan koreksi dilakukan di dashboard Midtrans.

### 5.4 `kasir-cancel-snap-session`

**Status:** selesai dan sudah di-commit di `6a8cb0d` (digabung dengan `admin-menu-crud`).

**Masalah yang diperbaiki:** kasir tidak dapat membatalkan order QRIS yang masih `menunggu`. Snap baru mendaftarkan transaksi di Core API setelah pelanggan membuka halaman pembayaran, sehingga `POST /cancel` dan `GET /status` menjawab `404 Transaction doesn't exist`. Akibatnya pembatalan hanya berhasil setelah transaksi itu sendiri kedaluwarsa di Midtrans (mis. order `17`/`VMVDCTJI` yang baru batal dengan `expire#407`).

**Kontrak:** PRD §8.4.9, §7.6 PG-07; `docs/ROUTES.md` §4.9; `docs/DECISIONS.md` F-61.

**Yang sudah ada:**

1. `MidtransService::batalkanSesiSnap()` — `POST /snap/v1/transactions/{snap_token}/cancel` dengan retry jaringan/5xx. `200` (`canceled_at`) dan `token already canceled` dianggap berhasil (idempoten); `Transaction is on progress` dan `token not found` ditolak.
2. `OrderService::batalkanLewatSesiSnap()` — dipakai bila `/cancel` **atau** `/status` menjawab `404`. Setelah sesi tertutup, status pembayaran diterapkan sebagai `cancel` lalu order dibatalkan lokal tanpa nomor antrean.
3. Test baru di `KasirQrisOpsTest`: pembatalan lewat sesi Snap berhasil (order `dibatalkan`, payment `cancel`, tanpa nomor antrean), sesi Snap gagal (`502`, order tetap menunggu), dan `token already canceled` dianggap berhasil. Baseline total **148 passed** (709 assertions).

**Perilaku penting:**

- Aturan PRD §8.4.9 tidak berubah: transaksi yang masih `pending`/aktif di Midtrans tetap tidak boleh dibatalkan lokal; kasir tetap dapat menunggu kedaluwarsa atau menutup otomatis 24 jam.
- Pembatalan sesi Snap membuat token lama tidak dapat dipakai membayar, sehingga pembatalan lokal tidak menghasilkan `settlement` yang tidak terduga.
- Tidak ada route, migration, atau dependency baru.

### 5.5 `admin-menu-crud`

**Status:** selesai dan sudah di-commit di `6a8cb0d` (digabung dengan `kasir-cancel-snap-session`).

**Kontrak:** PRD AD-02, §8.6; `admin.md` §B; `docs/ROUTES.md` §4.12; `docs/DECISIONS.md` F-62.

**Yang sudah ada:**

1. `POST /admin/menu`, `PUT/PATCH /admin/menu/{menu}`, `DELETE /admin/menu/{menu}` — form biasa (redirect + session flash), validasi di `App\Http\Requests\Admin\MenuRequest`.
2. `PATCH /admin/menu/{menu}/availability` — JSON `{tersedia}` untuk toggle dari tabel.
3. `App\Services\MenuCatalogService` — slug unik (termasuk baris soft-delete), `urutan` = max + 1, foto `public/images/menus/unggahan-*`, hapus foto lama hanya bila berprefiks unggahan, soft delete.
4. `resources/views/admin/menu/form.blade.php` — form multipart asli, `old()`, ringkasan error + error per field, tombol hapus memakai form `DELETE` terpisah, waktu `updated_at` asli.
5. `resources/js/admin.js` — `localStorage` menu (`varya.admin.menus.v2`) dihapus; toggle dan hapus memakai `fetch` + CSRF; submit form kini native ke server; preview foto tetap jalan.
6. Test baru: `tests/Feature/AdminMenuCrudTest.php` (11 test) mencakup tambah dengan/tanpa foto, slug bentrok, validasi server, snapshot order tidak berubah, foto lama terhapus, soft delete hilang dari admin/publik/kasir, toggle ketersediaan, proteksi role, dan render form.

**Perilaku penting:**

- Slug tidak berubah saat menu diubah agar URL detail stabil; slug baru hanya dibuat saat menu dibuat.
- Foto kanonik seeder tidak pernah dihapus; hanya berkas `unggahan-*` milik menu tersebut yang diganti/dihapus.
- `order_items` tetap menyimpan snapshot nama/harga lama setelah menu diubah atau dihapus.
- Menu terhapus tidak tampil di admin, kasir, dan halaman publik, tetapi baris database tetap ada (`deleted_at`).
- Pencarian/filter tetap client-side dari `CONFIG.menus` yang dikirim server (bukan `localStorage`).

### 5.6 `admin-promo-crud`

**Status:** selesai dan sudah di-commit di `cd07b7a`.

**Kontrak:** PRD AD-04, §8.9; `admin.md` §D; `docs/ROUTES.md` §4.13; `docs/DECISIONS.md` F-63.

**Yang sudah ada:**

1. `POST /admin/promosi`, `PUT/PATCH /admin/promosi/{promo}`, `DELETE /admin/promosi/{promo}` — form multipart (redirect + session flash), validasi di `App\Http\Requests\Admin\PromoRequest`.
2. `PATCH /admin/promosi/{promo}/status` — JSON `{aktif}` untuk toggle dari daftar.
3. `App\Services\PromoService` — simpan gambar ke `public/images/promos/unggahan-promo-*`, hapus gambar unggahan saat diganti/dihapus, hard delete (tabel `promos` tanpa soft delete).
4. `resources/views/admin/promosi.blade.php` — form asli dengan `@csrf`/`_method`, field `judul`/`deskripsi`/`urutan`/`aktif`/`mulai`/`berakhir`/`gambar`, `old()` dan ringkasan error; mode edit ditentukan dari `promo_id` lama sehingga isian tidak hilang saat validasi gagal.
5. `resources/js/admin.js` — `localStorage` promosi (`varya.admin.promos.v2`) dihapus; daftar dari `CONFIG.promos`; toggle status dan hapus memakai `fetch` + CSRF; tombol Ubah mengisi editor dan mengubah `action`/`_method` form; submit form native ke server. Bagian **Foto Tentang Kami** tetap demo.
6. Test baru: `tests/Feature/AdminPromoCrudTest.php` (10 test) mencakup render halaman, tambah dengan/tanpa gambar, validasi server (termasuk periode terbalik), ubah + ganti gambar, toggle status, promosi nonaktif/kedaluwarsa hilang dari landing page, hapus + berkas gambar terhapus, proteksi role, dan tamu diarahkan ke login.

**Perilaku penting:**

- Gambar kanonik seeder (`images/menus/*`) tidak pernah dihapus; hanya berkas `unggahan-promo-*` milik promosi tersebut.
- Landing page tetap membaca `Promo::active()->ordered()`, jadi promosi nonaktif atau di luar periode langsung hilang tanpa perubahan kode di sisi publik.
- Promosi dihapus permanen; tidak ada pemulihan seperti soft delete menu.
- Edit promosi memakai satu halaman (tanpa route `edit` terpisah): `admin.js` mengubah `action` form ke URL promosi yang dipilih dan mengirim `_method=PUT`.

### 5.7 `admin-store-settings`

**Status:** selesai dan sudah di-commit di `5acfb66`.

**Kontrak:** PRD AD-05, §8.9; `admin.md` §E; `docs/ROUTES.md` §4.14; `docs/DECISIONS.md` F-64.

**Yang sudah ada:**

1. `PUT /admin/toko` (`admin.store.update`) — form biasa dengan redirect + session flash; validasi di `App\Http\Requests\Admin\StoreSettingsRequest`.
2. `App\Services\StoreSettingsService` — upsert satu baris `store_settings` (id = 1, dibuat bila belum ada) dan tujuh baris `store_hours` (`hari` 0–6) dalam satu `DB::transaction` + `lockForUpdate`; jam ditulis dengan `updateOrCreate` per hari.
3. Validasi server: nama toko wajib; tujuh hari wajib punya jam buka/tutup kecuali ditandai libur; fasilitas maks. 20 item dan tiap item maks. 50 karakter; `instagram` menerima `handle` maupun `@handle` lalu disimpan `@handle`; telepon/WhatsApp hanya angka, spasi, `+`, `-`, `()`; `maps_url`/`maps_embed` harus URL.
4. `resources/views/admin/toko.blade.php` — form native `@csrf` + `@method('PUT')`, `old()` di semua field, ringkasan error + pesan per field, preview nama/alamat/kontak, penghitung karakter deskripsi, dan toast dari `data-admin-flash`. Input **3 Poin Statistik** demo dihapus (tidak ada kolomnya) dan diganti tampilan statis; angka publik tidak berubah.
5. `resources/js/admin.js` — `localStorage` informasi toko dan handler submit/cancel demo dihapus; modul hanya menangani preview, penghitung karakter, dan toast.
6. Test baru: `tests/Feature/AdminStoreSettingsTest.php` (9 test) mencakup render halaman, simpan profil + kontak + fasilitas, jam tujuh hari termasuk hari libur, perubahan tampil di halaman publik, validasi server, field opsional kosong, proteksi tamu/kasir, dan isian tidak hilang saat validasi gagal. Baseline **178 passed** (905 assertions).

**Perilaku penting:**

- Perubahan langsung tampil di `/`, `/tentang`, dan `/lokasi` karena halaman publik membaca `store_settings`/`store_hours` yang sama.
- Field opsional kosong disimpan `null`, `fasilitas` kosong menjadi `[]`, tetapi `tagline` disimpan `''` karena kolomnya NOT NULL.
- Hari yang ditandai libur menyimpan `jam_buka`/`jam_tutup` `null` dan `tutup = true`; hari lain wajib punya kedua jam.
- **Foto Tentang Kami** saat slice ini belum tersimpan (tidak ada kolom foto). Sudah diselesaikan 4 Nov 2026 di §5.13 (F-70).
- Migration `2026_10_25_000001_align_schema_with_prd` sudah mengisi 7 baris `store_hours`; test membersihkan data bawaan itu di `setUp()` sebelum membuat data sendiri agar unique `hari` tidak bentrok.

### 5.8 `admin-reports`

**Status:** selesai dan sudah di-commit (hash di §10).

**Kontrak:** PRD AD-03, §8.8; F-14, F-19; `docs/DECISIONS.md` F-65; `docs/ROUTES.md` §4.15.

**Yang sudah ada:**

1. `GET /admin/laporan` (`admin.reports`) — dirender server dari database, filter `?bulan=YYYY-MM` lewat form `GET` biasa. Nilai kosong/tidak valid jatuh ke bulan berjalan `Asia/Jakarta`.
2. `App\Services\ReportService` — `bulanValid()`, `daftarBulan()` (maks. 36 bulan, terbaru lebih dulu, selalu memuat bulan berjalan dan bulan terpilih), `transaksi()` (semua status pada bulan itu, terbaru lebih dulu), `ringkasan()`, dan `detail()`.
3. Ringkasan hanya menjumlahkan `status_pembayaran = lunas`; total QRIS/tunai, rata-rata, persentase, dan perbandingan bulan sebelumnya dihitung dari transaksi lunas. Transaksi belum lunas tetap tampil di tabel sebagai informasi.
4. `GET /admin/laporan/{order}` (`admin.reports.show`) — JSON rincian untuk dialog: snapshot `order_items` (+ `catatan`), `uang_diterima`/`kembalian`, `midtrans_order_id`/`transaction_id`/`payment_type`, nomor antrean tiga digit.
5. `resources/views/admin/laporan.blade.php` — periode, ringkasan, dan kolom antrean dari data server; form filter bulan berfungsi tanpa JS (`<noscript>`); teks "0 pengembalian" dan label demo dihapus.
6. `resources/js/admin.js` — perhitungan ringkasan client-side (`summarize`, `renderSummary`, `previousMonth`), filter `state.month`, dan `transactions` statis dihapus; rincian diambil dari `CONFIG.reportOrderBase` + id order.
7. `resources/views/components/layouts/admin.blade.php` — `CONFIG.reportOrderBase` ditambahkan.
8. Test baru: `tests/Feature/AdminReportTest.php` (9 test, 55 assertions): render halaman dari DB, hanya lunas dihitung, filter bulan, bulan tidak valid, daftar bulan, rincian tunai/QRIS, proteksi role + 404, tamu diarahkan ke login.
9. Baseline setelah slice ini **187 passed** (960 assertions); Pint bersih.

**Perilaku penting:**

- Tidak ada migration/kolom baru; laporan membaca tabel yang sudah ada.
- Rentang periode tetap memakai `created_at` (bukan `waktu_lunas`), sama dengan daftar pesanan kasir.
- Order `dibatalkan` ikut tampil di tabel laporan (sebagai informasi) karena PRD §8.8.3 hanya melarang perhitungan pendapatan, bukan menampilkan.
- Metode `transactions()`, `summarizeMonth()`, `recentOrders()`, dan `popularMenus()` di `AdminController` masih dipakai dashboard; penghapusannya masuk slice `admin-dashboard`.
- Ekspor PDF/Excel tetap Fase 2 (F-19).

### 5.9 `admin-dashboard`

**Status:** selesai dan sudah di-commit (hash di §10).

**Kontrak:** PRD AD-01; `admin.md` §A; `docs/DECISIONS.md` F-66; `docs/ROUTES.md` §4.16.

**Yang sudah ada:**

1. `App\Services\DashboardService` — `data()` mengembalikan ringkasan hari ini/bulan, perbandingan QRIS:tunai, hitungan pesanan, lima menu terlaris, dan sepuluh transaksi terbaru dari `orders`/`order_items`/`payments`.
2. `GET /admin/dashboard` — dirender server; `AdminController@dashboard` sekarang hanya memanggil service dan `menuData()` (kartu "Daftar Menu Aktif").
3. Pendapatan hari ini dan bulan berjalan hanya dari `status_pembayaran = lunas`; pesanan `menunggu`/`diproses` dan jumlah pesanan hari ini memakai `created_at` hari berjalan; perbandingan memakai hari kemarin.
4. Menu terlaris: `SUM(order_items.jumlah)` dari transaksi lunas bulan berjalan per snapshot `nama_menu`, urut terbanyak, maks. 5; harga/kategori/foto dari baris `menus` (termasuk soft-delete).
5. Transaksi terbaru: 10 order terbaru semua status, lengkap dengan antrean, jumlah item/porsi, total, metode, status pesanan, status pembayaran, dan ID Midtrans.
6. `resources/views/admin/dashboard.blade.php` — angka dari server (bukan `count($orders)`), perbandingan kemarin dihitung, judul menu menjadi "Menu Terlaris Bulan Ini", dan subtitle pendapatan menyebut "Hanya transaksi lunas".
7. `resources/js/admin.js` — status badge dashboard memakai `status_label` dari server dan mencakup `menunggu_pembayaran`/`antre`/`dibatalkan`; baris pembayaran menampilkan status pembayaran yang sebenarnya.
8. Dihapus dari `AdminController`: `recentOrders()`, `popularMenus()`, `transactions()`, `makeTransaction()`, `summarizeMonth()`, `kodePesanan()`, `menuKanonik()` (controller turun dari 1118 menjadi ±430 baris).
9. Test baru: `tests/Feature/AdminDashboardTest.php` (7 test, 40 assertions): ringkasan dari DB, hanya lunas dihitung, hitungan menunggu/diproses hari ini, perbandingan kemarin, menu terlaris dari snapshot, maksimal 10 transaksi terbaru, proteksi role.
10. Baseline setelah slice ini **194 passed** (1000 assertions); Pint bersih; `npm.cmd run build` berhasil.

**Catatan:** angka “lima menu terlaris” dan “sepuluh transaksi terbaru” di atas adalah keadaan slice ini. Sejak R1/R2 dashboard memakai empat menu di kartu keempat ringkasan dan grafik penjualan berbentuk garis, tanpa daftar transaksi terbaru (§5.25).

**Perilaku penting:**

- Hanya transaksi lunas yang masuk angka pendapatan; pesanan belum lunas tetap tampil di tabel transaksi terbaru sebagai informasi.
- Tidak ada filter periode di dashboard; menu terlaris memakai bulan berjalan agar tidak kosong saat hari sedang sepi (PRD AD-01 tidak menentukan periode).
- Tidak ada kolom, migration, route, atau dependency baru.
- Foto/menu yang sudah dihapus permanen tetap muncul di daftar terlaris lewat snapshot nama dengan foto bawaan.

### 5.10 `kasir-pesanan-detail`

**Status:** selesai dan sudah di-commit (hash di §10).

**Kontrak:** PRD K-02c; `docs/DECISIONS.md` F-67; `docs/ROUTES.md` §4.17.

**Yang sudah ada:**

1. `GET /kasir/pesanan/{order}` (`kasir.pesanan.show`) — JSON detail satu pesanan, bentuk data sama dengan item polling sehingga klien tidak perlu transformasi.
2. `KasirController@showOrder` — hanya order `created_at` hari ini (`Asia/Jakarta`), order `dibatalkan` dan id tidak dikenal `404`; data dimuat dari `items` + `payments` terakhir.
3. `resources/js/kasir.js` — `openDetail` membuka dialog memakai snapshot lalu memuat ulang detail dari server; `404` menutup dialog, memberi tahu pengguna, dan memicu polling.
4. `resources/views/components/layouts/kasir.blade.php` — `config.routes.pesananShow` baru.
5. Test baru: `tests/Feature/KasirPesananDetailTest.php` (6 test, 27 assertions): detail tunai lengkap dengan catatan item, ID Midtrans percobaan terakhir untuk QRIS, order kemarin `404`, order batal `404`, id tidak dikenal `404`, tamu `401` + admin `403`.
6. Baseline setelah slice ini **200 passed** (1027 assertions); Pint bersih; `npm.cmd run build` berhasil.

**Perilaku penting:**

- Detail tidak mengubah data apa pun; tidak ada route tulis baru, migration, atau dependency.
- Batas “hari ini” sama dengan daftar/polling (F-47), sehingga pesanan batal konsisten tidak dapat dibuka (PRD K-02b).
- Dialog tetap tampil instan dari snapshot; respons server menimpa nilai yang mungkin sudah berubah (mis. status pembayaran dari webhook).

### 5.11 `docs-readme`

**Status:** selesai dan sudah di-commit (hash di §10).

**Kontrak:** AGENTS §11; F-44; `docs/DECISIONS.md` F-68.

**Yang sudah ada:**

1. `README.md` ditulis ulang sebagai README proyek (bukan bawaan Laravel): daftar fitur per area, catatan aturan penting, stack, kebutuhan, langkah setup lengkap (dependensi, `.env`, database, migrate/seed, build), akun seeder (tanpa kata sandi), folder unggahan, konfigurasi Midtrans + ngrok, scheduler `qris:reconcile`, perintah pemeriksaan, database test, struktur folder, daftar dokumen, dan aturan kerja singkat.
2. `.env.example` mendapat blok `MIDTRANS_*` kosong beserta URL sandbox, sehingga setup tidak perlu menebak nama variabel. Tidak ada kredensial yang ditulis.
3. Catatan `database/database.sqlite` ditulis di README: file tidak dipakai; isinya hanya data seed lama (1 user, 12 menu, 5 kategori, 3 promosi, 1 `store_settings`, 7 migration) tanpa tabel transaksi. **File belum dihapus** karena penghapusan berkas menunggu persetujuan user (AGENTS §10).
4. Baseline tetap **200 passed** (1027 assertions); Pint bersih; `npm.cmd run build` tidak terpengaruh (tidak ada perubahan JS/CSS).

**Perilaku penting:**

- README menyebut keranjang Pelanggan B masih `localStorage` dan foto Tentang Kami masih demo supaya tidak menyesatkan pembaca. Keduanya diperbarui 4 Nov 2026 (§5.12/§5.13).
- Tidak ada kode aplikasi yang berubah pada slice ini; hanya dokumentasi dan template `.env`.
- Penghapusan `database/database.sqlite` dan keputusan keranjang/foto/`409` masuk daftar tunggu user (§6 dan §5.12).

### 5.12 `pelanggan-b-cart-policy` (A1)

**Status:** selesai dan sudah di-commit (hash di §10).

**Kontrak:** PRD B-04; `docs/DECISIONS.md` F-29, F-69; `docs/ROUTES.md` §1/§2.3.

**Yang sudah ada:**

1. Keranjang Pelanggan B tetap di `localStorage` (`varya_cart_v1`) — **tidak** ada endpoint keranjang baru, sesuai keputusan user.
2. F-29 diperjelas: larangan browser storage tetap berlaku untuk pesanan, menu, dan pembayaran, sedangkan keranjang tamu adalah pengecualian resmi karena server menghitung ulang harga, ketersediaan, dan total saat checkout.
3. `AGENTS.md` §2/§6/§7, `docs/ROUTES.md`, dan README memakai rumusan yang sama supaya tidak ada aturan internal yang dilanggar diam-diam.

**Perilaku penting:**

- Tidak ada kode yang berubah pada slice ini; hanya dokumen.
- Keranjang tidak boleh dipakai untuk menyimpan pesanan, status pembayaran, atau ketersediaan menu.
- Bila Pelanggan B kelak punya akun, keputusan ini ditinjau ulang (F-69).

### 5.13 `admin-about-photo` (B1)

**Status:** sudah di-commit di branch `perbaikan-test-fitur`; bug unggah diperbaiki lewat S1.

**Kontrak:** PRD AD-05; `docs/DECISIONS.md` F-70; `docs/ROUTES.md` §4.14.

**Yang sudah ada:**

1. Migration `2026_11_04_000001_tambah_foto_tentang_pada_store_settings` — kolom `store_settings.foto_tentang` (varchar 255, nullable).
2. `POST /admin/toko/foto-tentang` (`admin.store.foto-tentang.store`, multipart) dan `DELETE /admin/toko/foto-tentang` (`admin.store.foto-tentang.destroy`, JSON bila `Accept: application/json`). `PUT /admin/toko` tetap JSON (F-64).
3. `App\Http\Requests\Admin\AboutPhotoRequest` — wajib gambar JPG/PNG/WEBP, maks. 3 MB.
4. `StoreSettingsService::simpanFotoTentang`/`hapusFotoTentang` — berkas di `public/images/toko/unggahan-{acak}.{ext}`, unggahan lama dihapus hanya bila berprefiks `unggahan-`.
5. Panel **Foto Tentang Kami** di halaman promosi kini form multipart asli (Simpan = submit, Hapus = `fetch` DELETE), status “Tampil”/“Tidak Tampil” dari database, dan pratinjau memakai `public/images/toko/belum-ada-foto.svg` bila kosong.
6. `resources/views/components/pelanggan-a/partials/tentang.blade.php` menampilkan foto dari database; placeholder bermotif dipertahankan saat `foto_tentang` `null`.
7. Test `tests/Feature/AdminAboutPhotoTest.php` (11 test, 35 assertions) — unggah tersimpan, tampil di `/tentang` dan `/pesan`, placeholder saat kosong, unggahan baru menghapus berkas lama, berkas non-gambar ditolak, hapus menghapus berkas + kolom, status panel, pesan validasi tampil di panel, kasir `403`, tamu ke login.

**Perilaku penting:**

- Satu foto untuk bingkai desktop (3:2) dan mobile (16:9); pemotongan lewat CSS `object-cover`.
- Berkas kanonik di `public/images` tidak pernah dihapus.
- Panel berada di halaman promosi (desain yang sudah ada), bukan halaman Informasi Toko.

**Perbaikan 4 Nov 2026 (S1 rencana TEST-FITUR):**

- Penyebab foto tidak tersimpan: `admin.js` mengosongkan `aboutImageInput.value` setelah berkas dipilih, sehingga submit multipart tidak membawa `foto` dan server menjawab “Pilih foto terlebih dahulu.” Nilai input kini hanya dikosongkan saat dialog dibuka.
- Drag & drop pada panel Tentang Kami dan Promo kini menaruh `File` ke `<input type=file>` lewat `DataTransfer`; sebelumnya hanya pratinjau.
- `@error('foto')` ditampilkan di dialog Simpan Foto.
- Test baru: foto tampil di beranda Pelanggan B dan pesan validasi tampil di panel. **213 passed**; Pint bersih; build berhasil.
- Verifikasi manual yang belum tercakup test otomatis: pilih berkas + drag & drop lewat browser.

### 5.14 `checkout-price-guard` (C1)

**Status:** sudah di-commit di `aae928d`.

**Kontrak:** PRD B-10, §8.2 butir 8; `docs/DECISIONS.md` F-71; `docs/ROUTES.md` §4.1.

**Yang sudah ada:**

1. `StoreCheckoutRequest` mewajibkan `item.*.harga_satuan` (integer ≥ 0); nilainya hanya harga acuan, bukan harga yang ditagih.
2. `OrderService::siapkanItem` menerima `$periksaHarga`; `buatOrderQris` mengaktifkannya, `buatOrderTunai` tidak, sehingga alur kasir tidak berubah.
3. `App\Exceptions\HargaMenuBerubahException` mengumpulkan semua item yang harganya berubah (nama, harga lama, harga baru) dan menyusun pesan; `PelangganBController@storeCheckout` menjawab `409` dengan `data.item`, tanpa membuat order/payment dan tanpa memanggil Midtrans.
4. `resources/js/pelanggan-b.js` mengirim `harga_satuan` dari keranjang dan menampilkan pesan `409` tanpa mengosongkan keranjang.
5. Test `PelangganBCheckoutTest` diperbarui: payload menyertakan `harga_satuan`; test baru untuk harga berubah → `409` dan `harga_satuan` hilang → `422`.

**Perilaku penting:**

- Menu habis/terhapus tetap `422`; hanya konflik harga yang `409`.
- Tidak ada order tersimpan saat `409`, jadi pelanggan bisa checkout ulang setelah menyesuaikan keranjang.
- Harga yang ditagih dan disimpan di `order_items` selalu `menus.harga`.

### 5.15 `perbaikan-test-fitur` (S1–S2)

**Status:** S1 dan S2 sudah di-commit (`ce5fa3a`, `c5387f4`) dan diverifikasi user.

- **S1** — `resources/js/admin.js` tidak lagi mengosongkan input file setelah memilih foto; drag & drop menaruh `File` ke input lewat `DataTransfer` (Tentang Kami dan Promo); `@error('foto')` tampil di dialog. Test: foto tampil di `/pesan`, pesan validasi tampil di panel.
- **S2** — `resources/views/admin/toko.blade.php`: jadwal tujuh hari tidak lagi di dalam `<details>` “Atur jadwal per hari”, sehingga jam buka/tutup/libur selalu terlihat dan bisa diubah tanpa database.
  - Setiap hari memakai **dropdown jam + menit** (`jam[H][buka_jam]`, `buka_menit`, `tutup_jam`, `tutup_menit`) agar format 24 jam konsisten; sebelumnya `input type=time` dengan nilai yang terasa “sudah pasti”.
  - `StoreSettingsRequest` memvalidasi empat field tadi (regex `00`–`23` dan `00`–`59`) lalu menggabungkannya menjadi `HH:MM` lewat `waktu()` sebelum disimpan ke `store_hours`.
  - `resources/js/admin.js`: pratinjau “Hari Ini” membaca dropdown (`readTime`/`readHours`), dan dropdown dinonaktifkan saat hari ditandai **Libur** (`syncClosedHours`).
  - `admin.md` §E diperjelas: jam tujuh hari langsung terlihat di form, hari libur ditandai.
  - Test `AdminStoreSettingsTest` disesuaikan ke field baru, menambah ketelitian menit (`10:15`/`20:30`), dan menambah `test_jadwal_tujuh_hari_langsung_terlihat_tanpa_details`.
  - `tearDown()` pada `AdminAboutPhotoTest`, `AdminMenuCrudTest`, dan `AdminPromoCrudTest` kini hanya menghapus berkas `unggahan-*` yang dibuat test itu, sehingga foto/gambar asli admin di folder yang sama tidak ikut terhapus saat test dijalankan.
- Baseline **218 passed** (1152 assertions); Pint bersih; build berhasil.
- Sisa rencana S4–S8 ada di `docs/PLAN-PERBAIKAN-TEST-FITUR.md`.

### 5.16 `perbaikan-s3-katalog-beranda` (S3)

**Status:** sudah di-commit 7 Nov 2026 di branch `perbaikan-s3-katalog-beranda` (`dec88cf`), lalu penyesuaian kategori tiga baris di `83554b7`; buka/tutup dan pemesanan item ke-5+ masih perlu verifikasi manual user.

- Beranda `/` dan `/pesan` mengirim `previewLimit: 4` ke komponen menu; wadah menu memakai `data-menu-preview-limit="4"` dan tiap kartu punya `data-menu-index`.
- Tata letak menu diperbesar: **4 kolom di desktop**, 2 kolom di mobile, dibatasi `max-w-6xl` dan dipusatkan dengan flex-wrap sehingga baris terakhir juga ikut di tengah. Empat kartu pratinjau dan seluruh kartu setelah “Lihat Semua Menu” memakai ukuran/tata letak yang sama.
- Filter publik memakai **Semua**, **Kopi**, **Bukan Kopi**, dan **Makanan & Camilan** lewat `App\Support\MenuGroup`. Kategori database juga sudah tiga baris (lihat §5.17); alias slug lama tetap diterima selama transisi.
- `resources/js/pelanggan-a.js` (dipakai layout A dan B) menyembunyikan kartu ke-5+ selama belum diperluas dan tidak ada pencarian/filter aktif. Tombol `data-menu-more` adalah `<button>` toggle dengan `aria-expanded` dan label “Lihat Semua Menu” ↔ “Tampilkan Lebih Sedikit”; tombol disembunyikan bila menu ≤ 4 atau pencarian/filter aktif.
- Pencarian/filter kategori menembus batas pratinjau, sehingga item ke-5+ tetap bisa ditambahkan ke keranjang Pelanggan B. `/menu` tetap penuh (`previewLimit=0`, tanpa tombol). Tanpa JS semua kartu tampil.
- Test baru: `PelangganATest` (beranda memakai tombol, bukan tautan ke `/menu`; `/menu` tanpa tombol; kelompok filter dan jumlah item per kelompok), `PelangganBMenuTest` (12 kartu tetap dirender, 11 tombol `data-add-to-cart`, toggle bukan anchor `#menu`), `MenuGroupTest` (pemetaan kategori → kelompok), dan `SederhanakanKategoriMenuTest` (migrasi lima kategori lama → tiga kategori, termasuk menu soft-delete). `AdminMenuCrudTest` memastikan halaman admin memakai tiga kategori baru.
- Keputusan UI dicatat sebagai **F-72** dan **F-73** di `docs/DECISIONS.md`; kontrak atribut ada di `docs/ROUTES.md` §2.2–2.3, dan `admin.md` mencatat bahwa admin/kasir/publik memakai tiga kategori yang sama.

### 5.17 Penyesuaian kategori tiga baris (lanjutan S3)

**Status:** sudah di-commit 7 Nov 2026 (`83554b7`); migration data sudah dijalankan di `kedai_varya`.

- Kategori database disederhanakan dari lima menjadi tiga: **Kopi** (`kopi`), **Bukan Kopi** (`bukan-kopi`), dan **Makanan & Camilan** (`makanan-camilan`), sesuai permintaan user.
- Migration `2026_11_07_000001_sederhanakan_kategori_menu` memindahkan menu dari Teh/Autentik ke Bukan Kopi dan dari Makanan/Cemilan ke Makanan & Camilan, termasuk menu yang sudah di-soft-delete, lalu menghapus kategori lama. Migration idempoten dan aman bila kategori lama sudah tidak ada.
- `PelangganASeeder` sekarang membuat tiga kategori dan memetakan ulang 12 menu kanonik. Admin dan kasir membaca kategori dari database; form/filter admin otomatis menjadi tiga tab + Semua. SKU prefix admin memakai `BKP` untuk Bukan Kopi dan `MKN` untuk Makanan & Camilan.
- `MenuGroup` tetap menjadi kontrak filter publik; slug lama (`teh`, `autentik`, `makanan`, `cemilan`) diterima sebagai alias selama transisi.
- Test baru: `tests/Feature/SederhanakanKategoriMenuTest.php` (2 test) dan `AdminMenuCrudTest::test_halaman_kelola_menu_memakai_tiga_kategori_baru`. Baseline **224 passed** (1198 assertions); Pint bersih; build berhasil.
- Dokumen diperbarui: PRD K-01b/AD-02e/tabel kategori, `admin.md`, `docs/DATABASE.md`, `docs/DECISIONS.md` F-15/F-73/O-01, `docs/ROUTES.md`, `README.md`, `AGENTS.md`.

### 5.18 `perbaikan-s4-navbar-beranda` (S4)

**Status:** selesai dikerjakan 7 Nov 2026 di branch `perbaikan-s4-navbar-beranda`, **sudah di-commit**; scroll-spy dan panel mobile masih perlu QA browser.

- Header Pelanggan A memakai grid tiga kolom: brand kiri, nav tengah, kolom kanan kosong; tombol menu hanya tampil di mobile. Sejak 8 Nov 2026 pola responsifnya disamakan dengan Pelanggan B: di bawah `lg` memakai flex + tombol menu, nav desktop dan grid tiga kolom baru aktif mulai `lg` (≥1024px). Tautan Beranda/Tentang/Menu/Lokasi memakai anchor ke `route('pelanggan-a.beranda')` + `#beranda`/`#tentang`/`#menu`/`#lokasi`.
- `resources/views/pelanggan-a/beranda.blade.php` mendapat `<span id="beranda" class="block"></span>`. Route `/tentang`, `/menu`, `/lokasi` tetap ada; halaman mandiri menandai pil aktif dari route, sedangkan beranda memakai scroll-spy.
- `resources/js/app.js`: `initSectionNav()` memakai `IntersectionObserver` + listener scroll, memperbarui kelas aktif dan `aria-current`, serta tidak berjalan bila keempat section tidak lengkap. Panel mobile menutup setelah tautan diklik.
- `resources/css/app.css`: `scroll-behavior: smooth` tidak dipaksa saat `prefers-reduced-motion: reduce`.
- Test baru: `PelangganATest` memastikan href anchor, `id="beranda"`, dan pil aktif halaman mandiri. Baseline **228 passed** (1214 assertions); Pint bersih; build berhasil.
- Keputusan dicatat sebagai **F-74**; PRD §4.3 dan `docs/ROUTES.md` §2.2 diperbarui.

### 5.19 `perbaikan-s5-pil-aktif-pelanggan-b` (S5)

**Status:** selesai dikerjakan 7 Nov 2026 di branch `perbaikan-s5-pil-aktif-pelanggan-b`, **sudah di-commit** di `3d1a812`; QA browser pil aktif dan panel mobile lolos.

- `resources/views/components/pelanggan-b/header.blade.php`: tautan Beranda/Tentang/Menu/Lokasi memakai `data-nav-link`, `data-nav-section`, dan `data-nav-desktop`; href Beranda menjadi `#beranda`; state awal Beranda hanya di `/pesan`, Menu hanya di alur pesanan (`produk`, `keranjang`, `checkout`, status).
- `resources/js/app.js` `initSectionNav()` dari S4 dipakai ulang; di `/pesan` keempat section lengkap sehingga pil mengikuti scroll/klik, sedangkan halaman alur pesanan tidak menjalankan scroll-spy dan tetap menandai Menu.
- Panel mobile memakai tautan yang sama, ikut state aktif, dan menutup setelah diklik lewat `initNavToggle()`.
- Test baru di `PelangganBMenuTest`: anchor + `data-nav-section` beranda, Beranda aktif awal, Menu tidak aktif awal, dan Menu tetap aktif di produk/keranjang/checkout. Baseline **230 passed** (1232 assertions); Pint bersih; build berhasil.
- Perbaikan setelah QA: `initSectionNav()` memakai `scroll-padding-top` sebagai offset aktif (Pelanggan B memakai `scroll-pt-28`, bukan hanya tinggi header) dan mengunci section yang diklik selama smooth scroll. Pil langsung berpindah saat tautan diklik dan tidak menunggu klik berikutnya; berlaku untuk Pelanggan A dan B.
- Tindak lanjut 8 Nov 2026: navbar Pelanggan A disamakan pola responsifnya dengan Pelanggan B. Di bawah `lg` memakai flex `justify-between` + tombol menu; mulai `lg` memakai grid tiga kolom dengan nav terpusat. Link desktop memakai `px-5`, panel/toggle memakai `lg:hidden`.
- Tidak ada keputusan baru; mengikuti F-74.

### 5.20 `perbaikan-s6-periode-dashboard` (S6)

**Status:** selesai dikerjakan 8 Nov 2026 di branch `perbaikan-s6-periode-dashboard` (`9cfe908`), sudah di-commit; QA browser tiga kotak periode masih perlu.

- `DashboardService` menambah `periodeValid()` + `ringkasan()`; `data($periode)` mengembalikan ringkasan aktif dan `ringkasan_periode` untuk tiga kotak.
- Periode: `hari` default, `minggu` Senin 00:00 s/d sekarang, `bulan` awal s/d akhir bulan; nilai tidak valid jatuh ke `hari`.
- Hanya transaksi `lunas` untuk pendapatan/transaksi; `orders` menghitung semua status; pembanding memakai periode sebelumnya.
- `AdminController@dashboard` membaca `?periode`; view menampilkan tiga tautan dengan `aria-current="page"` pada kotak aktif, kartu Total Pesanan/Total Pendapatan memakai periode aktif, sedangkan menu terlaris (bulan), pesanan menunggu/diproses (hari ini), dan transaksi terbaru tidak berubah.
- Test baru di `AdminDashboardTest`: default hari + tiga tautan, batas hari, minggu Senin-Minggu, bulan berjalan, dan fallback tidak valid. Baseline **235 passed** (1274 assertions); Pint bersih; build berhasil.
- Dokumen diperbarui: PRD AD-01, F-66, `admin.md`, `docs/ROUTES.md` 4.16, `docs/PLAN` S6, `AGENTS.md`.

### 5.21 `perbaikan-s7-urutan-promo` (S7)

**Status:** selesai dikerjakan 8 Nov 2026 di branch `perbaikan-s7-urutan-promo`, **sudah di-commit** di `483770c`; QA browser label/kartu promo lolos.

- Diagnosis: `urutan` 5/10 tersimpan apa adanya, admin memuat 5 promo, dan landing page A/B merender 5 slide berurutan. Tidak ada bug server; masalahnya adalah label UI dan potensi nomor ganda.
- `PromoRequest` sekarang menolak `urutan` yang sudah dipakai promo lain, tetapi tetap mengizinkan promo yang sedang diubah mempertahankan nomornya.
- `resources/views/admin/promosi.blade.php`: bantuan menjelaskan angka besar tampil belakangan; nilai awal form memakai `max(urutan) + 1`; input dibatasi 1–999.
- `resources/js/admin.js`: kartu memakai label **Posisi NN** (bukan “Slide NN”), badge **Urutan #N** tetap, nilai awal editor memakai nomor terbesar + 1, dan validasi klien menolak nomor ganda.
- Test baru: `AdminPromoCrudTest` mencakup simpan 5/10, admin memuat 5 promo, validasi unik, dan default `max+1`; `PelangganATest` mencakup 5 slide di `/` dan `/pesan`. Baseline **240 passed** (1299 assertions); Pint bersih; build berhasil.
- Dokumen diperbarui: F-63, `docs/ROUTES.md` §4.13, `admin.md`, `docs/PLAN` S7, `AGENTS.md`, dan file ini.
- Tidak ada perubahan skema, route, atau dependency; normalisasi 1..N tidak dipakai karena nilai 5/10 memang valid.

### 5.22 `perbaikan-s8-regression-dokumen` (S8)

**Status:** selesai dikerjakan 8 Nov 2026 di branch `perbaikan-s8-regression-dokumen` (`ad1e377`), sudah di-merge ke `main` lewat PR #1. Ini slice dokumentasi/regression; tidak ada perubahan kode aplikasi.

- `php artisan test` → **240 passed** (1299 assertions); `php vendor/bin/pint --test` → passed; `npm.cmd run build` → berhasil; `git diff --check` → bersih.
- `docs/TEST-FITUR.md` diberi tabel status tindak lanjut: seluruh temuan fungsional S1–S7 ditutup; item yang tersisa hanya checklist QA manual, ekspor PDF/Excel Fase 2, kredensial Midtrans produksi, dan keranjang server-side.
- `docs/PLAN-PERBAIKAN-TEST-FITUR.md` menandai S8 selesai untuk regression otomatis + dokumentasi dan menambahkan catatan smoke test akhir sebelum merge/deploy.
- `AGENTS.md` dan file ini diperbarui ke status S8.
- Langkah berikutnya: smoke test manual §5, lalu merge branch ini ke `main` (`main` masih di `e6527c4` dan branch S8 dapat fast-forward 36 commit) dan deploy sesuai README.

## 5.23 `perbaikan-ui-terlaris` (T1–T8)

**Status:** selesai dikerjakan 10–11 Nov 2026 dan **sudah di-commit** di branch `perbaikan-pelanggan-dan-fitur-terlaris` (`34d5035`); sebagian tampilannya kemudian direvisi R3–R6. Delapan irisan: empat permintaan user pada §9 (T1–T4) dan empat koreksi tampilan dari `design/perlu-perbaikan` (T5–T8).

- **T1 Tipografi & kontras.** Semua `text-[6px]`–`text-[10px]` (392 kemunculan di Blade + `admin.js`/`kasir.js`/`pelanggan-b.js`) dinaikkan ke lantai **11px**; teks isi pelanggan 12–13px menjadi 13–14px. `app.css`: `--color-muted` `#8d8d8e` → `#63646a` (≈5,0:1), `--color-varya-muted` `#869582` → `#5f6f5c`; `.admin-label`/`.admin-btn-*`/`.auth-label` 9px → 11px, `.admin-input` 12→13px, `.auth-submit` 10→12px. `min-w` tabel admin/kasir dinaikkan agar teks tidak terpotong.
- **T2 Banner promo** (`components/pelanggan-a/partials/hero.blade.php`, dipakai Pelanggan A dan B): label “Promo” dipindah dari pojok kanan atas ke kolom konten tepat di atas judul, jarak antar elemen `gap-5` → `gap-2.5/3.5`, deskripsi mendapat blok `bg-varya-dark` + border + bayangan, overlay foto `bg-ink/35` → `bg-ink/45`, dan slide memakai `min-h` + padding agar tidak terpotong di mobile (revisi tampilan 11 Nov 2026 ada di T5).
- **T5 Penyesuaian visual dari `design/perlu-perbaikan`** (11 Nov 2026): label “Promo” diganti **“Wajib Coba! 🔥”** dan dipindah ke samping kanan chip “Buka // 08.00 - 23.00 WIB” (satu baris, menumpuk sedikit, miring −5°); judul promo memakai tinta gelap; deskripsi memakai `bg-varya-light` + `text-varya-dark`; indikator slide gelap di atas latar terang.
- **T6 Koreksi T5** (11 Nov 2026, permintaan user: “sesuai dan persis” dengan `Screenshot 2026-11-11 200157.png`): (a) foto banner tidak lagi nyaris hilang — `blur-[3px]`→`blur-[1.5px]`, `scale-110`→`scale-105`, `saturate-[0.85]`→`saturate-[0.95]`, selubung terang `#eef3ea/65`→`/50`; (b) Tentang Kami benar-benar **landscape**: grid `lg:grid-cols-2` dengan `lg:items-stretch`, teks 13–13.5px/1.75, padding `p-5 sm:p-6`, jarak `gap-4`, statistik `py-3`/`px-2`, tinggi foto mobile dipatok `h-[230px] sm:h-[280px]` dan `object-cover` absolut di desktop sehingga kedua panel setinggi ±380px pada lebar 1180 (rasio ≈1,44:1, desain 1,42:1); (c) `.about-shadow` jadi bayangan **keras** `8px 8px 0 0 rgb(27 28 29 / 90%)` — sebelumnya `12px` blur dengan spread −6px sehingga terlihat kabur seperti halo, sedangkan desain tegas ke kanan-bawah saja.
- **T7 Koreksi T6** (11 Nov 2026): ukuran section Tentang Kami **dikembalikan ke ukuran semula** – `max-w-[1280px]`, `pt-16 sm:pt-20`, `mt-8`, `gap-6 lg:gap-8`, panel `p-6 sm:p-8`, heading `text-sm`, paragraf `15px/1.9` → `sm:text-base`, statistik `py-5` dan nilai `text-xl sm:text-2xl`, tinggi foto mobile `h-[280px] sm:h-[340px]`, `lg:min-h-[380px]` – sementara struktur landscape T6 (grid `lg:grid-cols-2` `items-stretch`, tanpa border, `.about-shadow`, foto `object-cover` absolut) dipertahankan. Tag “Wajib Coba! 🔥” tidak lagi menimpa chip jam: `-ml-2` → **`ml-3`**.
- **T8 Indikator slide hero** (11 Nov 2026): kapsul aktif kini tetap hijau di slide mana pun. Penyebabnya `pelanggan-a.js` men-toggle kelas `bg-varya`/`bg-white/60` sementara markup Blade memakai `bg-varya-dark`/`bg-white/80`, sehingga kelas lama tertinggal dan warna putih menang. JS sekarang men-toggle pasangan kelas yang sama persis dengan Blade (`w-7` + `bg-varya-dark` aktif, `w-2.5` + `bg-white/80` nonaktif).
- Verifikasi T6/T7: `npm.cmd run build` berhasil; `php artisan test` → 245 passed (1325 assertions); dicek visual lewat Chrome headless (`/` dan `/tentang`, 1280–1400px) dan `--dump-dom` untuk memastikan kelas titik indikator pada slide ke-2; server lokal sementara dimatikan lagi.
- **T3 Login** (`auth/login.blade.php` + `.auth-shell`): garis diagonal dihapus, diganti gradien radial hijau lembut; ditambah watermark logo dan panel informasi tiga poin di desktop. Bar `admin-stripes` di kartu tetap sebagai identitas.
- **T4 Terlaris (F-75).** Migration `2026_11_10_000001_tambah_terlaris_pada_menus`, `Menu::terlaris`, `MenuRequest`, `MenuCatalogService::aturTerlaris`, `PATCH /admin/menu/{menu}/terlaris`, checkbox di form menu, toggle bintang + kolom baru di tabel Kelola Menu, badge bintang di `components/menu-card`, detail produk Pelanggan B, dan bintang kartu Buat Pesanan kasir (`featured` kini dari database). Judul dashboard bagian penjualan diganti menjadi **Paling Banyak Terjual**. Data awal dibiarkan kosong (admin menandai sendiri).
- Verifikasi: `php artisan test` → 245 passed (1325 assertions); `php vendor/bin/pint --test` → passed; `npm.cmd run build` → berhasil (dijalankan ulang setelah T5).
- Langkah berikutnya: smoke test visual di 360/768/1280px (terutama tabel admin/kasir yang ukuran teksnya naik), lalu commit slice ini bersama S8.

## 5.24 Kandidat berikutnya

Slice S1–S8 sudah selesai. Pekerjaan operasional lain:

| # | Topik | Catatan | Acuan |
|---|---|---|---|
| 0 | Commit + merge ke `main` + deploy | S1–S8 sudah masuk `main` lewat PR #1; slice `perbaikan-ui-terlaris` (T1–T8) dan revisi R1–R6 sudah di-commit di tumpukan branch masing-masing, tinggal R7 lalu merge bertahap ke `main` | README; `docs/HANDOFF.md` §5.22–5.25 |
| 1 | Ekspor laporan CSV bulanan | **Rencana disetujui 3 Des 2026**, dikerjakan per slice **E1–E5** (§5.29). Keputusan: CSV native tanpa dependency, satu bulan per file, mengikuti filter `bulan` yang aktif. Bukan PDF, bukan `.xlsx` berformat, bukan ekspor mingguan (opsional E6 belum disetujui) | F-19; PRD AD-03g; §5.29 |
| 2 | Akun/kredensial Midtrans produksi | Operasional, butuh akun dan URL publik | O-16; `docs/MIDTRANS-SETUP.md` |
| 3 | Keranjang server-side | Hanya relevan bila Pelanggan B kelak punya akun | F-69 |

## 5.25 Rencana revisi dashboard, kasir, dan admin (R1–R7)

**Status:** rencana disetujui user 12 Nov 2026. Dikerjakan bertahap, satu slice per langkah, dan **satu branch per slice** yang dipotong dari ujung branch terbaru (bukan dari `main`). Baseline sebelum slice: `php artisan test` → **245 passed** (1325 assertions), Pint bersih, build berhasil.

**Progres 12 Nov 2026:** R5, R4, R6, dan **R3 selesai** dan sudah di-commit (`perbaikan-revisi-ui-r3-r6`). **R1 grafik penjualan** sudah di-commit di `perbaikan-r1-grafik-penjualan` (dua commit: kode + dokumen). **R2 kartu terlaris selesai dan sudah di-commit** di `perbaikan-r2-kartu-terlaris`, termasuk revisi Prompt 3 (§5.25.5). **R1 direvisi menjadi grafik garis** dengan area plot lebih tinggi (§5.25.6), sudah di-commit di branch `perbaikan-r1-grafik-garis` (`a01c0c6` kode, `b398806` dokumen). Baseline setelah revisi: `php artisan test` → **247 passed** (1385 assertions), Pint bersih, build berhasil. **R7 selesai** (§5.25.7) dengan angka yang sama ditambah QA grafik 360/768/1280; tidak ada slice tersisa sebelum merge bertahap ke `main`.

Sumber permintaan: §9 “Prompt saya 2”. Tujuh revisi user diringkas menjadi R1–R7. Aturan tetap: tanpa dependency chart baru (grafik digambar CSS/SVG), tanpa `localStorage` baru, tanpa simulasi pembayaran, dokumentasi diperbarui dalam commit yang sama.

### 5.25.1 Keputusan yang sudah disetujui

| Topik | Keputusan |
|---|---|
| Grafik (R1) | Klik satu titik menampilkan **total pendapatan dan total pesanan titik itu**; total seluruh periode selalu terlihat di atas grafik. Setelah revisi (§5.25.6) grafik berbentuk **garis**, bukan batang. |
| Nasib “Pesanan Masuk Terbaru” | **Dihapus** dari dashboard; daftar transaksi tetap tersedia di Laporan Transaksi. PRD AD-01 dan F-66 harus diperbarui. |
| Kartu terlaris (R2) | Semula direncanakan panel **4 kartu kecil (2×2)** di kolom kanan; pelaksanaannya direvisi user menjadi **kartu keempat** baris statistik tanpa gambar, bergilir tiap **2 detik** (§5.25.5); data **4 menu** teratas (bukan 5). PRD/F-66 diperbarui. |
| Terlaris (R4) | Kolom **Terlaris** dan tombol bintang di tabel Kelola Menu **dihapus**; penanda hanya lewat **Ubah → 03 Atribut Penjualan**. Endpoint `PATCH /admin/menu/{menu}/terlaris`, method service, dan test-nya dihapus. F-75, ROUTES §4.12, dan PRD AD-02f diperbarui. |
| Font (R3) | Lantai **12px** untuk label/badge/header tabel admin & kasir, teks isi **13px**; angka display tidak diubah. |

### 5.25.2 Slice dan acceptance criteria

Urutan kerja yang disetujui: **R5 → R4 → R6 → R3 → R1 → R2 → R7**.

| Urut | Slice | Pekerjaan | Acceptance |
|---|---|---|---|
| 1 | **R5** konfirmasi kosongkan keranjang | `<dialog data-clear-cart-dialog>` di `kasir/pesanan-baru.blade.php`; `kasir.js` hanya membuka dialog, `cart.clear()` dijalankan tombol konfirmasi; Esc/backdrop/Batal = batal | Keranjang kosong → toast “Pesanan masih kosong.”; ada isi → dialog menyebut jumlah jenis menu; setelah konfirmasi keranjang kosong + toast; Batal tidak mengubah apa pun |
| 2 | **R4** Terlaris hanya lewat form | Hapus kolom Terlaris + teks bantuan di `admin/menu/index.blade.php`; hapus tombol `data-admin-menu-terlaris` + handler di `admin.js`; hapus route/method `aturTerlaris` dan test toggle | Tabel 6 kolom; checkbox di form tetap menyimpan `terlaris`; tidak ada request ke endpoint yang dihapus; test form + kasir ditolak tetap lulus |
| 3 | **R6** cursor pointer | Aturan dasar di `app.css` untuk `button:not(:disabled)`, `[role="button"]`, `summary`, `label[for]`, `select`; elemen klik non-tombol diberi `cursor-pointer`; `:disabled`/`aria-disabled` tetap `not-allowed` | Semua tombol, tab, checkbox/radio, kartu klik, dan dropzone menampilkan kursor tangan; tombol nonaktif tidak |
| 4 | **R3** perbesar font | Naikkan komponen `app.css` (`.admin-*`, `.kasir-*`) dan seluruh `text-[11px]` yang dibaca menjadi 12px, teks isi 12→13px; sesuaikan `min-w` tabel | Tidak ada teks di bawah 12px di admin/kasir; tidak ada teks terpotong di 360/768/1280; `npm.cmd run build` berhasil |
| 5 | **R1** Grafik Penjualan | `DashboardService::grafik($periode)` (hari: 24 jam, minggu: Senin–Minggu, bulan: 1–akhir bulan) berisi pendapatan lunas + jumlah pesanan per bucket; `dashboard.blade.php` mengganti tabel dengan **grafik garis SVG** server-rendered + panel rincian; `admin.js` hanya menangani pemilihan titik | Grafik ikut `?periode`; default total periode; klik titik menampilkan total titik; hanya transaksi lunas dihitung untuk pendapatan; tabel transaksi terbaru tidak ada; tanpa library chart |
| 6 | **R2** kartu terlaris bergilir | `BATAS_MENU` 5 → 4; “Paling Banyak Terjual” menjadi **kartu keempat** di baris kartu statistik (tanpa gambar: hanya nama menu + jumlah terjual); slide berganti tiap **2 detik**, pause saat hover/fokus, tombol Jeda, hormati `prefers-reduced-motion`, `aria-live="polite"`; grafik penjualan memakai **lebar penuh** | Nama menu dan jumlah terjual dari snapshot `order_items` transaksi lunas bulan ini bergiliran tiap 2 detik; rotasi bisa dijeda; grafik mengisi lebar penuh; tidak ada layout shift di mobile |
| 7 | **R7** regression & dokumen | `php artisan test`, `pint --test`, `npm.cmd run build`, QA 360/768/1280; perbarui PRD AD-01/AD-02f, F-66/F-75, ROUTES §4.12/§4.16, `admin.md`, `kasir.md`, `AGENTS.md` §2, `TEST-FITUR.md`, file ini | Semua hijau; dokumen tidak menyebut tombol tabel atau 10 transaksi terbaru |

### 5.25.3 Catatan teknis

- Grafik tidak memakai library baru: garis dan area digambar dengan `<polyline>`/`<polygon>` SVG, titiknya `<button>` yang diposisikan persen (`x`/`tinggi` dari service) sehingga tetap bisa diklik dan diakses keyboard tanpa JS hitung data.
- Sumber angka grafik sama dengan kartu ringkasan: pendapatan hanya `status_pembayaran = lunas`, jumlah pesanan mengikuti aturan kartu Total Pesanan pada periode yang sama.
- R2 dan R1 berbagi wilayah dashboard, jadi R2 dikerjakan setelah R1 selesai agar tata letak tidak dibangun dua kali.
- R3 menyentuh ±388 kemunculan `text-[11px]`; kerjakan per kategori (label 12px, isi 13px) dan periksa tabel yang paling padat (Kelola Menu admin, Pesanan Masuk kasir).

### 5.25.4 Catatan hasil R5, R4, R6, R3, R1, R2

- **R5 selesai.** `kasir/pesanan-baru.blade.php` mendapat `<dialog data-clear-cart-dialog>` (judul “Kosongkan Pesanan?”, jumlah jenis menu, tombol Batal / Ya, Kosongkan). `kasir.js` hanya membuka dialog dari tombol `data-clear-cart`; `cart.clear()` + toast dijalankan tombol konfirmasi; backdrop/Esc/Batal membatalkan. Test baru: `KasirOrderTest::test_halaman_buat_pesanan_meminta_konfirmasi_sebelum_mengosongkan_keranjang`.
- **R4 selesai.** Dihapus: kolom Terlaris + teks bantuan di `admin/menu/index.blade.php` (colspan 7→6), tombol `data-admin-menu-terlaris` dan handlernya di `admin.js`, `menuTerlarisBase` di config layout admin, route `admin.menu.terlaris`, `AdminController@updateMenuBestSeller`, `MenuCatalogService::aturTerlaris`, dan `UpdateMenuTerlarisRequest.php`. Badge ★ di samping nama menu (sudah ada sebelumnya) tetap sebagai indikator baca-saja. Tiga test toggle di `AdminMenuCrudTest` dihapus; test simpan lewat form dan badge tetap ada. Dokumen diperbarui: PRD AD-02f, F-75 + riwayat keputusan, ROUTES §4.12, AGENTS §2, `TEST-FITUR.md`, `DOKUMENTASI-FITUR.md`.
- **R6 selesai.** `app.css` `@layer base` memberi `cursor: pointer` pada `button:not(:disabled)`, `[role='button']`, `summary`, `select`, `label[for]`, label yang membungkus checkbox/radio, dan checkbox/radio; `:disabled`/`aria-disabled` tetap `not-allowed`. Kartu promosi admin (`data-promo-card` di `admin.js`) yang bisa diklik untuk mengedit diberi `cursor-pointer`. Dropzone unggah dan baris laporan sudah memilikinya. Verifikasi visual masih manual.
- **R3 selesai.** Seluruh `text-[11px]` di `resources/views/admin`, `resources/views/kasir`, layout admin/kasir, `admin.js`, dan `kasir.js` (388 kemunculan) dinaikkan: paragraf `font-serif` (62) menjadi **13px**, sisanya (label, badge, header tabel, teks tabel) menjadi **12px**. Sisa `text-[6.5px]` di daftar “Paling Banyak Terjual” dashboard (2) dinaikkan ke 12px. `app.css`: `.admin-label` dan `.admin-btn-*` 11 → 12px, `.admin-checkbox` 12 → 13px; `.auth-label` dibiarkan 11px karena di luar area kasir/admin. Tidak ada lagi teks di bawah 12px di area kasir/admin (dicek dengan grep). Tabel dengan `min-w` tetap memakai gulir horizontal; pemeriksaan visual 360/768/1280 belum dilakukan.
- **R1 selesai (kode + test).** `DashboardService::grafik($periode)` mengembalikan `periode`, `label`, `satuan`, `maks`, dan `batang`: 24 jam (`HOUR(created_at)`), 7 hari Senin-Minggu (`DATE(created_at)`), atau satu batang per tanggal (`DAY(created_at)`). Pendapatan per batang hanya `status_pembayaran = lunas`; jumlah pesanan semua status. Tinggi batang relatif (0–100, minimal 4 untuk nilai bukan nol). `data()` tidak lagi mengirim `recent_orders`; `AdminController@dashboard` mengirim `grafik` dan menghapus `orders` + `config.orders`. `admin/dashboard.blade.php` mengganti tabel “Pesanan Masuk Terbaru” dengan kartu grafik bar `<button data-grafik-bar>` + panel rincian (`data-grafik-caption`/`-revenue`/`-orders`), total periode di kepala kartu, dan tautan Laporan Transaksi; `admin.js` `initDashboard()` hanya menangani pilih/batal pilih batang (klik lagi = total periode), tanpa library chart. Test: 3 test grafik baru + penyesuaian test ringkasan di `AdminDashboardTest` (14 passed). Dokumen: PRD AD-01, `admin.md` §A, F-66, `ROUTES.md` §4.16, `AGENTS.md` §2, `TEST-FITUR.md`. Grafik batang ini kemudian diganti grafik garis dengan area plot lebih tinggi (§5.25.6).
- **R2 selesai (kode + test, sudah direvisi sesuai Prompt 3).** `DashboardService::BATAS_MENU` 5 → 4 sehingga `popular_menus` berisi empat menu teratas dari snapshot `order_items` transaksi lunas bulan berjalan. “Paling Banyak Terjual” dipindah dari kolom kanan ke **kartu keempat** baris statistik (`md:grid-cols-2 xl:grid-cols-4`, sesudah Daftar Menu Aktif) dan **tanpa gambar**: hanya nama menu (`text-[21px]`) dan jumlah terjual, berganti tiap **2 detik** (`data-rotator-interval="2000"`). Slide ditumpuk absolut (`.popular-slide`/`.is-aktif`) dalam wadah `min-h-[72px]` sehingga tidak ada layout shift; titik indikator, tombol **Jeda/Putar**, dan region `aria-live="polite"` dipertahankan. `admin.js` `initPopularRotator()` membaca `[data-rotator-slide]`, berhenti saat hover/fokus/tab disembunyikan, dan `prefers-reduced-motion` membuat rotasi tidak dimulai otomatis. Karena kolom kanan dihapus, **grafik penjualan memakai lebar penuh**. Test: 2 test baru (kartu keempat + 4 slide tanpa `<img>`; placeholder tanpa transaksi lunas) → `AdminDashboardTest` 16 passed. Dokumen: PRD AD-01, `admin.md` §A, `AGENTS.md` §2, `TEST-FITUR.md`. QA visual Chrome headless 500/1024/1440px; rotasi 2 detik, titik, dan tombol jeda diverifikasi dengan menjalankan `admin.js` hasil build.

### 5.25.5 Revisi R2 (Prompt 3, 12 Nov 2026)

Permintaan user setelah R2 dikerjakan: “Paling Banyak Terjual” dijadikan **kartu keempat** di samping **Daftar Menu Aktif** (bukan panel 2×2 di kolom kanan), isinya **tanpa gambar** — hanya nama menu terlaris dan jumlah terjual, berganti otomatis tiap **2 detik**; grafik penjualan mengisi **lebar penuh** karena kolom kanan dihapus.

Yang berubah dari R2 awal: `resources/views/admin/dashboard.blade.php` (grid statistik `md:grid-cols-2 xl:grid-cols-4` + kartu keempat + grafik satu kolom), `.popular-card` diganti `.popular-slide` di `app.css`, `initPopularRotator()` memakai `[data-rotator-slide]` dengan interval default 2000 ms, dan 2 test `AdminDashboardTest` disesuaikan. Data tetap `DashboardService::menuTerlaris()`: empat menu teratas dari snapshot `order_items` transaksi lunas bulan berjalan. Rotasi tetap berhenti saat hover/fokus/tab tidak aktif, bisa dijeda lewat tombol, dan menghormati `prefers-reduced-motion`.

### 5.25.6 Revisi R1 (grafik garis, 12 Nov 2026)

Permintaan user sebelum R7: grafik penjualan diganti **grafik garis** (bukan batang) dan **tingginya ditambah** agar tidak terlihat kecil; panjang/lebar grafik sudah sesuai sehingga tidak diubah.

Yang berubah: `DashboardService::grafik()` menambah `x` (titik tengah kolom tiap data, 0–100) dan `garis` (rangkaian `x,y`); `dashboard.blade.php` merender area `<polygon>` + garis `<polyline>` di SVG `viewBox="0 0 100 100"` (`preserveAspectRatio="none"`, `vector-effect="non-scaling-stroke"`, `overflow-visible`) dengan titik `<button data-grafik-bar>` di atasnya, dan area plot naik dari 200px menjadi **300px (mobile) / 360px (sm ke atas)**; `app.css` menambah `.grafik-point` yang tampil terpilih lewat `[data-grafik-bar][aria-pressed='true']`; `admin.js` `initDashboard()` tidak lagi menukar kelas Tailwind (cukup `aria-pressed`), teks bantuan menjadi “Klik titik…”. Perilaku rincian tetap: klik titik menampilkan rincian titik itu, klik lagi kembali ke total periode. Tanpa library chart baru dan tanpa request data tambahan.

### 5.25.7 R7 Regression dan dokumen (12 Nov 2026)

Regression akhir seluruh revisi dijalankan pada branch `perbaikan-r1-grafik-garis`: `php artisan test` → **247 passed** (1385 assertions), `php vendor/bin/pint --test` → PASS 114 files, `npm.cmd run build` → berhasil. QA visual grafik dashboard (klik titik, tinggi area plot, tata letak 360/768/1280) dilakukan user dan lolos.

Celah dokumen yang ditemukan dan diperbaiki: `kasir.md` masih menyebut filter kategori lama (Teh/Autentik/Cemilan) — kini tiga kategori database tanpa pil **Semua**, plus catatan badge ★ Terlaris di kartu Buat Pesanan; `admin.md` bagian **Ubah menu** belum mencantumkan penanda Terlaris lewat **03 Atribut Penjualan**; `TEST-FITUR.md` masih menyatakan R2 belum di-commit. Sebelumnya (commit dokumen `630640a`) `AGENTS.md` §2, `docs/DECISIONS.md` (F-66 + riwayat R2/revisi R1), `docs/DOKUMENTASI-FITUR.md` §7.9, dan file ini (§1, tumpukan branch, §5.9, §5.23–5.25, §10) sudah disinkronkan.

Tidak ada perubahan kode aplikasi pada R7; hanya berkas dokumentasi.

### 5.25.8 Penggabungan S9 animasi frontend (12 Nov 2026)

Branch `perbaikan-s9-animasi-frontend` (`27b937a`) digabung ke branch ini. **Catatan penting:** merge base-nya `ad1e377` (S8), bukan `34d5035` seperti dugaan awal, jadi S9 dibangun dari titik sebelum slice T1–T8 dan fitur terlaris. Merge 3-way karena itu mempertahankan pekerjaan T1–T8 + R1–R7; `git diff 34d5035..S9` yang terlihat “menghapus 85 file” bukan penghapusan sungguhan.

Delapan file berkonflik dan diputuskan begini: `docs/DECISIONS.md` + `docs/HANDOFF.md` memakai versi branch ini (versi S9 masih menulis keadaan 8 November); `resources/js/pelanggan-a.js` memakai mekanisme S9 (slide bertumpuk `.is-active`, progress bar, `aria-current`) tetapi warna kapsul tetap `bg-varya-dark`/`bg-white/80` sesuai T8; `hero.blade.php` memakai panggung S9 (`data-hero-root`, stage `h-[360px] sm:h-[480px] lg:h-[540px]`) dengan konten promo T1–T8 utuh (chip jam + “Wajib Coba! 🔥”); `lokasi.blade.php` memakai ikon medsos S9 dengan tombol **Telepon** ditambahkan kembali; `tentang.blade.php` dan `ticker.blade.php` tetap versi branch ini (`.about-shadow`, teks 11px) ditambah `data-reveal`; `brand.blade.php` memakai logo kanonik `images/brand/varya-mark.png` dari S9.

Verifikasi setelah merge: `php artisan test` **247 passed** (1385 assertions), `pint --test` 114 file bersih, `npm.cmd run build` berhasil (termasuk `landing-animations.js`), Blade ter-cache tanpa error, dan tidak ada lagi `data-admin-menu-terlaris` (R4 tetap berlaku). Catatan: jangan menjalankan `npm.cmd run build` bersamaan dengan `php artisan test` — build menimpa `public/build/manifest.json` dan membuat puluhan test `@vite` gagal palsu.

## 5.26 Rencana pemulihan data dan seeder pasca `migrate:fresh` (P1–P5)

**Status:** rencana disetujui user 1 Des 2026. Branch kerja: **`perbaikan-db-pasca-fresh`**, dipotong dari `main`. Satu slice satu commit, dokumen ikut di commit yang sama. **User yang commit dan push**; agent hanya mengerjakan dan mengarahkan.

### 5.26.1 Latar dan akar masalah

Pada 1 Des 2026 `php artisan migrate:fresh --seed` dijalankan di database `kedai_varya`. Semua tabel di-`DROP` lalu diisi ulang dari seeder, sehingga:

- foto banner promosi kembali menunjuk `images/menus/...` (bukan foto unggahan admin),
- `store_settings.foto_tentang` kembali `NULL` sehingga foto Tentang Kami hilang,
- seluruh `orders`/`order_items`/`payments` hilang dan **tidak dapat dipulihkan** (tidak ada dump, binlog, atau seeder transaksi).

Tautan foto sudah dipulihkan manual di DB (3 promo + foto Tentang Kami). Akar masalahnya bukan database rusak, melainkan **data live (unggahan admin) tidak pernah menjadi bagian repo**: `main` hanya menyimpan migration + seeder, sehingga `migrate:fresh --seed` selalu menghasilkan nilai default, bukan tampilan yang sedang dipakai. Rencana ini membalik arahnya: `main` yang disesuaikan agar mereproduksi tampilan yang benar.

**Keputusan yang mengikat (jangan diubah tanpa persetujuan user):**

| Topik | Keputusan |
|---|---|
| Arah sinkronisasi | DB live **tidak** diambil dari `main`; seeder yang disesuaikan mengikuti keadaan sekarang |
| Katalog menu | Katalog 34 menu sesuai papan menu **tidak dikembalikan**; tetap 12 menu kanonik (permintaan user, 1 Des 2026) |
| Tanggal promo | Dibuat **relatif** terhadap `now('Asia/Jakarta')`, bukan diperpanjang ke tahun tertentu, agar banner selalu berisi 3 slide dan test tidak kedaluwarsa |
| Foto default seeder | Memakai berkas yang dilacak git. Pemetaan yang dipakai: promo *Ngopi Sore Varya* → `images/promos/unggahan-promo-bCtwFxGN2CKKHCLvqqcuNcyg.jpeg`, *Paket Nongkrong* → `images/promos/unggahan-promo-rjUCYy9fqVaII8EmUb8hWV4P.jpg`, *Matcha Season* → `images/promos/unggahan-promo-yyrl4f8kitt5RUSDWHpB2VAt.png`, dan `foto_tentang` → `images/toko/unggahan-iqMXjn7n4CK62ea73GEplPBy.webp`. Foto promo #1 perlu di-`git add` karena belum dilacak. |
| Transaksi lama | Tidak dipulihkan. Laporan Terisi kembali dari transaksi baru |

**Baseline sebelum slice:** `php artisan test` → **246 passed, 1 failed** (1383 assertions). Kegagalan: `PelangganATest::test_promo_aktif_dan_jam_toko_dibaca_dari_database` karena promo *Paket Nongkrong* di seeder berakhir 30 Nov 2026. `php vendor/bin/pint --test` → PASS 114 files. DSB: DB lokal `menus=12`, `promos=3`, `jam=7`, `users=2`, `orders=0`.

### 5.26.2 Slice dan acceptance criteria

Urutan kerja: **P1 → P2 → P3 → P4**, lalu **P5** hanya bila user menyetujui.

| Urut | Slice | Pekerjaan | Acceptance |
|---|---|---|---|
| 1 | **P1** backup & prosedur keselamatan — ✅ **selesai 2 Des 2026** (§5.26.5) | `mysqldump` `kedai_varya` dan `kedai_varya_test` ke `storage/app/`; catat perintah + aturan “jangan `migrate:fresh` tanpa dump” di HANDOFF §7 dan `AGENTS.md` §11 | Berkas dump ada dan berukuran > 0; satu kali uji pulihkan ke database sementara `kedai_varya_restore` lalu database itu dihapus; tidak ada perubahan kode aplikasi |
| 2 | **P2** seeder memakai foto yang dilacak git — ✅ **selesai 2 Des 2026** (§5.26.6) | `database/seeders/PelangganASeeder.php`: `promos[n].gambar` → 3 foto pada §5.26.1, `store_settings.foto_tentang` → foto toko; pastikan 4 berkas itu ada di git | Seeder dijalankan di `kedai_varya_test` → ketiga `promos.gambar` dan `foto_tentang` lolos `file_exists(public_path(...))`; beranda `/` dan `/tentang` tidak menampilkan gambar pecah; tidak ada berkas baru di luar `public/images/{promos,toko}` |
| 3 | **P3** tanggal promo relatif — ✅ **selesai 2 Des 2026** (§5.26.7) | Ganti `mulai`/`berakhir` promo di seeder dengan `now('Asia/Jakarta')`: promo 1 `subMonths(2)`→`addMonths(6)`, promo 2 `subWeeks(3)`→`addMonths(4)`, promo 3 `subMonths(1)`→`null` | `Promo::query()->active()->count() === 3` pada tanggal berapa pun dalam 6 bulan ke depan; `test_promo_aktif_dan_jam_toko_dibaca_dari_database` lulus **tanpa** `travelTo`; `php artisan test` → **247 passed** |
| 4 | **P4** regresi & dokumen — ✅ **selesai 2 Des 2026** (§5.26.7) | Jalankan seluruh verifikasi; perbarui `AGENTS.md` §2/§11, `docs/HANDOFF.md` §5.26/§7/§10, dan `docs/DOKUMENTASI-FITUR.md` §5.5 bila angka foto/seed berubah | `php artisan test` 247 passed, `pint --test` bersih, `npm.cmd run build` berhasil; dokumen menyatakan bahwa `main` mereproduksi foto promo + foto Tentang Kami; tidak ada perubahan perilaku aplikasi |
| 5 | **P5** bersihkan berkas yatim — ✅ **selesai 2 Des 2026** (§5.26.8, `e619408`; foto promo hasil unggahan admin disusulkan ke seeder di §5.26.9) | Empat berkas tidak terpakai (`unggahan-promo-X6D0Q4iTidAQDTppNHZ4Z6QF.png`, `-cYgNWNioqRcINlUIf3k1BQQc.jpeg`, `-pMPSZnHG10yhEH1Hg7hU87oA.webp`, `-vPamQdlNUvTnfSVyGDant9zP.jpg`) diputuskan commit atau hapus setelah user memeriksa | Tidak ada baris DB yang menunjuk berkas terhapus; `git status` bersih dari duplikat gambar |

### 5.26.3 Catatan teknis dan risiko

- `PelangganASeeder` memakai `updateOrCreate` berdasarkan `judul` promo, jadi menjalankan `db:seed` setelah P2/P3 akan menimpa nilai lama dengan nilai baru — inilah yang diinginkan, tetapi **jangan** menjalankan `db:seed` di `kedai_varya` sebelum P1 (dump) selesai.
- `Promo::scopeActive()` memakai `whereNull` + `whereDate`, sehingga tanggal relatif harus benar-benar tersimpan sebagai `Y-m-d` (kolom `date`, nullable). Kosongkan lewat `null`, jangan string kosong.
- P2 tidak boleh mengubah `judul`, `deskripsi`, `urutan`, atau `aktif` promo; hanya `gambar` (dan `foto_tentang`).
- Uji seeder di `kedai_varya_test`, bukan di `kedai_varya`.
- Risiko yang diterima: bila foto `unggahan-*` kelak dihapus dari disk, banner jatuh ke gradien placeholder (`hero.blade.php` sudah memakai `file_exists`), bukan error 500.
- Jangan menjalankan `npm.cmd run build` bersamaan dengan `php artisan test` (build menimpa `public/build/manifest.json`).

### 5.26.4 Perintah branch (dijalankan user)

```bash
git switch main
git pull                # opsional, bila remote dipakai
git switch -c perbaikan-db-pasca-fresh
```

Commit per slice, mis. `git add database/seeders/PelangganASeeder.php docs/HANDOFF.md` lalu commit; selesaikan satu slice sebelum pindah ke slice berikutnya.

### 5.26.5 Hasil P1 (2 Des 2026)

Branch `perbaikan-db-pasca-fresh`, sudah di-commit user sebagai **`94af792`**. Tidak ada perubahan kode aplikasi.

| Item | Hasil |
|---|---|
| Dump | `storage/app/kedai_varya-20261202-091121.sql` (28 KB) dan `storage/app/kedai_varya_test-20261202-091121.sql` (23 KB); keduanya di-ignore git (`storage/app/.gitignore` = `*`) sehingga **tidak** masuk commit |
| Uji pulihkan | `kedai_varya_restore` dibuat, isi dump `kedai_varya` dipulihkan, diverifikasi: `menus=12`, `categories=3`, `promos=3` (ketiganya `images/promos/%`), `store_settings=1` (`foto_tentang` = `images/toko/unggahan-iqMXjn7n4CK62ea73GEplpBy.webp`), `store_hours=7`, `users=2`, `orders=0` |
| Pembersihan | `kedai_varya_restore` dihapus (`SHOW DATABASES` tidak memuatnya lagi); skrip bantu sekali pakai sudah dihapus dari `storage/app/` |
| Dokumen | HANDOFF §7 (aturan dump sebelum operasi destruktif) + §7.1 (perintah dump/pulihkan/verifikasi); `AGENTS.md` §11 |
| Yang perlu user lakukan | Salin kedua berkas dump ke luar proyek (mis. Google Drive); keduanya tidak akan ikut `git push` |

Catatan implementasi: skrip dump memakai `--result-file` (bukan redirect shell) dan `MYSQL_PWD` di environment proses, sehingga sandi tidak pernah muncul di baris perintah, layar, atau dokumen. Prosedur manual di §7.1 memakai `-p` interaktif untuk alasan yang sama.

### 5.26.6 Hasil P2 (2 Des 2026)

Dikerjakan di branch `perbaikan-db-pasca-fresh`, sudah di-commit user sebagai **`c9adca1`** (termasuk `git add` berkas foto yang belum dilacak). Satu berkas berubah: `database/seeders/PelangganASeeder.php` (+4 −3).

| Baris | Sebelum | Sesudah |
|---|---|---|
| Promo *Ngopi Sore Varya* | `images/menus/caramel-macchiato.jpg` | `images/promos/unggahan-promo-bCtwFxGN2CKKHCLvqqcuNcyg.jpeg` |
| Promo *Paket Nongkrong* | `images/menus/roti-bakar-mix.jpg` | `images/promos/unggahan-promo-rjUCYy9fqVaII8EmUb8hWV4P.jpg` |
| Promo *Matcha Season* | `images/menus/matcha-creamy.jpg` | `images/promos/unggahan-promo-yyrl4f8kitt5RUSDWHpB2VAt.png` |
| `store_settings.foto_tentang` | *(tidak diisi → `NULL`)* | `images/toko/unggahan-iqMXjn7n4CK62ea73GEplpBy.webp` |

`judul`, `deskripsi`, `urutan`, `aktif`, tanggal promo, dan 12 menu **tidak diubah** — tanggal promo adalah lingkup P3.

Verifikasi (`DB_DATABASE=kedai_varya_test php artisan migrate:fresh --seed --force`, sesudah memastikan override mengarah ke `kedai_varya_test` dan tidak ada `bootstrap/cache/config.php`):

```text
Ngopi Sore Varya   images/promos/unggahan-promo-bCtwFxGN2CKKHCLvqqcuNcyg.jpeg ADA
Paket Nongkrong    images/promos/unggahan-promo-rjUCYy9fqVaII8EmUb8hWV4P.jpg  ADA
Matcha Season      images/promos/unggahan-promo-yyrl4f8kitt5RUSDWHpB2VAt.png  ADA
foto_tentang       'images/toko/unggahan-iqMXjn7n4CK62ea73GEplpBy.webp'       ADA
promo aktif: 2
```

- **Status berkas di git:** 3 dari 4 sudah dilacak (`rjUCY...jpg`, `yyrl...png`, `iqMXjn...webp` dari commit `59dcb43`); `unggahan-promo-bCtwFxGN2CKKHCLvqqcuNcyg.jpeg` **belum** — wajib `git add` bersama commit P2, karena `storage`/`public/images` bukan ignore dan fresh clone butuh berkas ini.
- **`promo aktif: 2` masih terlihat** dan kegagalan test belum berubah: `php artisan test` → **246 passed, 1 failed** (1383 assertions), satu-satunya kegagalan `PelangganATest::test_promo_aktif_dan_jam_toko_dibaca_dari_database` karena *Paket Nongkrong* berakhir 30 Nov 2026. Itu diselesaikan P3; tidak ada kegagalan baru akibat P2.
- **Database `kedai_varya` tidak di-seed ulang.** Foto di sana sudah benar sejak pemulihan manual 1 Des 2026, dan `updateOrCreate` berdasarkan `judul` akan menimpa nilai bila nanti `db:seed` dijalankan (sekarang dump P1 sudah ada).

### 5.26.7 Hasil P3 dan P4 (2 Des 2026)

Dikerjakan di branch `perbaikan-db-pasca-fresh` di atas `c9adca1`, **sudah di-commit sebagai `d3149f2`** (P3 + P4 dalam satu commit). Hanya `database/seeders/PelangganASeeder.php` (P3) dan dokumen (P4) yang berubah; tidak ada perubahan perilaku aplikasi.

**P3 — tanggal promo relatif.** `use Illuminate\Support\Carbon;` ditambahkan, lalu `$hariIni = Carbon::now('Asia/Jakarta')` dipakai untuk ketiga promo:

| Promo | `mulai` | `berakhir` |
|---|---|---|
| *Ngopi Sore Varya* | `subMonths(2)` | `addMonths(6)` |
| *Paket Nongkrong* | `subWeeks(3)` | `addMonths(4)` |
| *Matcha Season* | `subMonths(1)` | `null` |

Verifikasi seed di `kedai_varya_test` (`DB_DATABASE=kedai_varya_test php artisan migrate:fresh --seed --force`, 2 Des 2026):

```text
db: kedai_varya_test
promo aktif: 3
Ngopi Sore Varya | 2026-10-02 | 2027-06-02 | aktif=1
Paket Nongkrong  | 2026-11-11 | 2027-04-02 | aktif=1
Matcha Season    | 2026-11-02 |            | aktif=1
```

`test_promo_aktif_dan_jam_toko_dibaca_dari_database` lulus **tanpa** `travelTo`, karena rentangnya tidak lagi bergantung tanggal mati.

**P4 — regresi dan dokumen.** `php artisan test` → **247 passed** (1385 assertions); `php vendor/bin/pint --test` → PASS 114 files; `npm.cmd run build` → berhasil (dijalankan terpisah dari test). Dokumen yang disinkronkan: `AGENTS.md` §2 (seeder menyebut foto + tanggal relatif) dan §11 (gambar seed wajib dilacak git), `docs/HANDOFF.md` §1, §5.26.2, §5.26.6, §5.26.7, §10, dan `docs/DOKUMENTASI-FITUR.md` §5.5.

- **Database `kedai_varya` tidak di-seed ulang.** Isi DB itu (dicek 2 Des 2026): promo 1 `2026-10-01`→`2026-12-31`, promo 2 `mulai`/`berakhir` **NULL** (selalu aktif), promo 3 `2026-10-10`→NULL; `promo aktif: 3`. Jadi tampilan beranda sudah benar. **Jangan** jalankan `db:seed` untuk menyamakan tanggal: seeder akan mengembalikan `Cold Brew Grit` menjadi tidak tersedia (`tersedia=1` di DB) sekaligus menimpa harga/foto/deskripsi 12 menu dan pengaturan toko. Perpanjang tanggal promo lewat halaman admin Promosi bila perlu (dump P1 tetap tersedia sebagai jaring aman).
- **P5 dikerjakan terpisah** — lihat §5.26.8.

### 5.26.8 Hasil P5 (2 Des 2026)

User mengizinkan penghapusan berkas mati (2 Des 2026). Tujuh berkas `unggahan-*` yang tidak dilacak git dihapus dari `public/images/`:

| Berkas | Alasan |
|---|---|
| `menus/unggahan-W2DAPaYg16nW7noBJm1RYg7I.jpg` | tidak dirujuk `menus.foto` mana pun (12 menu memakai `images/menus/*.jpg` kanonik) |
| `menus/unggahan-wSBiHCCRsqM5LyEhMAFQAUee.jpg` | idem |
| `promos/unggahan-promo-X6D0Q4iTidAQDTppNHZ4Z6QF.png` | duplikat md5 dari `yyrl4f8kitt5RUSDWHpB2VAt.png` (dipakai *Matcha Season*) |
| `promos/unggahan-promo-cYgNWNioqRcINlUIf3k1BQQc.jpeg` | duplikat md5 dari `bCtwFxGN2CKKHCLvqqcuNcyg.jpeg` (dipakai *Ngopi Sore Varya*) |
| `promos/unggahan-promo-vPamQdlNUvTnfSVyGDant9zP.jpg` | duplikat md5 dari `rjUCYy9fqVaII8EmUb8hWV4P.jpg` (dipakai *Paket Nongkrong*) |
| `promos/unggahan-promo-pMPSZnHG10yhEH1Hg7hU87oA.webp` | duplikat md5 dari foto toko `iqMXjn7n4CK62ea73GEplpBy.webp` (dipakai `foto_tentang`) |
| `toko/unggahan-ADDvBYVizFZeSxH4nXkGEm9R.webp` | duplikat md5 dari `iqMXjn...webp` |

Cara memastikan: `md5sum` seluruh berkas `unggahan-*` (4 berkas ber-hash sama dengan berkas yang dipakai, 2 unik tapi tidak dirujuk), cek `menus.foto`/`promos.gambar`/`store_settings.foto_tentang` di DB `kedai_varya`, dan `grep` seluruh repo — nama berkas hanya muncul di dokumen ini, tidak di kode.

Sisa berkas gambar yang dipakai: 12 `images/menus/*.jpg`, 3 `images/promos/unggahan-*`, 1 `images/toko/unggahan-iqMXjn...webp`, plus aset statis (`brand/`, `store/`, `toko/belum-ada-foto.svg`). Verifikasi setelah penghapusan: `php artisan test --filter='PelangganATest|TentangKami|Promo'` → **39 passed** (175 assertions). Karena ketujuhnya untracked, penghapusan tidak muncul di `git status`; tidak ada perubahan kode. Catatan dan hasilnya di-commit di `e619408`.

### 5.26.9 Foto promo seeder disamakan dengan unggahan admin (2 Des 2026)

Setelah P5, user mengganti foto *Ngopi Sore Varya* dan *Matcha Season* lewat **Admin → Promosi** (berkas baru `unggahan-promo-4O0NMxUNwcdpazF0bCP7g8ya.png` pukul 10.00 dan `unggahan-promo-VsrNg0cQKJpkWvBIfSZQAsU0.jpeg` pukul 10.02). `PromoService` menghapus berkas lama saat gambar diganti (baris `@unlink`, sama seperti `MenuCatalogService` dan `StoreSettingsService`), sehingga dua berkas yang dilacak git — `unggahan-promo-bCtwFxGN2CKKHCLvqqcuNcyg.jpeg` dan `unggahan-promo-yyrl4f8kitt5RUSDWHpB2VAt.png` — hilang dari disk dan muncul sebagai ` D` di `git status`.

Tindakan: `database/seeders/PelangganASeeder.php` diarahkan ke dua berkas baru (promo 2 tetap `unggahan-promo-rjUCYy9fqVaII8EmUb8hWV4P.jpg`), lalu diverifikasi dengan `migrate:fresh --seed` di `kedai_varya_test`: ketiga `promos.gambar` menunjuk berkas yang **ada**, `foto_tentang` tetap `images/toko/unggahan-iqMXjn7n4CK62ea73GEplpBy.webp`, dan `php artisan test --filter='PelangganATest|TentangKami|Promo'` → **39 passed** (175 assertions), Pint bersih.

Konsekuensi untuk commit: dua gambar baru wajib di-`git add` (masih untracked) **dan** penghapusan dua gambar lama wajib ikut di-`git add` agar repo tidak menyimpan rujukan ke berkas yang sudah tidak ada. Data DB `kedai_varya` tidak berubah oleh langkah ini; hanya seeder yang mengikuti keadaan terbaru.

---

## 5.27 Rencana perbaikan pasca-deploy (PD1–PD9)

**Status: selesai 2 Des 2026** — PD1–PD3 dan PD5–PD9 dikerjakan (§5.28), PD4 diselesaikan terpisah (§5.28.1), dan seluruhnya **sudah di-merge ke `main` lewat PR #2 (`91d80e2`)**. Sisa di bawah ini adalah catatan rencana, bukan pekerjaan terbuka. Sumber: §9 “Prompt saya 5” item 1–7.

### 5.27.1 Rencana branch

Keadaan saat rencana disusun (2 Des 2026, sebelum PD dikerjakan): branch aktif **`perbaikan-db-pasca-fresh`** (tip `30a791a`) sudah memuat seluruh pekerjaan sebelumnya (S8, T1–T8, R1–R7, S9) **dan** P1–P5. `main` masih tertinggal dan **tidak** memuat rangkaian perbaikan itu, jadi jangan memotong branch baru dari `main`.

Rekomendasi (paling sederhana dan aman):

1. Commit dulu perubahan `docs/HANDOFF.md` yang masih ada di working tree (tambahan Prompt 5), supaya rencana ini punya titik awal yang jelas. Berkas untracked `design/menu/`, `design/perlu-perbaikan/`, dan `docs/DOKUMENTASI-FITUR.md` biarkan apa adanya sampai user memutuskan.
2. Buat **satu branch kerja** dari ujung `perbaikan-db-pasca-fresh`:

   ```bash
   git switch perbaikan-db-pasca-fresh
   git status
   git switch -c perbaikan-pasca-deploy
   ```

3. **Satu slice = satu commit** (kode + dokumen dalam commit yang sama). Dengan begitu setiap perbaikan bisa diuji dan di-`revert` sendiri tanpa menumpuk branch.
4. Alternatif bila user ingin tetap mengikuti pola lama: potong satu branch per slice dari tip terbaru (`perbaikan-pd1-tahun-2026`, `perbaikan-pd2-jam-buka-hero`, `perbaikan-pd3-mata-sandi`, `perbaikan-pd4-reset-sandi`, `perbaikan-pd5-ingat-saya`, `perbaikan-pd6-admin-mobile-a`, `perbaikan-pd7-admin-mobile-b`, `perbaikan-pd8-kasir-mobile`, `perbaikan-pd9-regression`). Pola ini lebih rapi untuk review, tetapi lebih banyak langkah git.
5. Agent **tidak commit/push/merge**. Setelah PD9 lulus, user yang memutuskan merge ke `main` dan deployment.
6. Jangan menjalankan `migrate:fresh`, `db:seed`, atau operasi destruktif lain di `kedai_varya`; dump dulu sesuai §7.1. Seeder hanya dijalankan di `kedai_varya_test`.

### 5.27.2 Prinsip dan non-goals

- Tanpa dependency baru; tanpa `localStorage` baru; tanpa perubahan aturan bisnis, status order, pembayaran, atau nomor antrean.
- Item 3 (nama menu) **tidak menjadi slice kode**: katalog tetap 12 menu kanonik dan user akan mengubah/menambah lewat Admin → Kelola Menu. Bila user ingin daftar final masuk seeder, itu slice data terpisah dan tidak boleh dijalankan di DB live tanpa dump.
- Perbaikan mobile tidak menulis ulang desain: token warna, tipografi, dan komponen yang ada dipertahankan; yang diubah hanya tata letak, ukuran sentuh, dan akses kontrol di layar kecil.
- Verifikasi minimum tiap slice: test terkait, `php vendor/bin/pint --test` bila PHP berubah, dan `npm.cmd run build` bila Blade/JS/CSS berubah. Regression penuh di PD9.

### 5.27.3 Slice dan acceptance criteria

| Urut | Slice | Perubahan utama | Acceptance | Verifikasi |
|---|---|---|---|---|
| 1 | **PD1** tahun 2026 | Ganti literal `2024` → `2026` di `components/pelanggan-a/partials/tentang.blade.php`, `components/public/footer.blade.php`, dan `components/public/ticker.blade.php` | Beranda, Tentang Kami, footer, dan ticker menampilkan **2026**; tidak ada `2024` tersisa di Blade; tidak ada perubahan lain | `grep -rn 2024 resources/views --include=*.blade.php` kosong; tambah assertion di `PelangganATest`; `php artisan view:clear` |
| 2 | **PD2** kapsul jam buka otomatis | Tambah accessor `StoreSetting::hours_today` (dibaca dari `store_hours` untuk hari ini, zona `Asia/Jakarta`); kirim `$store` ke `hero`; chip memakai nilai itu | Ubah jam hari ini di Admin → Informasi Toko, lalu muat ulang beranda: chip berubah **tanpa deploy**; hari libur → `Tutup // Hari Ini`; `store_hours` kosong → fallback lama `08.00 - 23.00 WIB` | Test fitur dengan `travelTo(..., 'Asia/Jakarta')` + ubah `StoreHour`; `assertSee` teks chip; `npm.cmd run build` |
| 3 | **PD3** tombol mata kata sandi | Tambah tombol ikon mata di `auth/login.blade.php`; file kecil `resources/js/auth.js`; daftarkan di `vite.config.js` dan `@vite` login | Klik/Enter pada tombol mengganti `type=password` ↔ `text`; ikon dan `aria-label` berubah; fokus keyboard tetap; tanpa JS tetap aman (tetap `password`) | Test halaman login memuat `data-password-toggle`; `npm.cmd run build`; cek manual keyboard |
| 4 | **PD4** sandi aman pasca-deploy | Command `php artisan varya:reset-sandi {email}` dengan input sandi tersembunyi + konfirmasi; opsi ubah `DatabaseSeeder` dari `updateOrCreate` ke `firstOrCreate` agar seed ulang tidak menimpa sandi akun yang sudah ada; dokumentasi penyebab “sandi berubah acak” | Sandi lama gagal, sandi baru berhasil; perintah tidak pernah menampilkan/menyimpan sandi di shell history; seed ulang **tidak** mengubah sandi akun yang sudah ada; tidak ada plaintext di DB/log | `tests/Feature/ResetSandiCommandTest.php`; `AuthTest`; `pint --test`; uji di `kedai_varya_test` |
| 5 | **PD5** penjelasan “Ingat saya” | Verifikasi perilaku yang sudah ada (`LoginRequest` sudah meneruskan `remember` ke `Auth::attempt`); tambah teks bantuan kecil di bawah checkbox; tulis penjelasan di HANDOFF | Dokumen menjelaskan bedanya dicentang vs tidak; test memastikan login dengan `remember=1` memasang cookie pengingat dan tanpa `remember` tidak; tidak ada perubahan alur login | Test di `AuthTest`: cookie `remember_web_*` ada/tidak ada; `pint --test` |
| 6 | **PD6** mobile admin A — shell, dashboard, laporan | Audit 360/390/768px; rapikan drawer sidebar/header, tab periode, kartu ringkasan, grafik, filter laporan, dan tabel laporan menjadi kartu di layar kecil; JS `admin.js` bagian baris laporan ikut disesuaikan | Tidak ada scroll horizontal di level halaman pada 360px; semua tombol/aksi utama terlihat dan target sentuh ≥44px; data laporan tetap lengkap di kartu; dialog rincian muat di layar | `npm.cmd run build`; test halaman admin yang ada; audit manual 360/390/768 |
| 7 | **PD7** mobile admin B — menu, promosi, toko | Tabel Kelola Menu (`admin/menu/index.blade.php` + `admin.js`) menjadi daftar kartu di bawah `lg`; form menu/promosi/toko dan baris jam operasional ditata ulang untuk layar sempit; tombol simpan/hapus mudah dijangkau | Tambah/ubah/hapus menu dan promosi bisa diselesaikan di 360px; baris jam toko tidak terpotong; tidak ada tombol yang hanya bisa dicapai dengan scroll horizontal | `npm.cmd run build`; jalankan test CRUD menu/promosi/toko; audit manual |
| 8 | **PD8** mobile kasir | Buat Pesanan: panel pesanan tetap terjangkau (bar ringkasan lengket di bawah + panel/pesan seluler), tombol tambah ≥44px; Pesanan Masuk dan Kelola Menu: tabel menjadi kartu, aksi status/cari status/detail tetap terlihat, dialog detail bisa di-scroll | Kasir bisa menambah menu, melihat total, dan menyimpan pesanan tanpa harus menggulir seluruh daftar menu; tidak ada overflow halaman; aksi di Pesanan Masuk/Kelola Menu bisa dipakai satu tangan | `npm.cmd run build`; test kasir yang ada; audit manual 360/390/768 |
| 9 | **PD9** regression & dokumen | Jalankan seluruh verifikasi; sinkronkan `AGENTS.md` §2, `docs/HANDOFF.md` §1/§5.27/§10, `docs/ROUTES.md` bila ada route baru, `docs/DATABASE.md` bila ada kolom baru, dan `docs/DOKUMENTASI-FITUR.md` untuk login/hero/mobile | Semua test lulus; Pint bersih; build berhasil; dokumen menyebut perilaku baru; tidak ada perubahan di luar scope | `php artisan test`, `php vendor/bin/pint --test`, `npm.cmd run build` (dijalankan terpisah, jangan bersamaan) |

### 5.27.4 Catatan teknis per slice

**PD1.** Tiga lokasi literal saat ini: `tentang.blade.php:22`, `footer.blade.php:13`, dan array `$items` di `ticker.blade.php:7`. Jangan mengubah `date('Y')` pada copyright footer; itu tahun berjalan dan memang berbeda dari tahun buka. Setelah edit, bersihkan view cache agar hasil lama tidak tertinggal.

**PD2.** `StoreSetting::hours_summary` yang sudah ada merangkum semua hari dan dipakai ticker; accessor baru `hours_today` khusus hari ini (0 = Minggu, mengikuti `store_hours.hari`). Perilaku yang diusulkan: bila belum ada baris jam sama sekali → fallback `08.00 - 23.00`; bila hari ini `tutup` atau jamnya kosong → `Tutup // Hari Ini`; selain itu `Buka // HH.MM - HH.MM WIB`. Ticker tidak perlu diubah karena sudah otomatis; kalau user ingin keduanya selalu sama, ticker bisa ikut memakai `hours_today` di slice yang sama.

**PD3.** Tombol diletakkan di dalam pembungkus `relative` yang sama dengan input, di sisi kanan, dengan `aria-controls="password"`, `aria-pressed`, dan label yang berganti. `auth.js` hanya menangani toggle dan tidak menyimpan sandi di mana pun. Tombol harus tetap fokus-visible dan tidak menutupi teks input (tambah padding kanan pada input).

**PD4.** Penjelasan yang akan ditulis: kolom `users.password` memang selalu berupa hash (`Hash::make`, bcrypt/Argon2) dan tidak bisa dibaca balik; itu bukan sandi yang “diacak” saat deploy. Yang benar-benar mengubah sandi adalah `migrate:fresh --seed` atau `db:seed` karena `DatabaseSeeder` memakai `updateOrCreate` dan menulis ulang `Hash::make('adminvarya123')` / `Hash::make('kasirvarya123')`. Perubahan `APP_KEY` saat deploy hanya membuat sesi lama tidak valid (user ter-logout), bukan mengubah sandi. Reset aman dilakukan lewat command baru, bukan dengan mengedit hash di DB. Perubahan `DatabaseSeeder` ke `firstOrCreate` adalah keputusan keamanan yang perlu persetujuan user karena mengubah perilaku seed ulang.

**PD5.** Yang perlu dijelaskan: tanpa centang, login memakai sesi biasa (`SESSION_LIFETIME=120` menit, diperpanjang selama aktif); dengan centang, Laravel menyimpan cookie pengingat `remember_web_*` (bawaan 576.000 menit ≈ 400 hari) sehingga user bisa masuk lagi setelah browser ditutup. Logout menghapus cookie itu; mengganti `APP_KEY` atau membersihkan cookie browser juga membuatnya tidak berlaku. Fitur ini **sudah terpasang** di kode; slice ini terutama memastikan lewat test dan memberi teks bantuan, bukan mengubah alur.

**PD6–PD8.** Tabel yang sekarang memakai `min-w-[1000px]`/`min-w-[1160px]` tetap boleh ada sebagai tampilan desktop, tetapi di layar kecil harus ada alternatif kartu, bukan hanya `overflow-x-auto`. Baris tabel admin dan kasir dibuat di JavaScript (`resources/js/admin.js` sekitar baris 602/1049 dan `resources/js/kasir.js` sekitar baris 1119), jadi perubahan harus menyentuh template JS-nya, bukan hanya Blade. Untuk Buat Pesanan kasir, panel pesanan saat ini berada **setelah** grid menu dan baru menempel di `xl`; di mobile panel itu tenggelam di bawah halaman. Solusi yang diusulkan: bar ringkasan lengket di bawah (jumlah item + total + tombol “Lihat Pesanan”) yang membuka panel pesanan, tanpa mengubah logika keranjang.

### 5.27.5 Hal yang perlu diputuskan user

Jawab cukup dengan kode opsinya, mis. `1a, 1i, 2a, 2di, 3a, 4a, 5a, 6a`. Opsi **(disarankan)** dipilih bila user tidak keberatan.

**1. PD4 — cara reset sandi dan kebijakan seed ulang.**
Latar: sandi tidak “berubah acak” saat deploy. Kolom `users.password` memang selalu hash dan tidak bisa dibaca balik; yang benar-benar menimpa sandi adalah `DatabaseSeeder` (`updateOrCreate` + `Hash::make`), bukan deploy atau `APP_KEY`.

- **1.(a)** Hanya command `php artisan varya:reset-sandi {email}`: sandi diketik tersembunyi (tidak masuk shell history/output), tidak ada halaman baru. **(disarankan)** Butuh akses terminal/SSH ke server.
- **1.(b)** 1.(a) + halaman admin “Ubah Kata Sandi” untuk akun sendiri (wajib sandi lama). Bisa dipakai tanpa terminal; menambah route, form, dan test.
- **1.(c)** 1.(a) + halaman admin untuk mengganti sandi kasir/admin lain (owner). Paling nyaman, tetapi menambah aturan “siapa boleh mengganti sandi siapa” dan test otorisasi.
- **1.(d)** Tanpa command/halaman; reset lewat `tinker`/DB manual. Paling murah sekarang, paling rawan salah dan tidak terdokumentasi. (tidak disarankan)

Perilaku seed ulang:

- **1.(i)** Ubah `DatabaseSeeder` ke `firstOrCreate`: akun yang sudah ada tidak disentuh sama sekali (sandi, nama, dan role). **(disarankan)**
- **1.(ii)** Tetap `updateOrCreate`, tetapi sandi hanya ditulis saat akun baru dibuat; nama/role tetap disinkronkan saat seed.
- **1.(iii)** Biarkan `updateOrCreate`; cukup dokumentasikan “jangan `db:seed` di database live”. Tanpa perubahan kode, risiko terulang tetap ada.

**2. PD2 — chip jam buka di hero.**
Latar: chip hero sekarang hardcoded `Buka // 08.00 - 23.00 WIB`, padahal `store_hours` sudah ada dan ticker sudah otomatis.

- **2.(a)** Chip memakai jam **hari ini**; hari libur → `Tutup // Hari Ini`; `store_hours` kosong → fallback `08.00 - 23.00 WIB`. **(disarankan)**
- **2.(b)** Sama, tetapi saat tutup menampilkan hari buka berikutnya (`Tutup // Buka Besok 08.00`). Lebih ramah; butuh logika “hari buka berikutnya” dan test tambahan.
- **2.(c)** Chip memakai `hours_summary` seperti ticker (`08.00 - 23.00` atau `Bervariasi per hari`). Konsisten dengan ticker, tetapi tidak memberi info hari ini.
- **2.(d)** Tanpa slice ini; chip tetap hardcoded. (tidak disarankan)

Ticker:

- **2.(i)** Biarkan ticker memakai ringkasan semua hari. **(disarankan)**
- **2.(ii)** Ticker ikut memakai jam hari ini agar chip dan ticker selalu identik.

**3. PD6–PD8 — tabel admin/kasir di layar kecil.**
Latar: tabel sekarang `min-w-[1000px]`–`min-w-[1160px]` dan hanya di-scroll horizontal; barisnya dibuat di JavaScript (`admin.js`, `kasir.js`), jadi perubahan menyentuh template JS juga.

- **3.(a)** Di bawah `lg` (≤1023px) tabel diganti kartu; tabel asli hanya tampil ≥`lg`. **(disarankan)**
- **3.(b)** Ambang `md` (768px): kartu di ponsel, tabel di tablet ke atas. Lebih padat di tablet, tetapi tabel 1000–1160px akan sempit/terpotong di 768–1023px.
- **3.(c)** Kartu di bawah `lg` **dan** tombol “Tampilan tabel” yang menampilkan tabel scroll horizontal sebagai cadangan (mis. untuk menyalin banyak baris). Paling fleksibel; menambah state/tombol.
- **3.(d)** Pertahankan tabel + scroll horizontal saja, tanpa kartu. Paling murah, tetapi keluhan mobile tidak selesai. (tidak disarankan)

**4. Item 3 — nama menu.**

- **4.(a)** Input manual lewat Admin → Kelola Menu setelah deploy. Tidak ada slice kode. **(disarankan)**
- **4.(b)** Kirim daftar final sekarang; agent hanya memperbarui `PelangganASeeder` (nama/harga/kategori), database live **tidak** di-seed ulang. Butuh daftar lengkap termasuk harga, kategori, dan foto.
- **4.(c)** Fitur impor massal (CSV) di admin. Fitur baru: route, validasi, template, test; di luar scope perbaikan pasca-deploy. (tidak disarankan)

**5. PD5 — “Ingat saya”.**
Latar: fitur sudah berjalan (`LoginRequest` meneruskan `remember` ke `Auth::attempt`). Tanpa centang: sesi biasa, idle 120 menit. Dengan centang: cookie pengingat `remember_web_*` (bawaan 576.000 menit ≈ 400 hari) sehingga tetap masuk setelah browser ditutup.

- **5.(a)** Cukup penjelasan + teks bantuan kecil; durasi tetap bawaan ~400 hari. **(disarankan)**
- **5.(b)** Pendekkan durasi, mis. 30 hari, lewat `config/auth.php` → `guards.web.remember` (satuan menit). Lebih aman untuk perangkat bersama; user lebih sering login.
- **5.(c)** Hapus checkbox dan selalu sesi saja. Paling aman, tetapi mengubah tampilan login dan menghilangkan pilihan user.

**6. Branch dan commit.**

- **6.(a)** Satu branch `perbaikan-pasca-deploy` dari tip `perbaikan-db-pasca-fresh`, satu commit per slice. **(disarankan)**
- **6.(b)** Satu branch per slice (9 branch). Review lebih terpisah, langkah git lebih banyak.
- **6.(c)** Tetap di `perbaikan-db-pasca-fresh` tanpa branch baru. Paling sedikit langkah, riwayat bercampur dengan P1–P5.

Catatan: agent hanya mengubah berkas dan menjalankan verifikasi; commit/push/merge tetap dilakukan user. Berkas untracked `design/perlu-perbaikan/` dan `docs/DOKUMENTASI-FITUR.md` tidak perlu diputuskan sekarang.

### 5.27.6 Urutan pengerjaan yang disarankan

**PD1 → PD2 → PD3** lebih dulu karena perubahan kecil, terlihat, dan risikonya rendah. Setelah itu **PD4 → PD5** karena menyentuh autentikasi dan butuh keputusan user. **PD6 → PD7 → PD8** dikerjakan berurutan agar pola kartu/tabel dan bar ringkasan konsisten, lalu **PD9** sebagai regression dan penutupan dokumen. Jika user hanya ingin satu perbaikan dulu, mulai dari **PD1** lalu **PD2**.

### 5.28 Hasil PD1–PD3 dan PD5–PD9 (2 Des 2026)

Dikerjakan di branch **`perbaikan-pasca-deploy`** (sudah dibuat user dari tip `perbaikan-db-pasca-fresh`). Sesuai arahan user, opsi rekomendasi dipakai: **2a + 2i, 3a, 4a, 5a, 6a**. **PD4 tidak dikerjakan** karena user meminta penjelasan penyebabnya lebih dulu (§5.28.1). Semua perubahan awalnya ada di working tree; user sudah meng-commit dan meng-merge-nya ke `main` lewat PR #2 (`91d80e2`).

| Slice | Status | Perubahan |
|---|---|---|
| **PD1** tahun 2026 | ✅ | `tentang.blade.php`, `footer.blade.php`, `ticker.blade.php` memakai **2026**; test `test_tahun_berdiri_menampilkan_2026` memeriksa `/`, `/tentang`, `/pesan` dan memastikan `2024` tidak tersisa |
| **PD2** chip jam buka | ✅ | Accessor `StoreSetting::hours_today` membaca `store_hours` hari ini (zona `Asia/Jakarta`, `format('w')` = 0 Minggu); chip hero memakai `Buka // HH.MM - HH.MM WIB`, `Tutup // Hari Ini` saat libur, fallback `Buka // 08.00 - 23.00 WIB` bila tabel kosong. `$store` dikirim ke hero di beranda A dan B; **ticker tetap ringkasan semua hari (2i)** |
| **PD3** tombol mata sandi | ✅ | Modul baru `resources/js/auth.js` (toggle `type`, `aria-pressed`, `aria-label`, ikon mata/tertutup), didaftarkan di `vite.config.js` dan `@vite` login; input diberi `pr-12` agar teks tidak tertutup tombol |
| **PD4** reset sandi | ✅ | Command `php artisan varya:reset-sandi {email}`: email dicari tanpa membedakan huruf besar/kecil, sandi diketik tersembunyi (`secret()`) dan diulang, minimal 8 karakter, tidak pernah ditampilkan/di-log. `DatabaseSeeder` diubah dari `updateOrCreate` ke `firstOrCreate` sehingga seed ulang tidak menimpa sandi/nama/role akun yang sudah ada. Diagnosis di §5.28.1 |
| **PD5** “Ingat saya” | ✅ | Teks bantuan di bawah checkbox (sesi 2 jam idle vs cookie pengingat ±400 hari) + dua test: login `remember=1` memasang cookie `remember_web_*`, login tanpa `remember` tidak memasang |
| **PD6** mobile admin A | ✅ | `.tabel-kartu` di `app.css`: di bawah `lg` `thead` disembunyikan dan setiap `<tr>` menjadi kartu ber-border/shadow, label dari `data-label`; laporan admin memakai kelas ini. Label “Admin” di header disembunyikan di bawah `sm`, blok total pendapatan grafik turun ke bawah pada layar sempit |
| **PD7** mobile admin B | ✅ | Tabel Kelola Menu memakai `.tabel-kartu` (label Foto/Nama/Kategori/Harga/Status/Aksi di template `admin.js`; `colspan` empty state dikoreksi 7 → 6); grid Urutan/Tampilkan, periode, dan tombol simpan promosi menjadi satu kolom di ponsel; form toko sudah satu kolom sejak awal |
| **PD8** mobile kasir | ✅ | Pesanan Masuk dan Kelola Menu memakai `.tabel-kartu`; Buat Pesanan mendapat bar ringkasan lengket di bawah (jumlah item + total + “Lihat Pesanan”), panel pesanan menjadi drawer `fixed` dengan backdrop/tombol tutup/Escape, tombol tambah menu 44px dan stepper keranjang 36px |
| **PD9** regression & dokumen | ✅ | `php artisan test` → **253 passed (1407 assertions)**; `php vendor/bin/pint --test` → PASS 114 files; `npm.cmd run build` berhasil. Dokumen: `AGENTS.md` §2 dan HANDOFF §5.28/§6 |

**Belum diverifikasi secara visual.** Layout mobile (360/390/768px) belum dibuka di browser pada sesi ini; yang sudah diperiksa hanya markup, build, dan test fitur. Perlu audit manual sebelum merge, terutama drawer pesanan kasir dan kartu tabel laporan.

**Catatan rilis:** `public/build` di-ignore git, jadi setelah pull perubahan ini jalankan `npm.cmd run build` di server. Tidak ada migration, route, atau dependency baru.

#### 5.28.1 PD4 — dari mana masalah sandi berasal?

**Akar masalah ada di kode, bukan di proses deploy.** `database/seeders/DatabaseSeeder.php` memakai `User::updateOrCreate([...], ['password' => Hash::make('adminvarya123')])` dan `Hash::make('kasirvarya123')`; setiap kali seeder dijalankan, dua baris `users` ditulis ulang dengan sandi default tersebut. Pemicunya adalah langkah setup/deploy yang menjalankan seeder: `README.md` §Setup Lokal menuliskan `php artisan migrate --seed`, dan `migrate:fresh --seed` juga memanggilnya.

Deploy itu sendiri (upload kode, `composer install`, `php artisan config:cache`, bahkan `php artisan key:generate`) **tidak mengubah sandi**. `APP_KEY` yang berubah hanya membuat sesi dan cookie “ingat saya” lama tidak valid sehingga user ter-logout. String acak di kolom `users.password` juga bukan sandi yang “diacak”: kolom itu memang selalu berisi hash bcrypt/Argon2 dan tidak bisa dibaca balik — itu perilaku normal.

Jadi: bila deploy hanya menjalankan `php artisan migrate --force` (tanpa `--seed`), sandi tidak berubah. Bila deploy menjalankan `migrate --seed`, `migrate:fresh --seed`, atau `db:seed`, sandi kembali ke nilai default seeder.

**Perbaikan yang dikerjakan (opsi 1a + 1i):**

1. `app/Console/Commands/ResetSandi.php` — `php artisan varya:reset-sandi {email}`. Email dicari case-insensitive (`Str::lower`), sandi diminta dua kali lewat `secret()` sehingga tidak masuk shell history maupun output, minimal 8 karakter, dan command berhenti dengan kode 1 bila akun tidak ada/sandi tidak valid/tidak cocok. Setelah berhasil hanya `Hash::make()` yang disimpan; command mengingatkan bahwa sesi aktif tidak otomatis berakhir.
2. `database/seeders/DatabaseSeeder.php` — `updateOrCreate` diganti `firstOrCreate`. Seed ulang sekarang hanya membuat akun yang belum ada; nama, role, dan sandi akun lama tidak disentuh. Untuk mengembalikan akun ke sandi default, hapus akunnya atau jalankan command reset dengan sandi yang diinginkan.

Test: `tests/Feature/ResetSandiCommandTest.php` (5 test) mencakup sandi baru bisa login, email tidak dikenal, sandi <8 karakter, konfirmasi berbeda, dan seed ulang tidak menimpa sandi.

---

## 5.29 Rencana ekspor laporan transaksi CSV bulanan (E1–E5)

**Status: selesai 3 Des 2026 (E1–E5)** — E1–E4 di-commit di `8744a6f`; E1+E2 digabung dalam satu perubahan sesuai **D1b**. Setelah QA Excel, kolom Tanggal dipecah menjadi **Tanggal + Jam** (§5.29.9) dan di-commit di `8fb7862`; dokumen handoff di `3a81338`. **E5 lolos:** berkas CSV dibuka di Excel desktop dan Google Sheets, dan seluruh commit sudah di-merge ke `main` lewat `706583e`. Rencana ini tidak mengubah aturan bisnis lain.

**Latar:** user ingin laporan transaksi bisa diunduh sebagai berkas Excel. Database memakai MySQL XAMPP/phpMyAdmin, tetapi pembuatan berkas tidak berhubungan dengan MySQL: data dibaca lewat `App\Services\ReportService` (sumber yang sama dengan tabel Laporan), lalu ditulis sebagai CSV dan di-stream ke browser. Opsi `.xlsx`/PhpSpreadsheet dan ekspor mingguan sengaja tidak dipakai (lihat §5.29.5–5.29.6).

### 5.29.1 Keputusan yang mengikat

| Topik | Keputusan |
|---|---|
| Format | **CSV native** (`fputcsv`), kompatibel Excel. Bukan `.xlsx`, bukan PDF, bukan HTML ber-`Content-Type` Excel |
| Dependency | **Tidak ada** package Composer/npm baru; tidak perlu `ext-zip`/`ext-gd` |
| Cakupan periode | **Satu bulan** per unduhan lewat `?bulan=YYYY-MM`; nilai kosong/tidak valid jatuh ke bulan berjalan `Asia/Jakarta`, sama seperti halaman |
| Konsistensi | Export memakai `ReportService::transaksi($bulan)` — tabel, ringkasan, dan berkas tidak boleh berbeda sumber |
| Pemisah & encoding | `;` (locale Excel Indonesia) + BOM UTF-8 + `fputcsv(..., ';', '"', '')` (parameter `escape` eksplisit karena PHP 8.4+) |
| Nama berkas | `laporan-transaksi-YYYY-MM.csv` |
| Urutan baris | `created_at` terbaru lebih dulu, lalu `id` terbaru — sama dengan tabel |
| Cakupan status | **Semua** status pembayaran ikut; kolom Status membedakan. Ringkasan pendapatan tetap hanya `lunas` dan tetap di halaman, tidak dihitung ulang di CSV |
| Kolom | Tanggal, Jam, Kode, Antrean, Pelanggan, Tipe, Metode, Status, Total, Diterima, Kembalian, Sumber |
| Tanggal & jam | Dua kolom pendek yang **dipaksa teks** (`="01/12/26"` dan `="10:00"`) seperti kode/antrean. Excel mem-parse tanggal-waktu `Y-m-d H:i` sebagai tanggal dan menampilkan `########`/terpotong pada lebar kolom bawaan (8,11), jadi tanggal `d/m/y` dan jam `H:i` dipisah agar masing-masing muat. Label "WIB" tidak ditulis di sel |
| Angka | Integer mentah (`25000`), **bukan** `Rp 25.000`, agar bisa `SUM`/pivot |
| Kode & nomor antrean | Dipaksa teks (`="007"`) agar nol depan dan kode acak tidak berubah format |
| Keamanan sel | Nilai yang diawali `=`, `+`, `-`, `@`, tab, atau CR diberi prefix `'` (cegah formula injection) |
| Transport | `response()->streamDownload()`; tidak menulis berkas sementara dan tidak butuh izin `storage/` |
| Route | `GET /admin/laporan/export` → `admin.reports.export`, middleware `auth` + `role:admin`, diletakkan **sebelum** `/laporan/{order}` dan `{order}` diberi `->whereNumber('order')` |
| Skema | Tidak ada migration/kolom/tabel baru; tidak memakai `localStorage` |

### 5.29.2 Prasyarat sebelum slice pertama

1. **Periksa working tree.** Saat rencana ini disusun, branch aktif `main` (tip `91d80e2`, merge PR #2) dan ada perubahan yang **bukan** bagian fitur ini:
   - 4 berkas gambar seeder terhapus di working tree: `public/images/promos/unggahan-promo-4O0NMxUNwcdpazF0bCP7g8ya.png`, `unggahan-promo-VsrNg0cQKJpkWvBIfSZQAsU0.jpeg`, `unggahan-promo-rjUCYy9fqVaII8EmUb8hWV4P.jpg`, dan `public/images/toko/unggahan-iqMXjn7n4CK62ea73GEplpBy.webp`. Keempatnya masih dirujuk `PelangganASeeder`, jadi bila penghapusan tidak disengaja, pulihkan dengan `git restore <path>` **sebelum** baseline. Bila disengaja, seeder harus disesuaikan lebih dulu — itu slice terpisah.
   - Untracked: `design/menu/`, `design/perlu-perbaikan/`, `docs/DOKUMENTASI-FITUR.md` — **jangan** dimasukkan ke commit fitur ini.
2. **Baseline hijau.** `git log -1`, lalu `php artisan test` (catat angka sebenarnya; target terakhir 253 passed/1407 assertions setelah PD9). Jika ada kegagalan yang sudah ada sebelumnya, laporkan dan jangan dianggap akibat slice export.
3. **Branch kerja.** Dari `main` tip terbaru, satu branch untuk seluruh fitur (bukan satu branch per slice):
   ```bash
   git switch main
   git pull
   git switch -c fitur-ekspor-laporan
   ```
   Satu slice = satu commit. Agent **tidak** commit/push/merge; user yang melakukannya.
4. **Jangan `git add -A`** di mesin ini (AGENTS §11). Daftarkan berkas per slice.
5. Tidak perlu dump database: fitur ini tidak destruktif dan test memakai `kedai_varya_test`.
6. Jangan menjalankan `npm.cmd run build` bersamaan dengan `php artisan test`.

### 5.29.3 Slice dan acceptance criteria

| Urut | Slice | Pekerjaan | Acceptance | Verifikasi |
|---|---|---|---|---|
| 1 | **E1** kontrak & keputusan (dokumen) | Perbarui PRD **AD-03g** (dari "PDF/Excel" menjadi "CSV kompatibel Excel per bulan" + rincian kolom/akses); ubah **F-19** dan **O-17** di `docs/DECISIONS.md` dari "tunda Fase 2" menjadi keputusan 3 Des 2026; perluas **F-65** dan tambah **F-76** (CSV native: `;`, BOM, teks, tanpa dependency); tulis kontrak `GET /admin/laporan/export` di `docs/ROUTES.md` §4.15 | Tidak ada lagi dokumen yang menyatakan ekspor ditunda; kontrak route, parameter, kolom, dan hak akses tertulis; tidak ada kode aplikasi berubah | `grep -n "Fase 2\|ditunda" PRD.md docs/DECISIONS.md` untuk konteks ekspor sudah tidak berlaku; `git diff --stat` hanya dokumen |
| 2 | **E2** endpoint & tombol (kode minimum) | `ReportService::baris()` menambah `tipe_pesanan_label` (sekarang hanya ada di `detail()`) serta `created_date`/`created_time`; `app/Support/LaporanCsv.php` sebagai penulis header/baris + guard teks; `AdminController@exportReports`; route `admin.reports.export`; tombol **Export CSV** di `admin/laporan.blade.php` membawa `bulan` aktif | Admin klik tombol → terunduh `laporan-transaksi-YYYY-MM.csv` berisi header + seluruh transaksi bulan itu; bulan tanpa transaksi tetap menghasilkan header; query dijalankan sebelum streaming sehingga error DB tampil sebagai 500 normal | Buka `route('admin.reports.export', ['bulan' => ...])`; cek `Content-Type: text/csv` dan `Content-Disposition`; `php artisan test --filter=AdminReportExportTest` (test minimal) |
| 3 | **E3** format & keamanan sel | Terapkan §5.29.1: `;`, BOM, escape `''`, tanggal `d/m/y` + jam `H:i` dipaksa teks, angka integer, kode/antrean sebagai teks, prefix `'` untuk sel berbahaya, `Cache-Control: no-store` | Berkas dibuka Excel: 12 kolom rapi (tidak menumpuk di kolom A), huruf benar, `007` tetap `007`, kode tidak berubah format, tanggal dan jam tampil penuh (bukan `########`/terpotong), Total bisa `SUM`, sel berbahaya tidak dieksekusi | Feature test isi berkas (delimiter/BOM/kolom/tanggal) + buka manual di Excel |
| 4 | **E4** test otomatis | `tests/Feature/AdminReportExportTest.php` (lihat daftar di §5.29.4), termasuk perbandingan jumlah baris dengan `ReportService::transaksi()` | Semua test baru lulus; jumlah baris CSV = jumlah transaksi bulan itu (tanpa bocor bulan lain, tanpa duplikasi); guest redirect `/login`; kasir `403`; bulan tidak valid jatuh ke bulan berjalan; order batal tetap muncul dengan statusnya | `php artisan test --filter=AdminReportExportTest`; `php artisan test`; `php vendor/bin/pint --test` |
| 5 | **E5** QA manual, dokumen akhir, penutupan — ✅ *selesai 3 Des 2026: QA Excel desktop + Google Sheets lolos, dokumen tersinkron, commit `8fb7862`/`3a81338` sudah di-merge ke `main` (`706583e`)* | Buka berkas di Excel desktop (dan Google Sheets bila ada); cocokkan total kolom dengan kartu ringkasan; periksa tombol di 360/390/768/1280 px; sinkronkan `admin.md` (Laporan Transaksi), `AGENTS.md` §2, `README.md` (daftar fitur), HANDOFF §1/§5.29/§10; jalankan seluruh verifikasi | Angka CSV cocok dengan halaman untuk bulan yang sama; tidak ada kolom bergeser; tombol tidak merusak tata letak mobile; dokumen menyebut fitur sudah ada; semua pemeriksaan hijau | `php artisan test`; `php vendor/bin/pint --test`; `npm.cmd run build` (terpisah dari test); QA visual dicatat hasilnya |
| 6 | **E6** opsional — periode minggu/rentang (**belum disetujui**) | Naikkan **seluruh halaman Laporan** (bukan hanya export) ke pemilih periode: Minggu Ini (Senin–Minggu), 7 Hari Terakhir, Rentang Tanggal; ringkasan ikut periode; export otomatis mengikuti | Tabel, ringkasan, dan berkas memakai periode yang sama; tidak ada tombol export dengan filter berbeda dari tabel | Menunggu keputusan user; jangan dikerjakan di E1–E5 |

**Catatan urutan:** E1 dikerjakan lebih dulu karena `F-19`/`O-17` masih berstatus FINAL "tunda ke Fase 2". Sesuai AGENTS §5, implementasi tidak boleh mendahului perubahan keputusan. Bila user ingin lebih cepat, E1 dan E2 boleh digabung dalam satu commit — tetapi isi dokumen tetap sama.

### 5.29.4 Rancangan test `AdminReportExportTest`

| Test | Yang dibuktikan |
|---|---|
| `test_admin_mengunduh_csv_bulan_terpilih` | `200`, `Content-Type: text/csv`, nama berkas `laporan-transaksi-2026-12.csv` |
| `test_jumlah_baris_csv_sama_dengan_laporan_bulan_itu` | Baris data = `count(transaksi('2026-12'))`; order November tidak ikut |
| `test_baris_pertama_adalah_transaksi_terbaru` | Urutan sama dengan tabel (`created_at` desc, `id` desc) |
| `test_csv_memakai_pemisah_titik_koma_dan_bom_utf8` | Awal berkas `\xEF\xBB\xBF`; header terpecah 12 kolom dengan `;` |
| `test_nomor_antrean_dan_kode_tetap_teks` | `007` tidak menjadi `7`; kode acak tidak berubah format |
| `test_tanggal_dan_jam_terisi_dan_dipaksa_teks` | Tanggal `d/m/y` dan jam `H:i` ada isinya, ditulis `="..."`, dan muat di kolom bawaan Excel |
| `test_nilai_berbahaya_tidak_menjadi_formula` | Nama pelanggan `=1+1` tertulis `'=1+1` |
| `test_bulan_tidak_valid_jatuh_ke_bulan_berjalan` | `?bulan=abc` tetap `200` dan memakai bulan berjalan |
| `test_bulan_tanpa_transaksi_tetap_mengunduh_header` | Hanya baris header, tetap `200` |
| `test_tamu_diarahkan_ke_login_dan_kasir_ditolak` | Guest redirect; kasir `403` |

Test memakai database `kedai_varya_test`, bukan `kedai_varya`. Jangan memakai `assertSee` untuk seluruh isi berkas; baca `streamedContent()` lalu pecah per baris.

### 5.29.5 Catatan teknis dan risiko

- **Urutan route.** `/admin/laporan/export` wajib didaftarkan sebelum `/admin/laporan/{order}`; tambahkan `->whereNumber('order')` sebagai pengaman kedua. Tanpa itu `export` dianggap id order dan menghasilkan `404`.
- **Query sebelum streaming.** Jalankan `$laporan->transaksi($bulan)` di luar callback `streamDownload`. Bila query ada di dalam callback, kegagalan DB terjadi setelah header terkirim dan pengguna menerima berkas rusak tanpa pesan.
- **`fputcsv` PHP 8.4+.** Default parameter `escape` sudah deprecated; selalu tulis `fputcsv($out, $row, ';', '"', '')`.
- **Formula injection.** Prefix `'` hanya untuk sel teks; jangan diterapkan ke kolom angka.
- **Nol depan.** Mengurung dengan tanda kutip tidak cukup; Excel tetap mengubah `007` menjadi `7`. Pakai `="007"` (atau `'007`) dan pastikan nilainya tetap terbaca di Google Sheets.
- **Tanpa `Content-Length`.** Berkas di-stream; jangan menambah header itu agar tidak salah ukuran.
- **Memori.** `transaksi()` memakai `get()`; untuk satu bulan kedai kopi ini aman. Bila kelak puluhan ribu baris, ganti ke `chunkById()` dan tulis per potongan. Yang dihemat `streamDownload` adalah ukuran string keluaran, bukan model Eloquent.
- **Kolom `tipe_pesanan`.** `baris()` belum mengembalikan `tipe_pesanan_label`; menambahkannya aman untuk `config.transactions` karena hanya menambah kunci. Jangan mengambil data dari `config.transactions` di browser — export harus query server.
- **Jangan memakai `waktu_lunas`.** Rentang bulan mengikuti `created_at`, sama dengan laporan dan daftar kasir (F-65).
- **Risiko yang diterima:** CSV tidak menyimpan bold/lebar kolom/warna. Bila owner menuntut tampilan berformat, itu slice `.xlsx` terpisah dengan PhpSpreadsheet dan persetujuan dependency.

### 5.29.6 Di luar scope

PDF, `.xlsx` berformat/multi-sheet, ekspor mingguan/rentang, ringkasan di dalam berkas, pengiriman lewat email/WhatsApp, antrean/background job, riwayat unduhan, dan unggah otomatis ke cloud. Semua itu tidak dikerjakan di E1–E5.

### 5.29.7 Definition of done (setiap slice)

Mengikuti AGENTS §9: acceptance terpenuhi; test terkait lulus; tidak ada `dd()`/`dump()`/data contoh; tidak ada secret; `npm.cmd run build` bila Blade/JS berubah; `php vendor/bin/pint --test` bila PHP berubah; dokumen terkait diperbarui dalam commit yang sama; tidak ada perubahan di luar scope.

### 5.29.8 Keputusan yang menunggu user sebelum E1

Jawab cukup dengan kode opsinya, mis. `D0a, D1b, D2a, D3a, D4a, D5a, D6a, D7a, D8a`. Opsi **(disarankan)** dipakai bila user tidak keberatan.

**Jawaban user (3 Des 2026):** `D0a, D1b, D2a, D3a, D4a, D5a, D6a, D7a, D8a` — semua opsi yang disarankan.

**D0 — Cara memperbarui keputusan lama.**
Latar: F-19 dan O-17 masih FINAL "tunda ke Fase 2", sedangkan PRD AD-03g menyebut PDF/Excel.

- **a.** Ubah baris F-19/O-17 menjadi "dibuka kembali 3 Des 2026: CSV bulanan" + rincian di **F-76** baru; riwayat lama tetap terlihat. **(disarankan)**
- **b.** Biarkan F-19/O-17 apa adanya, tambahkan F-76 yang menyatakan keputusan baru. Riwayat jelas, tetapi dua baris saling bertentangan.
- **c.** Hapus F-19/O-17. Tidak disarankan; menghilangkan jejak keputusan.

**D1 — Urutan slice dan commit.**

- **a.** E1 dokumen terpisah, lalu E2 kode. Paling aman terhadap AGENTS §5; dua commit.
- **b.** Gabung E1+E2 dalam satu commit. **(disarankan)** Lebih efisien; dokumen dan perilaku masuk bersama sesuai AGENTS §7.
- **c.** Kode dulu, dokumen di E5. Tidak disarankan; sempat melanggar keputusan FINAL.

**D2 — Empat gambar seeder yang terhapus di working tree.**
Latar: `unggahan-promo-4O0NMxUNwcdpazF0bCP7g8ya.png`, `unggahan-promo-VsrNg0cQKJpkWvBIfSZQAsU0.jpeg`, `unggahan-promo-rjUCYy9fqVaII8EmUb8hWV4P.jpg`, dan `unggahan-iqMXjn7n4CK62ea73GEplpBy.webp` hilang dari disk, padahal `PelangganASeeder` masih merujuknya.

- **a.** Pulihkan dengan `git restore <path>` sebelum baseline. **(disarankan)** Seeder dan `migrate:fresh --seed` kembali utuh.
- **b.** Biarkan terhapus, sesuaikan `PelangganASeeder` ke berkas baru sebagai slice data terpisah sebelum E1. Pilih ini bila penghapusan memang disengaja dan foto baru sudah diunggah.
- **c.** Abaikan dan jalankan test apa adanya. Tidak disarankan; test promo/foto berisiko gagal karena berkas tidak ada.

**D3 — Berkas untracked `design/menu/`, `design/perlu-perbaikan/`, `docs/DOKUMENTASI-FITUR.md`.**

- **a.** Biarkan dan jangan di-commit di fitur ini. **(disarankan)** Tidak ada hubungannya dengan ekspor.
- **b.** Commit `docs/DOKUMENTASI-FITUR.md` di commit dokumentasi terpisah. Berguna bila berkas itu memang mau disimpan.
- **c.** Hapus. Tidak disarankan tanpa persetujuan; itu pekerjaan user.

**D4 — Cakupan E6 (minggu/rentang).**

- **a.** Tunda sampai E1–E5 selesai dan dievaluasi. **(disarankan)** Fokus dulu pada export bulanan.
- **b.** Lanjutkan E6 segera setelah E5. Butuh perubahan halaman Laporan + ringkasan + PRD baru.
- **c.** Batalkan permanen. Tidak disarankan; kebutuhan mingguan bisa muncul nanti.

**D5 — Ringkasan di dalam berkas CSV.**

- **a.** Tidak ada ringkasan; CSV berupa tabel murni. **(disarankan)** Angka pendapatan tetap dihitung di halaman atau lewat pivot Excel; berkas mudah diproses ulang.
- **b.** Ringkasan di baris atas sebelum header. Mudah dibaca manusia, tetapi merusak format tabel untuk impor/pivot.
- **c.** Ringkasan di bawah setelah satu baris kosong. Kompromi; tetap mengganggu parser dan `SUM` otomatis.

**D6 — Format kode dan nomor antrean.**

- **a.** Paksa teks dengan `="007"`. **(disarankan)** Nol depan dan kode acak tidak berubah; tetap terbaca di Excel dan Google Sheets.
- **b.** Angka biasa (`7`). Lebih mudah dihitung, tetapi nol depan hilang.
- **c.** Apostrof `'007`. Tampil bersih di Excel, tetapi apostrof bisa terlihat di aplikasi lain.

**D7 — Isi kolom metode dan status.**

- **a.** Label Indonesia dari enum (`Lunas`, `Menunggu Pembayaran`, `Tunai`, `QRIS`). **(disarankan)** Ramah owner.
- **b.** Nilai mentah (`lunas`, `menunggu_pembayaran`, `tunai`, `qris`). Ramah mesin, kurang terbaca.

**D8 — Letak tombol Export CSV.**

- **a.** Satu tombol di samping form filter bulan, membawa `bulan` aktif. **(disarankan)** Satu sumber filter, hasil selalu sama dengan tabel.
- **b.** Tombol di header halaman sebagai aksi utama. Lebih menonjol, tetapi tetap harus membawa bulan aktif.
- **c.** Dropdown bulan sendiri di samping tombol. Tidak disarankan; dua filter bisa berbeda dan membingungkan.

### 5.29.9 Hasil pelaksanaan (3 Des 2026)

- **Branch & baseline:** branch `fitur-ekspor-laporan` dipotong dari `main` tip `91d80e2`. Baseline sebenarnya **258 passed (1433 assertions)**, bukan 253/1407 seperti catatan PD9. Empat gambar seeder yang terhapus dipulihkan (D2a); berkas untracked user dibiarkan (D3a).
- **Kode:** `app/Support/LaporanCsv.php` (header + baris + guard teks/kode), `ReportService::baris()` menambah `created_date`/`created_time` dan `tipe_pesanan_label`, `AdminController@exportReports`, route `GET /admin/laporan/export` (`admin.reports.export`, sebelum `{order}`, `{order}` memakai `whereNumber`), dan tombol **Export CSV** di `admin/laporan.blade.php` yang membawa `bulan` aktif.
- **Test:** `tests/Feature/AdminReportExportTest.php` berisi 12 test (unduhan, jumlah baris vs `ReportService`, urutan, BOM/12 kolom, kode/antrean teks, **tanggal dan jam terisi serta dipaksa teks**, formula injection, order batal, bulan tidak valid, bulan kosong, tombol membawa bulan aktif, tamu/kasir). Semua lulus dengan `php artisan test --filter=AdminReportExportTest`.
- **Dokumen:** PRD AD-03g/X-01/Fase 2/§15.2, DECISIONS F-19/F-65/F-76/O-17, ROUTES §2.1/§2.2/§4.15, `admin.md`, `AGENTS.md` §2, `README.md`, `docs/TEST-FITUR.md`, dan file ini.
- **Perbaikan tanggal (3 Des 2026):** QA Excel menunjukkan kolom Tanggal tampil `########`, lalu setelah dipaksa teks masih terpotong karena satu sel `2026-12-03 11:50` (16 karakter) tidak muat di lebar kolom bawaan CSV (8,11). Solusi final: tanggal dan jam dipisah menjadi dua kolom pendek, `d/m/y` (`01/12/26`, 8 karakter) dan `H:i` (`10:00`, 5 karakter), keduanya dipaksa teks lewat `="..."` (method `teksPaksa()` yang juga dipakai Kode/Antrean). Diuji dengan Excel COM: `AutoFit` hanya butuh 7,78 untuk tanggal dan 4,78 untuk jam, jadi keduanya muat tanpa melebarkan kolom. Test regresi `test_tanggal_dan_jam_terisi_dan_dipaksa_teks` ditambahkan.
- **Keterbatasan CSV (3 Des 2026):** CSV tidak menyimpan lebar kolom. Pada lebar bawaan Excel (8,11) kolom Kode (butuh 8,78) dan Pelanggan (butuh 16,11 untuk nama panjang) dapat tampak terpotong. Pengguna dapat memilih semua kolom lalu **AutoFit Column Width**/klik ganda batas kolom. Opsi `.xlsx` berlebar kolom ditunda atas keputusan user (tetap CSV).
- **Sisa pekerjaan E1–E5:** tidak ada. QA Excel desktop dan Google Sheets lolos 3 Des 2026, dan seluruh commit (`8744a6f`, `8fb7862`, `3a81338`) sudah di-merge ke `main` di `706583e`. Yang masih terbuka hanya **E6** (periode minggu/rentang), tetap ditunda (D4a).
- **Verifikasi terakhir (dijalankan ulang 3 Des 2026 saat merapikan file ini):** `php artisan test` → **270 passed (1459 assertions)**; `php vendor/bin/pint --test` → PASS 118 files; `npm.cmd run build` → berhasil; `git diff --check` → bersih. Kolom Tanggal dan Jam sudah diverifikasi terbaca di Excel desktop.

---

## 6. Keputusan yang masih menunggu user

| Topik | Status | Dampak |
|---|---|---|
| `O-16` akun/kredensial Midtrans | OPEN operasional (sandbox sudah diuji end-to-end) | URL ngrok berubah setiap restart; perbarui Notification URL Midtrans. Kredensial produksi belum disiapkan. Lihat `docs/MIDTRANS-SETUP.md`. |
| D1 navigasi Pelanggan A satu halaman | **Selesai** (F-74, S4) | Navbar anchor ke `/#section`, route `/tentang`, `/menu`, `/lokasi` tetap sebagai deep link; scroll-spy di beranda; halaman mandiri tetap aktif sesuai route. |
| D2 katalog beranda 4 item | **Selesai** (F-72) | Pratinjau 4 kartu, ekspansi di klien, `/menu` tetap penuh. |
| D3 periode dashboard | **Selesai** (F-66, S6) | Diputuskan: tambah “Minggu Ini” + query `?periode`, default hari ini, minggu Senin–Minggu; F-66 berubah. |
| D4 urutan promo | **Selesai** (F-63, S7) | Diagnosis: server benar, nilai 5/10 tersimpan dan tampil. Perbaikan: UI posisi vs urutan, default `max(urutan)+1`, dan validasi `urutan` unik; normalisasi 1..N tidak dipakai. |
| Foto Tentang Kami | **Selesai** (F-70) | Kolom `foto_tentang` + endpoint unggah terpisah |
| `409 "menu berubah"` pada checkout/order | **Selesai** (F-71) | Harga acuan wajib di checkout publik; kasir tunai tidak berubah |
| Keranjang Pelanggan B | **Selesai** (F-69) | Tetap di browser sebagai pengecualian resmi F-29 |
| `callbacks.finish` Snap | **Selesai** | Dikirim ke halaman status sebagai fallback |
| Penanda “Terlaris” manual | **Selesai** (F-75) | Kolom `menus.terlaris` + toggle admin; badge di katalog A/B, detail produk, dan kasir. Dashboard tetap menghitung penjualan (judul: “Paling Banyak Terjual”) |
| PD4 reset sandi | **Selesai** (2 Des 2026) | Command `varya:reset-sandi {email}` + `DatabaseSeeder` memakai `firstOrCreate`; seed ulang tidak lagi menimpa sandi akun lama. Detail di §5.28.1 |
| Ekspor laporan CSV | **Selesai** (F-76, 3 Des 2026) | `GET /admin/laporan/export` + tombol Export CSV; semua status ikut, ringkasan tetap hanya lunas; PDF/`.xlsx` tetap Fase 2. Detail di §5.29 |

---

## 7. Catatan lingkungan (penting, sudah pernah menimbulkan masalah)

- **MySQL XAMPP sempat rusak.** 28 Okt 2026 tabel sistem `proxies_priv`/`db`/`event` korup dan server menolak start. Sudah diperbaiki dengan `aria_chk` + membuat ulang `proxies_priv`. Backup ada di `C:\xampp\mysql\_perbaikan_20261028` (boleh dihapus setelah yakin).
- **MySQL kadang mati sendiri.** Selalu cek `Test-NetConnection 127.0.0.1 -Port 3306` sebelum menyimpulkan ada bug kode. Kalau mati, nyalakan lewat XAMPP Control Panel atau `C:\xampp\mysql\bin\mysqld.exe --defaults-file=C:\xampp\mysql\bin\my.ini --standalone`.
- **Jangan `migrate:fresh` di `kedai_varya`.** Database itu berisi data uji user. Test memakai `kedai_varya_test`.
- **Dump dulu sebelum operasi destruktif** (`migrate:fresh`, `migrate:refresh`, `db:wipe`, `db:seed` yang menimpa data, atau `php artisan test` yang menghapus isi `kedai_varya_test`). Perintah dump dan pulihkan ada di §7.1. `storage/app/` di-ignore git, jadi dump **tidak** ikut commit — salin ke luar proyek setelah dibuat.
- **Kredensial Midtrans:** `.env` sudah berisi placeholder `MIDTRANS_*` kosong. Isi dengan kredensial sandbox dari akun Midtrans. Jangan menaruh nilainya di `.env.example`, dokumentasi, JS, atau commit. Tanpa `MIDTRANS_SERVER_KEY`/`MIDTRANS_CLIENT_KEY`, checkout dan bayar lagi menjawab `503`; tanpa `MIDTRANS_SERVER_KEY`, webhook menjawab `500`.
- **Tunnel:** gunakan **ngrok** (`ngrok http 127.0.0.1:8000`, bukan `8000` saja — IPv6 `localhost` menyebabkan `502`). URL gratis berubah setiap restart; perbarui Notification URL di dashboard Midtrans. Panduan lengkap: `docs/MIDTRANS-SETUP.md`.
- **ngrok 30 Okt 2026:** paket winget masih 3.3.1 dan ditolak (`ERR_NGROK_121`, minimal 3.28.0). Sudah di-`ngrok update` ke **3.39.13**. Defender memblokir binary baru sebagai `Trojan:Win32/Kepavll!rfn` (false positive); sudah ditambahkan exclusion path paket + process `ngrok.exe` + allow ThreatID `2147939874`. Bila ngrok diblokir lagi setelah update, ulangi langkah di `docs/MIDTRANS-SETUP.md` §4.2.
- **PHP cURL CA 31 Okt 2026:** checkout Snap sempat gagal `cURL error 60 ... unable to get local issuer certificate` karena `curl.cainfo`/`openssl.cafile` kosong. Sudah dipasang `C:\php-8.5.9-Win32-vs17-x64\extras\ssl\cacert.pem` dan diisi di `php.ini`. **Restart `php artisan serve` setelah mengubah `php.ini`.**
- **Checkout gagal setelah order dibuat:** order tetap `menunggu_pembayaran` dan keranjang browser sudah dihapus, sehingga klik berikutnya berbunyi “keranjang masih kosong”. Perbaiki penyebab Snap lalu buat order baru; order gagal lama dapat dibatalkan lewat kasir atau dicoba bayar lagi dari halaman status.
- **Windows/PowerShell:** `npm.ps1` diblokir Execution Policy — pakai `npm.cmd`. `git add -A` tidak aman di mesin ini; daftarkan file satu per satu.
- **`public/build` masuk `.gitignore`.** Setelah mengubah JS/CSS, jalankan `npm.cmd run build`; jangan commit hasil build.
- **Jangan commit/push.** User yang melakukan commit dan push. Agent berhenti setelah melaporkan dan memberi perintah commit.

### 7.1 Backup dan pulihkan database (prosedur P1, 2 Des 2026)

Selalu lakukan ini **sebelum** `migrate:fresh`/`db:wipe`, sebelum `db:seed` di `kedai_varya`, dan sebelum mengeksperimen dengan data. Simpan hasilnya di `storage/app/` (sudah di-ignore git) lalu salin ke luar proyek; tanpa dump, data hilang permanen — itulah yang terjadi pada 1 Des 2026.

```bash
# 1. Dump (sandi ditanyakan interaktif, tidak tersimpan di berkas)
"/c/xampp/mysql/bin/mysqldump.exe" -h 127.0.0.1 -u <user> -p \
  --single-transaction --quick --no-tablespaces --default-character-set=utf8mb4 \
  --result-file=storage/app/kedai_varya-$(date +%Y%m%d-%H%M).sql kedai_varya

# ulangi untuk database test bila perlu
"/c/xampp/mysql/bin/mysqldump.exe" -h 127.0.0.1 -u <user> -p \
  --single-transaction --quick --no-tablespaces --default-character-set=utf8mb4 \
  --result-file=storage/app/kedai_varya_test-$(date +%Y%m%d-%H%M).sql kedai_varya_test

# 2. Pulihkan (dump dibuat tanpa CREATE DATABASE, jadi buat DB kosong dulu bila perlu)
"/c/xampp/mysql/bin/mysql.exe" -h 127.0.0.1 -u <user> -p -e "CREATE DATABASE IF NOT EXISTS kedai_varya CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
"/c/xampp/mysql/bin/mysql.exe" -h 127.0.0.1 -u <user> -p kedai_varya < storage/app/kedai_varya-YYYYmmdd-HHMM.sql

# 3. Verifikasi angka penting setelah pulih
php artisan tinker --execute="echo json_encode(['menus'=>App\\Models\\Menu::withTrashed()->count(),'promos'=>App\\Models\\Promo::count(),'orders'=>App\\Models\\Order::count()]);"
```

Tanggal di nama berkas memakai waktu lokal mesin, bukan `Asia/Jakarta`. `-u <user>` diganti user MySQL di `.env`; jangan menulis sandi di baris perintah atau di dokumen.

**Hasil P1:** `storage/app/kedai_varya-20261202-091121.sql` (28 KB) dan `storage/app/kedai_varya_test-20261202-091121.sql` (23 KB). Diuji pulihkan ke `kedai_varya_restore`: `menus=12`, `categories=3`, `promos=3` (ketiganya `images/promos/...`), `store_settings=1` dengan `foto_tentang='images/toko/unggahan-iqMXjn7n4CK62ea73GEplpBy.webp'`, `store_hours=7`, `users=2`, `orders=0` — identik dengan `kedai_varya`. Database uji lalu dihapus (`SHOW DATABASES` bersih).

---

## 8. Aturan singkat untuk sesi baru

1. Baca `AGENTS.md`, `PRD.md`, `docs/DECISIONS.md`, `docs/ROUTES.md`, `docs/DATABASE.md`.
2. Verifikasi baseline: `git log -1` dan `php artisan test` harus hijau sebelum menulis kode (saat file ini ditulis 3 Des 2026: 270 passed / 1459 assertions).
3. Potong branch baru dari ujung terbaru (`main`), bukan dari branch lama.
4. Kerjakan satu slice kecil; jangan mengerjakan seluruh backend sekaligus.
5. Tanpa dependency baru tanpa persetujuan user. Tanpa `localStorage` untuk data nyata selain keranjang tamu Pelanggan B (F-69). Tanpa simulasi pembayaran.
6. Setelah selesai: `php artisan test`, `php vendor/bin/pint --test`, `npm.cmd run build`, lalu perbarui `AGENTS.md`, `docs/ROUTES.md`, `docs/DECISIONS.md`, `docs/DATABASE.md` bila perlu, dan **file ini**.

---

## 9. Prompt siap tempel

```text
Lanjutkan proyek Kedai Kopi Varya. Mulai dengan membaca docs/HANDOFF.md,
lalu AGENTS.md, PRD.md, docs/DECISIONS.md, docs/ROUTES.md, docs/DATABASE.md.

Verifikasi baseline dulu: git log -1 dan php artisan test (harus hijau;
saat file ini ditulis 270 passed / 1459 assertions).
Kalau MySQL mati, nyalakan XAMPP dulu sebelum menyimpulkan ada bug kode.

Kerjakan slice berikutnya yang tertulis di docs/HANDOFF.md (§5.x terbaru),
dipotong dari branch terbaru. Ikuti pola yang sudah ada: FormRequest, Service,
API Resource, DB::transaction + lockForUpdate, enum, named route.

Jangan menambah dependency apa pun. Kredensial Midtrans hanya dari .env.
Jangan commit/push — saya yang commit. Berhenti dan tanya jika perlu
mengubah skema, menambah package, atau ada keputusan OPEN.
Perbarui dokumen dan docs/HANDOFF.md di akhir pekerjaan.
```
Prompt saya :
Mulai dengan membaca docs/HANDOFF.md, AGENTS.md, PRD.md, docs/DECISIONS.md, docs/ROUTES.md, docs/DATABASE.md, docs/PLAN-PERBAIKAN-TEST-FITUR, docs/TEST-FITUR. Dengan mempertimbangkan kenyaman user dalam menggunakan website saya, saya menemukan beberapa hal yang perlu diperbaiki dalam tampilan front end. Pertama dalam hal ukuran dan warna untuk font, ada beberapa yang ukuran font sangat kecil sehingga mempersulit user dalam membaca fitur atau informasi tersebut, dan juga banyak font yang berwarna abu-abu dan sangat samar sehingga hal tersebut juga sangat menyebabkan pengalaman kurang baik bagi user. Kedua banner pada halaman pelanggan, pada desain ui saya label promo pada slide pertama jaraknya terlalu jauh dari judul, kemudian pada deskripsi seharusnya bukan hanya tulisan saja, seharusnya ada background berwarna hijau pada deskripsi tersebut. Ketiga login, background pada halaman login ada garis garis berwarna hijau yang dapat mengganggu kenyamanan user, namun disisi lain jika tidak ada garis berwarna hijau tersebut maka tampilan untuk halaman login akan sangat sepi dan simpel. Keempat rencana penambahan fitur, saya baru menyadari bahwa di website saya belum ada fitur untuk menu terlaris, saya ingin menambah fitur tersebut yang bisa di isi pada halaman admin dan akan muncul pada halaman pelanggan, jadi ketika admin klik "Terlaris" pada menu tertentu maka akan ada icon bintang atau tulisan "Terlaris"(seperti saat menu habis) yang muncul pada halaman pelanggan. Sekarang saya ingin kamu memberikan sebuah planning atau rencana perbaikan dari hal hal yang perlu diperbaiki berdasarkan yang sudah saya katakan diatas, setelah saya menyetujui rencana perbaikan yang kamu buat maka akan saya berikan arahan selanjutnya dari saya.

Prompt saya 2:
Mulai dengan membaca docs/HANDOFF.md, AGENTS.md, PRD.md, docs/DECISIONS.md, docs/ROUTES.md, docs/DATABASE.md, docs/PLAN-PERBAIKAN-TEST-FITUR, docs/TEST-FITUR. Setelah itu berikut ini adalah rencana revisi yang ada pada website saya :
1. ganti "pesanan masuk terbaru" jadi "grafik penjualan" pada bagian admin yang dapat berubah juga ketika klik ringkasan untuk hari ini, minggu ini, dan bulan ini. data pada grafik diambil berdasarkan total pendapatan dan total pesanan, jadi ketika grafik diklik maka akan memunculkan total pendapatan dan total pesanan.
2. "paling banyak terjual" dijadikan 4 card disebelah "daftar aktif menu" yang dijadikan animasi slide otomatis yang menginformasikandata berdasarkan pada "paling banyak terjual"
3. perbesar font yang masih terlalu kecil pada bagian kasir dan admin
4. pada kelola menu admin, saya ingin agar tidak ada tombol terlaris disamping "status stok" (dihilangkan), jadi untuk menandakan bahwa menu tersebut adalah menu terlaris harus klik ubah pada "aksi admin" lalu pada atribut penjualan klik tandai sebagai terlaris
5. harus ada peringatan pada halaman kasir ketika ingin mengosongkan keranjang seperti pada admin ketika ingin menghapus menu
6. pada semua hal yang bisa diklik, cursor harus diganti jadi yang sudah ada sekarang(tangan yang menunjuk)

setelah kamu membaca revisi saya, saya ingin kamu membuat rencana pengerjaan yang akan dilakukan untuk mengerjakan revisi tersebut, saya ingin agar rencana yang kamu buat itu dibagi menjadi beberapa slice(satu slice satu pekerjaan), jika sudah selesai membuatkan rencana pengerjaan selesai maka akan saya berikan arahan selanjutnya atau persetujuan untuk proses pengerjaan, berikan saran ke saya apa yang paling relevan untuk dikerjakan terlebih dahulu atau selanjutnya .

Prompt saya 3:
sebelum lanjut ke slice berikutnya saya akan jelaskan dengan lebih rinci dan jelas, jadi yang saya inginkan adalah "Paling Banyak Terjual" dibuat agar menjadi card ke empat disamping "Daftar menu aktif", di card ke empat untuk "Paling Banyak Terjual" isinya ada tulisan menu apa yang paling banyak terjual dan terjual berapa kali tanpa gambar, jadi untuk animasi slidenya hanya ada nama menu yang paling banyak terjual dan juga menu tersebut terjual berapa banyak, untuk datanya saya ingin agar datanya mengikuti data "Paling Banyak Terjual" saat ini, jadinya animasi yang ada hanya ada pergantian nama menu dan berapa kali terjual saja, untuk waktunya saya ingin agar tulisan tersebut otomatis pindah slide setiap 2 detik, lalu grafiknya saya ingin dibuat full mengisi tempat "Paling Banyak Terjual" karena bagian "Paling Banyak Terjual" sudah dijadikan card ke empat.

Prompt saya 4:
jadi website saya ini sudah dilakukan deployment namun setelah saya cek lagi ada detail kecil yang perlu dibetulkan, jadi ini adalah hal yang perlu dibetulkan:
1. tahun "SEJAK. 2024" pada beranda, tentang kami, dan footer diganti dengan tahun 2026 (sesuai dengan tahun buka kedai ini)
2. kapsul hijau jam buka pada banner pelanggan dibuat agar otomatis sesuai dengan jam buka yang sudah diatur di informasi toko halaman admin
3. daftar menu belum sesuai dengan nama pada daftar menu yang sudah dikasih
4. input pada kata sandi agar ada tombol mata agar dapat melihat sandi yang diketik
5. membetulkan sandi (kalau bisa), password pada website saya setelah dilakukan deployment jadi berubah tidak sesuai dengan website yang sudah saya buat
6. button "ingat saya" pada halaman login sepertinya belum berfungsi apapun(harus diperbaiki)

Prompt saya 5:
jadi website saya ini sudah saya deploy namun setelah deploy saya menemukan beberapa hal yang harus diperbaiki, dalam proses perbaikan saya melakukan kesalahan dengan menjalankan php artisan migrate fresh, sekarang saya sudah memperbaikinya yang saya letakkan didalam branch perbaikan db pasca fresh, setelah melakukan perbaikan ini saya ingin melanjutkan rencana awal untuk melakukan perbaikan pada website saya, ketika akan melanjutkan saya ingin agar dijelaskan dulu terkait branchnya mau dibuat seperti apa, berikut adalah hal yang ingin saya perbaiki:
1. tahun "SEJAK. 2024" pada beranda, tentang kami, dan footer diganti dengan tahun 2026 (sesuai dengan tahun buka kedai ini)
2. kapsul hijau jam buka dibuat agar otomatis sesuai dengan jam buka yang sudah diatur di informasi toko halaman admin
3. halaman menu sudah sesuai dengan nama pada daftar menu yang sudah dikasih (tidak seberapa urgent dan bisa saya input manual lewat halaman admin)
4. input pada kata sandi dibuat agar ada tombol mata agar dapat melihat sandi yang diketik
5. membetulkan sandi (kalau bisa), setelah  melakukan deployment password saya ganti dengan sendirinya secara acak (hash) dan saya ingin membetulkan hal itu dalam segi kodenya
6. saya ingin diberikan penjelasan untuk checkbox "ingat saya" ketika diklik maka apa bedanya dengan tidak diklik
7. saya juga ingin memperbaiki pada halaman admin dan kasir agar lebih responsive terhadap mobile (mobile friendly), kamu bisa memberikan saran untuk saya

selanjutnya yang perlu kamu lakukan sekarang adalah membuat rencana pengerjaan yang diletakkan di docs/HANDOFF.md dan rencana pengerjaan tersebut dibuat perslice, kamu boleh tanyakan hal yang ingin kamu tanyakan, kamu boleh menanyakan list hal yang perlu diperbaiki jika ada hal yang belum jelas, untuk rencana pengerjaannya saya ingin agar kamu membuatnya agar efektif dan efisien.
---

## 10. Riwayat slice

| Tanggal | Branch | Commit | Ringkasan |
|---|---|---|---|
| 27 Okt 2026 | `login` | `896168e` | Auth manual, role, rate limit |
| 27 Okt 2026 | `database` | `33bada8` | Skema transaksi |
| 27 Okt 2026 | `database` | `7a3b362` | Model + enum status |
| 27 Okt 2026 | `kasir-backend` | `726a293` | Order tunai + nomor antrean |
| 27 Okt 2026 | `kasir-backend` | `6fb3d72` | UI Buat Pesanan → `POST /kasir/pesanan` |
| 28 Okt 2026 | `kasir-backend` | `5acfd5c` | Pesanan Masuk dari DB + ubah status |
| 28 Okt 2026 | `kasir-backend` | `a892855` | Ketersediaan menu via `PATCH` |
| 29 Okt 2026 | `kasir-backend` | `b1cbb96` | Polling Pesanan Masuk |
| 29 Okt 2026 | `kasir-backend` | `a491b1c` | Dokumentasi HANDOFF |
| 29 Okt 2026 | `qris-checkout` | `450036c` | Checkout QRIS + Snap + `throttle:checkout` |
| 30-31 Okt 2026 | `qris-webhook` | `a9d04ab` | Webhook Midtrans, popup Snap, halaman status/tiket, polling, bayar lagi |
| 1 Nov 2026 | `kasir-qris-ops` | `2fb738f` | Pembatalan QRIS + Cek Status kasir |
| 1 Nov 2026 | `auto-expire-reconcile` | `28e78ff` | Rekonsiliasi terjadwal + penutupan otomatis 24 jam |
| 1 Nov 2026 | `kasir-cancel-snap-session` + `admin-menu-crud` | `6a8cb0d` | Pembatalan QRIS lewat sesi Snap + CRUD menu admin + unggah foto + ketersediaan |
| 1 Nov 2026 | `admin-promo-crud` | `cd07b7a` | CRUD promosi admin + unggah gambar + status aktif |
| 2 Nov 2026 | `admin-store-settings` | `5acfb66` | Informasi Toko: profil `store_settings` + jam `store_hours` 7 hari |
| 3 Nov 2026 | `admin-reports` | `f212512` | Laporan Transaksi dari DB: filter bulan, ringkasan hanya lunas, rincian snapshot item |
| 3 Nov 2026 | `admin-dashboard` | `5a406c4` | Dashboard dari DB: ringkasan, menu terlaris, 10 transaksi terbaru |
| 3 Nov 2026 | `kasir-pesanan-detail` | `9e7dfc0` | Detail pesanan kasir dari DB untuk dialog Pesanan Masuk |
| 3 Nov 2026 | `docs-readme` | `0af5014` | README proyek, template `MIDTRANS_*`, catatan SQLite |
| 4 Nov 2026 | `keputusan-tertunda` | `aae928d` | Kebijakan keranjang (dokumen), foto Tentang Kami + `foto_tentang`, `409` harga checkout, hapus `database/database.sqlite` |
| 6 Nov 2026 | `perbaikan-s2-jam-operasional` | `ce5fa3a` | Perbaikan test: `tearDown()` admin tidak lagi menghapus unggahan asli |
| 6 Nov 2026 | `perbaikan-s2-jam-operasional` | `c5387f4` | S1 foto Tentang Kami + S2 jam operasional lewat dropdown jam/menit |
| 7 Nov 2026 | `perbaikan-s3-katalog-beranda` | `dec88cf` | S3 pratinjau katalog 4 menu + tombol “Lihat Semua Menu” di beranda A/B, tata letak 4 kolom terpusat, kelompok filter publik (F-72/F-73) |
| 7 Nov 2026 | `perbaikan-s3-katalog-beranda` | `83554b7` | Kategori database lima → tiga baris (Kopi, Bukan Kopi, Makanan & Camilan), migration data + seeder + admin/kasir + test |
| 7 Nov 2026 | `perbaikan-s4-navbar-beranda` | `76536ca` | S4 navigasi beranda satu halaman dengan anchor + scroll-spy (F-74) |
| 8 Nov 2026 | `perbaikan-s5-pil-aktif-pelanggan-b` | `3d1a812` | S5 pil aktif Pelanggan B + responsive navbar A mengikuti B |
| 8 Nov 2026 | `perbaikan-s6-periode-dashboard` | `9cfe908` | S6 dashboard tiga periode: Hari Ini/Minggu Ini/Bulan Ini (F-66) |
| 8 Nov 2026 | `perbaikan-s7-urutan-promo` | `483770c` | S7 urutan promo 5+: diagnosis, UI posisi/urutan, validasi unik, default `max+1` (F-63) |
| 8 Nov 2026 | `perbaikan-s8-regression-dokumen` | `ad1e377` | S8 regression final, status temuan, dan dokumentasi rilis (di-merge ke `main` lewat PR #1) |
| 10 Nov 2026 | `perbaikan-ui-terlaris` | `34d5035` | T1 tipografi/kontras, T2 banner promo, T3 latar login, T4 penanda Terlaris manual + badge (F-75) |
| 11 Nov 2026 | `perbaikan-ui-terlaris` | `34d5035` | T5–T8 revisi tampilan: banner tidak samar, label “Wajib Coba! 🔥” berjarak, Tentang Kami landscape ukuran semula, `.about-shadow` keras kanan-bawah, indikator slide selalu hijau |
| 12 Nov 2026 | `perbaikan-revisi-ui-r3-r6` | `18b21c6` | R5 konfirmasi kosongkan keranjang kasir, R4 penanda Terlaris hanya lewat form (kolom/tombol/endpoint dihapus), R6 cursor pointer global, R3 font kasir/admin naik ke lantai 12px |
| 12 Nov 2026 | `perbaikan-r1-grafik-penjualan` | `c59c566` | R1 grafik penjualan menggantikan tabel Pesanan Masuk Terbaru |
| 12 Nov 2026 | `perbaikan-r2-kartu-terlaris` | `a646e37` | R2 kartu “Paling Banyak Terjual” menjadi kartu keempat tanpa gambar, bergilir 2 detik, grafik lebar penuh |
| 12 Nov 2026 | `perbaikan-r1-grafik-garis` | `b398806` | Revisi R1: grafik batang diganti grafik garis SVG dengan area plot 300px/360px |
| 2 Des 2026 | `perbaikan-db-pasca-fresh` | `94af792` | P1: prosedur dump/pulihkan database sebelum operasi destruktif (HANDOFF §7.1, `AGENTS.md` §11) |
| 2 Des 2026 | `perbaikan-db-pasca-fresh` | `c9adca1` | P2: seeder memakai foto promo + foto Tentang Kami yang dilacak git |
| 2 Des 2026 | `perbaikan-db-pasca-fresh` | `d3149f2` | P3 + P4: tanggal promo relatif terhadap `now('Asia/Jakarta')` + regresi/dokumen |
| 2 Des 2026 | `perbaikan-db-pasca-fresh` | `e619408` | P5: hapus 7 berkas gambar yatim setelah dipastikan duplikat/tidak dirujuk |
| 3 Des 2026 | `fitur-ekspor-laporan` | `8744a6f` | E1–E4: ekspor laporan CSV bulanan (F-76) + tombol Export CSV + 12 test + dokumen |
| 3 Des 2026 | `fitur-ekspor-laporan` | `8fb7862` | Perbaikan kolom Tanggal/Jam ekspor (Tanggal `d/m/y` + Jam `H:i`, dipaksa teks) + test regresi + sinkronisasi PRD/DECISIONS/ROUTES |
| 3 Des 2026 | `fitur-ekspor-laporan` | `3a81338` | Handoff: status commit ekspor CSV, tumpukan branch, dan pembersihan catatan basi |
| 3 Des 2026 | `main` | `706583e` | Merge `fitur-ekspor-laporan` ke `main` (E1–E5 ekspor CSV bulanan); branch fitur dipertahankan user di `3a81338` |

---

## 11. Cara memperbarui file ini

Perbarui di commit yang sama dengan perubahan perilaku:

- Ganti **Terakhir diperbarui** dan hash commit.
- Perbarui tabel status dan daftar route jika ada yang berubah.
- Pindahkan slice yang selesai dari §5 ke §10.
- Tulis slice berikutnya di §5 beserta acceptance criteria.
