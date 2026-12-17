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

    public function test_unverified_user_is_sent_to_the_verification_notice_at_checkout(): void
    {
        $this->seed(RoleSeeder::class);
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('checkout.payment'))
            ->assertRedirect(route('verification.notice'));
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
}
