<?php

namespace App\Providers;

use App\Models\Pengaturan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        if (Schema::hasTable('pengaturans')) {
            $pengaturan = Pengaturan::first();
        } else {
            $pengaturan = null;
        }

        View::share('pengaturan', $pengaturan);
    }
}
