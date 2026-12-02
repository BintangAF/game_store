# 09. Perubahan backend untuk ditinjau

Catatan untuk reviewer backend. Paket ini adalah `main` ditambah pekerjaan frontend dan beberapa tambahan
backend. **Tidak ada file backend milik `main` yang dihapus.** Daftar lengkap perubahan ada di
`docs/perubahan-backend.patch` (bisa dilihat dengan `git apply --stat docs/perubahan-backend.patch`).

## File backend baru

| File | Fungsi |
|---|---|
| `app/Support/NavMenu.php` | Isi menu besar di header (game terbaru, terpopuler, kategori, tag), di-cache 10 menit |
| `app/Support/SystemRequirements.php` | Memecah teks `games.system_requirements` menjadi kolom Minimum dan Recommended |
| `database/migrations/2026_11_30_000000_add_video_paths_to_games_table.php` | Menambah `preview_video_path` dan `banner_video_path` di `games` (aman bila sudah ada) |
| `database/seeders/StoreDataSeeder.php` | Mengisi database dari `database/seeders/data/*.json` |
| `database/seeders/data/store.json`, `demo.json` | Data toko hasil export dari MySQL |

## File backend yang diubah

| File | Perubahan |
|---|---|
| `app/Providers/AppServiceProvider.php` | View composer ikut membagikan `$navMenu` |
| `app/Http/Controllers/CartController.php` | Method `clear()` untuk mengosongkan keranjang |
| `routes/web.php` | Route `DELETE /cart` (`cart.clear`) |
| `routes/preview.php` | Data contoh `$navMenu` untuk halaman preview |
| `app/Console/Commands/ExportStoreData.php` | Menambah `roles`, opsi `--demo` dan `--demo-domain`, urutan hasil stabil |
| `database/seeders/DatabaseSeeder.php` | Bila `store.json` ada, hanya memanggil `StoreDataSeeder` (data factory dilewati) |

## Terjemahan tampilan ke bahasa Inggris

Semua teks yang tampil di toko (view, JS, pesan flash/error) kini berbahasa Inggris. Perubahan di file backend hanya
berupa teks pesan, tanpa mengubah logika:

| File | Perubahan |
|---|---|
| `Review/Wishlist/Cart/Auth/Checkout/Account/Profile Controller` | Teks `->with('status', ...)`, `abort(..., pesan)`, dan `withErrors` |
| `HomeController` | Label tab beranda (`New releases`, `Best sellers`, `Popular and upcoming`) |
| `app/Support/HeaderNotices.php` | Teks ticker header |
| `routes/web.php`, `routes/preview.php` | Path URL: `/keranjang` jadi `/cart`, `/masuk` jadi `/login`, dan seterusnya. **Nama route tidak berubah** |
| `GameController` | Nama halaman paginasi ulasan dan fragment `ulasan` menjadi `reviews` |

Format angka dan tanggal mengikuti kebiasaan Inggris: `Rp 189,000`, rating `4.5`, tanggal `30 Nov 2026`.
Panel admin Filament tidak diubah.

## Titik yang mungkin bertabrakan, mohon dicek

1. **`DatabaseSeeder`** adalah satu-satunya file seeder milik `main` yang diubah. Dengan `store.json` ada,
   `migrate:fresh --seed` memakai data asli, bukan data factory. Hapus blok `if (is_file(...))` untuk
   mengembalikan perilaku lama.
2. **Kolom video**: `Game::$fillable` dan tiga view memakai `preview_video_path` dan `banner_video_path`, tetapi
   sebelumnya tidak ada migration yang membuatnya. Migration baru di atas menutup celah itu.
3. **`add_slug_*` di SQLite**: migration `add_slug_to_games/categories/tags` menambah kolom `slug` NOT NULL tanpa
   default lewat `ALTER TABLE`. SQLite biasanya menolak itu. Belum diuji di sini; bila `migrate:fresh` gagal di
   langkah ini, mudah diperbaiki dengan memasukkan `slug` ke migration `create_*`.
4. **Database MySQL pemilik data** belum memiliki tabel `libraries` dan belum mencatat migration
   `add_avatar_path_to_users_table` (kolomnya sudah ada). Sebelum `php artisan migrate` di MySQL itu, catat dulu:
   `INSERT INTO migrations (migration, batch) VALUES ('2026_11_29_114218_add_avatar_path_to_users_table', 2);`
5. **Tabel `libraries`** belum ada di `demo.json`, jadi menu Library di panel admin kosong setelah seed.
   Halaman Koleksi di toko tetap jalan karena membaca dari pesanan berstatus `paid`.
6. Frontend: header (`partials/header/auth-links`) memakai versi baru yang tidak menampilkan avatar,
   sedangkan versi `main` menampilkannya.

## Cara mencoba

```bash
composer install
php artisan migrate:fresh --seed
php artisan serve
```
Admin masuk lewat `/admin`; akun contoh untuk toko: `demo@mail.com`.
