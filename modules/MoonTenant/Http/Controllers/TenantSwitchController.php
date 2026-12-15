<?php

declare(strict_types=1);

namespace Modules\MoonTenant\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use MoonShine\Laravel\MoonShineAuth;

class TenantSwitchController
{
    public function __invoke(Request $request): RedirectResponse
    {
        $user = MoonShineAuth::getGuard()->user();

        abort_unless($user?->isSuperAdmin() === true, 403);

        $data = $request->validate([
            'tenant_id' => ['nullable', 'integer', Rule::exists('tenants', 'id')],
        ]);

        $tenantId = isset($data['tenant_id']) ? (int) $data['tenant_id'] : null;

        if ($tenantId === null) {
            $request->session()->forget('moon_tenant_id');
        } else {
            $request->session()->put('moon_tenant_id', $tenantId);
        }

        return back();
    }
}
