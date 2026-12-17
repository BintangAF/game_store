<?php

namespace App\Providers;

use App\Models\Category;
use App\Support\BrandedMail;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Database\Eloquent\Model;
use App\Support\HeaderNotices;
use App\Support\NavMenu;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
        
        Model::preventSilentlyDiscardingAttributes($this->app->isLocal());

        // Email reset password & verifikasi memakai tampilan bermerek (logo toko)
        ResetPassword::toMailUsing(fn ($notifiable, $token) => BrandedMail::resetPassword($notifiable, $token));
        VerifyEmail::toMailUsing(fn ($notifiable, $url) => BrandedMail::verifyEmail($notifiable, $url));

        // Variabel global untuk semua halaman (lihat docs/04-DATA-CONTRACT.md bagian 2)
        View::composer('*', function ($view) {
            // Dihitung sekali per request, bukan per partial/komponen
            $attrs = request()->attributes;
            if (! $attrs->has('shared_view_data')) {
                $attrs->set('shared_view_data', [
                    'cartCount' => auth()->check() ? auth()->user()->cart()->count() : 0,
                    'navCategories' => Category::orderBy('category_name')->get(),
                    'headerNotices' => HeaderNotices::get(),
                    'navMenu' => NavMenu::get(),
                ]);
            }

            $view->with($attrs->get('shared_view_data'));
        });
    }
}