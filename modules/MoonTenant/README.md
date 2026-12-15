# MoonTenant

Optional shared-database multi-tenancy for Orion. Requires [MoonLaunch](../MoonLaunch/README.md).
Ships disabled — its provider is commented out in `bootstrap/providers.php`.

## 🚀 Enabling it

1.  Uncomment `MoonTenantServiceProvider::class` in `bootstrap/providers.php`.
2.  `php artisan migrate` — creates `tenants` and adds nullable `users.tenant_id`.
3.  `php artisan launch:permissions` — **with the module enabled**, so `TenantResource.*` permissions exist.

Commenting the provider back out removes the resource, route, switcher and scoping, and leaves the
tables untouched. The header selector is injected from `app/MoonShine/Layouts/MoonShineLayout.php`
only while the provider is loaded.

## 🔒 How scope works

-   `TenantResource` manages tenants through RBAC (`TenantResource.*` permissions).
-   The header selector and `POST /moon-tenant/switch` (`moon-tenant.switch`) are Super Admin only.
-   Super Admins see all rows until they pick a tenant; the choice is stored in session
    (`moon_tenant_id`). Other users are pinned to `users.tenant_id` and see no scoped rows when it is null.
-   `ResolveTenant` enforces the context on MoonShine routes and clears it after each request.
    Commands, jobs and routes outside the panel see all rows unless you apply `ResolveTenant` or
    set/clear `Modules\MoonTenant\Tenancy\TenantContext` yourself.
-   `User` is scoped and gets `tenant_id` automatically. Since `tenant_id` is not in `$fillable`,
    assign existing users explicitly: `$user->forceFill(['tenant_id' => $tenant->id])->save();`
-   Deleting a tenant sets its users' `tenant_id` to null.

## 🧩 Isolating your own models

Add a nullable indexed `tenant_id` column and use the trait:

```php
use Modules\MoonTenant\Traits\BelongsToTenant;

class Invoice extends Model
{
    use BelongsToTenant;
}
```

The trait adds the global scope, fills `tenant_id` on create and provides the `tenant()` relation.

## 📏 Limits

-   One tenant per user; no memberships.
-   Roles and permissions stay global.
-   Resolution comes from the session/user, not subdomains or separate databases.

## 🧪 Testing

```bash
vendor/bin/sail artisan test --testsuite=Modules
```

The suite stays green while the provider is commented out; the module tests skip themselves.
