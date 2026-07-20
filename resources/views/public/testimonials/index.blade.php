@php
    $resolveAsset = function (?string $path, string $fallback = ''): string {
        if (!$path) {
            return $fallback;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return \Illuminate\Support\Facades\Storage::url($path);
    };

    $getInitials = function (string $name): string {
        $words = explode(' ', trim($name));
        $initials = '';
        foreach ($words as $word) {
            if (strlen($word) > 0) {
                $initials .= strtoupper($word[0]);
            }
        }
        return substr($initials, 0, 2);
    };

    $getAvatarColor = function (string $name): string {
        $colors = [
            'bg-blue-500',
            'bg-purple-500',
            'bg-pink-500',
            'bg-red-500',
            'bg-orange-500',
            'bg-yellow-500',
            'bg-green-500',
            'bg-teal-500',
            'bg-cyan-500',
            'bg-indigo-500',
            'bg-violet-500',
            'bg-rose-500',
        ];
        $index = abs(crc32($name)) % count($colors);
        return $colors[$index];
    };

    $logoText = (string) ($logoText ?? 'Wisnu.dev');
    $brandMode = in_array($brandMode ?? 'text', ['text', 'logo', 'combo'], true) ? (string) $brandMode : 'text';
    $brandLogoType = in_array($brandLogoType ?? 'image', ['image', 'icon'], true) ? (string) $brandLogoType : 'image';
    $brandLogoImage = isset($brandLogoImage) ? trim((string) $brandLogoImage) : null;
    $brandLogoIcon = trim((string) ($brandLogoIcon ?? 'sparkles'));
    $navItems = is_array($navItems ?? null) ? $navItems : [];
    $ctaText = (string) ($ctaText ?? 'Hubungi Saya');
    $ctaLink = (string) ($ctaLink ?? route('home') . '#contact');
@endphp

<div>
    <x-partials.public-navbar :logoText="$logoText" :brandMode="$brandMode" :brandLogoType="$brandLogoType" :brandLogoImage="$brandLogoImage" :brandLogoIcon="$brandLogoIcon"
        :brandHref="route('home')" :navItems="$navItems" :ctaText="$ctaText" :ctaLink="$ctaLink" />

    <main class="px-4 pb-20 pt-14 sm:px-8 sm:pt-18">
        <section class="mx-auto max-w-7xl">
            <!-- Di bagian header, setelah judul -->
            <div class="text-center" wire:ignore>
                <p class="text-sm uppercase tracking-[0.24em] text-info">Testimoni</p>
                <h1 class="mt-3 text-4xl font-semibold text-base-content sm:text-5xl">Apa Kata Klien Kami</h1>
                <p class="mx-auto mt-4 max-w-2xl text-base text-base-content/70 sm:text-lg">
                    Pendapat dan pengalaman klien yang telah mempercayakan proyek dan perbaikan perangkat kepada kami.
                </p>

                <!-- Tambahkan tombol ini -->
                <div class="mt-6">
                    <a href="{{ route('testimonials.create') }}" wire:navigate
                        class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-info to-blue-600 px-6 py-2.5 text-sm font-semibold text-white shadow-lg shadow-info/20 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-info/30">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Berikan Testimoni
                    </a>
                </div>
            </div>

            <div
                class="portfolio-glass mx-auto mt-10 max-w-4xl rounded-2xl border border-white/10 p-4 shadow-xl sm:p-5">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                    <p class="text-xs uppercase tracking-[0.22em] text-base-content/60">Filter Testimoni</p>
                    <span wire:loading.delay class="text-xs text-info">Memperbarui hasil...</span>
                </div>

                <div class="grid gap-3 md:grid-cols-[1fr,180px,auto] md:items-end">
                    <x-ui.input-field name="search" wire:model.live.debounce.350ms="search"
                        placeholder="Cari nama, peran, atau pesan..." />

                    <div class="form-control w-full">
                        <select wire:model.live="sortBy"
                            class="select select-bordered w-full rounded-xl border border-white/15 bg-base-100/40 text-sm focus:border-info focus:outline-hidden">
                            <option value="sort_order">Default</option>
                            <option value="name">Nama A-Z</option>
                            <option value="created_at">Terbaru</option>
                        </select>
                    </div>

                    <button type="button" wire:click="clearFilters" @disabled($search === '' && $sortBy === 'sort_order')
                        class="btn btn-outline rounded-xl md:mb-1">
                        Reset
                    </button>
                </div>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($testimonials as $testimonial)
                    <a href="{{ route('testimonials.show', $testimonial) }}" wire:navigate
                        class="block h-full transition-all duration-300 hover:-translate-y-2 hover:shadow-info/20 focus:outline-none focus:ring-2 focus:ring-info focus:ring-offset-2 focus:ring-offset-base-100 rounded-3xl">
                        <article
                            class="skill-category-card group relative flex h-full flex-col overflow-hidden rounded-3xl border border-white/10 bg-white/5 p-6 shadow-xl backdrop-blur-lg">
                            <span aria-hidden="true" class="skill-card-spotlight"></span>

                            <!-- Rating Stars -->
                            @if ($testimonial->rating ?? false)
                                <div class="absolute right-4 top-4 flex gap-0.5">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <span
                                            class="text-xs {{ $i <= $testimonial->rating ? 'text-yellow-400' : 'text-base-content/20' }}">
                                            ★
                                        </span>
                                    @endfor
                                </div>
                            @endif

                            <!-- Avatar / Initials -->
                            <div class="flex items-center gap-4">
                                @if ($testimonial->avatar_path)
                                    <img src="{{ $resolveAsset($testimonial->avatar_path) }}"
                                        alt="{{ $testimonial->name }}"
                                        class="h-14 w-14 rounded-full object-cover border-2 border-info/20"
                                        loading="lazy" />
                                @else
                                    <div
                                        class="flex h-14 w-14 items-center justify-center rounded-full {{ $getAvatarColor($testimonial->name) }} text-lg font-bold text-white shadow-lg">
                                        {{ $getInitials($testimonial->name) }}
                                    </div>
                                @endif

                                <div class="flex-1 min-w-0">
                                    <h3 class="text-base font-semibold text-base-content truncate">
                                        {{ $testimonial->name }}</h3>
                                    @if ($testimonial->role)
                                        <p class="text-xs text-base-content/50 truncate">{{ $testimonial->role }}</p>
                                    @endif
                                </div>
                            </div>

                            <!-- Pesan dengan flex-1 agar mengambil sisa ruang -->
                            <div class="mt-4 relative flex-1">
                                <svg class="absolute -top-1 -left-1 h-6 w-6 text-info/20" fill="currentColor"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                                </svg>
                                <p class="pl-6 text-sm leading-relaxed text-base-content/80 line-clamp-4">
                                    "{{ $testimonial->message }}"
                                </p>
                            </div>

                            <!-- Footer -->
                            <div class="mt-4 pt-3 border-t border-white/5 flex items-center justify-between">
                                <span class="text-xs text-base-content/40">
                                    {{ $testimonial->created_at?->format('d M Y') ?? '' }}
                                </span>
                                @if ($testimonial->project_name ?? false)
                                    <span class="text-[10px] uppercase tracking-wider text-info/60">
                                        {{ $testimonial->project_name }}
                                    </span>
                                @endif
                            </div>
                        </article>
                    </a>
                @empty
                    <article
                        class="col-span-full rounded-2xl border border-dashed border-white/20 bg-base-100/40 p-10 text-center">
                        <div class="flex justify-center text-5xl mb-4">💬</div>
                        <p class="text-lg font-semibold text-base-content">Belum ada testimoni</p>
                        <p class="mt-1 text-sm text-base-content/65">Belum ada testimoni yang dipublikasikan saat ini.
                        </p>
                    </article>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $testimonials->links() }}
            </div>
        </section>
    </main>
</div>
