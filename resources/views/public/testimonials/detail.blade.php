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
            'bg-blue-500', 'bg-purple-500', 'bg-pink-500', 'bg-red-500',
            'bg-orange-500', 'bg-yellow-500', 'bg-green-500', 'bg-teal-500',
            'bg-cyan-500', 'bg-indigo-500', 'bg-violet-500', 'bg-rose-500',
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
        <section class="mx-auto max-w-4xl">
            <!-- Tombol Kembali -->
            <div class="mb-6">
                <a href="{{ route('testimonials.index') }}" wire:navigate
                    class="inline-flex items-center gap-2 text-sm text-base-content/60 hover:text-info transition-colors duration-200">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Daftar
                </a>
            </div>

            <!-- Kartu Detail -->
            <article class="skill-category-card relative overflow-hidden rounded-3xl border border-white/10 bg-white/5 p-6 shadow-xl backdrop-blur-lg sm:p-8">
                <span aria-hidden="true" class="skill-card-spotlight"></span>

                <!-- Rating -->
                @if ($testimonial->rating ?? false)
                    <div class="flex justify-end gap-0.5 mb-4">
                        @for ($i = 1; $i <= 5; $i++)
                            <span class="text-xl {{ $i <= $testimonial->rating ? 'text-yellow-400' : 'text-base-content/20' }}">
                                ★
                            </span>
                        @endfor
                    </div>
                @endif

                <!-- Header: Avatar + Nama & Peran -->
                <div class="flex items-center gap-5">
                    @if ($testimonial->avatar_path)
                        <img src="{{ $resolveAsset($testimonial->avatar_path) }}" alt="{{ $testimonial->name }}"
                            class="h-20 w-20 rounded-full object-cover border-2 border-info/30 shadow-lg"
                            loading="lazy" />
                    @else
                        <div
                            class="flex h-20 w-20 items-center justify-center rounded-full {{ $getAvatarColor($testimonial->name) }} text-2xl font-bold text-white shadow-lg">
                            {{ $getInitials($testimonial->name) }}
                        </div>
                    @endif

                    <div>
                        <h1 class="text-2xl font-semibold text-base-content">{{ $testimonial->name }}</h1>
                        @if ($testimonial->role)
                            <p class="text-sm text-base-content/60">{{ $testimonial->role }}</p>
                        @endif
                    </div>
                </div>

                <!-- Pesan -->
                <div class="mt-6 relative">
                    <svg class="absolute -top-1 -left-1 h-8 w-8 text-info/20" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                    </svg>
                    <blockquote class="pl-8 text-lg leading-relaxed text-base-content/90 italic">
                        “{{ $testimonial->message }}”
                    </blockquote>
                </div>

                <!-- Detail tambahan -->
                <div class="mt-6 pt-4 border-t border-white/10 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-4 text-sm text-base-content/50">
                        <span>
                            <svg class="inline-block h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            {{ $testimonial->created_at?->format('d F Y') ?? '' }}
                        </span>
                        @if ($testimonial->project_name)
                            <span class="flex items-center gap-1">
                                <svg class="inline-block h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                {{ $testimonial->project_name }}
                            </span>
                        @endif
                    </div>
                    <!-- Tombol aksi (opsional): bagikan atau laporkan -->
                    <div class="flex gap-2">
                        <button onclick="window.print()" class="btn btn-ghost btn-sm rounded-xl text-xs">
                            Cetak
                        </button>
                    </div>
                </div>
            </article>
        </section>
    </main>
</div>