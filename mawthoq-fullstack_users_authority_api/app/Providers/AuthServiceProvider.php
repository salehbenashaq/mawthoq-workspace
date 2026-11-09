<?php

namespace App\Providers;

use App\Models\Device;
use App\Models\TheftReport;
use App\Models\Transaction;
use App\Policies\DevicePolicy;
use App\Policies\TheftReportPolicy;
use App\Policies\TransactionPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Device::class => DevicePolicy::class,
        Transaction::class => TransactionPolicy::class,
        TheftReport::class => TheftReportPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        //
    }
}
