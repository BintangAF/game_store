<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class ExportStoreData extends Command
{
    protected $signature = 'store:export
        {--demo : Ekspor juga user, pesanan, ulasan, wishlist, dan keranjang ke demo.json}
        {--demo-domain=mail.com : Hanya user dengan email berakhiran domain ini yang masuk demo.json}';

    protected $description = 'Ekspor data toko ke database/seeders/data/*.json';

    public const TABLES = [
        'roles', 'categories', 'tags', 'operating_systems', 'games',
        'game_category', 'game_tag', 'game_os', 'game_images',
    ];

    public function handle(): int
    {
        $store = [];
        foreach (self::TABLES as $table) {
            $store[$table] = $this->rows(DB::table($table), $table);
        }
        $this->write('store.json', $store);

        if ($this->option('demo')) {
            $this->write('demo.json', $this->demoData());
        }

        return self::SUCCESS;
    }

    private function demoData(): array
    {
        $domain = ltrim((string) $this->option('demo-domain'), '@');

        $users = fn () => DB::table('users')->where('email', 'like', '%@'.$domain)->select('user_id');
        $orders = fn () => DB::table('orders')->whereIn('user_id', $users())->select('order_id');

        $data = [
            'users' => $this->rows(DB::table('users')->whereIn('user_id', $users()), 'users'),
            'orders' => $this->rows(DB::table('orders')->whereIn('user_id', $users()), 'orders'),
            'order_items' => $this->rows(DB::table('order_items')->whereIn('order_id', $orders()), 'order_items'),
            'reviews' => $this->rows(DB::table('reviews')->whereIn('user_id', $users()), 'reviews'),
            'wishlists' => $this->rows(DB::table('wishlists')->whereIn('user_id', $users()), 'wishlists'),
            'carts' => $this->rows(DB::table('carts')->whereIn('user_id', $users()), 'carts'),
        ];

        if (Schema::hasTable('libraries')) {
            $data['libraries'] = $this->rows(DB::table('libraries')->whereIn('user_id', $users()), 'libraries');
        }

        return $data;
    }

    private function rows($query, string $table): array
    {
        $rows = $query->orderBy(Schema::getColumnListing($table)[0])->get()->map(fn ($row) => (array) $row)->all();
        $this->line(sprintf('%-18s %d baris', $table, count($rows)));

        return $rows;
    }

    private function write(string $file, array $data): void
    {
        File::ensureDirectoryExists(database_path('seeders/data'));
        File::put(
            database_path("seeders/data/{$file}"),
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );

        $this->info("Tersimpan di database/seeders/data/{$file}");
    }
}
