# RIWAYAT DISKUSI: Game Store (Laravel)

Terakhir diperbarui: Senin, 30 Nov 2026 (setelah pekerjaan pembayaran Midtrans)
Aturan: file ini diperbarui SETIAP selesai satu permintaan, dan wajib diperbarui lebih dulu sebelum konteks percakapan hampir penuh.

## Konteks proyek
- Laravel 13 / PHP 8.5, Blade components, Tailwind v4, Vite. DB user: MySQL (phpMyAdmin). DB teman: SQLite (migrate + seed).
- Folder: `game_store-backup` (milik user), working copy saya: `game_store-warna-baru`.
- Cara kerja yang disukai user: dipandu langkah demi langkah (file, baris, sebelum/sesudah, kadang isi file penuh) supaya diedit sendiri, bahasa Indonesia.
- Setelah ubah Blade: `php artisan view:clear`. Setelah ubah JS/CSS/font: `npm run dev` lalu Ctrl+F5.

## Arsitektur singkat
- JS modul di `resources/js/modules/*.js`, didaftarkan di `resources/js/app.js` (`register('nama', fn)`), dipakai lewat `data-js="nama"`.
- Modul: game-tip, header-scroll, hero-video, carousel, tabs, gallery, scroller, ticker, tag-filter.
- Token warna di `resources/css/theme.css` (accent pink, accent-2 purple, buy green, deep, header-top, header-nav, panel, line, fg, muted, star).
- Font: heading/menu `font-display` = Pixelify Sans; body saat ini `font-sansation` (user memakai Sansation, ada paket Orbitron variable terpasang tapi ditimpa Sansation di theme.css).
- Ikon: komponen `<x-ui.icon name="..." />` (Google Material Symbols inline SVG).
- Card: `components/game/card.blade.php` (capsule dan tag-card hanya pembungkus), `poster.blade.php` (khusus tag-duo, gambar saja + tombol harga).

## Yang sudah selesai (urut kira-kira kronologis)
1. Tooltip video hover (`preview_video_path`, video per game).
2. Card gaya Steam: tombol harga di bawah card, halaman Koleksi = tombol "Download".
3. Sudut kotak, warna tombol harga `bg-header-top`.
4. Profil: edit profil (username + avatar), halaman Detail Akun/Keamanan (email tersensor, ganti sandi wajib sandi lama benar). Verifikasi email dibuat lalu dihapus atas permintaan user.
5. Dropdown akun di navbar; menu "Profil" diganti username saat login; Koleksi/Wishlist dihapus dari dropdown.
6. Pencarian lanjutan: multi kategori + tag, chip tri-state (termasuk/kecualikan), cocok salah satu/semua (lintas kategori+tag), rating minimum, urut populer/rating. JS: `tag-filter.js`.
7. Data seed untuk teman (SQLite): `store:export` + `StoreDataSeeder`.
8. Review: bisa diedit dan dihapus.
9. Font: Block Craft dicoba, user memilih Pixelify Sans untuk heading/menu.
10. Judul game di card (clamp 2 baris), placeholder teks diperbaiki.
11. Ikon Google Material sebagai komponen Blade; panah carousel putih + drop-shadow.
12. Panah kategori mirip banner; label tile `bg-fg/75 backdrop-blur-sm`.
13. Loop mulus banner (`carousel.js`: 2 klon tiap ujung + matikan transisi saat loncat) dan kategori (`scroller.js`: 3 set, recenter diam-diam). Zip: `game_store-loop.zip`.

## Status per 30 Nov 2026
- Card user sudah punya ikon download (SVG sendiri) dan font body sudah Sansation (pilihan user). Permintaan Orbitron sebelumnya praktis sudah digantikan keputusannya sendiri. Tidak ada tindakan wajib.

