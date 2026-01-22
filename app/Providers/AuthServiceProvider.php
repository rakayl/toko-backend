<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Laravel\Passport\Passport;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [];

    public function boot(): void
    {
        $this->registerPolicies();

        Passport::tokensCan([
            'manage-store'   => 'Create / Update Store',
            'manage-user'    => 'Manage Admin & Cashier',
            'manage-product' => 'Create / Update / Delete Product',
            'view-product'   => 'View Product',
            'sell-product'   => 'Sell Product',
            'view-report'    => 'View Sales Report',
        ]);

        Passport::tokensExpireIn(now()->addDay());
        Passport::refreshTokensExpireIn(now()->addDays(7));
        Passport::personalAccessTokensExpireIn(now()->addMonths(6));
    }
}
