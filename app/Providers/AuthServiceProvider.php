<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Laravel\Passport\Passport;
use Carbon\Carbon;                   // ① NUEVO

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        Passport::routes();

        // ② VIDA DEL TOKEN ─ 1 min
        Passport::tokensExpireIn(Carbon::now()->addMinute());

        // ③ (opcional) refresh token ─ 2 min
        Passport::refreshTokensExpireIn(Carbon::now()->addMinutes(2));
    }
}
