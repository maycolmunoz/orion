<?php

declare(strict_types=1);

namespace Modules\MoonTenant\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\MoonLaunch\Models\User;
use Modules\MoonTenant\Http\Controllers\TenantSwitchController;
use Modules\MoonTenant\Http\Middleware\ResolveTenant;
use Modules\MoonTenant\MoonShine\Resources\Tenant\TenantResource;
use Modules\MoonTenant\Scopes\TenantScope;
use Modules\MoonTenant\Support\TenantContext;
use MoonShine\Contracts\Core\DependencyInjection\CoreContract;
use MoonShine\Contracts\MenuManager\MenuManagerContract;
use MoonShine\MenuManager\MenuItem;
use Sweet1s\MoonshineRBAC\Components\MenuRBAC;

class MoonTenantServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TenantContext::class);
    }

    public function boot(CoreContract $core, MenuManagerContract $menu): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'moon-tenant');
        $this->loadJsonTranslationsFrom(__DIR__.'/../resources/lang');
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'moon-tenant');

        $this->registerMiddleware();
        $this->registerModelScoping();
        $this->registerRoutes();
        $this->registerResources($core);
        $this->registerMenu($menu);
    }

    private function registerMiddleware(): void
    {
        $this->app->make('router')->pushMiddlewareToGroup('moonshine', ResolveTenant::class);
    }

    private function registerModelScoping(): void
    {
        User::addGlobalScope(new TenantScope);

        User::creating(static function (User $user): void {
            if ($user->getAttribute('tenant_id') !== null) {
                return;
            }

            $tenantId = app(TenantContext::class)->id();

            if ($tenantId !== null) {
                $user->setAttribute('tenant_id', $tenantId);
            }
        });
    }

    private function registerRoutes(): void
    {
        Route::middleware('web')
            ->post('/moon-tenant/switch', TenantSwitchController::class)
            ->name('moon-tenant.switch');
    }

    private function registerResources(CoreContract $core): void
    {
        $core->resources([TenantResource::class]);
    }

    private function registerMenu(MenuManagerContract $menu): void
    {
        $menu->add(MenuRBAC::menu(
            MenuItem::make(TenantResource::class, 'tenant.title')
                ->icon('s.building-office')
                ->translatable('moon-tenant::ui'),
        ));
    }
}
