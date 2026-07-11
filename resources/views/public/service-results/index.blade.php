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
                <p class="text-sm uppercase tracking-[0.24em] text-info">Hasil Service</p>
                <h1 class="mt-3 text-4xl font-semibold text-base-content sm:text-5xl">Dokumentasi Hasil Service</h1>
                <p class="mx-auto mt-4 max-w-2xl text-base text-base-content/70 sm:text-lg">Kumpulan bukti pengerjaan perbaikan perangkat seperti HP, Laptop, dan Komputer klien.</p>
            </div>

            <div class="portfolio-glass mx-auto mt-10 max-w-4xl rounded-2xl border border-white/10 p-4 shadow-xl sm:p-5">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                    <p class="text-xs uppercase tracking-[0.22em] text-base-content/60">Filter Riwayat Service</p>
                    <span wire:loading.delay class="text-xs text-info">Memperbarui hasil...</span>
                </div>

                <div class="grid gap-3 md:grid-cols-[1fr,230px,auto] md:items-end">
                    <x-ui.input-field
                        name="search"
                        wire:model.live.debounce.350ms="search"
                        placeholder="Cari keluhan, solusi, atau nama perangkat..."
                    />

                    <div class="form-control w-full">
                        <select wire:model.live="deviceType" class="select select-bordered w-full rounded-xl border border-white/15 bg-base-100/40 text-sm focus:border-info focus:outline-hidden">
                            <option value="">Semua Perangkat</option>
                            @foreach ($deviceTypes as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button
                        type="button"
                        wire:click="clearFilters"
                        @disabled($search === '' && $deviceType === '')
                        class="btn btn-outline rounded-xl md:mb-1"
                    >
                        Reset
                    </button>
                </div>
            </div>

            <div class="mt-10 grid gap-6 lg:grid-cols-2 xl:grid-cols-3">
                @forelse ($serviceResults as $result)
                    <article class="skill-category-card overflow-hidden rounded-3xl border border-white/10 bg-white/5 shadow-xl backdrop-blur-lg transition-all duration-300 hover:-translate-y-2 hover:shadow-info/20">
                        <span aria-hidden="true" class="skill-card-spotlight"></span>
                        <div class="grid gap-4 p-5">
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <p class="text-[10px] uppercase tracking-[0.22em] text-info/80">Sebelum</p>
                                    <img loading="lazy"
                                        src="{{ $resolveAsset($result->before_image_path, 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1200&q=80') }}"
                                        alt="Sebelum {{ $result->title }}"
                                        class="mt-1.5 h-36 w-full rounded-2xl object-cover">
                                </div>
                                <div>
                                    <p class="text-[10px] uppercase tracking-[0.22em] text-info/80">Sesudah</p>
                                    <img loading="lazy"
                                        src="{{ $resolveAsset($result->after_image_path, 'https://images.unsplash.com/photo-1517433456452-f9633a875f6f?auto=format&fit=crop&w=1200&q=80') }}"
                                        alt="Sesudah {{ $result->title }}"
                                        class="mt-1.5 h-36 w-full rounded-2xl object-cover">
                                </div>
                            </div>

                            <div>
                                <div class="flex flex-wrap items-center gap-1.5 text-[11px] text-base-content/60">
                                    <span class="badge badge-outline badge-info rounded-full badge-sm">{{ $result->device_type ?: 'Perangkat' }}</span>
                                    <span>{{ $result->device_name ?: $result->title }}</span>
                                    <span>•</span>
                                    <span>{{ $result->completed_at?->format('d M Y') ?? 'Selesai' }}</span>
                                </div>

                                <h3 class="mt-2.5 text-xl font-semibold text-base-content leading-snug">
                                    <a href="{{ route('service-results.show', $result->slug) }}" wire:navigate class="hover:text-info transition duration-200">
                                        {{ $result->title }}
                                    </a>
                                </h3>
                                
                                <p class="mt-2.5 text-xs leading-relaxed text-base-content/75 line-clamp-2">
                                    <span class="font-semibold text-base-content">Keluhan:</span>
                                    {{ $result->issue }}
                                </p>
                                <p class="mt-1 text-xs leading-relaxed text-base-content/75 line-clamp-2">
                                    <span class="font-semibold text-base-content">Solusi:</span>
                                    {{ $result->solution }}
                                </p>
                                @if ($result->notes)
                                    <p class="mt-1.5 text-xs leading-relaxed text-base-content/50 line-clamp-1 italic">
                                        {{ $result->notes }}
                                    </p>
                                @endif
                                
                                <div class="mt-4 pt-3 border-t border-white/5 flex justify-between items-center">
                                    <a href="{{ route('service-results.show', $result->slug) }}" wire:navigate class="text-xs font-semibold text-info hover:underline">Lihat detail pengerjaan &rarr;</a>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <article class="col-span-full rounded-2xl border border-dashed border-white/20 bg-base-100/40 p-10 text-center">
                        <p class="text-lg font-semibold text-base-content">Hasil service tidak ditemukan</p>
                        <p class="mt-1 text-sm text-base-content/65">Coba gunakan kata kunci pencarian atau jenis perangkat lain.</p>
                    </article>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $serviceResults->links() }}
            </div>
        </section>
    </main>
</div>
