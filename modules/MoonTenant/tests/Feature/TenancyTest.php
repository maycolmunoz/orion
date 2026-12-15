<?php

declare(strict_types=1);

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Modules\MoonLaunch\Models\User;
use Modules\MoonTenant\Tenancy\TenantContext;
use Modules\MoonTenant\Traits\BelongsToTenant;
use Tests\TestCase;

require_once __DIR__.'/helpers.php';

if (! moonTenantIsActive()) {
    return;
}

uses(TestCase::class, LazilyRefreshDatabase::class);

class MoonTenantScopedUser extends Model
{
    use BelongsToTenant;

    protected $table = 'users';

    public $timestamps = false;

    protected $guarded = [];
}

it('fills tenant_id automatically and scopes queries with the BelongsToTenant trait', function () {
    $first = moonTenantMake('First');
    $second = moonTenantMake('Second');
    $context = app(TenantContext::class);

    $context->set($first->id, true);
    $firstUser = MoonTenantScopedUser::query()->create([
        'name' => 'First user',
        'email' => 'first@example.test',
        'password' => 'password',
    ]);

    $context->set($second->id, true);
    $secondUser = MoonTenantScopedUser::query()->create([
        'name' => 'Second user',
        'email' => 'second@example.test',
        'password' => 'password',
    ]);

    $context->set($first->id, true);

    expect($firstUser->tenant_id)->toBe($first->id)
        ->and($secondUser->tenant_id)->toBe($second->id)
        ->and(MoonTenantScopedUser::query()->pluck('email')->all())->toBe(['first@example.test'])
        ->and($firstUser->tenant->is($first))->toBeTrue();
});

it('returns no tenant-scoped rows when the context is enforced without a tenant', function () {
    $tenant = moonTenantMake();
    app(TenantContext::class)->set($tenant->id, true);
    MoonTenantScopedUser::query()->create([
        'name' => 'First user',
        'email' => 'first@example.test',
        'password' => 'password',
    ]);

    app(TenantContext::class)->set(null, true);

    expect(MoonTenantScopedUser::query()->count())->toBe(0);
});

it('does not scope queries when the context is not enforced', function () {
    $tenant = moonTenantMake();
    app(TenantContext::class)->set($tenant->id, true);
    MoonTenantScopedUser::query()->create([
        'name' => 'First user',
        'email' => 'first@example.test',
        'password' => 'password',
    ]);

    app(TenantContext::class)->set(null, false);

    expect(MoonTenantScopedUser::query()->count())->toBe(1);
});

it('scopes and auto-fills the User model registered by the provider', function () {
    $first = moonTenantMake('First');
    $second = moonTenantMake('Second');
    $context = app(TenantContext::class);

    $context->set($first->id, true);
    $firstUser = User::create([
        'name' => 'First user',
        'email' => 'first@example.test',
        'password' => 'password',
    ]);

    $context->set($second->id, true);
    $secondUser = User::create([
        'name' => 'Second user',
        'email' => 'second@example.test',
        'password' => 'password',
    ]);

    $context->set($first->id, true);
    $visible = User::query()->pluck('email')->all();

    $context->set(null, false);

    expect($firstUser->tenant_id)->toBe($first->id)
        ->and($secondUser->tenant_id)->toBe($second->id)
        ->and($visible)->toBe(['first@example.test'])
        ->and(User::query()->count())->toBe(2);
});
