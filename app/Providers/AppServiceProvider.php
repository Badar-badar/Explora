<?php

namespace App\Providers;

use App\Repositories\SiteSettingRepository;
use App\Repositories\AdminNavigationRepository;
use App\Repositories\BrandRepository;
use App\Repositories\CategoryRepository;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.app', 'pages.*', 'partials.header', 'partials.footer'], function ($view) {
            $view->with('siteSettings', app(SiteSettingRepository::class)->publicValues());
        });

        View::composer('partials.header', function ($view) {
            $view->with('headerBrands', app(BrandRepository::class)->navigationLinks());
        });

        View::composer('partials.footer', function ($view) {
            $view->with('footerBrands', app(BrandRepository::class)->footerLinks());
            $view->with('footerCategories', app(CategoryRepository::class)->footerLinks());
        });

        View::composer('admin.layout.app', function ($view) {
            $adminUser = auth()->user();
            $view->with('navGroups', app(AdminNavigationRepository::class)->groups($adminUser));
            $view->with('adminUser', $adminUser);
            $view->with('siteSettings', app(SiteSettingRepository::class)->publicValues());
            $view->with('activePromptCount', \App\Models\AiPrompt::where('is_active', true)->count());
        });
    }
}
