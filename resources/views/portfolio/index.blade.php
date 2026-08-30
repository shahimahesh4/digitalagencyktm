<x-layouts.app
    title="Portfolio"
    description="Explore published Digital Agency Ktm website, marketing, branding, and digital project case studies."
>
    <x-page-banner title="Work shaped around the problem, not a template." breadcrumb="Portfolio" eyebrow="Selected work" description="Browse published projects and case studies across web, marketing, branding, and digital experience work." />

    <section class="py-20 sm:py-24">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            @if ($projects->isNotEmpty())
                <div class="colorful-grid grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($projects as $project)
                        <article class="group overflow-hidden brand-panel rounded-feature border border-brand-100 bg-white transition hover:-translate-y-1 hover:shadow-card-hover">
                            <a wire:navigate href="{{ route('portfolio.show', $project) }}" class="block overflow-hidden">
                                @if ($project->cover_image)
                                    <x-responsive-image :path="$project->cover_image" :alt="$project->title" sizes="(min-width: 1024px) 33vw, (min-width: 768px) 50vw, 100vw" class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-[1.03]" />
                                @else
                                    <div class="grid aspect-[4/3] place-items-center bg-gradient-to-br from-brand-100 via-slate-100 to-accent-400/20" aria-hidden="true">
                                        <span class="text-5xl font-bold text-brand-700/25">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                @endif
                            </a>
                            <div class="p-6">
                                @if ($project->is_featured)<div class="flex justify-end"><x-ui.badge>Featured</x-ui.badge></div>@endif
                                <h2 class="mt-3 text-xl font-bold text-ink-950"><a wire:navigate href="{{ route('portfolio.show', $project) }}">{{ $project->title }}</a></h2>
                                <p class="mt-3 text-sm leading-6 text-slate-600">{{ $project->summary }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($projects->hasPages())
                    <div class="mt-12">{{ $projects->links() }}</div>
                @endif
            @else
                <x-ui.alert title="No published projects available.">Contact us to discuss the kind of work you need.</x-ui.alert>
            @endif
        </div>
    </section>

</x-layouts.app>
