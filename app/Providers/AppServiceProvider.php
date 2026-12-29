<?php
namespace App\Providers;

use App\Models\Category;
use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // APP_URL says https -> always generate https links (images, assets, redirects), even if the
        // proxy in front of PHP does not pass the scheme.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }


        // Build uploaded-file URLs from the address the site is actually opened on, so images in the admin
        // keep working when APP_URL is missing the port, subfolder or https.
        if (!$this->app->runningInConsole()) {
            config(['filesystems.disks.public.url' => rtrim(asset('storage'), '/')]);
            \Illuminate\Support\Facades\Storage::forgetDisk('public');
        }

        Paginator::useBootstrapFive();

        try {
            $settings = Setting::merged();
            \App\Support\MailSettings::apply($settings);
            $navCategories = \Illuminate\Support\Facades\Cache::remember('nav.categories', 600, fn () => Category::where('is_active', true)->orderBy('sort_order')->get());

            // Share as both names for compatibility (views use $settings).
            View::share('settings', $settings);
            View::share('siteSettings', $settings);
            View::share('navCategories', $navCategories);
            foreach (['header', 'footer', 'support'] as $loc) {
                View::share($loc.'Menu', \App\Models\MenuItem::forLocation($loc));
            }
        } catch (\Throwable $e) {
            View::share('settings', \App\Support\SiteDefaults::all());
            View::share('siteSettings', \App\Support\SiteDefaults::all());
            View::share('navCategories', collect());
            foreach (['header', 'footer', 'support'] as $loc) View::share($loc.'Menu', collect());
        }
    }
}
