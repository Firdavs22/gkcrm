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
use App\Models\Organization;
use App\Support\OrganizationContext;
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
            ->sidebarCollapsibleOnDesktop()
            ->id('admin')
            ->path('admin')
            ->login(\App\Filament\Pages\Auth\Login::class)
            ->brandName(function () {
                $organizationId = OrganizationContext::currentId();
                return $organizationId
                    ? (Organization::find($organizationId)?->name ?? '22GK CRM')
                    : '22GK CRM';
            })
            ->brandLogo(function () {
                $organizationId = OrganizationContext::currentId();
                $organization = $organizationId ? Organization::find($organizationId) : null;
                $logo = $organization?->branding['logo'] ?? null;
                return $logo ? asset('storage/' . $logo) : null;
            })
            ->brandLogoHeight('3rem')
            ->colors([
                'primary' => '#4A91CD', // Blue
                'success' => '#83C696', // Green
                'warning' => '#F1C49E', // Peach
                'info' => '#D0E3F4',    // Light Blue
            ])
            ->navigationGroups([
                \Filament\Navigation\NavigationGroup::make()
                    ->label('Направления')
                    ->icon('heroicon-o-rectangle-group')
                    ->collapsible(true),
                \Filament\Navigation\NavigationGroup::make()
                    ->label('Настройки')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->collapsible(true)
                    ->collapsed(true),
            ])
            ->navigationItems(
                \Illuminate\Support\Facades\Cache::remember('nav_products', 300, fn() => \App\Models\Product::all())->map(
                    fn($product) =>
                    \Filament\Navigation\NavigationItem::make($product->name)
                        ->group('Направления')
                        ->icon('heroicon-o-rectangle-group')
                        ->url('/admin/groups?tableFilters[product][value]=' . $product->id, shouldOpenInNewTab: false)
                )->toArray()
            )
            ->renderHook(
                'panels::sidebar.nav.start',
                fn() => new \Illuminate\Support\HtmlString('
                    <style>
                        .fi-sidebar-nav {
                            display: flex;
                            flex-direction: column;
                            height: 100%;
                        }
                        .fi-sidebar-nav > ul {
                            flex: 1;
                            display: flex;
                            flex-direction: column;
                        }
                        .fi-sidebar-nav > ul > li:last-child {
                            margin-top: auto;
                        }
                    </style>
                ')
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                // Custom dashboard is auto-discovered
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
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
                \App\Http\Middleware\CheckUserStatus::class,
            ]);
    }
}
