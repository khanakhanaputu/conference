<?php

namespace App\Providers;

use App\Models\MenuItem;
use App\Models\Partner;
use App\Support\Settings;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Settings::class);
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        // Data yang dibutuhkan setiap halaman publik: menu navigasi dan logo pendukung di footer.
        View::composer('layouts.site', function ($view) {
            $menu = MenuItem::tree();

            $view->with([
                'menu' => $menu,
                'footerMenu' => $menu->flatMap(fn ($item) => $item->children->isNotEmpty() ? $item->children : [$item]),
                'footerPartners' => Partner::active()
                    ->whereIn('type', ['organizer', 'supporter'])
                    ->ordered()
                    ->get(),
            ]);
        });

        View::composer('layouts.admin', function ($view) {
            $view->with('unreadMessages', \App\Models\Message::unread()->count());
        });
    }
}
