<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\Request;
use Modules\MoonTenant\Http\Middleware\ResolveTenant;
use Modules\MoonTenant\MoonShine\Resources\Tenant\TenantResource;
use Modules\MoonTenant\Support\TenantContext;
use Tests\TestCase;

require_once __DIR__.'/helpers.php';

if (! moonTenantIsActive()) {
    return;
}

uses(TestCase::class, LazilyRefreshDatabase::class);

it('lets a super admin manage tenants through the resource', function () {
    moonTenantLoginAsSuperAdmin($this);
    $tenant = moonTenantMake('Acme');

    $this->get(app(TenantResource::class)->getIndexPageUrl())
        ->assertOk()
        ->assertSee('Acme');

    expect($tenant->exists)->toBeTrue();
});

it('denies tenant resource access to non super admins', function () {
    moonTenantLoginAsUser($this);

    $this->get(app(TenantResource::class)->getIndexPageUrl())->assertForbidden();
});

it('shows the tenant switcher to super admins', function () {
    $tenant = moonTenantMake('Acme');
    moonTenantLoginAsSuperAdmin($this);

    $this->get(route('moonshine.index'))
        ->assertOk()
        ->assertSee('name="tenant_id"', false)
        ->assertSee('Acme')
        ->assertSee('value="'.$tenant->id.'"', false);
});

it('hides the tenant switcher from non super admins', function () {
    moonTenantLoginAsUser($this);

    $this->get(route('moonshine.index'))
        ->assertOk()
        ->assertDontSee('name="tenant_id"', false);
});

it('lets a super admin select and clear the current tenant', function () {
    $tenant = moonTenantMake();
    moonTenantLoginAsSuperAdmin($this);

    $this->post(route('moon-tenant.switch'), ['tenant_id' => $tenant->id])
        ->assertRedirect()
        ->assertSessionHas('moon_tenant_id', $tenant->id);

    $this->get(route('moonshine.index'))->assertOk();

    $this->post(route('moon-tenant.switch'), ['tenant_id' => ''])
        ->assertRedirect()
        ->assertSessionMissing('moon_tenant_id');

    $this->get(route('moonshine.index'))->assertOk();
});

it('resolves the tenant from session for super admins and clears stale choices', function () {
    $tenant = moonTenantMake();
    moonTenantLoginAsSuperAdmin($this);

    $request = Request::create('/admin');
    $request->setLaravelSession(app('session.store'));
    $request->session()->put('moon_tenant_id', $tenant->id);

    $seen = null;
    app(ResolveTenant::class)->handle($request, function () use (&$seen) {
        $context = app(TenantContext::class);
        $seen = [$context->id(), $context->isEnforced()];

        return response('ok');
    });

    expect($seen)->toBe([$tenant->id, true]);

    $request = Request::create('/admin');
    $request->setLaravelSession(app('session.store'));
    $request->session()->put('moon_tenant_id', 999999);

    app(ResolveTenant::class)->handle($request, function () use (&$seen) {
        $context = app(TenantContext::class);
        $seen = [$context->id(), $context->isEnforced()];

        return response('ok');
    });

    expect($seen)->toBe([null, false])
        ->and($request->session()->has('moon_tenant_id'))->toBeFalse();
});

it('rejects switching to a missing tenant', function () {
    moonTenantLoginAsSuperAdmin($this);

    $this->from('/admin')
        ->post(route('moon-tenant.switch'), ['tenant_id' => 999999])
        ->assertRedirect('/admin')
        ->assertSessionHasErrors('tenant_id');
});

it('forbids non super admins from switching tenant', function () {
    $tenant = moonTenantMake();
    moonTenantLoginAsUser($this);

    $this->post(route('moon-tenant.switch'), ['tenant_id' => $tenant->id])
        ->assertForbidden();

    expect(session()->has('moon_tenant_id'))->toBeFalse();
});

it('pins a normal user to their tenant even with another tenant in session', function () {
    $own = moonTenantMake('Own');
    $other = moonTenantMake('Other');
    moonTenantLoginAsUser($this, $own);

    $request = Request::create('/admin');
    $request->setLaravelSession(app('session.store'));
    $request->session()->put('moon_tenant_id', $other->id);

    $seen = null;
    app(ResolveTenant::class)->handle($request, function () use (&$seen) {
        $context = app(TenantContext::class);
        $seen = [$context->id(), $context->isEnforced()];

        return response('ok');
    });

    expect($seen)->toBe([$own->id, true]);
});
