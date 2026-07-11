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

    $title = (string) $serviceResult->title;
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
                <div class="grid gap-0 md:grid-cols-2">
                    <img
                        loading="eager"
                        src="{{ $resolveAsset($serviceResult->before_image_path, 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1600&q=80') }}"
                        alt="Sebelum {{ $title }}"
                        class="h-72 w-full object-cover sm:h-96"
                    >
                    <img
                        loading="eager"
                        src="{{ $resolveAsset($serviceResult->after_image_path, 'https://images.unsplash.com/photo-1517433456452-f9633a875f6f?auto=format&fit=crop&w=1600&q=80') }}"
                        alt="Sesudah {{ $title }}"
                        class="h-72 w-full object-cover sm:h-96"
                    >
                </div>

                <div class="p-6 sm:p-8">
                    <div class="flex flex-wrap items-center gap-2 text-xs text-base-content/60">
                        <span class="badge badge-outline badge-info rounded-full">{{ $serviceResult->device_type ?: 'Perangkat' }}</span>
                        <span>{{ $serviceResult->device_name ?: $title }}</span>
                        <span>•</span>
                        <span>{{ $serviceResult->completed_at?->format('d M Y') ?? 'Tanggal tidak tersedia' }}</span>
                    </div>

                    <h1 class="mt-4 text-3xl font-semibold leading-tight text-base-content sm:text-5xl">{{ $title }}</h1>
                    <p class="mt-4 text-base leading-relaxed text-base-content/75 sm:text-lg">{{ $serviceResult->issue }}</p>
                    <p class="mt-4 text-base leading-relaxed text-base-content/75 sm:text-lg">{{ $serviceResult->solution }}</p>

                    @if ($serviceResult->notes)
                        <div class="mt-6 rounded-2xl border border-white/10 bg-base-100/70 p-4 text-sm text-base-content/70">
                            {{ $serviceResult->notes }}
                        </div>
                    @endif

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('home').'#service-results' }}" wire:navigate class="btn btn-ghost rounded-xl">Kembali ke Beranda</a>
                    </div>
                </div>
            </div>

            <section class="mt-10">
                <div class="mb-6 flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm uppercase tracking-[0.24em] text-info">Hasil Service Lain</p>
                        <h2 class="mt-2 text-2xl font-semibold text-base-content">Detail Pengerjaan Lainnya</h2>
                    </div>
                </div>

                <div class="grid gap-6 md:grid-cols-3">
                    @forelse ($relatedServiceResults as $related)
                        <article class="skill-category-card overflow-hidden rounded-3xl border border-white/10 bg-white/5 shadow-xl backdrop-blur-lg transition-all duration-300 hover:-translate-y-1 hover:shadow-info/20">
                            <a href="{{ route('service-results.show', $related->slug) }}" wire:navigate>
                                <img
                                    loading="lazy"
                                    src="{{ $resolveAsset($related->after_image_path, 'https://images.unsplash.com/photo-1517433456452-f9633a875f6f?auto=format&fit=crop&w=1200&q=80') }}"
                                    alt="{{ $related->title }}"
                                    class="h-40 w-full object-cover"
                                >
                            </a>
                            <div class="p-5">
                                <p class="text-xs uppercase tracking-[0.22em] text-info">{{ $related->device_type ?: 'Perangkat' }}</p>
                                <h3 class="mt-2 text-xl font-semibold text-base-content">{{ $related->title }}</h3>
                                <p class="mt-2 line-clamp-3 text-sm text-base-content/70">{{ $related->issue }}</p>
                                <div class="mt-4">
                                    <a href="{{ route('service-results.show', $related->slug) }}" wire:navigate class="btn btn-sm btn-outline rounded-xl">Lihat Detail</a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <article class="md:col-span-3 rounded-2xl border border-dashed border-white/20 bg-base-100/45 p-8 text-center">
                            <p class="text-lg font-semibold text-base-content">Belum ada hasil service lain</p>
                        </article>
                    @endforelse
                </div>
            </section>
        </article>
    </main>
</div>
