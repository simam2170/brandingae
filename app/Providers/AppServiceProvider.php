<?php

namespace App\Providers;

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
        \Illuminate\Support\Facades\View::composer(['admin.layouts.navbar', 'admin.dashboard.index'], function ($view) {
            $pendingMitras = \App\Models\Mitra::where('status', 'pending')->latest()->take(5)->get();
            $newOrders = \App\Models\Order::with(['user', 'mitra'])
                ->where('status', 'pending')
                ->latest()
                ->take(5)
                ->get();
            $pendingWithdrawals = \App\Models\Withdrawal::with('mitra')
                ->where('status', 'pending')
                ->latest()
                ->take(5)
                ->get();

            $adminNotificationCount = \App\Models\Mitra::where('status', 'pending')->count() +
                \App\Models\Order::where('status', 'pending')->count() +
                \App\Models\Withdrawal::where('status', 'pending')->count();

            $view->with([
                'msg_pendingMitras' => $pendingMitras,
                'msg_newOrders' => $newOrders,
                'msg_pendingWithdrawals' => $pendingWithdrawals,
                'adminNotificationCount' => $adminNotificationCount
            ]);
        });
    }
}
