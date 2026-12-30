<?php
namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(\App\Filament\Pages\Login::class)
            ->brandName('NX Admin')
            ->brandLogo(fn () => \App\Support\Media::url(\App\Models\Setting::get('admin_logo'), asset('images/admin-logo.svg')))
            ->darkModeBrandLogo(fn () => \App\Support\Media::url(\App\Models\Setting::get('admin_logo'), asset('images/admin-logo.svg')))
            ->brandLogoHeight('2.25rem')
            ->favicon(fn () => \App\Support\Media::url(\App\Models\Setting::get('site_favicon'), asset('images/admin-logo.svg')))
            // Brand palette: forest green primary, orange for warnings/accents
            ->colors([
                'primary' => Color::hex('#0B8A44'),
                'danger' => Color::Rose,
                'warning' => Color::hex('#FF5000'),
                'success' => Color::Emerald,
                'info' => Color::Sky,
                'gray' => Color::Slate,
            ])
            ->font('Inter', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap')
            // Compact, collapsible console sidebar
            ->sidebarFullyCollapsibleOnDesktop()
            ->sidebarWidth('17rem')
            ->collapsedSidebarWidth('4.75rem')
            ->collapsibleNavigationGroups(true)
            ->navigationGroups([
                NavigationGroup::make('Sales')->icon('heroicon-o-shopping-cart')->collapsed(),
                NavigationGroup::make('Catalog')->icon('heroicon-o-squares-2x2')->collapsed(),
                NavigationGroup::make('Storefront')->icon('heroicon-o-building-storefront')->collapsed(),
                NavigationGroup::make('Inbox')->icon('heroicon-o-inbox')->collapsed(),
                NavigationGroup::make('Reports')->icon('heroicon-o-chart-bar')->collapsed(),
                NavigationGroup::make('Settings')->icon('heroicon-o-cog-6-tooth')->collapsed(),
            ])
            // Admin-only chrome
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => Blade::render('<style>' . file_get_contents(resource_path('css/filament-admin.css')) . '</style>'),
            )
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
                fn (): string => Blade::render(
                    '<div class="nx-login-foot"><a href="{{ url(\'/\') }}" target="_blank">&larr; Back to website</a><span>Secure admin area &middot; authorised staff only</span></div>',
                ),
            )
            ->renderHook(
                PanelsRenderHook::TOPBAR_START,
                fn (): string => Blade::render(
                    '<div class="nx-admin-context"><span class="nx-admin-context__dot"></span><span>Admin Console</span><span class="nx-admin-context__env">{{ $env }}</span></div>',
                    ['env' => strtoupper((string) config('app.env', 'local'))],
                ),
            )
            ->renderHook(
                PanelsRenderHook::SIDEBAR_FOOTER,
                fn (): string => Blade::render(
                    '<div class="nx-admin-sidebar-footer"><span class="nx-admin-sidebar-footer__mark">NX</span><span>Admin Console · v1.0</span></div>',
                ),
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                \App\Filament\Pages\Dashboard::class,
                // listed explicitly so the route exists even when Filament's cached page list is out of date
                \App\Filament\Pages\ManageEmailSettings::class,
                \App\Filament\Pages\ManagePaymentSettings::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                \App\Filament\Widgets\StatsOverviewWidget::class,
                \App\Filament\Widgets\ChartWidget::class,
                \App\Filament\Widgets\OrderStatusChart::class,
                \App\Filament\Widgets\LowStockWidget::class,
                \App\Filament\Widgets\LatestOrdersWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
