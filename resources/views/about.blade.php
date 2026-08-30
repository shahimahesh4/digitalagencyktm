<x-layouts.app title="About" description="Learn how Digital Agency Ktm approaches digital strategy, design, development, marketing, and long-term support.">
    <x-page-banner class="about-page-banner" title="Digital capability with a practical point of view." breadcrumb="About" eyebrow="About Digital Agency Ktm" :description="$aboutIntro" />

    <section class="about-intro"><div class="about-intro__container">
        <div class="about-intro__visual">
            <div class="about-intro__primary"><x-responsive-image path="banners/library/web-technology-agency.png" alt="A modern digital platform connected to secure cloud technology" sizes="(min-width: 1024px) 42vw, 100vw" class="about-intro__primary-image" /></div>
            <div class="about-intro__secondary"><x-responsive-image path="banners/library/hosting-domain.png" alt="Secure cloud servers and global hosting infrastructure" sizes="(min-width: 1024px) 18vw, 45vw" class="about-intro__secondary-image" /></div>
        </div>
        <div class="about-intro__content">
            <p class="about-kicker"><span></span> About us</p>
            <h2>Powering useful and <em>reliable digital growth.</em></h2>
            <p class="about-intro__lead">We bring strategy, design, development, hosting, and digital growth together in one practical partnership.</p>
            <p class="about-intro__copy">Our work is shaped around real business needs—clear enough to understand, robust enough to rely on, and flexible enough to grow with you.</p>
            <div class="about-intro__features">
                <article><span aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 7h16v10H4zM7 10h.01M10 10h7M7 14h.01M10 14h5M8 20h8M12 17v3"/></svg></span><div><h3>Reliable delivery</h3><p>Maintainable technology and careful execution from start to launch.</p></div></article>
                <article><span aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3v3M12 18v3M3 12h3M18 12h3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M18.4 5.6l-2.1 2.1M7.7 16.3l-2.1 2.1"/><circle cx="12" cy="12" r="4"/></svg></span><div><h3>Clear thinking</h3><p>Focused decisions that turn complex challenges into useful next steps.</p></div></article>
            </div>
        </div>
    </div></section>

    <section class="about-purpose"><div class="about-purpose__container">
        <div class="about-purpose__content">
            <p class="about-kicker about-kicker--light"><span></span> Our approach</p>
            <h2>Building digital capability that <em>grows with you.</em></h2>
            <div class="about-purpose__statements">
                <article><strong>Our vision</strong><h3>Capability that grows with you.</h3><p>{{ $vision }}</p></article>
                <article><strong>Our mission</strong><h3>Make digital work more useful.</h3><p>{{ $mission }}</p></article>
            </div>
            <ul><li>Practical strategy shaped around real priorities</li><li>Accessible experiences designed for real people</li><li>Secure, maintainable technology built for the long term</li><li>Visible collaboration and dependable ongoing support</li></ul>
        </div>
        <div class="about-purpose__visual"><x-responsive-image path="banners/library/developer-at-desk.png" alt="Developer seated at a modern desk coding on a laptop" sizes="(min-width: 1024px) 50vw, 100vw" class="about-purpose__image" /></div>
    </div></section>

    <section class="about-capabilities">
        <header class="about-capabilities__heading"><p class="about-kicker"><span></span> What we bring</p><h2>Everything needed for a stronger digital presence.</h2><p>Focused capability across strategy, experience, technology, and growth—working together as one connected system.</p></header>
        <div class="about-capabilities__grid">
            <article class="about-capabilities__feature">
                <div class="about-capabilities__feature-image"><x-responsive-image path="banners/library/agency-collaboration.png" alt="Connected strategy, creativity, and measurable digital growth" sizes="(min-width: 1024px) 42vw, 100vw" class="about-capabilities__image" /></div>
                <div class="about-capabilities__feature-content"><h3>A connected digital partnership</h3><p>Strategy, creative thinking, reliable technology, and ongoing improvement—all coordinated around your goals.</p><ul><li>Shared priorities and visible progress</li><li>One team across the digital journey</li><li>Support that continues after launch</li></ul></div>
            </article>
            <div class="about-capabilities__cards">
                @foreach ([
                    ['Strategy first', 'We clarify the audience, opportunity, and most useful scope before adding complexity.', 'strategy'],
                    ['Purposeful design', 'We create clear, accessible experiences that represent your brand and guide action.', 'design'],
                    ['Reliable technology', 'We build secure, maintainable systems with performance and future growth in mind.', 'technology'],
                    ['Ongoing improvement', 'We support, measure, and refine the work so it stays useful after launch.', 'growth'],
                ] as [$title, $copy, $icon])
                    <article class="about-capability-card"><span aria-hidden="true">
                        @if ($icon === 'strategy')<svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="3"/><path d="m14.2 9.8 5.3-5.3M16.5 4.5h3v3"/></svg>@endif
                        @if ($icon === 'design')<svg viewBox="0 0 24 24"><path d="m4 20 4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z"/><path d="m13.8 7.7 3 3M5.5 16l3 3"/></svg>@endif
                        @if ($icon === 'technology')<svg viewBox="0 0 24 24"><path d="m8.5 7-5 5 5 5M15.5 7l5 5-5 5M14 4l-4 16"/></svg>@endif
                        @if ($icon === 'growth')<svg viewBox="0 0 24 24"><path d="M4 19V5M4 19h16M7 15l4-4 3 2 5-6M16 7h3v3"/></svg>@endif
                    </span><h3>{{ $title }}</h3><p>{{ $copy }}</p></article>
                @endforeach
            </div>
        </div>
    </section>

</x-layouts.app>
