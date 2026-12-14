<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Reports;
use App\Filament\Widgets\ChurchStats;
use App\Filament\Widgets\FundPerformance;
use App\Filament\Widgets\GivingChart;
use App\Filament\Widgets\LatestDonations;
use App\Filament\Widgets\UpcomingEvents;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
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
            ->brandName('Zomba Calvary Family Church')
            ->brandLogo(asset('images/logo.png').'?v='.filemtime(public_path('images/logo.png')))
            ->brandLogoHeight('2rem')
            ->favicon(asset('images/favicon.png').'?v='.filemtime(public_path('images/favicon.png')))
            ->colors([
                'primary' => Color::hex('#0B1F3A'),
                'warning' => Color::hex('#C9A227'),
                'success' => Color::Emerald,
                'info' => Color::Sky,
                'danger' => Color::Rose,
            ])
            ->navigationGroups([
                NavigationGroup::make('People'),
                NavigationGroup::make('Giving'),
                NavigationGroup::make('Communication'),
                NavigationGroup::make('Events & Facilities'),
                NavigationGroup::make('Volunteers'),
                NavigationGroup::make('Children'),
                NavigationGroup::make('Reports'),
                NavigationGroup::make('Administration'),
            ])
            ->navigationItems([
                NavigationItem::make('Check-in kiosk')
                    ->url(fn () => route('kiosk.index'))
                    ->icon('heroicon-o-computer-desktop')
                    ->group('Children')
                    ->openUrlInNewTab(),
                NavigationItem::make('Public website')
                    ->url(fn () => route('home'))
                    ->icon('heroicon-o-globe-alt')
                    ->group('Administration')
                    ->openUrlInNewTab(),
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
                Reports::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                ChurchStats::class,
                GivingChart::class,
                FundPerformance::class,
                LatestDonations::class,
                UpcomingEvents::class,
                Widgets\AccountWidget::class,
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
