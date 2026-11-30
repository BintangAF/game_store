# 08. Sinkronisasi database (MySQL phpMyAdmin <-> SQLite)

**Jangan kirim file `.sql` hasil export phpMyAdmin ke teman yang memakai SQLite.** Isinya sintaks MySQL
(`ENGINE=InnoDB`, `ALTER TABLE ... ADD CONSTRAINT`, `UNSIGNED`, dan seterusnya) yang tidak jalan di SQLite.

Caranya dipisah dua:

| Bagian | Dibuat oleh | Disimpan di |
|---|---|---|
| Struktur tabel | migration Laravel (otomatis menyesuaikan SQLite atau MySQL) | `database/migrations` |
| Isi data | `php artisan store:export` | `database/seeders/data/*.json` |

## Untuk pemilik data (yang memakai MySQL/phpMyAdmin)

Setiap selesai mengubah data di phpMyAdmin:

```bash
php artisan store:export --demo
git add database/seeders/data
git commit -m "Perbarui data toko"
git push
```

- `store.json`: katalog (role, kategori, tag, OS, game, gambar, relasi). Wajib.
- `demo.json`: akun, pesanan, ulasan, wishlist, dan keranjang contoh. Opsional (besar, sekitar 3 MB).
  Hanya user berdomain `@mail.com` yang ikut; ganti dengan `--demo-domain=...` bila domain contohmu lain.
  Tanpa `--demo`, `demo.json` yang lama tidak diubah.

## Untuk teman yang memakai SQLite

```bash
git pull
composer install
php artisan migrate:fresh --seed
```

`migrate:fresh` **menghapus semua tabel dan data lokal**, lalu membangun ulang dari migration terbaru dan
mengisinya dari file JSON. Itu cara paling bersih untuk database yang sudah outdated.

Tidak ingin data contoh (user, pesanan, ulasan)? Tambahkan di `.env`:

```
SEED_DEMO=false
```

## Migration dan seeder yang ikut di paket ini

- `database/migrations/` (20 file) dibuat dari struktur database MySQL terbaru, dengan nama file yang
  **sama persis** dengan isi tabel `migrations` di MySQL. Jadi `php artisan migrate` di MySQL tidak
  menjalankan ulang apa pun, sedangkan di SQLite semua tabel dibangun dari nol.
- `database/seeders/DatabaseSeeder.php` memanggil `StoreDataSeeder`. Kalau project sudah punya
  `DatabaseSeeder.php` sendiri, jangan ditimpa; cukup tambahkan `$this->call(StoreDataSeeder::class);` di `run()`.

Seeder aman diulang (`php artisan db:seed --class=StoreDataSeeder`): baris yang id-nya sudah ada
diperbarui, bukan digandakan. Kolom yang belum ada di database teman diabaikan dengan peringatan,
artinya dia perlu menjalankan migration terbaru.

Kalau struktur tabel berubah (kolom baru dan sebagainya), buat migration baru dengan
`php artisan make:migration`, jangan mengubah migration lama.

## Yang tidak ikut

File gambar dan video (`storage/app/public`: cover, galeri, avatar, video) **tidak** tersimpan di database.
Database hanya menyimpan path-nya. Bagikan file itu terpisah, lalu jalankan `php artisan storage:link`.
