@if ($isSuperAdmin)
    <form method="POST" action="{{ route('moon-tenant.switch') }}" class="flex items-center gap-2">
        @csrf
        <label for="moon-tenant-selector" class="sr-only">{{ __('moon-tenant::ui.switcher.label') }}</label>
        <select
            id="moon-tenant-selector"
            name="tenant_id"
            class="form-select"
            onchange="this.form.submit()"
        >
            <option value="">{{ __('moon-tenant::ui.switcher.all') }}</option>
            @foreach ($tenants as $tenant)
                <option value="{{ $tenant->id }}" @selected($currentId === $tenant->id)>{{ $tenant->name }}</option>
            @endforeach
        </select>
    </form>
@endif
