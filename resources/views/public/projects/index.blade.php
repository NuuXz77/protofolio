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

    $logoText = (string) ($logoText ?? 'Wisnu.dev');
    $brandMode = in_array(($brandMode ?? 'text'), ['text', 'logo', 'combo'], true) ? (string) $brandMode : 'text';
    $brandLogoType = in_array(($brandLogoType ?? 'image'), ['image', 'icon'], true) ? (string) $brandLogoType : 'image';
    $brandLogoImage = isset($brandLogoImage) ? trim((string) $brandLogoImage) : null;
    $brandLogoIcon = trim((string) ($brandLogoIcon ?? 'sparkles'));
    $navItems = is_array($navItems ?? null) ? $navItems : [];
    $ctaText = (string) ($ctaText ?? 'Hubungi Saya');
    $ctaLink = (string) ($ctaLink ?? route('home').'#contact');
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

    <main class="px-4 pb-20 pt-14 sm:px-8 sm:pt-18">
        <section class="mx-auto max-w-7xl">
            <div class="text-center" wire:ignore>
                <p class="text-sm uppercase tracking-[0.24em] text-info">Proyek</p>
                <h1 class="mt-3 text-4xl font-semibold text-base-content sm:text-5xl">Portofolio Proyek</h1>
                <p class="mx-auto mt-4 max-w-2xl text-base text-base-content/70 sm:text-lg">Kumpulan aplikasi, sistem, dan integrasi teknologi yang telah saya kerjakan.</p>
            </div>

            <div class="portfolio-glass mx-auto mt-10 max-w-4xl rounded-2xl border border-white/10 p-4 shadow-xl sm:p-5">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                    <p class="text-xs uppercase tracking-[0.22em] text-base-content/60">Filter Proyek</p>
                    <span wire:loading.delay class="text-xs text-info">Memperbarui hasil...</span>
                </div>

                <div class="grid gap-3 md:grid-cols-[1fr,230px,auto] md:items-end">
                    <x-ui.input-field
                        name="search"
                        wire:model.live.debounce.350ms="search"
                        placeholder="Cari nama atau deskripsi proyek..."
                    />

                    <div class="form-control w-full">
                        <select wire:model.live="activeCategory" class="select select-bordered w-full rounded-xl border border-white/15 bg-base-100/40 text-sm focus:border-info focus:outline-hidden">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat['value'] }}">{{ $cat['label'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button
                        type="button"
                        wire:click="clearFilters"
                        @disabled($search === '' && $activeCategory === '')
                        class="btn btn-outline rounded-xl md:mb-1"
                    >
                        Reset
                    </button>
                </div>
            </div>

            <div class="mt-10 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($projects as $project)
                    <article class="project-card skill-category-card card relative overflow-hidden rounded-3xl border border-white/10 bg-white/5 shadow-xl backdrop-blur-lg transition-all duration-300 hover:-translate-y-1 hover:shadow-info/20">
                        <span aria-hidden="true" class="skill-card-spotlight"></span>
                        <figure class="relative h-48 overflow-hidden">
                            <img loading="lazy"
                                src="{{ $resolveAsset($project->image_path, 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80') }}"
                                alt="{{ $project->title }} preview"
                                class="h-full w-full object-cover transition duration-700 hover:scale-110">
                            <div class="absolute inset-0 bg-linear-to-t from-base-300/70 via-transparent to-transparent"></div>
                        </figure>
                        
                        <div class="card-body p-5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs uppercase tracking-[0.22em] text-info">{{ $project->portfolioCategory?->name ?? $project->category }}</span>
                                @if ($project->is_featured)
                                    <span class="badge badge-warning badge-sm rounded-full">Unggulan</span>
                                @endif
                            </div>
                            
                            <h3 class="card-title mt-2 text-xl font-semibold text-base-content">{{ $project->title }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-base-content/70 line-clamp-3">{{ $project->description }}</p>
                            
                            <div class="mt-3 flex flex-wrap gap-1.5">
                                @foreach ($project->tech_stack ?? [] as $tech)
                                    <span class="badge badge-outline badge-info badge-sm rounded-full">{{ $tech }}</span>
                                @endforeach
                            </div>
                            
                            <div class="card-actions mt-5 justify-between items-center z-20">
                                <a href="{{ route('projects.show', $project->slug) }}" wire:navigate class="btn btn-sm btn-outline rounded-xl">Lihat Detail</a>
                                <div class="flex gap-2">
                                    @if ($project->demo_link)
                                        <a href="{{ $project->demo_link }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-info rounded-xl text-base-content">Live Demo</a>
                                    @endif
                                    @if ($project->github_link)
                                        <a href="{{ $project->github_link }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline rounded-xl">GitHub</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <article class="col-span-full rounded-2xl border border-dashed border-white/20 bg-base-100/40 p-10 text-center">
                        <p class="text-lg font-semibold text-base-content">Proyek tidak ditemukan</p>
                        <p class="mt-1 text-sm text-base-content/65">Coba gunakan kata kunci pencarian atau kategori lain.</p>
                    </article>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $projects->links() }}
            </div>
        </section>
    </main>
</div>
