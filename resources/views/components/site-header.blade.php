@php
$beforeServices = [
    ['label' => 'Home', 'href' => route('home'), 'active' => request()->is('/')],
    ['label' => 'About', 'href' => route('about'), 'active' => request()->is('about')],
];
$afterServices = [
    ['label' => 'Portfolio', 'href' => route('portfolio.index'), 'active' => request()->is('portfolio*')],
    ['label' => 'Blog', 'href' => route('blog.index'), 'active' => request()->is('blog*')],
    ['label' => 'Contact', 'href' => route('contact.create'), 'active' => request()->is('contact')],
];
$servicesActive = request()->is('services*');
$contactEmail = $siteSettings->get('contact_email') ?: 'info@digitalagencyktm.com';
$contactPhone = $siteSettings->get('contact_phone') ?: '+1.2013775952';
$contactAddress = $siteSettings->get('contact_address') ?: '3702 Valley View Ln, Irving, Texas, 75062, US';
@endphp
<header class="site-header sticky top-0 z-50 bg-white">
<div class="header-topbar hidden lg:block">
    <div class="header-topbar__inner">
        <div class="header-topbar__group">
            <a href="mailto:{{ $contactEmail }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18v12H3zM4 7l8 6 8-6"/></svg>{{ $contactEmail }}</a>
            <span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12Z"/><circle cx="12" cy="9" r="2.3"/></svg>{{ $contactAddress }}</span>
        </div>
        <div class="header-topbar__right">
            <a href="tel:{{ preg_replace('/[^+0-9]/', '', $contactPhone) }}" class="header-topbar__phone"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="2"/><path d="M10 18h4"/></svg>{{ $contactPhone }}</a>
            <nav class="header-topbar__socials" aria-label="Social media links">
                @foreach($socialLinks as $social)<a href="{{ $social->url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social->name }} (opens in a new tab)"><x-social-icon :platform="$social->icon" /></a>@endforeach
            </nav>
        </div>
    </div>
