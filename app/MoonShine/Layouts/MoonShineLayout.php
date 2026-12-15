<?php

declare(strict_types=1);

namespace App\MoonShine\Layouts;

use Modules\MoonTenant\MoonShine\Components\TenantSwitcher;
use Modules\MoonTenant\Providers\MoonTenantServiceProvider;
use MoonShine\Laravel\Layouts\AppLayout;
use MoonShine\UI\Components\Layout\Favicon;
use MoonShine\UI\Components\Layout\Footer;
use MoonShine\UI\Components\Layout\Header;
use MoonShine\UI\Components\Layout\Layout;

final class MoonShineLayout extends AppLayout
{
    protected function assets(): array
    {
        return [
            ...parent::assets(),
        ];
    }

    // protected function getFaviconComponent(): Favicon
    // {
    //     return parent::getFaviconComponent()->customAssets([
    //         'apple-touch' => 'favicon_path',
    //         '32' => 'favicon_path',
    //         '16' => 'favicon_path',
    //         'safari-pinned-tab' => 'favicon_path',
    //         'web-manifest' => 'favicon_path',
    //     ]);
    // }

    protected function getFooterComponent(): Footer
    {
        return Footer::make()
            ->copyright(
                fn (): string => moonshineConfig()->getTitle()
            )
            ->menu($this->getFooterMenu());
    }

    protected function menu(): array
    {
        return [];
    }

    protected function getHeaderComponent(): Header
    {
        $header = parent::getHeaderComponent();

        if (! app()->providerIsLoaded(MoonTenantServiceProvider::class)) {
            return $header;
        }

        $header->setComponents([
            TenantSwitcher::make(),
            ...$header->getComponents(),
        ]);

        return $header;
    }

    public function build(): Layout
    {
        $isTopBar = moonshineConfig()->get('layout_mode', 'sidebar') === 'topbar';

        $this->topBar = $isTopBar;
        $this->sidebar = ! $isTopBar;

        return parent::build();
    }
}
