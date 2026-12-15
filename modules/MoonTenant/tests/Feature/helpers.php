<?php

declare(strict_types=1);

use Modules\MoonLaunch\Models\Role;
use Modules\MoonLaunch\Models\User;
use Modules\MoonTenant\Models\Tenant;
use Modules\MoonTenant\Providers\MoonTenantServiceProvider;
use Tests\TestCase;

function moonTenantIsActive(): bool
{
    /** @var array<int, class-string> $providers */
    $providers = require dirname(__DIR__, 4).'/bootstrap/providers.php';

    return in_array(MoonTenantServiceProvider::class, $providers, true);
}

function moonTenantCreateUser(?Tenant $tenant = null, string $name = 'Admin'): User
{
    $user = User::create([
        'name' => $name,
        'email' => fake()->unique()->safeEmail(),
        'password' => 'password',
    ]);

    if ($tenant !== null) {
        $user->forceFill(['tenant_id' => $tenant->id])->save();
    }

    return $user;
}

function moonTenantLoginAsSuperAdmin(TestCase $test): User
{
    $role = Role::query()->find(User::SUPER_ADMIN_ROLE_ID)
        ?? Role::forceCreate([
            'id' => User::SUPER_ADMIN_ROLE_ID,
            'name' => 'Super Admin',
            'guard_name' => 'moonshine',
        ]);

    $user = moonTenantCreateUser(name: 'Super Admin');
    $user->assignRole($role);
    $test->be($user, 'moonshine');

    return $user;
}

function moonTenantLoginAsUser(TestCase $test, ?Tenant $tenant = null): User
{
    $user = moonTenantCreateUser($tenant);
    $test->be($user, 'moonshine');

    return $user;
}

function moonTenantMake(?string $name = null): Tenant
{
    return Tenant::query()->create(['name' => $name ?? fake()->unique()->company()]);
}
