<?php

namespace App\Providers;

use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\DB;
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
        // Laravel menghentikan halaman (error 500) untuk setiap warning/notice PHP, sedangkan
        // CodeIgniter tetap menampilkan halaman. Kode asli mengandalkan perilaku itu di beberapa
        // tempat (mis. tanggal kosong), jadi level error disamakan dengan mode production CI.
        error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE & ~E_DEPRECATED & ~E_USER_NOTICE & ~E_USER_DEPRECATED);

        // CSRF_PROTECTION=false di .env mematikan pemeriksaan token (tidak disarankan)
        if (! config('app.csrf_protection')) {
            PreventRequestForgery::except(['*']);
        }

        // Di server online, migrate:fresh / refresh / reset / rollback dan db:wipe ditolak supaya data tidak terhapus
        DB::prohibitDestructiveCommands($this->app->isProduction());
    }
}
