<?php

declare(strict_types=1);

namespace Modules\MoonTenant\Tenancy;

class TenantContext
{
    private ?int $tenantId = null;

    private bool $enforced = false;

    public function set(?int $tenantId, bool $enforced): void
    {
        $this->tenantId = $tenantId;
        $this->enforced = $enforced;
    }

    public function clear(): void
    {
        $this->set(null, false);
    }

    public function id(): ?int
    {
        return $this->enforced ? $this->tenantId : null;
    }

    public function isEnforced(): bool
    {
        return $this->enforced;
    }
}
