<x-layouts.app title="Digital Agency" description="Digital Agency Ktm builds practical websites, digital marketing campaigns, SEO strategies, hosting solutions, and maintainable online experiences.">
@php $heroUrl=fn(?string $value,string $fallback):string=>str_starts_with($value?:'','http')?$value:url($value?:$fallback); @endphp
<section class="hero-slider" data-hero-slider aria-roledescription="carousel" aria-label="Featured services">
    <div class="hero-slider__track">
        @foreach($heroSlides as $slide)
            <article class="hero-slide {{ $loop->first ? 'is-active' : '' }}" data-hero-slide aria-hidden="{{ $loop->first ? 'false' : 'true' }}">
                <x-responsive-image :path="$slide['image']" :alt="$slide['image_alt']" sizes="100vw" :loading="$loop->first ? 'eager' : 'lazy'" :fetchpriority="$loop->first ? 'high' : null" class="hero-slide__image" />
                <div class="hero-slide__overlay" aria-hidden="true"></div>
                <div class="hero-slide__content">
                    <div class="hero-slide__content-inner">
                        <p class="hero-slide__eyebrow"><span aria-hidden="true">✦</span> Strategy · Creativity · Growth</p>
                        @if($loop->first)<h1>{{ $slide['title'] }}</h1>@else<h2>{{ $slide['title'] }}</h2>@endif
                        @if($slide['description'])<p class="hero-slide__description">{{ $slide['description'] }}</p>@endif
                        <div class="hero-slide__actions">
                            <x-ui.button class="hero-slide__primary" href="{{ $heroUrl($slide['primary_url'], '/request-quote') }}" size="lg">{{ $slide['primary_label'] ?: 'Start a project' }} <span aria-hidden="true">→</span></x-ui.button>
                            <a wire:navigate href="{{ route('services.index') }}" class="hero-slide__secondary">Explore services <span aria-hidden="true">↗</span></a>
                        </div>
                    </div>
                    <div class="hero-slide__signal" aria-hidden="true"><span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19V9M10 19V5M16 19v-7M22 19V2"/></svg></span><p><strong>Built for growth</strong><small>Strategy · Design · Technology</small></p></div>
                </div>
            </article>
        @endforeach
    </div>
    <button class="hero-slider__arrow hero-slider__arrow--previous" type="button" data-hero-previous aria-label="Previous banner">‹</button>
    <button class="hero-slider__arrow hero-slider__arrow--next" type="button" data-hero-next aria-label="Next banner">›</button>
    <div class="hero-slider__dots" aria-label="Choose banner">
        @foreach($heroSlides as $slide)<button type="button" data-hero-dot="{{ $loop->index }}" class="{{ $loop->first ? 'is-active' : '' }}" aria-label="Show banner {{ $loop->iteration }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>@endforeach
    </div>
    <div class="hero-slider__status" aria-hidden="true"><b data-hero-current>01</b><span class="hero-slider__progress"><i></i></span><b>{{ str_pad((string) $heroSlides->count(), 2, '0', STR_PAD_LEFT) }}</b></div>
