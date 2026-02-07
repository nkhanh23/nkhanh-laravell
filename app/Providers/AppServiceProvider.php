<?php

namespace App\Providers;

use App\Services\MoMoService;
use App\Services\SmS;
use App\Services\ThanhToan;
use App\Services\ThongBao;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //Thong Bao
        $this->app->bind('thongBaoNkhanh', function () {
            return new ThongBao();
        });

        //Thanh Toan
        $this->app->bind(ThanhToan::class, MoMoService::class);

        //Sms
        $this->app->bind(SmS::class, function ($app) {
            return new SmS(rand(1, 1000));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('access-admin', function ($user) {
            return $user->is_admin;
        });
        // Cách viết khác
        /*
        Gate::define('access-admin', fn($user)=>$user->is_admin);
        */
    }
}
