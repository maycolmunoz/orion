<?php

declare(strict_types=1);

namespace Modules\MoonTenant\MoonShine\Components;

use Modules\MoonTenant\Models\Tenant;
use Modules\MoonTenant\Tenancy\TenantContext;
use MoonShine\Laravel\MoonShineAuth;
use MoonShine\UI\Components\MoonShineComponent;

/**
 * @method static static make()
 */
class TenantSwitcher extends MoonShineComponent
{
    protected string $view = 'moon-tenant::components.tenant-switcher';

    protected function systemViewData(): array
    {
        $isSuperAdmin = MoonShineAuth::getGuard()->user()?->isSuperAdmin() === true;

        return [
            ...parent::systemViewData(),
            'isSuperAdmin' => $isSuperAdmin,
            'tenants' => $isSuperAdmin
                ? Tenant::query()->orderBy('name')->get(['id', 'name'])
                : collect(),
            'currentId' => app(TenantContext::class)->id(),
        ];
    }
}
