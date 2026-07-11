@php
    $resolveAsset = function (?string $path, string $fallback = ''): string {
        if (! $path) {
            return $fallback;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return \Illuminate\Support\Facades\Storage::url($path);
    };

    $projectTitle = (string) $project->title;
    $projectCategory = $project->portfolioCategory?->name ?? $project->category;
@endphp

<div>
    <x-partials.public-navbar
        :logoText="$logoText"
        :brandMode="$brandMode"
        :brandLogoType="$brandLogoType"
        :brandLogoImage="$brandLogoImage"
        :brandLogoIcon="$brandLogoIcon"
        :brandHref="route('home')"
        :navItems="$navItems"
        :ctaText="$ctaText"
        :ctaLink="$ctaLink"
    />

    <main class="px-4 pb-20 pt-12 sm:px-8 sm:pt-16">
        <article class="mx-auto max-w-5xl">
            <div class="overflow-hidden rounded-4xl border border-white/10 bg-base-100/60 shadow-2xl">
                <img
                    loading="eager"
                    src="{{ $resolveAsset($project->image_path, 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80') }}"
                    alt="{{ $projectTitle }}"
                    class="h-72 w-full object-cover sm:h-96"
                >
                <div class="p-6 sm:p-8">
                    <div class="flex flex-wrap items-center gap-2 text-xs text-base-content/60">
                        <span class="badge badge-outline badge-info rounded-full">{{ $projectCategory }}</span>
                        <span>{{ $project->sort_order }} • Portofolio</span>
                    </div>

                    <h1 class="mt-4 text-3xl font-semibold leading-tight text-base-content sm:text-5xl">{{ $projectTitle }}</h1>
                    <p class="mt-4 text-base leading-relaxed text-base-content/75 sm:text-lg">{{ $project->description }}</p>

                    @if (! empty($project->tech_stack))
                        <div class="mt-6 flex flex-wrap gap-2">
                            @foreach ($project->tech_stack as $tech)
                                <span class="badge badge-outline badge-info rounded-full">{{ $tech }}</span>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-8 flex flex-wrap gap-3">
                        @if ($project->demo_link)
                            <a href="{{ $project->demo_link }}" target="_blank" rel="noreferrer" class="btn btn-info rounded-xl text-base-content">Lihat Demo</a>
                        @endif
                        @if ($project->github_link)
                            <a href="{{ $project->github_link }}" target="_blank" rel="noreferrer" class="btn btn-outline rounded-xl">GitHub</a>
                        @endif
                        <a href="{{ route('home').'#projects' }}" wire:navigate class="btn btn-ghost rounded-xl">Kembali ke Beranda</a>
                    </div>
                </div>
            </div>

            <section class="mt-10">
                <div class="mb-6 flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm uppercase tracking-[0.24em] text-info">Portofolio Lain</p>
                        <h2 class="mt-2 text-2xl font-semibold text-base-content">Proyek Terkait</h2>
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-3">
                    @forelse ($relatedProjects as $related)
                        <article class="skill-category-card overflow-hidden rounded-3xl border border-white/10 bg-white/5 shadow-xl backdrop-blur-lg transition-all duration-300 hover:-translate-y-1 hover:shadow-info/20">
                            <a href="{{ route('projects.show', $related->slug) }}" wire:navigate>
                                <img
                                    loading="lazy"
                                    src="{{ $resolveAsset($related->image_path, 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80') }}"
                                    alt="{{ $related->title }}"
                                    class="h-40 w-full object-cover"
                                >
                            </a>
                            <div class="p-5">
                                <p class="text-xs uppercase tracking-[0.22em] text-info">{{ $related->portfolioCategory?->name ?? $related->category }}</p>
                                <h3 class="mt-2 text-xl font-semibold text-base-content">{{ $related->title }}</h3>
                                <p class="mt-2 line-clamp-3 text-sm text-base-content/70">{{ $related->description }}</p>
                                <div class="mt-4">
                                    <a href="{{ route('projects.show', $related->slug) }}" wire:navigate class="btn btn-sm btn-outline rounded-xl">Lihat Detail</a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <article class="md:col-span-3 rounded-2xl border border-dashed border-white/20 bg-base-100/45 p-8 text-center">
                            <p class="text-lg font-semibold text-base-content">Belum ada proyek lain</p>
                        </article>
                    @endforelse
                </div>
            </section>
        </article>
    </main>
</div>
