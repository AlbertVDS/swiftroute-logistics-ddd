<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Filament\Navigation\NavigationGroup;
use Filament\Support\Icons\Heroicon;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->colors([
                'primary' => Color::Amber,
            ])
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Fleet Management')
                    ->icon(Heroicon::Truck),
                NavigationGroup::make()
                    ->label('Routing Management')
                    ->icon(Heroicon::Map),
                NavigationGroup::make()
                    ->label(fn (): string => __('navigation.settings'))
                    ->icon(Heroicon::OutlinedCog6Tooth)
                    ->collapsed(),
            ])
            ->discoverResources(in: app_path('Domains/Identity/Resources'), for: 'App\Domains\Identity\Resources')
            ->discoverPages(in: app_path('Domains/Identity/Resources/Pages'), for: 'App\Domains\Identity\Resources\Pages')
            ->discoverResources(in: app_path('Domains/Fleet/Resources'), for: 'App\Domains\Fleet\Resources')
            ->discoverPages(in: app_path('Domains/Fleet/Resources/Pages'), for: 'App\Domains\Fleet\Resources\Pages')
            ->discoverResources(in: app_path('Domains/Routing/Resources'), for: 'App\Domains\Routing\Resources')
            ->discoverPages(in: app_path('Domains/Routing/Resources/Pages'), for: 'App\Domains\Routing\Resources\Pages')

            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Domains/Identity/Resources/Widgets'), for: 'App\Domains\Identity\Resources\Widgets')
            ->discoverWidgets(in: app_path('Domains/Fleet/Resources/Widgets'), for: 'App\Domains\Fleet\Resources\Widgets')
            ->discoverWidgets(in: app_path('Domains/Routing/Resources/Widgets'), for: 'App\Domains\Routing\Resources\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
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
