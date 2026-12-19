<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\GenderChart;
use App\Filament\Widgets\KitStatsOverview;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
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
            ->brandName('حقيبة الابتكار والتعبير لليافعين')
            ->font(
                'Cairo, Tajawal',
                url: 'https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&family=Tajawal:wght@400;500;700;800;900&display=swap',
            )
            ->maxContentWidth('full')
            ->sidebarCollapsibleOnDesktop()
            ->colors([
                'primary' => Color::hex('#1CABE2'),
            ])
            ->navigationGroups([
                'الميدان',
                'الإدارة',
                'المرجعيات',
            ])
            ->navigationItems([
                NavigationItem::make('بوابة عرض البيانات')
                    ->url(fn (): string => route('data.index'))
                    ->icon(Heroicon::OutlinedEye)
                    ->visible(fn (): bool => auth()->user()?->hasPermission('data.view') ?? false)
                    ->sort(99),
            ])
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString(<<<'HTML'
<style>
    :root {
        --font-sans: 'Cairo', 'Tajawal', sans-serif;
    }

    body,
    .fi-body {
        font-family: 'Cairo', 'Tajawal', sans-serif !important;
    }

    /* إزالة سهم المتصفح المزدوج وإخفاء picker-icon في Chromium الحديث */
    select.fi-select-input {
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        appearance: none !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%2394a3b8' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important;
        background-size: 1.15rem 1.15rem !important;
        background-position: right 0.5rem center !important;
        padding-inline-end: 2.1rem !important;
        min-height: 2.25rem;
    }

    select.fi-select-input::picker-icon {
        display: none !important;
    }

    html[dir="rtl"] select.fi-select-input {
        background-position: left 0.5rem center !important;
    }

    /* إخفاء السهم المضاف من بعض مكونات Filament لتفادي التكرار */
    .fi-select-input-ctn > svg,
    .fi-input-wrp-suffix:has(> .fi-icon-btn) {
        display: flex;
    }

    /* ضبط محاذاة بطاقات المؤشرات للغة العربية RTL */
    html[dir="rtl"] .fi-wi-stats-overview-stat-content {
        display: grid;
        justify-items: start;
        text-align: right;
    }
    html[dir="rtl"] .fi-wi-stats-overview-stat-label-ctn,
    html[dir="rtl"] .fi-wi-stats-overview-stat-value,
    html[dir="rtl"] .fi-wi-stats-overview-stat-description {
        width: 100%;
        text-align: right !important;
        justify-content: flex-start !important;
    }

    /* ضبط اتجاه حقول الهاتف والبريد الإلكتروني */
    input[type="tel"],
    input[type="email"] {
        direction: ltr;
        text-align: right;
    }

    /* تحسين وضوح نص منطقة رفع الملفات (FilePond) في الوضعين الفاتح والداكن */
    .filepond--drop-label,
    .filepond--drop-label label {
        color: #64748b !important;
        cursor: pointer;
    }
    .dark .filepond--drop-label,
    .dark .filepond--drop-label label {
        color: #e2e8f0 !important;
    }
    .filepond--panel-root {
        border: 1px dashed rgba(148, 163, 184, 0.5) !important;
    }
</style>
HTML)
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                KitStatsOverview::class,
                GenderChart::class,
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
                \App\Http\Middleware\SecurityHeaders::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                \App\Http\Middleware\EnsureActiveUser::class,
            ]);
    }
}
