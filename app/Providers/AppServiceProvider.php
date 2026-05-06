<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        Password::defaults(function () {
            return Password::min(8)
                ->letters()        // Harus mengandung huruf
                ->mixedCase()      // Harus mengandung huruf besar (A-Z) dan kecil (a-z)
                ->numbers()        // Harus mengandung angka (0-9)
                ->symbols()        // Harus mengandung simbol/karakter khusus (!@#$%^&*)
                ->uncompromised(); // Fitur Keamanan Ekstra (Opsional tapi keren!)
        });
    }
}