</div>
<div class="header-main mx-auto flex max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">
<a wire:navigate href="{{ route('home') }}" class="shrink-0 rounded-control lg:hidden" aria-label="Digital Agency Ktm home"><x-brand mobile /></a><a wire:navigate href="{{ route('home') }}" class="hidden shrink-0 rounded-control lg:inline-flex" aria-label="Digital Agency Ktm home"><x-brand /></a>
<nav class="hidden items-center gap-1 lg:flex" aria-label="Primary navigation">
@foreach($beforeServices as $link)<a wire:navigate href="{{ $link['href'] }}" @class(['rounded-control px-3 py-2 text-sm font-semibold transition','bg-brand-50 text-brand-700'=>$link['active'],'text-slate-600 hover:bg-slate-100'=>!$link['active']]) @if($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>@endforeach
<div class="services-menu group relative">
<a wire:navigate href="{{ route('services.index') }}" aria-haspopup="true" @class(['flex items-center gap-1 rounded-control px-3 py-2 text-sm font-semibold transition','bg-brand-50 text-brand-700'=>$servicesActive,'text-slate-600 hover:bg-slate-100'=>!$servicesActive])>Services <svg class="size-4 transition duration-200 group-hover:rotate-180 group-focus-within:rotate-180" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 7 5 5 5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
<div class="services-menu__dropdown absolute left-0 top-full z-50 w-80 pt-3">
<div class="rounded-card border border-brand-100 bg-white p-2 shadow-card">
<a wire:navigate href="{{ route('services.index') }}" class="flex items-center justify-between rounded-control bg-brand-50 px-4 py-3 text-sm font-bold text-brand-700">All Services <span aria-hidden="true">&rarr;</span></a>
<div class="mt-1 grid">@foreach($headerServices as $service)<a wire:navigate href="{{ route('services.show', $service) }}" @class(['block rounded-control px-4 py-3 text-sm font-semibold transition','bg-creative-pink/10 text-creative-pink'=>request()->is('services/'.$service->slug),'text-slate-700 hover:bg-brand-50 hover:text-brand-700'=>!request()->is('services/'.$service->slug)])>{{ $service->title }}</a>@endforeach</div>
</div>
</div>
</div>
@foreach($afterServices as $link)<a wire:navigate href="{{ $link['href'] }}" @class(['rounded-control px-3 py-2 text-sm font-semibold transition','bg-brand-50 text-brand-700'=>$link['active'],'text-slate-600 hover:bg-slate-100'=>!$link['active']]) @if($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>@endforeach
</nav>
<div class="header-actions hidden items-center lg:flex">
    @auth<a wire:navigate href="{{ route('dashboard') }}" class="header-signin">Dashboard</a>@else<a wire:navigate href="{{ route('login') }}" class="header-signin">Sign in</a>@endauth
    <a wire:navigate href="{{ route('services.index') }}" class="header-icon-button" aria-label="Browse services"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="6"/><path d="m16 16 4 4"/></svg></a>
    <button type="button" class="header-menu-button" data-sidebar-open aria-label="Open sidebar menu" aria-controls="agency-sidebar" aria-expanded="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7h14M5 12h14M5 17h14"/></svg></button>
</div>
<div class="agency-sidebar" data-sidebar-root aria-hidden="true">
    <button type="button" class="agency-sidebar__backdrop" data-sidebar-close aria-label="Close sidebar menu"></button>
    <aside id="agency-sidebar" class="agency-sidebar__panel" role="dialog" aria-modal="true" aria-labelledby="agency-sidebar-title">
        <div class="agency-sidebar__head">
            <x-brand class="text-white" />
            <button type="button" data-sidebar-close aria-label="Close sidebar menu"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
        </div>
        <div class="agency-sidebar__body">
            <p class="agency-sidebar__eyebrow">Explore Digital Agency Ktm</p>
            <h2 id="agency-sidebar-title">Everything digital, in one place.</h2>
            <nav class="agency-sidebar__nav" aria-label="Sidebar navigation">
                @foreach([...$beforeServices, ['label' => 'Services', 'href' => route('services.index'), 'active' => $servicesActive], ...$afterServices] as $link)
                    <a wire:navigate href="{{ $link['href'] }}" @if($link['active']) aria-current="page" @endif>{{ $link['label'] }}<span aria-hidden="true">↗</span></a>
                @endforeach
            </nav>
            <div class="agency-sidebar__contact">
                <p>Contact details</p>
                <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
                <a href="tel:{{ preg_replace('/[^+0-9]/', '', $contactPhone) }}">{{ $contactPhone }}</a>
                <span>{{ $contactAddress }}</span>
            </div>
        </div>
        <div class="agency-sidebar__auth">
            @auth
                <a wire:navigate href="{{ route('dashboard') }}">Dashboard</a>
            @else
                <a wire:navigate href="{{ route('login') }}">Sign in</a>
                <a wire:navigate href="{{ route('register') }}" class="agency-sidebar__register">Register</a>
            @endauth
        </div>
    </aside>
</div>
<details class="mobile-menu lg:hidden">
<summary class="mobile-menu__toggle" aria-label="Toggle mobile navigation"><span class="mobile-menu__open inline-flex items-center gap-2"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg> Menu</span><span class="mobile-menu__close" aria-hidden="true"><svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 6 12 12M18 6 6 18"/></svg></span></summary>
<div class="mobile-menu__backdrop" aria-hidden="true"></div>
<aside class="mobile-menu__panel" aria-label="Mobile menu">
<div class="border-b border-white/10 px-6 pb-6 pt-7"><x-brand mobile class="text-white" /><p class="mt-4 text-sm leading-6 text-slate-400">Strategy, creativity, and digital growth in one practical partnership.</p></div>
<nav class="grid gap-1 px-4 py-5" aria-label="Mobile navigation">
@foreach($beforeServices as $link)<a wire:navigate href="{{ $link['href'] }}" @class(['rounded-control px-4 py-3 text-sm font-semibold transition','bg-white/10 text-white'=>$link['active'],'text-slate-300 hover:bg-white/10 hover:text-white'=>!$link['active']]) @if($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>@endforeach
<details class="group/mobile" @if($servicesActive) open @endif>
<summary @class(['flex cursor-pointer list-none items-center justify-between rounded-control px-4 py-3 text-sm font-semibold transition','bg-white/10 text-white'=>$servicesActive,'text-slate-300 hover:bg-white/10 hover:text-white'=>!$servicesActive])>Services <svg class="size-4 transition group-open/mobile:rotate-180" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="m5 7 5 5 5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></summary>
<div class="ml-3 mt-1 grid border-l border-white/10 pl-3"><a wire:navigate href="{{ route('services.index') }}" class="rounded-control px-4 py-2.5 text-sm font-bold text-accent-400 hover:bg-white/10">All Services</a>@foreach($headerServices as $service)<a wire:navigate href="{{ route('services.show', $service) }}" @class(['rounded-control px-4 py-2.5 text-sm font-medium','bg-white/10 text-white'=>request()->is('services/'.$service->slug),'text-slate-400 hover:bg-white/10 hover:text-white'=>!request()->is('services/'.$service->slug)])>{{ $service->title }}</a>@endforeach</div>
</details>
@foreach($afterServices as $link)<a wire:navigate href="{{ $link['href'] }}" @class(['rounded-control px-4 py-3 text-sm font-semibold transition','bg-white/10 text-white'=>$link['active'],'text-slate-300 hover:bg-white/10 hover:text-white'=>!$link['active']]) @if($link['active']) aria-current="page" @endif>{{ $link['label'] }}</a>@endforeach
</nav>
<div class="mt-auto border-t border-white/10 p-4">@auth<a wire:navigate href="{{ route('dashboard') }}" class="block rounded-control px-4 py-3 text-sm font-semibold text-white hover:bg-white/10">Dashboard</a><form method="POST" action="{{ route('logout') }}">@csrf<x-ui.button type="submit" variant="ghost" class="w-full text-slate-300 hover:bg-white/10 hover:text-white">Sign out</x-ui.button></form>@else<a wire:navigate href="{{ route('login') }}" class="block rounded-control px-4 py-3 text-sm font-semibold text-white hover:bg-white/10">Sign in</a>@endauth<x-ui.button href="{{ route('quote.create') }}" class="mt-2 w-full">Get a quote</x-ui.button></div>
</aside>
</details>
</div></header>
