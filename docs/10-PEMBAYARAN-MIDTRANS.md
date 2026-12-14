# Pembayaran Midtrans (Snap) + Library + Claim game gratis

## Alur
```
Cart -> /checkout/payment (pilih metode) -> /checkout/review -> POST /checkout
     -> order PENDING + Snap token -> /checkout/status (popup Midtrans)
     -> Midtrans memberi tahu server kita (webhook) -> PAID atau FAILED
```
- **PAID** (`settlement`, atau `capture` + fraud `accept`): status order `paid`, `paid_at` diisi, game masuk tabel `libraries`
  (tampil di Koleksi dan menu Library admin), keranjang + wishlist untuk game itu dibersihkan.
- **FAILED** (`deny`, `cancel`, `expire`, `failure`, atau dibatalkan pembeli, atau pending > 2 jam):
  status order `failed`, game TIDAK masuk library, keranjang tetap utuh supaya bisa dicoba lagi.
- **REFUNDED** (`refund`, `chargeback`): status `refunded`, game dari order itu dicabut dari library.
- **Game gratis**: tombol **Claim** (halaman game + banner). Dibuat order `paid` senilai 0 (`payment_method = free`) +
  baris library. Game gratis tidak bisa masuk keranjang.
- **Koleksi / kepemilikan** = isi tabel `libraries`. Satu-satunya yang mengisi: `OrderFulfillment::markPaid` dan `claimFree`.
- **Riwayat transaksi** (Profil): satu kartu per order (nomor, tanggal, metode, daftar game + harga, total, status),
  bisa "Pay now" / "Cancel" untuk yang pending.

## File penting
| File | Fungsi |
|---|---|
| `app/Services/MidtransService.php` | Snap token, cek status, verifikasi signature, terjemah status Midtrans -> order |
| `app/Services/OrderFulfillment.php` | Satu-satunya pengubah status order + isi/cabut library (idempotent, dalam DB transaction) |
| `app/Http/Controllers/CheckoutController.php` | payment, review, store, status, sync (JSON), cancel |
| `app/Http/Controllers/MidtransWebhookController.php` | `POST /midtrans/notification` (publik, diverifikasi signature, bebas CSRF) |
| `app/Http/Controllers/LibraryController.php` | Koleksi dari `libraries` + `claim` |
| migration `2026_12_01_000000_*` | kolom orders: `payment_ref`, `snap_token`, `paid_at` |
| migration `2026_12_01_000001_*` | mengisi `libraries` dari order paid yang sudah ada |
| `tests/Feature/PaymentFlowTest.php` | uji sukses/gagal/duplikat/refund/claim tanpa menghubungi Midtrans |

## Pemasangan
1. `composer require midtrans/midtrans-php:^2.6` (memperbarui composer.json + lock)
2. Tambahkan ke `.env` (JANGAN di-commit):
   ```
   MIDTRANS_SERVER_KEY=...
   MIDTRANS_CLIENT_KEY=...
   MIDTRANS_IS_PRODUCTION=false
   MIDTRANS_VERIFY_SSL=false
   ```
3. `php artisan migrate`
4. `php artisan view:clear` lalu `npm run dev` (atau `npm run build`)
5. `php artisan test --filter=PaymentFlowTest`

## Uji di lokal
**Tanpa webhook** (cukup untuk kartu / e-wallet yang langsung selesai): bayar di popup, halaman status mengecek ke
Midtrans sendiri (saat dimuat dan tiap 5 detik), jadi order tetap menjadi paid.

**Dengan webhook** (wajib untuk jalur yang andal, mis. QRIS / Virtual Account yang dibayar belakangan atau tab sudah ditutup):
1. Jalankan situs: `php artisan serve`
2. Buka terowongan publik: `ngrok http 8000` (atau `cloudflared tunnel --url http://localhost:8000`)
3. Dashboard Midtrans (Sandbox) > Settings > Configuration > **Payment Notification URL**:
   `https://<alamat-ngrok>/midtrans/notification`
4. Bayar lewat simulator Midtrans (menu "Simulator" di dashboard sandbox untuk QRIS / VA / GoPay).

**Skenario yang perlu dicoba**
1. Bayar sukses -> status PAID, game ada di Koleksi dan di Library admin.
2. Tutup popup lalu "Cancel order" -> FAILED, game tidak masuk library, keranjang utuh.
3. Pilih Virtual Account lalu biarkan kedaluwarsa (atau Expire lewat simulator) -> FAILED.
4. Kartu uji Midtrans: ada nomor kartu uji untuk sukses dan untuk ditolak (deny) di dokumentasi Midtrans "Sandbox test cards"; pakai itu.
5. Klik Claim di game gratis -> masuk Koleksi + muncul di riwayat transaksi sebagai "Free".

## Hasil audit integrasi awal (branch payment-gateway)
Yang sudah benar: pemakaian midtrans-php dan Snap popup, penyimpanan ref di session, cek status ke Midtrans saat kembali.
Yang kurang (sudah diperbaiki di sini):
1. Tidak ada webhook: pembayaran yang selesai setelah tab ditutup tidak pernah tercatat.
2. Gagal/batal/kedaluwarsa tidak mengubah apa pun: order menggantung `pending` selamanya.
3. Tabel `libraries` tidak pernah diisi: game tidak masuk Library di admin.
4. Keranjang dikosongkan sebelum bayar: bila gagal, isi keranjang hilang.
5. `payment_ref`/token hanya di session: hilang bila session habis, order pending tidak bisa dilanjutkan.
6. `capture` kartu kredit tidak memeriksa `fraud_status`.
7. Harga item (price_at_purchase) tidak memakai rumus yang sama dengan total -> `gross_amount` dan `item_details` bisa tidak sama.
8. Game gratis (total 0) ditolak Midtrans: sekarang lewat Claim.
9. Tidak ada pengecekan game yang sudah dimiliki saat checkout; order dobel bila tombol ditekan berulang.

## Keamanan
- `MIDTRANS_SERVER_KEY` adalah rahasia. Jangan commit `.env`. Kunci sandbox yang sempat dibagikan lewat chat sebaiknya
  di-generate ulang di dashboard bila repository bersifat publik.
- Webhook menolak signature yang salah (403) dan nominal yang tidak cocok dengan order.
- `MIDTRANS_VERIFY_SSL=false` hanya berlaku di sandbox (untuk Windows tanpa CA bundle). Di production SSL selalu diverifikasi.
