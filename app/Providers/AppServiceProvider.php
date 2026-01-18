<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Category;
use App\Models\Order;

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
        if (\Illuminate\Support\Facades\Schema::hasTable('categories')) {
            $categories = Category::all();
            View::share('globalCategories', $categories);
        }

        // Kita gunakan View Composer khusus untuk folder admin.*
        // Artinya: Data ini cuma dikirim ke halaman admin saja, biar frontend gak berat.
        View::composer('admin.*', function ($view) {
            // Hitung jumlah order yang statusnya 'pending'
            $pendingCount = Order::where('status', 'pending')->count();
            $view->with('pendingOrdersCount', $pendingCount);
        });
    }
}
