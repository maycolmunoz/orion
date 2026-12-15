# MoonTenant

Optional multi-tenancy starter for Orion: one shared database, a `tenants` table, a `tenant_id`
column on `users` and on the models you opt in, and a tenant switcher for Super Admins.
**Ships disabled** — its provider is commented out in `bootstrap/providers.php`.
Depends on [MoonLaunch](../MoonLaunch/README.md).

## 📦 What you get

-   `tenants` table + `Tenant` model + `tenant-resource` to manage tenants.
-   `BelongsToTenant` trait for the models that must be isolated.
-   `TenantContext` + `ResolveTenant` middleware, attached to the MoonShine panel.
-   A tenant selector in the panel header, visible to Super Admins only.

## 🚀 Enabling it

1.  Uncomment `MoonTenantServiceProvider::class` in `bootstrap/providers.php`.
2.  `php artisan migrate` — creates `tenants` and adds nullable `users.tenant_id`.
3.  `php artisan launch:permissions` — **with the module enabled.** It scans registered resources, so
    `TenantResource.*` permissions don't exist otherwise and the menu item stays hidden for everyone.

Commenting the provider back out removes the resource, route, switcher and scoping, and leaves the
tables untouched.

## 🔒 How tenant scope works

-   **Super Admin** (role id `1`): sees every row by default. Picking a tenant in the header selector
    stores it in the session and filters every tenant-scoped model to it; clearing it (`All tenants`)
    removes the filter.
-   **Any other user**: pinned to `users.tenant_id`, session selections are ignored. A user with no
    tenant sees no tenant-scoped rows.
-   Scope is enforced inside the MoonShine panel by `ResolveTenant` and cleared when the request ends.

`User` is scoped automatically from the provider, so `AdminResource` lists only the current tenant's
admins. New users created while a tenant is active inherit its `tenant_id`.

## 🧩 Isolating your own models

Add a nullable `tenant_id` column (with an index) and use the trait:

```php
use Modules\MoonTenant\Traits\BelongsToTenant;

class Invoice extends Model
{
    use BelongsToTenant;
}
```

The trait adds the global scope, fills `tenant_id` from the current tenant on create, and provides an
`invoice->tenant` relation. Use `TenantContext` (`app(TenantContext::class)`) when you need the
current tenant id outside the trait.

## 📏 Limits

-   One tenant per user, not memberships.
-   Roles and permissions stay global (no per-tenant RBAC).
-   Tenant resolution comes from the session/user, not subdomains or separate databases.
-   `scope` only runs on the MoonShine panel unless you reuse `ResolveTenant` on your own routes.

## 📋 Requirements

Built against the same stack as the starter (PHP `^8.4.1`, Laravel `v13`, MoonShine `v4`), and
requires MoonLaunch.

## 🧪 Testing

```bash
vendor/bin/sail artisan test --testsuite=Modules
```

The suite is green whether the module is enabled or not: its tests remove themselves when the
provider is commented out.
