<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Banner;
use App\Models\PortfolioProject;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $banner = Banner::query()->where('page_key', 'home')->where('is_active', true)->first();

        $primarySlide = [
            'title' => $banner?->title ?: 'Digital work built to move your business forward.',
            'description' => $banner?->description ?: 'We bring websites, marketing, SEO, hosting, and ongoing support into one clear, maintainable digital partnership.',
            'primary_label' => $banner?->button_text,
            'primary_url' => $banner?->button_url,
            'image' => $banner?->image && Storage::disk('public')->exists($banner->image) ? $banner->image : 'banners/library/slider-digital-growth-v2.png',
            'image_alt' => $banner?->title ?: 'Digital growth strategy and analytics workspace',
        ];

        return view('home', [
            'hero' => $primarySlide,
            'heroSlides' => collect([
                $primarySlide,
                [
                    'title' => 'Ideas transformed into digital experiences.',
                    'description' => 'We combine thoughtful design and dependable technology to create experiences that connect with people.',
                    'primary_label' => 'Discover our work',
                    'primary_url' => '/services',
                    'image' => 'banners/library/slider-web-design-v2.png',
                    'image_alt' => 'Website design and digital experience services',
                ],
                [
                    'title' => 'Build a stronger presence online.',
                    'description' => 'From search visibility to focused campaigns, we help your business attract attention and convert it into growth.',
                    'primary_label' => 'Grow with us',
                    'primary_url' => '/request-quote',
                    'image' => 'banners/library/slider-marketing-v2.png',
                    'image_alt' => 'Digital marketing and business growth services',
                ],
                [
                    'title' => 'Technology shaped around your ambition.',
                    'description' => 'Fast, maintainable websites and digital platforms built to support your team today and scale tomorrow.',
                    'primary_label' => 'Let’s work together',
                    'primary_url' => '/contact',
                    'image' => 'banners/library/slider-collaboration-v2.png',
                    'image_alt' => 'Creative and technical team collaborating',
                ],
            ]),
            'services' => Service::query()->where('status', 'published')->orderByDesc('is_featured')->orderBy('sort_order')->limit(8)->get(['id', 'title', 'slug', 'summary']),
            'projects' => PortfolioProject::query()->with('category:id,name')->where('status', 'published')->orderByDesc('is_featured')->orderBy('sort_order')->limit(4)->get(['id', 'portfolio_category_id', 'title', 'slug', 'summary', 'cover_image']),
            'testimonials' => Testimonial::query()->where('status', 'published')->orderByDesc('is_featured')->orderBy('sort_order')->limit(3)->get(['id', 'name', 'role', 'company', 'content', 'rating', 'avatar']),
            'posts' => BlogPost::query()->with(['author:id,name', 'category:id,name'])->where('status', 'published')->whereNotNull('published_at')->where('published_at', '<=', now())->latest('published_at')->limit(4)->get(['id', 'user_id', 'blog_category_id', 'title', 'slug', 'excerpt', 'featured_image', 'published_at']),
        ]);
    }
}
