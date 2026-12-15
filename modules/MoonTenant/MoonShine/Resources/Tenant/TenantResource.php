<?php

declare(strict_types=1);

namespace Modules\MoonTenant\MoonShine\Resources\Tenant;

use Modules\MoonLaunch\Traits\WithProperties;
use Modules\MoonTenant\Models\Tenant;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Support\Attributes\Icon;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Text;
use Sweet1s\MoonshineRBAC\Traits\WithRolePermissions;

#[Icon('s.building-office')]
/**
 * @extends ModelResource<Tenant>
 */
class TenantResource extends ModelResource
{
    use WithProperties;
    use WithRolePermissions;

    protected string $model = Tenant::class;

    public function __construct()
    {
        $this->title(__('moon-tenant::ui.tenant.title'))
            ->column('name');
    }

    protected function search(): array
    {
        return ['id', 'name'];
    }

    protected function indexFields(): iterable
    {
        return [
            ID::make()->sortable(),
            Text::make('name')->translatable('moon-tenant::ui.tenant'),
        ];
    }

    protected function formFields(): iterable
    {
        return [
            Text::make('name')
                ->translatable('moon-tenant::ui.tenant')
                ->required(),
        ];
    }

    protected function detailFields(): iterable
    {
        return $this->indexFields();
    }
}