</section>
@if($services->isNotEmpty())<section class="service-showcase"><div class="service-showcase__dots service-showcase__dots--left"></div><div class="service-showcase__ring"></div><div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8"><div class="mx-auto max-w-3xl text-center"><x-ui.badge>What we do</x-ui.badge><h2 class="mt-5 text-balance text-3xl font-bold text-ink-950 sm:text-4xl lg:text-5xl">Services designed to move ideas forward.</h2><p class="mx-auto mt-5 max-w-2xl text-lg leading-8 text-slate-600">Focused digital capability, thoughtful execution, and practical support at every stage.</p></div><div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-4">@foreach($services as $service)<article class="service-card group" style="--service-delay:{{$loop->index*90}}ms"><x-service-icon :title="$service->title"/><h3 class="service-card__title"><a wire:navigate href="{{route('services.show',$service)}}" class="after:absolute after:inset-0">{{$service->title}}</a></h3><p class="service-card__copy">{{$service->summary}}</p><span class="service-card__link">Learn more →</span></article>@endforeach</div></div></section>@endif
<section class="choose-section">
    <div class="choose-container">
        <header class="choose-heading">
            <p><span></span> Why choose us</p>
            <h2>Everything you need to grow online.</h2>
            <span class="sr-only">Practical thinking before digital noise.</span>
            <div>Strategy, design, development, and dependable support brought together in one practical digital partnership.</div>
        </header>
        <div class="choose-grid">
            @foreach([
                ['Web solutions','Responsive websites and applications designed around clear business outcomes.','web','/services'],
                ['Digital growth','SEO and campaign strategies that improve visibility and attract the right audience.','growth','/services'],
                ['Reliable hosting','Secure, managed hosting and domains that keep your business available around the clock.','hosting','/hosting'],
                ['Ongoing support','Practical guidance, maintenance, and improvements whenever your business needs them.','support','/contact'],
            ] as [$title,$copy,$icon,$url])
                <article class="choose-card">
                    <div class="choose-card__icon" aria-hidden="true">
                        @if($icon === 'web')<svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 20v-4h8v4M7 6.5h.01M10 6.5h.01"/></svg>@endif
                        @if($icon === 'growth')<svg viewBox="0 0 24 24"><path d="M4 19V5M4 19h16M7 15l4-4 3 2 5-6M16 7h3v3"/></svg>@endif
                        @if($icon === 'hosting')<svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="6" rx="2"/><rect x="3" y="14" width="18" height="6" rx="2"/><path d="M7 7h.01M7 17h.01M11 7h6M11 17h6"/></svg>@endif
                        @if($icon === 'support')<svg viewBox="0 0 24 24"><path d="M4 13v-2a8 8 0 0 1 16 0v2M4 13a2 2 0 0 0 2 2h1v-5H6a2 2 0 0 0-2 2ZM20 13a2 2 0 0 1-2 2h-1v-5h1a2 2 0 0 1 2 2ZM17 15c0 3-2 5-5 5h-2"/></svg>@endif
                    </div>
                    <h3>{{ $title }}</h3>
                    <p>{{ $copy }}</p>
                    <a wire:navigate href="{{ url($url) }}" aria-label="Learn more about {{ $title }}"><span>→</span></a>
                </article>
            @endforeach
        </div>
    </div>
</section>
<section class="about-modern" aria-labelledby="about-modern-title">
    <div class="about-modern__glow" aria-hidden="true"></div>
    <div class="about-modern__container">
        <div class="about-modern__visual">
            <div class="about-modern__image-wrap">
                <x-responsive-image path="banners/library/agency-collaboration.png" alt="A creative digital agency team collaborating on a project" sizes="(min-width: 1024px) 48vw, 100vw" class="about-modern__image" />
            </div>
            <div class="about-modern__experience" aria-label="More than 10 years of combined digital experience">
                <strong>10<span>+</span></strong>
                <p>Years of combined<br>digital experience</p>
            </div>
            <div class="about-modern__tag" aria-hidden="true">
                <span></span> Strategy-led creativity
            </div>
        </div>

        <div class="about-modern__content">
            <p class="about-modern__eyebrow"><span></span> About Digital Agency Ktm</p>
            <h2 id="about-modern-title">We turn ambitious ideas into <em>digital experiences</em> that grow.</h2>
            <p class="about-modern__lead">We are a full-service digital agency bringing strategy, design, technology, and marketing together under one roof.</p>
            <p class="about-modern__copy">From a first conversation to launch and beyond, we build thoughtful websites, memorable brands, and practical digital systems that help growing businesses move forward with confidence.</p>

            <div class="about-modern__values" aria-label="What guides our work">
                <div><strong>Clear thinking</strong><span>Strategy before noise</span></div>
                <div><strong>Crafted well</strong><span>Details that earn trust</span></div>
                <div><strong>Built to last</strong><span>Reliable, scalable work</span></div>
            </div>

            <a wire:navigate href="{{ route('about') }}" class="about-modern__link">
                Discover our story
                <span aria-hidden="true">↗</span>
            </a>

        </div>
    </div>
