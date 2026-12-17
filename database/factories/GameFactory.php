<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Game;
use App\Models\OperatingSystem;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Game>
 */
class GameFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'game_title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(100, 999),
            'game_price' => fake()->randomFloat(2, 15000, 100000),
            'game_desc' => fake()->paragraph(),
            'cover_image_path' => null,
            'game_file_path' => function () {
                $word = fake()->word();
                return "game/$word.zip";
            },
            'release_date' => fake()->dateTimeBetween('-2 years', '+3 months')->format('Y-m-d'),
            'system_requirements' => fake()->sentence(),
            'developer_name' => fake()->company(),
            'publisher_name' => fake()->company(),
            'is_active' => fake()->boolean(90),
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function (Game $game) {
            $game->tags()->attach(
                Tag::inRandomOrder()->limit(rand(1, 3))->pluck('tag_id'),
                [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $game->categories()->attach(
                Category::inRandomOrder()->limit(rand(1, 2))->pluck('category_id'),
                [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $game->operatingSystems()->attach(
                OperatingSystem::inRandomOrder()->limit(rand(1, 3))->pluck('os_id'),
                [
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        });
    }
}
