<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_sends_a_verification_email(): void
    {
        Notification::fake();
        $this->seed(RoleSeeder::class);

        $this->post(route('register.store'), [
            'username' => 'newuser',
            'email' => 'newuser@example.com',
            'password' => 'secret-123',
            'password_confirmation' => 'secret-123',
        ])->assertRedirect(route('home'));

        $user = User::where('email', 'newuser@example.com')->firstOrFail();

        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_unverified_user_can_open_checkout_without_verifying(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)->get(route('checkout.payment'));

        $this->assertNotSame(route('verification.notice'), $response->headers->get('Location'));
    }

    public function test_verification_link_marks_the_email_as_verified(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->unverified()->create();

        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->getKey(),
            'hash' => sha1($user->getEmailForVerification()),
        ]);

        $this->actingAs($user)->get($url)->assertRedirect(route('home'));

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_verification_email_can_be_sent_again(): void
    {
        Notification::fake();
        $this->seed(RoleSeeder::class);
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertSessionHas('status');

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_resend_stays_on_the_page_and_is_locked_for_60_seconds(): void
    {
        Notification::fake();
        $this->seed(RoleSeeder::class);
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->postJson(route('verification.send'))
            ->assertOk()
            ->assertJson(['retry_after' => 60]);

        $this->actingAs($user)
            ->postJson(route('verification.send'))
            ->assertStatus(429)
            ->assertJsonStructure(['message', 'retry_after']);

        Notification::assertSentToTimes($user, VerifyEmail::class, 1);
    }

    public function test_notice_page_shows_the_remaining_cooldown_after_registration(): void
    {
        Notification::fake();
        $this->seed(RoleSeeder::class);

        $this->post(route('register.store'), [
            'username' => 'newuser',
            'email' => 'newuser@example.com',
            'password' => 'secret-123',
            'password_confirmation' => 'secret-123',
        ]);

        $this->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('data-cooldown="', false)
            ->assertDontSee('data-cooldown="0"', false);
    }
}
