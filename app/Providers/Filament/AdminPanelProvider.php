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
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;

class AdminPanelProvider extends PanelProvider
{


       public function boot(): void
{
    FilamentAsset::register([
        Css::make(
            'atelie-admin',
            resource_path('css/filament-admin.css')
        ),
    ]);
}

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()

            // Identidade visual
            ->brandName('Ateliê Criativo Personalizados')
            ->brandLogo(asset('images/brand/logo.webp'))
            ->darkModeBrandLogo(asset('images/brand/logo.webp'))
            ->brandLogoHeight('6rem')
            ->favicon(asset('images/brand/logo.webp'))

            // Paleta de cores
            ->colors([
                'primary' => Color::hex('#00A0EE'),
                'success' => Color::hex('#16856B'),
                'warning' => Color::hex('#D97706'),
                'danger' => Color::hex('#DC2626'),
                'info' => Color::hex('#01214A'),
                'gray' => Color::Slate,
            ])

            // Aparência do painel
            ->darkMode(false)
            ->sidebarCollapsibleOnDesktop()

            // Recursos administrativos
            ->discoverResources(
                in: app_path('Filament/Resources'),
                for: 'App\Filament\Resources'
            )

            // Páginas administrativas
            ->discoverPages(
                in: app_path('Filament/Pages'),
                for: 'App\Filament\Pages'
            )
            ->pages([
                Dashboard::class,
            ])

            // Widgets do Dashboard
            ->discoverWidgets(
                in: app_path('Filament/Widgets'),
                for: 'App\Filament\Widgets'
            )
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])

            // Middlewares
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])

            // Autenticação administrativa
            ->authMiddleware([
                Authenticate::class,
            ]);
    }

 
}
