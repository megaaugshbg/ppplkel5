<?php

namespace App\Providers;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Lang;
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
        // Email verifikasi berbahasa Indonesia. Sapaan sengaja tanpa nama: nama diisi bebas
        // saat daftar dan dirender sebagai markdown di email.
        VerifyEmail::toMailUsing(function (object $notifiable, string $url) {
            // Teks bantuan di bawah tombol berasal dari template bawaan.
            Lang::addLines([
                "*.If you're having trouble clicking the \":actionText\" button, copy and paste the URL below\ninto your web browser:"
                    => 'Jika tombol ":actionText" tidak bisa diklik, salin dan tempel alamat ini ke browser kamu:',
            ], app()->getLocale());

            // Kepala dan kaki template email: nama aplikasi dan kalimat hak cipta.
            // Kalimat itu berakhiran titik sehingga tidak bisa didaftarkan lewat addLines.
            config(['app.name' => 'Markir.In']);
            Lang::handleMissingKeysUsing(fn (string $key) => $key === 'All rights reserved.' ? 'Hak cipta dilindungi.' : $key);

            return (new MailMessage)
                ->subject('Verifikasi email Markir.In')
                ->greeting('Halo!')
                ->line('Klik tombol di bawah untuk memverifikasi email kamu.')
                ->action('Verifikasi email', $url)
                ->line('Link berlaku 60 menit. Jika kamu tidak mendaftar di Markir.In, abaikan email ini.')
                ->salutation('Salam, Markir.In');
        });
    }
}
