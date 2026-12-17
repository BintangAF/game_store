<?php

namespace Tests\Feature;

use App\Http\Controllers\GameController;
use App\Models\Game;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GameDownloadTest extends TestCase
{
    public function test_download_returns_the_file_as_an_attachment(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('games/files/test-game.zip', 'game data');

        $game = new Game(['game_file_path' => 'games/files/test-game.zip']);

        $response = GameController::download($game);

        $this->assertSame(200, $response->getStatusCode());
        $this->assertStringContainsString(
            'attachment; filename=test-game.zip',
            $response->headers->get('content-disposition')
        );
    }
}
