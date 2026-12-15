<?php

use App\Providers\AppServiceProvider;
use App\Providers\MoonShineServiceProvider;
use Modules\MoonLaunch\Providers\MoonLaunchServiceProvider;
use Modules\MoonOrbit\Providers\MoonOrbitServiceProvider;
use Modules\MoonTenant\Providers\MoonTenantServiceProvider;

return [
    AppServiceProvider::class,
    MoonShineServiceProvider::class,
    MoonLaunchServiceProvider::class,
    // MoonOrbitServiceProvider::class,
    // MoonTenantServiceProvider::class,
];
