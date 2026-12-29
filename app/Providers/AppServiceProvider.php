<?php

namespace App\Providers;

use App\Models\Pengaturan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Nilai awal agar variabel tersedia di semua view
        View::share('pengaturan', null);

        // Jangan mengakses database ketika menjalankan perintah Artisan
        if ($this->app->runningInConsole()) {
            return;
        }

        try {
            if (Schema::hasTable('pengaturans')) {
                View::share(
                    'pengaturan',
                    Pengaturan::first()
                );
            }
        } catch (Throwable $e) {
            report($e);
        }
    }
}