## Hasil review struktur frontend (30 Nov 2026, atas permintaan user)
- Struktur umum bagus: komponen Blade kecil, token warna terpusat, JS modular. Tidak ada komponen yang tak terpakai.
- TEMUAN BUG: `--shadow-elev`, `--shadow-glow-pink`, `--shadow-glow-purple` dipakai di ~16 tempat tetapi TIDAK didefinisikan di theme.css, jadi bayangan tidak muncul.
- TEMUAN BUG: `--radius-md: 16 px;` (spasi) tidak valid, jadi semua `rounded-md` (card, panel) sebenarnya persegi.
- `--color-background` di base.css tidak ada (tidak berbahaya, body pakai bg-base).
- Duplikat: pola `rounded-md border border-line bg-panel shadow-elev backdrop-blur-md` ada di card, list-row, panel (bisa pakai `<x-ui.panel>`); `capsule` dan `tag-card` hanya pembungkus card (3 + 1 pemakaian) dan bisa dihapus.
- Token warna: dasar (semidark, cream, purple, pink, green) tak dipakai langsung di Blade (0x), semantik dipakai; `panel-2`, `header-top/nav`, `buy` jarang dipakai; ada duplikat nilai (`deep` = `header-nav` = #222831).
- `welcome.blade.php` (223 baris, bawaan Laravel) dan route preview.php kemungkinan tak terpakai.
- `font-sansation` adalah nama token yang menyesatkan (isinya bisa font apa saja); saran ganti nama jadi `font-sans`.

## Keputusan desain token warna (30 Nov 2026)
- User paham: token peran (accent, buy, ...) hanya alias palet; boleh dihapus dan pakai nama palet langsung (bg-purple) bila tak peduli ganti tema. `@theme inline` hanya perlu untuk token yang merujuk var().
- Langkah 1 (user sudah lakukan): `--drop-shadow-arrow` token, `--radius-md` jadi 16px (saya sarankan 0px jika ingin kotak), tambah `--shadow-elev/glow-*` (belum terlihat di screenshot user).
- Audit pemakaian token salah tempat: buy dipakai utk hover judul banner/Download/keranjang/badge diskon; header-top utk tombol harga; header-nav utk banner profil/bar akun/tag-duo; star utk status pending; accent-2 utk hover judul+fokus input; deep utk input/popover/teks di tombol.
- Usulan 13 token peran baru dari palet (black, slate, gold ditambah ke palet): title-hover, hero-hover, cart, owned, discount, price-btn, section, warning, field, focus, on-accent, error-text, popover. Menunggu keputusan user (opsi: saya terapkan di salinan dan kirim zip).

## Perapian tone & peran warna (30 Nov 2026, SUDAH DITERAPKAN lewat skrip)
- Skrip `terapkan_rapi.py` (idempotent, `--cek` untuk simulasi) + zip `game_store-rapi.zip` (hasil di salinan zip terakhir user).
- Badge/chip: satu kata `variant` (bukan tone). Nama variant = nama warna: pink, pink-lite, purple, green, gray. Resep di `resources/css/components/tones.css` (@layer components, bukan @utility karena nama dinamis `'tone-'.$variant`).
- Pemanggil diganti: tag->gray, os->pink-lite, ticker/HeaderNotices/preview 'tone'->'variant' (accent->pink).
- 12 token peran baru (nama = tempat/fungsi): title-hover, hero-hover, cart, owned, price-btn, section, warning, field, focus, on-accent, error-text, popover; palet ditambah black, slate, gold. `--color-buy` dihapus (tak terpakai lagi). `discount` dibatalkan (badge pakai tone-green).
- Token `--shadow-elev/glow-*` dan `--drop-shadow-arrow` ikut ditambahkan bila belum ada; salah ketik `16 px` otomatis dibetulkan.
- Terverifikasi: build Tailwind menghasilkan semua kelas baru; skrip aman dijalankan ulang.

## Yang masih terbuka (opsional)
- Bintang review jadi SVG, pencarian tag, layout lebih lebar, `list-row` gaya Steam.
- Perbaiki typo `--radius-md: 16 px;` di theme.css (harus `16px`).
- Menu akun versi HP.
- theme.css punya dua baris `--font-sansation` (yang bawah menang); hapus baris Orbitron yang tak terpakai jika mau rapi.

## Catatan teknis penting
- Workspace saya tidak bisa menjalankan Laravel; verifikasi hanya `php -l`, `node --check`, dan pratinjau Playwright statis.
- Font single-weight + `font-bold` menghasilkan faux bold; hindari di Pixelify Sans.
- Error lama: `Target class [AccountController] does not exist` = kurang `use` di routes/web.php.

## Pembayaran Midtrans + Library + Claim (30 Nov 2026, SUDAH DITULIS, BELUM DIUJI)
- Zip: `game_store-pembayaran.zip` (disusun dari game_store-backup (3).zip). Catatan lengkap: `docs/10-PEMBAYARAN-MIDTRANS.md`.
- Audit branch payment-gateway teman: tidak ada webhook, gagal/batal/expire tidak diproses, `libraries` tak pernah diisi, keranjang
  dikosongkan sebelum bayar, ref hanya di session, fraud_status kartu tak dicek, harga item tak konsisten dgn total, game gratis (total 0) ditolak.
- Alur baru: Cart -> checkout.payment -> checkout.review -> POST checkout.store (order pending + Snap token) -> checkout.status (popup)
  -> webhook `POST /midtrans/notification` (signature sha512, nominal dicocokkan) atau cek status (`checkout.sync`, tiap 5 dtk) -> paid/failed.
- Satu-satunya pengubah status order + library: `app/Services/OrderFulfillment.php` (markPaid/markFailed/markRefunded/claimFree/expireStale/backfillLibraries).
- Kepemilikan/Koleksi = tabel `libraries` (bukan lagi turunan dari order). Migration backfill mengisi dari order paid lama; seeder memanggil backfill.
- Order pending > 120 menit otomatis failed (`expireStale`, dipanggil saat buka Profil/status). Snap token berlaku 60 menit.
- Game gratis: route `games.claim` (POST /claim), tombol Claim di buy-box dan banner; tidak bisa masuk keranjang (`CartController::unitPrice` <= 0).
- Riwayat transaksi (Profil): satu kartu per order, paginasi 5 (`orders_page`), aksi Pay now/Cancel untuk pending.
- Metode di halaman checkout (`MidtransService::METHODS`): qris, gopay, shopeepay, bank_transfer, card, other -> `enabled_payments` Snap.
  DANA/OVO sengaja tidak dipaksa (tak yakin didukung Snap); lihat di popup lewat "Other methods".
- Perlu dijalankan user: `composer require midtrans/midtrans-php:^2.6`, `php artisan migrate`, isi `.env` MIDTRANS_*, `php artisan view:clear`.
- Webhook butuh URL publik (ngrok) + isi Payment Notification URL di dashboard Midtrans sandbox.
- BELUM DIUJI: workspace saya tanpa PHP dan tanpa internet (tidak bisa menghubungi api.sandbox.midtrans.com). Hanya cek statis
  (kurung, pasangan direktif Blade, nama route/komponen). Ada `tests/Feature/PaymentFlowTest.php` (11 uji) untuk dijalankan user.
- Kunci sandbox sempat tertulis di chat; saran: regenerate bila repo publik. `.env` jangan di-commit.
