<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class ForgotPasswordCooldownTest extends TestCase
{
    use RefreshDatabase;

    public function test_forgot_password_answers_json_and_starts_a_60_second_cooldown(): void
    {
        Notification::fake();
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();

        $this->postJson(route('password.email'), ['email' => $user->email])
            ->assertOk()
            ->assertJson(['retry_after' => 60]);

        $this->postJson(route('password.email'), ['email' => $user->email])
            ->assertStatus(429)
            ->assertJsonStructure(['message', 'retry_after']);

        Notification::assertSentToTimes($user, ResetPassword::class, 1);
    }

    public function test_cooldown_is_the_same_for_an_unknown_email(): void
    {
        Notification::fake();

        $this->postJson(route('password.email'), ['email' => 'nobody@example.com'])
            ->assertOk()
            ->assertJson(['retry_after' => 60]);

        $this->postJson(route('password.email'), ['email' => 'nobody@example.com'])->assertStatus(429);
        Notification::assertNothingSent();
    }

    public function test_empty_email_is_a_validation_error_without_cooldown(): void
    {
        $this->postJson(route('password.email'), ['email' => ''])
            ->assertStatus(422)
            ->assertJsonValidationErrors('email');
    }
}
