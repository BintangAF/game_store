<?php

namespace App\Support;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\HtmlString;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Part\DataPart;
use Symfony\Component\Mime\Part\File;

/**
 * Email bawaan Laravel (reset password & verifikasi email) dengan logo toko.
 *
 * Logo ditempel ke dalam email sebagai gambar inline (cid:logo), jadi tetap tampil di Gmail
 * walaupun situs masih berjalan di localhost. Header-nya ada di
 * resources/views/vendor/mail/html/header.blade.php.
 */
class BrandedMail
{
    /** Nama toko di email: MAIL_FROM_NAME, atau APP_NAME bila kosong. */
    public static function brand(): string
    {
        return (string) (config('mail.from.name') ?: config('app.name'));
    }

    private static function base(object $notifiable): MailMessage
    {
        $name = trim((string) ($notifiable->username ?? ''));
        $brand = self::brand();

        return (new MailMessage)
            ->greeting($name !== '' ? "Hello, {$name}!" : 'Hello!')
            ->salutation(new HtmlString('Regards,<br>'.e($brand)))
            ->withSymfonyMessage(function (Email $email) {
                // Content-ID dibuat eksplisit supaya cocok persis dengan <img src="cid:logo@virrate"> di header email
                $logo = (new DataPart(new File(public_path('images/brand/logo-header.png')), 'logo.png', 'image/png'))
                    ->setContentId('logo@virrate')
                    ->asInline();
                $email->addPart($logo);
            });
    }

    public static function resetPassword(object $notifiable, string $token): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));
        $minutes = config('auth.passwords.'.config('auth.defaults.passwords').'.expire');

        return self::base($notifiable)
            ->subject('Reset your '.self::brand().' password')
            ->line('We received a request to reset the password of your account.')
            ->action('Reset password', $url)
            ->line("This link expires in {$minutes} minutes.")
            ->line('If you did not request this, you can ignore this email. Your password stays the same.');
    }

    public static function verifyEmail(object $notifiable, string $url): MailMessage
    {
        $minutes = config('auth.verification.expire', 60);

        return self::base($notifiable)
            ->subject('Verify your email address')
            ->line('Welcome! Please confirm your email address to finish setting up your account.')
            ->action('Verify email', $url)
            ->line("This link expires in {$minutes} minutes.")
            ->line('If you did not create an account, you can ignore this email.');
    }
}
