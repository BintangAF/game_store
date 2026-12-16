<?php

namespace Tests\Feature;

use App\Models\Game;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GameImageStorageTest extends TestCase
{
    use RefreshDatabase;

    public function test_replacing_or_removing_game_images_deletes_unused_files(): void
    {
        Storage::fake('public');

        $game = Game::create([
            'game_title' => 'Test Game',
            'game_price' => 10000,
            'game_desc' => 'A test game description.',
            'cover_image_path' => 'games/covers/old.jpg',
            'release_date' => now()->toDateString(),
            'system_requirements' => 'Test requirements',
            'developer_name' => 'Test Developer',
            'publisher_name' => 'Test Publisher',
        ]);
        Storage::disk('public')->put('games/covers/old.jpg', 'old cover');
        Storage::disk('public')->put('games/covers/new.jpg', 'new cover');

        $game->update(['cover_image_path' => 'games/covers/new.jpg']);

        Storage::disk('public')->assertMissing('games/covers/old.jpg');
        Storage::disk('public')->assertExists('games/covers/new.jpg');

        Storage::disk('public')->put('games/screenshots/old.jpg', 'old screenshot');
        Storage::disk('public')->put('games/screenshots/new.jpg', 'new screenshot');

        $screenshot = $game->gameImages()->create([
            'image_path' => 'games/screenshots/old.jpg',
            'sort_order' => 0,
        ]);

        $screenshot->update(['image_path' => 'games/screenshots/new.jpg']);

        Storage::disk('public')->assertMissing('games/screenshots/old.jpg');

        $screenshot->delete();

        Storage::disk('public')->assertMissing('games/screenshots/new.jpg');
    }

    public function test_image_file_is_kept_while_another_game_still_uses_it(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('games/covers/shared.jpg', 'shared cover');

        $firstGame = $this->createGame('First Game', 'games/covers/shared.jpg');
        $secondGame = $this->createGame('Second Game', null);
        $secondGame->update(['gallery_video_path' => 'games/covers/shared.jpg']);

        $firstGame->update(['cover_image_path' => null]);

        Storage::disk('public')->assertExists('games/covers/shared.jpg');

        $secondGame->update(['gallery_video_path' => null]);

        Storage::disk('public')->assertMissing('games/covers/shared.jpg');
    }

    public function test_replacing_and_removing_video_fields_deletes_unused_files(): void
    {
        Storage::fake('public');

        $game = $this->createGame('Video Game', null);
        $videoFields = [
            'banner_video_path' => 'games/videos/banners/old.mp4',
            'preview_video_path' => 'games/videos/previews/old.mp4',
            'gallery_video_path' => 'games/videos/galleries/old.mp4',
        ];

        foreach ($videoFields as $path) {
            Storage::disk('public')->put($path, 'old video');
        }

        $game->update($videoFields);

        $replacements = [
            'banner_video_path' => 'games/videos/banners/new.mp4',
            'preview_video_path' => 'games/videos/previews/new.mp4',
            'gallery_video_path' => 'games/videos/galleries/new.mp4',
        ];

        foreach ($replacements as $path) {
            Storage::disk('public')->put($path, 'new video');
        }

        $game->update($replacements);

        foreach ($videoFields as $path) {
            Storage::disk('public')->assertMissing($path);
        }

        foreach ($replacements as $path) {
            Storage::disk('public')->assertExists($path);
        }

        $game->update(array_fill_keys(array_keys($replacements), null));

        foreach ($replacements as $path) {
            Storage::disk('public')->assertMissing($path);
        }
    }

    public function test_replacing_and_removing_game_file_deletes_unused_archive(): void
    {
        Storage::fake('local');

        $game = $this->createGame('Downloadable Game', null);
        Storage::disk('local')->put('games/files/old.zip', 'old archive');
        Storage::disk('local')->put('games/files/new.zip', 'new archive');

        $game->update(['game_file_path' => 'games/files/old.zip']);
        $game->update(['game_file_path' => 'games/files/new.zip']);

        Storage::disk('local')->assertMissing('games/files/old.zip');
        Storage::disk('local')->assertExists('games/files/new.zip');

        $game->update(['game_file_path' => null]);

        Storage::disk('local')->assertMissing('games/files/new.zip');
    }

    public function test_game_file_is_kept_while_another_game_still_uses_it(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('games/files/shared.zip', 'shared archive');

        $firstGame = $this->createGame('First Downloadable Game', 'games/files/shared.zip');
        $secondGame = $this->createGame('Second Downloadable Game', null);
        $secondGame->update(['game_file_path' => 'games/files/shared.zip']);

        $firstGame->update(['game_file_path' => null]);

        Storage::disk('local')->assertExists('games/files/shared.zip');

        $secondGame->update(['game_file_path' => null]);

        Storage::disk('local')->assertMissing('games/files/shared.zip');
    }

    private function createGame(string $title, ?string $coverPath): Game
    {
        return Game::create([
            'game_title' => $title,
            'game_price' => 10000,
            'game_desc' => 'A test game description.',
            'cover_image_path' => $coverPath,
            'release_date' => now()->toDateString(),
            'system_requirements' => 'Test requirements',
            'developer_name' => 'Test Developer',
            'publisher_name' => 'Test Publisher',
        ]);
    }
}
