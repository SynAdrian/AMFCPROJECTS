<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Url;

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

        // switch to https when prod
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        
        Schema::defaultStringLength(191);
        Paginator::useBootstrap();

        try {
            if (Schema::hasTable('users') && ! User::where('role', 'admin')->exists()) {
                User::updateOrCreate(
                    ['username' => 'admin'],
                    [
                        'name' => 'Admin User',
                        'password' => Hash::make('Admin12345!'),
                        'role' => 'admin',
                        'is_active' => true,
                    ]
                );
            }

            if (Schema::hasTable('users') && ! User::where('role', 'teacher')->exists()) {
                User::updateOrCreate(
                    ['username' => 'teacher'],
                    [
                        'name' => 'Teacher User',
                        'password' => Hash::make('Teacher12345!'),
                        'role' => 'teacher',
                        'is_active' => true,
                    ]
                );
            }
        } catch (\Exception $e) {
            // Catch exception when DB is not available during build step
        }
    }
}