</section>
<section class="workflow-section">
    <div class="workflow-container">
        <header class="workflow-heading">
            <p><span></span> Our services <span></span></p>
            <h2>Everything your business needs to <em>grow online.</em></h2>
        </header>
        <ol class="workflow-grid">
            @foreach([
                ['Website Design','Responsive, accessible websites crafted to represent your brand clearly and turn visitors into customers.','website'],
                ['Ecommerce Solutions','Secure online stores with intuitive shopping experiences, reliable payments, and room to scale.','commerce'],
                ['Graphic Design','Distinctive visual assets and brand graphics that keep your business memorable and consistent.','graphic'],
                ['Domain Registration','Straightforward domain selection, registration, renewal, and ownership guidance for your brand.','domain'],
                ['Website Hosting','Fast, secure, and dependable hosting that keeps your website available around the clock.','hosting'],
                ['Social Media Marketing','Focused content and campaigns designed to grow reach, engagement, and meaningful customer action.','social'],
            ] as [$title,$copy,$icon])
                <li class="workflow-card">
                    <div class="workflow-card__top">
                        <span class="workflow-card__icon" aria-hidden="true">
                            @if($icon === 'website')<svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M7 6.5h.01M10 6.5h.01M8 14h3v3H8zM14 14h3M14 17h3"/></svg>@endif
                            @if($icon === 'commerce')<svg viewBox="0 0 24 24"><path d="M3 4h2l2.2 10.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.6L20 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="17" cy="20" r="1"/><path d="M12 8V5M9 8l3-3 3 3"/></svg>@endif
                            @if($icon === 'graphic')<svg viewBox="0 0 24 24"><path d="m12 2 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5M3 17l9 5 9-5"/></svg>@endif
                            @if($icon === 'domain')<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg>@endif
                            @if($icon === 'hosting')<svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="6" rx="2"/><rect x="3" y="14" width="18" height="6" rx="2"/><path d="M7 7h.01M7 17h.01M11 7h6M11 17h6"/></svg>@endif
                            @if($icon === 'social')<svg viewBox="0 0 24 24"><path d="m3 11 17-7-5 17-3-7-9-3Z"/><path d="m12 14 4-4M7 17l-2 2M8 20l-1 1"/></svg>@endif
                        </span>
                    </div>
                    <h3>{{ $title }}</h3>
                    <p>{{ $copy }}</p>
                    <a wire:navigate href="{{ route('services.index') }}" class="workflow-card__arrow" aria-label="Learn more about {{ $title }}">↗</a>
                </li>
            @endforeach
        </ol>
    </div>
