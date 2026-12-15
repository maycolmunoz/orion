<?php

declare(strict_types=1);

namespace Modules\MoonTenant\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Modules\MoonTenant\Models\Tenant;
use Modules\MoonTenant\Support\TenantContext;
use MoonShine\Laravel\MoonShineAuth;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        $context = app(TenantContext::class);
        $user = MoonShineAuth::getGuard()->user();

        if ($user === null) {
            $context->clear();

            return $next($request);
        }

        if ($user->isSuperAdmin() === true) {
            $selected = $request->session()->get('moon_tenant_id');
            $tenantId = is_numeric($selected) ? (int) $selected : null;

            if ($tenantId !== null && ! Tenant::query()->whereKey($tenantId)->exists()) {
                $request->session()->forget('moon_tenant_id');
                $tenantId = null;
            }

            $context->set($tenantId, $tenantId !== null);
        } else {
            $tenantId = $user->tenant_id;

            $context->set($tenantId === null ? null : (int) $tenantId, true);
        }

        try {
            return $next($request);
        } finally {
            $context->clear();
        }
    }
}
