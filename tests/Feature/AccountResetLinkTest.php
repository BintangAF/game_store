<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AccountResetLinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_logged_in_user_can_email_themselves_a_reset_link(): void
    {
        Notification::fake();
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('account.password.reset-link'))
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_a_second_request_within_a_minute_is_refused(): void
    {
        Notification::fake();
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('account.password.reset-link'));
        $this->actingAs($user)
            ->post(route('account.password.reset-link'))
            ->assertSessionHasErrors('reset_link');

        Notification::assertSentToTimes($user, ResetPassword::class, 1);
    }

    public function test_reset_email_uses_the_branded_message(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->create();

        $mail = (new ResetPassword('token'))->toMail($user);

        $this->assertStringContainsString('Reset your', $mail->subject);
        $this->assertSame('Reset password', $mail->actionText);
    }
}
