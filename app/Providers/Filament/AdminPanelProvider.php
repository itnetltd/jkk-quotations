<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()

            // ===== Branding (Modern SaaS look) =====
            ->brandName('JKK INTERNATIONAL AFRICA LTD')
            // Put logo in: public/images/jkk-logo.png
            ->brandLogo(asset('images/jkk-logo.png'))
            ->brandLogoHeight('2.25rem')

            // ===== UX polish =====
            ->sidebarCollapsibleOnDesktop()
            ->maxContentWidth('full')

            // ===== Colors =====
            // Keep Amber for now (as you had). Later we can set exact HEX from your logo.
            ->colors([
                'primary' => Color::Amber,
            ])

            // ===== Auto discovery =====
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')

            // ===== Dashboard Widgets =====
            // Keep existing widgets AND add your modern dashboard widgets.
            ->widgets([
    \App\Filament\Widgets\QuickActionsWidget::class,
    \App\Filament\Widgets\QuotationsStats::class,
    \App\Filament\Widgets\QuotationsTrendChart::class,
    \App\Filament\Widgets\QuotationsByStatusChart::class,
    \App\Filament\Widgets\RecentQuotations::class,
])


            // ===== Middleware (unchanged) =====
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
