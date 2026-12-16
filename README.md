# 🎮 Game Store

Toko game digital berbasis web yang dibuat dengan Laravel. Pengguna bisa mencari game, memasukkannya ke keranjang atau wishlist, membayar lewat Midtrans, lalu mengunduh game dari koleksinya. Admin mengelola data toko lewat panel Filament.

<img alt="Halaman Home" src="https://github.com/user-attachments/assets/8baacd3a-b6b4-49c4-b3d0-daf0fcbf4658" />

## 👥 Anggota Kelompok

| Nama | No. | Role |
|---|---|---|
| Bintang Atsal Faros | 139 | Backend |
| Lintar Handy Wibowo | 045 | Frontend |
| M. Neo Enha Finardi | 144 | Data |
| Maulana Dwi Febrian Arajak | 186 | Payment |

## ✨ Fitur

**Pengguna**
- Daftar, masuk, keluar, edit profil (username dan avatar), dan ganti kata sandi
- Pencarian lanjutan: kategori, tag, rating minimum, dan pengurutan
- Halaman detail game dengan galeri, spesifikasi sistem, dan ulasan (tulis, edit, hapus)
- Keranjang dan wishlist
- Klaim game gratis
- Checkout dan pembayaran lewat Midtrans Snap
- Koleksi game, unduh game, dan riwayat transaksi

**Admin** (`/admin`)
- Dashboard statistik pesanan dan keuntungan
- Kelola game, kategori, tag, sistem operasi, pengguna, role, pesanan, ulasan, keranjang, wishlist, dan library

## 🛠️ Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8.3+, Laravel 13 |
| Panel admin | Filament 5 |
| Frontend | Blade, Tailwind CSS 4, Vite 8, JavaScript |
| Database | SQLite (bawaan) atau MySQL |
| Pembayaran | Midtrans Snap |

## 📸 Tampilan

## 📸 Tampilan

| Profil | Pencarian |
|---|---|
| <img alt="Profil" src="https://github.com/user-attachments/assets/35627ee8-e5d5-49d6-b505-d6c3e698f9eb" /> | <img alt="Pencarian" src="https://github.com/user-attachments/assets/fa9c3a27-46f2-421c-b8f6-0df40d860a3a" /> |
| **Keranjang** | **Pembayaran** |
| <img alt="Keranjang" src="https://github.com/user-attachments/assets/c67155a7-06c7-401e-ae4c-a1c84b780a40" /> | <img alt="Pembayaran" src="https://github.com/user-attachments/assets/bb93bdc9-23bc-437a-93bc-21665af85509" /> |
| **Koleksi** | **Dashboard Admin** |
| <img alt="Koleksi" src="https://github.com/user-attachments/assets/2a7ff50d-f3a7-49ce-ae54-a16e72102ff3" /> | <img alt="Dashboard Admin" src="https://github.com/user-attachments/assets/3e7d6094-fd40-404f-a2b2-01089825190c" /> |

## 🚀 Instalasi

### Kebutuhan
- Git, Composer, Node.js (LTS), dan PHP 8.3 ke atas
- Ekstensi PHP `intl`, `pdo_sqlite`, dan `sqlite3` aktif

Di Windows, cara termudah adalah memakai Laragon Full.

### Langkah

```bash
git clone https://github.com/BintangAF/game_store.git
cd game_store
composer install
npm install
cp .env.example .env        # Windows (CMD): copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

### Menjalankan

Buka dua terminal:

```bash
npm run dev          # terminal 1
php artisan serve    # terminal 2
```

Buka http://localhost:8000.

### Akun contoh (hanya untuk pengembangan)

| Peran | Email | Password | Halaman |
|---|---|---|---|
| Admin | `admin@mail.com` | `123` | `/admin` |
| Pengguna | `demo@mail.com` | `123` | `/login` |

Ganti password ini sebelum aplikasi dipasang di server publik.

Seeder mengisi katalog game beserta data contoh (pengguna, pesanan, ulasan). Untuk mengisi katalognya saja, tambahkan `SEED_DEMO=false` di `.env`. Dengan pilihan ini akun contoh di atas tidak dibuat.

## 💳 Konfigurasi Pembayaran (Midtrans)

Isi `.env` dengan kunci dari dashboard Midtrans Sandbox:

```env
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_VERIFY_SSL=false
```

Lalu jalankan `php artisan config:clear`. Jangan pernah meng-commit file `.env`.

Metode yang tersedia: QRIS, GoPay, ShopeePay, Virtual Account, kartu kredit/debit, dan metode Midtrans lainnya.

Alur pembayaran:

```mermaid
flowchart LR
    A[Keranjang] --> B[Pilih metode] --> C[Review] --> D[Popup Midtrans]
    D -->|sukses| E[PAID: masuk Koleksi]
    D -->|gagal / kedaluwarsa| F[FAILED: keranjang tetap]
```

Untuk menguji webhook di lokal, jalankan `ngrok http 8000`, lalu daftarkan `https://<alamat-ngrok>/midtrans/notification` sebagai Payment Notification URL di dashboard Midtrans. Detailnya ada di [docs/10-PEMBAYARAN-MIDTRANS.md](docs/10-PEMBAYARAN-MIDTRANS.md).

## 🧪 Pengujian

```bash
php artisan test
```

## 📁 Struktur Folder

```
app/
├── Filament/           # panel admin
├── Http/Controllers/   # logika halaman
├── Models/             # model database
└── Services/           # Midtrans dan pemenuhan pesanan
database/               # migration, factory, seeder
resources/              # view Blade, CSS, JavaScript
routes/web.php          # daftar route
docs/                   # dokumentasi tim
tests/                  # pengujian
```

## ❓ Kendala Umum

| Masalah | Solusi |
|---|---|
| `Vite manifest not found` | Jalankan `npm run dev` atau `npm run build` |
| `requires ext-intl` | Aktifkan `extension=intl` di `php.ini` |
| `could not find driver` | Aktifkan `pdo_sqlite` dan `sqlite3` |
| Gambar atau video game tidak muncul | Jalankan `php artisan storage:link` dan pastikan file ada di `storage/app/public` (file ini tidak ikut Git) |