</section>
@if($testimonials->isNotEmpty())
@once
<style>
.testimonial-showcase{position:relative;isolation:isolate;overflow:hidden;padding:clamp(5rem,8vw,8rem) 1rem;background:#0f1137;color:white}.testimonial-showcase::before{content:'';position:absolute;inset:0;z-index:-2;opacity:.38;background:radial-gradient(ellipse at 18% 34%,#252958 0 10%,transparent 10.5%),radial-gradient(ellipse at 35% 23%,#252958 0 15%,transparent 15.5%),radial-gradient(ellipse at 54% 48%,#252958 0 14%,transparent 14.5%),radial-gradient(ellipse at 77% 32%,#252958 0 17%,transparent 17.5%),radial-gradient(ellipse at 65% 78%,#252958 0 13%,transparent 13.5%)}.testimonial-showcase::after{content:'';position:absolute;left:12%;top:13%;width:.8rem;height:.8rem;border-radius:50%;background:var(--cloudz-cyan);box-shadow:68vw 18rem 0 var(--cloudz-blue)}.testimonial-showcase__container{width:min(1280px,100%);margin:auto}.testimonial-showcase__heading{text-align:center}.testimonial-showcase__heading>p{display:flex;align-items:center;justify-content:center;gap:.7rem;color:white;font-size:.9rem;font-weight:500}.testimonial-showcase__heading>p span{width:.65rem;height:.65rem;border-radius:50%;background:var(--cloudz-cyan)}.testimonial-showcase__heading h2{max-width:850px;margin:1.1rem auto 0;color:white;font-size:clamp(2.35rem,4vw,4rem);font-weight:600;line-height:1.08;letter-spacing:-.045em;text-wrap:balance}.testimonial-showcase__grid{overflow:hidden;margin-top:7.5rem;padding:1rem .2rem 2rem;touch-action:pan-y}.testimonial-showcase__track{display:flex;gap:2rem;will-change:transform;transition:transform .72s cubic-bezier(.22,1,.36,1)}.testimonial-card{position:relative;min-height:22rem;flex:0 0 calc((100% - 4rem)/3);border:1px solid rgb(255 255 255/.7);border-radius:2rem;padding:4.5rem 2.5rem 2.5rem;background:linear-gradient(160deg,#fff,#f6f9ff);color:var(--cloudz-navy);text-align:center;box-shadow:0 28px 65px rgb(2 5 28/.25);transition:transform .35s cubic-bezier(.22,1,.36,1),box-shadow .35s,border-color .35s}.testimonial-card:hover{transform:translateY(-10px);box-shadow:0 38px 80px rgb(2 5 28/.38)}.testimonial-card.is-active{border-color:var(--cloudz-cyan);box-shadow:0 38px 80px rgb(2 5 28/.38),0 0 0 2px var(--cloudz-cyan)}.testimonial-card__avatar{position:absolute;top:0;left:50%;display:grid;width:6rem;height:6rem;translate:-50% -52%;place-items:center;overflow:hidden;border:6px solid #f5f6ff;border-radius:50%;background:linear-gradient(145deg,var(--cloudz-blue),var(--cloudz-cyan));color:white;font-size:1.35rem;font-weight:700;box-shadow:0 12px 28px rgb(2 5 28/.22)}.testimonial-card__avatar picture,.testimonial-card__avatar img{width:100%;height:100%}.testimonial-card__avatar img{object-fit:cover}.testimonial-card__name{font-size:1.05rem;font-weight:700}.testimonial-card__headline{margin-top:.45rem;font-size:1.35rem;font-weight:600}.testimonial-card__stars{display:flex;justify-content:center;gap:.28rem;margin-top:1.2rem;color:#ffbd21;font-size:1.4rem;line-height:1}.testimonial-card blockquote{margin:1.45rem auto 0;color:#51556d;font-size:1rem;line-height:1.75}.testimonial-card__role{margin-top:1.15rem;color:var(--cloudz-blue);font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em}.testimonial-showcase__controls{display:flex;justify-content:center;align-items:center;gap:1rem;margin-top:2.5rem}.testimonial-showcase__arrow{display:grid;width:2.8rem;height:2.8rem;place-items:center;border:1px solid rgb(255 255 255/.3);border-radius:50%;color:#fff;cursor:pointer;transition:transform .25s,background .25s,color .25s}.testimonial-showcase__arrow:hover{transform:scale(1.08);border-color:var(--cloudz-lime);background:var(--cloudz-lime);color:var(--cloudz-navy)}.testimonial-showcase__dots{display:flex;justify-content:center;align-items:center;gap:.65rem}.testimonial-showcase__dots button{width:.75rem;height:.75rem;border:2px solid white;border-radius:50%;background:white;cursor:pointer;transition:width .3s,background .3s}.testimonial-showcase__dots button.is-active{width:2.4rem;border-color:var(--cloudz-cyan);border-radius:999px;background:var(--cloudz-cyan)}.testimonial-showcase button:focus-visible{outline:3px solid var(--cloudz-lime);outline-offset:4px}@media(max-width:900px){.testimonial-showcase__grid{max-width:36rem;margin:7rem auto 0}.testimonial-card{min-height:22rem;flex-basis:100%}.testimonial-showcase::after{display:none}}@media(max-width:600px){.testimonial-showcase{padding:4.5rem 1rem}.testimonial-showcase__heading h2{font-size:2.35rem}.testimonial-card{border-radius:1.5rem;padding:4.25rem 1.5rem 2rem}.testimonial-showcase__grid{margin-top:6rem}}@media(prefers-reduced-motion:reduce){.testimonial-showcase__track,.testimonial-card,.testimonial-showcase__arrow{transition:none}.testimonial-card:hover{transform:none}}
.testimonial-showcase__grid{margin-top:4.75rem!important;padding-top:4rem!important}
@media(max-width:900px){.testimonial-showcase__grid{margin-top:4.5rem!important;padding-top:4rem!important}}
@media(max-width:600px){.testimonial-showcase__grid{margin-top:3.75rem!important;padding-top:3.75rem!important}}
</style>
@endonce
<section class="testimonial-showcase" data-testimonial-carousel>
    <div class="testimonial-showcase__container">
        <header class="testimonial-showcase__heading">
            <p><span></span> Our testimonials</p>
            <h2>Discover what makes us a trusted digital partner.</h2>
        </header>
        <div class="testimonial-showcase__grid" data-testimonial-viewport>
            <div class="testimonial-showcase__track" data-testimonial-track>
            @foreach($testimonials as $testimonial)
                <article class="testimonial-card {{ $loop->first ? 'is-active' : '' }}" data-testimonial-card="{{ $loop->index }}">
                    <div class="testimonial-card__avatar">
                        @if($testimonial->avatar)
                            <x-responsive-image :path="$testimonial->avatar" :alt="$testimonial->name" sizes="96px" loading="lazy" />
                        @else
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4.5 21a7.5 7.5 0 0 1 15 0"/></svg>
                        @endif
                    </div>
                    <h3 class="testimonial-card__name">{{ $testimonial->name }}</h3>
                    <p class="testimonial-card__headline">Excellent service!</p>
                    <div class="testimonial-card__stars" aria-label="{{ $testimonial->rating ?: 5 }} out of 5 stars">
                        @for($star = 1; $star <= 5; $star++)<span aria-hidden="true">{{ $star <= ($testimonial->rating ?: 5) ? '★' : '☆' }}</span>@endfor
                    </div>
                    <blockquote>“{{ $testimonial->content }}”</blockquote>
                    @if($testimonial->role || $testimonial->company)<p class="testimonial-card__role">{{ collect([$testimonial->role, $testimonial->company])->filter()->join(' · ') }}</p>@endif
                </article>
            @endforeach
            </div>
        </div>
        <div class="testimonial-showcase__controls">
            <button type="button" class="testimonial-showcase__arrow" data-testimonial-prev aria-label="Previous testimonial">←</button>
            <div class="testimonial-showcase__dots" aria-label="Choose testimonial">
                @foreach($testimonials as $testimonial)
                    <button type="button" data-testimonial-dot="{{ $loop->index }}" class="{{ $loop->first ? 'is-active' : '' }}" aria-label="Show testimonial from {{ $testimonial->name }}" aria-current="{{ $loop->first ? 'true' : 'false' }}"></button>
                @endforeach
            </div>
            <button type="button" class="testimonial-showcase__arrow" data-testimonial-next aria-label="Next testimonial">→</button>
        </div>
    </div>
</section>
@endif
@if($posts->isNotEmpty())
@once
<style>
.insights-showcase{isolation:isolate;padding:clamp(4.5rem,7vw,7rem) clamp(1rem,3vw,2.5rem);background:radial-gradient(circle at 12% 18%,rgb(8 181 247/.12),transparent 24rem),radial-gradient(circle at 90% 82%,rgb(210 231 97/.2),transparent 25rem),#f5f8ff}
.insights-showcase::before{top:8%;left:4%;width:8rem;height:8rem;border:1px solid rgb(5 104 234/.1);background:transparent;box-shadow:0 0 0 2rem rgb(5 104 234/.025),0 0 0 4rem rgb(8 181 247/.025)}
.insights-showcase::after{content:'';position:absolute;right:5%;top:5rem;width:7rem;height:1.1rem;border-radius:999px;background:var(--cloudz-lime);rotate:-8deg;opacity:.9}
.insights-showcase__container{overflow:hidden;border:0;border-radius:0;padding:clamp(2rem,4vw,4rem) 0;background:transparent;box-shadow:none}
.insights-showcase__container::after{content:'';position:absolute;right:-5rem;bottom:-6rem;width:18rem;height:18rem;border-radius:50%;background:radial-gradient(circle,rgb(8 181 247/.09),transparent 70%);pointer-events:none}
.insights-showcase__heading{position:relative;z-index:1;max-width:760px;margin-inline:auto}
.insights-showcase__heading>p{color:var(--cloudz-blue)}
.insights-showcase__heading h2{color:var(--cloudz-navy);text-wrap:balance}
.insights-showcase__heading h2::after{content:'';display:block;width:4.5rem;height:.35rem;margin:1.4rem auto 0;border-radius:999px;background:linear-gradient(90deg,var(--cloudz-blue),var(--cloudz-cyan),var(--cloudz-lime))}
.insights-showcase__grid{position:relative;z-index:1}
.insights-featured h3,.insights-compact h3{color:var(--cloudz-navy)}
.insights-featured__content>div,.insights-compact__content>div{color:#656878}
.insights-read-more{color:var(--cloudz-navy)}
.insights-featured,.insights-compact{position:relative;overflow:hidden;border:1px solid #dbe5f4;background:linear-gradient(145deg,rgb(255 255 255/.82),rgb(255 255 255/.38));box-shadow:0 14px 36px rgb(15 17 55/.055);transition:transform .35s cubic-bezier(.22,1,.36,1),border-color .35s,box-shadow .35s}
.insights-featured::after,.insights-compact::after{content:'';position:absolute;z-index:2;top:0;left:10%;right:10%;height:2px;background:linear-gradient(90deg,transparent,var(--cloudz-blue),var(--cloudz-cyan),var(--cloudz-lime),transparent);opacity:.7;transition:opacity .35s,left .35s,right .35s}
.insights-featured{border-radius:2rem;padding:.65rem 1rem 1.5rem}
.insights-featured:hover,.insights-compact:hover{border-color:#b9d7ff}
.insights-featured__image,.insights-compact__image{position:relative;box-shadow:0 18px 45px rgb(15 17 55/.1)}
.insights-featured__image::after,.insights-compact__image::after{content:'';position:absolute;inset:0;background:linear-gradient(180deg,transparent 62%,rgb(15 17 55/.2));opacity:.55;transition:opacity .35s}
.insights-featured:hover,.insights-compact:hover{transform:translateY(-6px)}
.insights-featured:hover::after,.insights-compact:hover::after{left:4%;right:4%;opacity:1}
.insights-featured:hover .insights-featured__image,.insights-compact:hover .insights-compact__image{box-shadow:0 28px 60px rgb(15 17 55/.16)}
.insights-featured:hover .insights-featured__image::after,.insights-compact:hover .insights-compact__image::after{opacity:.25}
.insights-featured h3 a,.insights-compact h3 a{background-image:linear-gradient(var(--cloudz-blue),var(--cloudz-blue));background-position:0 100%;background-repeat:no-repeat;background-size:0 2px;transition:background-size .35s,color .25s}
.insights-featured:hover h3 a,.insights-compact:hover h3 a{color:var(--cloudz-blue);background-size:100% 2px}
.insights-read-more span{box-shadow:0 9px 20px rgb(5 104 234/.24)}
.insights-read-more svg{width:1rem;height:1rem;transition:transform .25s ease}
.insights-read-more:hover svg{transform:translateX(2px)}
.insights-featured__badge{position:absolute;z-index:2;left:1.25rem;top:1.25rem;display:inline-flex;align-items:center;gap:.5rem;padding:.55rem .85rem;border:1px solid rgb(255 255 255/.55);border-radius:999px;background:rgb(15 17 55/.82);color:#fff;font-size:.72rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;backdrop-filter:blur(12px);box-shadow:0 10px 28px rgb(15 17 55/.25)}
.insights-featured__badge svg{width:.95rem;height:.95rem;color:var(--cloudz-lime)}
.insights-heading-icon{display:inline-grid;width:2.1rem;height:2.1rem;place-items:center;border-radius:.7rem;background:linear-gradient(145deg,var(--cloudz-blue),var(--cloudz-cyan));color:white;box-shadow:0 8px 20px rgb(5 104 234/.22)}
.insights-heading-icon svg{width:1rem;height:1rem}
@media (min-width:901px){
    .insights-showcase__container{width:min(1280px,100%)}
    .insights-showcase__grid{grid-template-columns:1fr 1fr;align-items:start;gap:2.25rem}
    .insights-featured__image{height:37rem;border-radius:1.75rem}
    .insights-featured__content{padding-top:1.8rem}
    .insights-featured h3{margin-top:0;font-size:1.55rem;line-height:1.25}
    .insights-featured__content>div{max-width:44rem;margin-top:.8rem;font-size:1rem;line-height:1.7}
    .insights-list{gap:2rem}
    .insights-compact{grid-template-columns:.86fr 1.14fr;gap:1.65rem;border-radius:1.8rem;padding:.65rem;transition:transform .35s,border-color .35s,background-color .35s,box-shadow .35s}
    .insights-compact:hover{border-color:#b9d7ff;background:rgb(255 255 255/.9);box-shadow:0 24px 55px rgb(15 17 55/.11)}
    .insights-compact__image{height:16rem;border-radius:1.65rem}
    .insights-compact h3{margin-top:0;font-size:1.35rem;line-height:1.3}
    .insights-compact__content>div{margin-top:.85rem;font-size:.96rem;line-height:1.65;-webkit-line-clamp:3}
    .insights-read-more{margin-top:1.25rem;font-size:1rem;font-weight:500}
    .insights-read-more span{width:2.15rem;height:2.15rem}
}
@media (min-width:1024px){.insights-showcase{padding-inline:2rem}}
@media (min-width:640px) and (max-width:1023px){.insights-showcase{padding-inline:1.5rem}}
@media (min-width:901px) and (max-width:1100px){
    .insights-featured__image{height:31rem}
    .insights-compact{grid-template-columns:.78fr 1.22fr;gap:1.25rem}
    .insights-compact__image{height:14rem}
    .insights-compact h3{font-size:1.15rem}
    .insights-compact__content>div{-webkit-line-clamp:2}
}
@media (max-width:900px){
    .insights-showcase__container{border-radius:2rem;padding:2.5rem}
    .insights-showcase::after{width:4rem;right:2%}
}
@media (max-width:600px){
    .insights-showcase{padding:3rem .75rem}
    .insights-showcase__container{border-radius:1.5rem;padding:2rem 1rem}
    .insights-showcase__heading h2::after{margin-top:1rem}
}
</style>
@endonce
<section class="insights-showcase">
    <div class="insights-showcase__container">
        <header class="insights-showcase__heading">
            <p><span></span> <i class="insights-heading-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/></svg></i> Latest insights <span></span></p>
            <h2>Tips &amp; growth insights<br>from our blog.</h2>
        </header>
        <div class="insights-showcase__grid">
            @php $featuredPost = $posts->first(); @endphp
            <article class="insights-featured">
                <a wire:navigate href="{{ route('blog.show', $featuredPost) }}" class="insights-featured__image">
                    <x-responsive-image :path="$featuredPost->featured_image ?: 'banners/library/hosting-domain.png'" :alt="$featuredPost->title" sizes="(min-width: 1024px) 55vw, 100vw" loading="lazy" />
                    <span class="insights-featured__badge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m12 3-1.9 5.8a2 2 0 0 1-1.3 1.3L3 12l5.8 1.9a2 2 0 0 1 1.3 1.3L12 21l1.9-5.8a2 2 0 0 1 1.3-1.3L21 12l-5.8-1.9a2 2 0 0 1-1.3-1.3Z"/></svg>Featured insight</span>
                </a>
                <div class="insights-featured__content">
                    <h3><a wire:navigate href="{{ route('blog.show', $featuredPost) }}">{{ $featuredPost->title }}</a></h3>
                    <div>{{ $featuredPost->excerpt }}</div>
                    <a wire:navigate href="{{ route('blog.show', $featuredPost) }}" class="insights-read-more">Read more <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a>
                </div>
            </article>
            <div class="insights-list">
                @foreach($posts->skip(1) as $post)
                    <article class="insights-compact">
                        <a wire:navigate href="{{ route('blog.show', $post) }}" class="insights-compact__image">
                            <x-responsive-image :path="$post->featured_image ?: ($loop->first ? 'banners/library/agency-collaboration.png' : 'banners/library/digital-marketing.png')" :alt="$post->title" sizes="(min-width: 1024px) 22vw, 42vw" loading="lazy" />
                        </a>
                        <div class="insights-compact__content">
                            <h3><a wire:navigate href="{{ route('blog.show', $post) }}">{{ $post->title }}</a></h3>
                            <div>{{ $post->excerpt }}</div>
                            <a wire:navigate href="{{ route('blog.show', $post) }}" class="insights-read-more">Read more <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg></span></a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

</x-layouts.app>
