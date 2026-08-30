<?php

namespace App\Providers;

use App\Models\SiteSetting;
use App\Models\Service;
use App\Models\SocialLink;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(
            ['components.layouts.app', 'components.brand', 'components.site-footer', 'components.site-header', 'components.recaptcha', 'contact.create'],
            fn ($view) => $view->with('siteSettings', SiteSetting::values()),
        );

        View::composer(['components.site-header', 'components.site-footer'], function ($view): void {
            $socialLinks = Schema::hasTable('social_links') ? Cache::rememberForever('footer-social-links', fn () => SocialLink::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(['name', 'icon', 'url'])) : collect();

            if ($socialLinks->isEmpty()) {
                $socialLinks = collect([
                    (object) ['name' => 'Facebook', 'icon' => 'facebook', 'url' => 'https://www.facebook.com/'],
                    (object) ['name' => 'Instagram', 'icon' => 'instagram', 'url' => 'https://www.instagram.com/'],
                    (object) ['name' => 'LinkedIn', 'icon' => 'linkedin', 'url' => 'https://www.linkedin.com/'],
                    (object) ['name' => 'YouTube', 'icon' => 'youtube', 'url' => 'https://www.youtube.com/'],
                ]);
            }

            $view->with('socialLinks', $socialLinks);
        });
        View::composer('components.site-header', function ($view): void {
            $view->with('headerServices', Schema::hasTable('services') ? Cache::rememberForever('header-services', fn () => Service::query()
                    ->where('status', 'published')
                    ->orderByDesc('is_featured')
                    ->orderBy('sort_order')
                    ->get(['id', 'title', 'slug'])) : collect());
        });
    }
}
