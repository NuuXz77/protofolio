<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">

<head>
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/favicon/android-chrome-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('images/favicon/site.webmanifest') }}">
    @php
        $seo = \App\Support\PortfolioContent::get('seo', []);
        $navbar = \App\Support\PortfolioContent::get('navbar', []);
        $footer = \App\Support\PortfolioContent::get('footer', []);

        $brandName = trim((string) \App\Support\LocalizedContent::resolve($navbar['logo_text'] ?? 'Wisnu.dev', default: 'Wisnu.dev'));

        if ($brandName === '') {
            $brandName = 'Wisnu.dev';
        }

        $seoTitle = trim((string) \App\Support\LocalizedContent::resolve($seo['title'] ?? '', default: ''));
        $isSeedSeoTitle = strcasecmp($seoTitle, 'Wisnu.dev | Fullstack Web Developer') === 0;

        $defaultTitle = $seoTitle !== '' && !$isSeedSeoTitle ? $seoTitle : $brandName . ' | Fullstack Web Developer';
        $defaultDescription = trim((string) \App\Support\LocalizedContent::resolve(
            $seo['description'] ?? null,
            default: 'Premium personal portfolio of a Fullstack Web Developer focused on scalable web apps, API development, and DevOps deployment.'
        ));
        $defaultKeywords = trim((string) \App\Support\LocalizedContent::resolve(
            $seo['keywords'] ?? null,
            default: 'fullstack developer, laravel developer, nextjs developer, devops engineer, portfolio'
        ));
        $defaultAuthor = $brandName;

        $metaTitle = trim((string) ($title ?? $defaultTitle));
        $metaDescription = trim((string) ($description ?? $defaultDescription));
        $metaKeywords = trim((string) ($keywords ?? $defaultKeywords));
        $metaAuthor = trim((string) ($author ?? $defaultAuthor));

        $metaOgTitle = trim((string) ($ogTitle ?? $metaTitle));
        $metaOgDescription = trim((string) ($ogDescription ?? $metaDescription));
        $metaOgImage = trim(
            (string) ($ogImage ??
                'https://images.unsplash.com/photo-1517180102446-f3ece451e9d8?auto=format&fit=crop&w=1600&q=80'),
        );

        if ($metaTitle === '') {
            $metaTitle = $defaultTitle;
        }

        if ($metaDescription === '') {
            $metaDescription = $defaultDescription;
        }

        if ($metaKeywords === '') {
            $metaKeywords = $defaultKeywords;
        }

        if ($metaAuthor === '') {
            $metaAuthor = $brandName;
        }

        if ($metaOgTitle === '') {
            $metaOgTitle = $metaTitle;
        }

        if ($metaOgDescription === '') {
            $metaOgDescription = $metaDescription;
        }

        if ($metaOgImage === '') {
            $metaOgImage =
                'https://images.unsplash.com/photo-1517180102446-f3ece451e9d8?auto=format&fit=crop&w=1600&q=80';
        }

        // --- Data untuk footer ---
        $footerTagline = \App\Support\LocalizedContent::resolve($footer['tagline'] ?? null, default: 'Terbuka untuk freelance & kolaborasi');
        $footerCta = \App\Support\LocalizedContent::resolve($footer['cta'] ?? null, default: 'Terbuka untuk freelance & kolaborasi');
        $footerCopyright = \App\Support\LocalizedContent::resolve($footer['copyright'] ?? null, default: 'Dirancang dengan presisi.');

        $resolveFooterSocialIcon = static function (array $social): string {
            $icon = strtolower(trim((string) ($social['icon'] ?? '')));
            $icon = str_replace([' ', '_'], '-', $icon);

            if (in_array($icon, ['brand-linkedin', 'linkedin'], true)) {
                return 'brand-linkedin';
            }

            if (in_array($icon, ['brand-x', 'x', 'twitter'], true)) {
                return 'brand-x';
            }

            if (in_array($icon, ['brand-github', 'github'], true) || str_contains($icon, 'github')) {
                return 'brand-github';
            }

            if (in_array($icon, ['wa', 'whatsapp'], true)) {
                return 'message-circle';
            }

            if (in_array($icon, ['email'], true)) {
                return 'mail';
            }

            if ($icon !== '') {
                return $icon;
            }

            $labelAndLink = strtolower(trim((string) ($social['label'] ?? '') . ' ' . (string) ($social['link'] ?? '')));

            if (str_contains($labelAndLink, 'linkedin')) {
                return 'brand-linkedin';
            }

            if (str_contains($labelAndLink, 'twitter') || str_contains($labelAndLink, 'x.com')) {
                return 'brand-x';
            }

            if (str_contains($labelAndLink, 'github')) {
                return 'brand-github';
            }

            if (str_contains($labelAndLink, 'instagram')) {
                return 'instagram';
            }

            if (str_contains($labelAndLink, 'youtube')) {
                return 'youtube';
            }

            if (str_contains($labelAndLink, 'whatsapp') || str_contains($labelAndLink, 'wa.me')) {
                return 'message-circle';
            }

            if (str_contains($labelAndLink, 'mail') || str_contains($labelAndLink, '@')) {
                return 'mail';
            }

            return 'link-2';
        };

        $footerSocials = collect($footer['socials'] ?? [])
            ->map(function ($item) use ($resolveFooterSocialIcon): array {
                return [
                    'label' => \App\Support\LocalizedContent::resolve($item['label'] ?? '', default: ''),
                    'link' => trim((string) ($item['link'] ?? '#')),
                    'icon' => $resolveFooterSocialIcon((array) $item),
                ];
            })
            ->filter(static fn(array $item): bool => $item['label'] !== '' && $item['link'] !== '')
            ->values()
            ->all();
    @endphp

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="keywords" content="{{ $metaKeywords }}">
    <meta name="author" content="{{ $metaAuthor }}">
    <meta name="robots" content="index, follow">
    <meta name="simple-icons-cdn" content="{{ $simpleIconsCdn }}">

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $metaOgTitle }}">
    <meta property="og:description" content="{{ $metaOgDescription }}">
    <meta property="og:image" content="{{ $metaOgImage }}">

    <script>
        window.__appCdn = Object.assign({}, window.__appCdn || {}, {
            simpleIcons: @js($simpleIconsCdn),
        });
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="portfolio-root bg-base-100 text-base-content antialiased">
    <div id="portfolio" data-portfolio-root class="relative flex min-h-screen flex-col overflow-x-clip bg-base-100 text-base-content">
        <!-- Background layers -->
        <div aria-hidden="true" class="portfolio-background pointer-events-none" data-parallax-layer="background" data-parallax-speed="0.05" data-parallax-max="46">
            <div class="portfolio-grid" data-parallax-layer="background" data-parallax-speed="0.035" data-parallax-max="38"></div>
            <div class="portfolio-glow portfolio-glow-top-left" data-parallax-layer="background" data-parallax-speed="0.03" data-parallax-max="44"></div>
            <div class="portfolio-glow portfolio-glow-bottom-right" data-parallax-layer="background" data-parallax-speed="0.055" data-parallax-max="56"></div>
            <div class="portfolio-glow portfolio-glow-center" data-parallax-layer="background" data-parallax-speed="0.04" data-parallax-max="40"></div>
            <div class="portfolio-noise"></div>
            <div class="portfolio-vignette"></div>
        </div>

        <!-- Progress bar -->
        <div id="scroll-progress"
            class="fixed left-0 top-0 z-50 h-1 w-0 bg-linear-to-r from-cyan-400 via-blue-500 to-violet-500 shadow-[0_0_14px_rgba(80,170,255,0.75)] transition-[width] duration-150">
        </div>

        <!-- Konten utama -->
        <div class="relative z-10 flex flex-1 flex-col">
            {{ $slot }}
        </div>

        <!-- ========== FOOTER GLOBAL ========== -->
        <footer class="relative z-10 border-t border-white/10 px-4 py-8 sm:px-8">
            <div class="mx-auto flex max-w-7xl flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-lg font-semibold text-base-content">{{ $brandName }}</p>
                    <p class="text-sm text-base-content/65">{{ $footerTagline }}</p>
                    <p class="mt-1 text-xs text-info">{{ $footerCta }}</p>
                </div>

                <div class="flex items-center gap-3">
                    @foreach ($footerSocials as $social)
                        @php($socialIcon = trim((string) ($social['icon'] ?? 'link-2')))
                        <a href="{{ $social['link'] ?? '#' }}" target="_blank" rel="noreferrer"
                            class="btn btn-circle btn-ghost" aria-label="{{ $social['label'] ?? 'Social' }}">
                            @if ($socialIcon === 'brand-linkedin')
                                <svg aria-hidden="true" viewBox="0 0 24 24" class="h-4 w-4 fill-current" role="img">
                                    <path d="M20.45 20.45h-3.56v-5.58c0-1.33-.03-3.04-1.85-3.04-1.86 0-2.15 1.45-2.15 2.94v5.68H9.33V9h3.42v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28zM5.34 7.43a2.07 2.07 0 1 1 0-4.14 2.07 2.07 0 0 1 0 4.14zM7.12 20.45H3.55V9h3.57v11.45zM22.23 0H1.77A1.76 1.76 0 0 0 0 1.74v20.52C0 23.23.79 24 1.77 24h20.46c.98 0 1.77-.77 1.77-1.74V1.74A1.76 1.76 0 0 0 22.23 0z" />
                                </svg>
                            @elseif ($socialIcon === 'brand-x')
                                <svg aria-hidden="true" viewBox="0 0 24 24" class="h-4 w-4 fill-current" role="img">
                                    <path d="M18.9 2H21l-6.53 7.46L22.2 22h-6.05l-4.74-6.2L5.94 22H3.84l6.98-7.97L2 2h6.2l4.28 5.66L18.9 2zm-1.06 18h1.67L7.28 3.9H5.48L17.84 20z" />
                                </svg>
                            @elseif ($socialIcon === 'brand-github' || $socialIcon === 'github')
                                <svg aria-hidden="true" viewBox="0 0 24 24" class="h-4 w-4 fill-current" role="img">
                                    <path d="M12 .5a12 12 0 0 0-3.79 23.39c.6.1.82-.26.82-.58v-2.04c-3.34.73-4.04-1.61-4.04-1.61-.55-1.39-1.33-1.77-1.33-1.77-1.09-.74.08-.72.08-.72 1.2.09 1.84 1.23 1.84 1.23 1.07 1.84 2.8 1.31 3.49 1 .11-.78.42-1.31.76-1.61-2.66-.3-5.46-1.33-5.46-5.92 0-1.31.47-2.38 1.23-3.22-.12-.3-.53-1.52.12-3.17 0 0 1-.32 3.3 1.23a11.5 11.5 0 0 1 6 0c2.29-1.55 3.29-1.23 3.29-1.23.65 1.65.24 2.87.12 3.17.77.84 1.23 1.91 1.23 3.22 0 4.6-2.8 5.61-5.47 5.91.43.37.82 1.1.82 2.22v3.29c0 .32.21.69.83.58A12 12 0 0 0 12 .5z" />
                                </svg>
                            @else
                                <i data-lucide="{{ $socialIcon !== '' ? $socialIcon : 'link-2' }}" class="h-4 w-4"></i>
                            @endif
                        </a>
                    @endforeach
                </div>

                <p class="text-xs text-base-content/55">© {{ now()->year }} {{ $brandName }}. {{ $footerCopyright }}</p>
            </div>
        </footer>

        <!-- Tombol Back-to-Top -->
        <button id="back-to-top"
            class="btn btn-info btn-circle fixed bottom-[calc(env(safe-area-inset-bottom)+2rem)] right-5 z-50 translate-y-6 opacity-0 shadow-xl transition-all duration-300"
            aria-label="Back to top">
            <i data-lucide="arrow-up" class="h-4 w-4"></i>
        </button>

        <!-- Toast Notifikasi -->
        <div id="contact-toast" class="toast toast-top toast-end z-50 hidden">
            <div class="alert alert-success shadow-lg">
                <i data-lucide="check-circle-2" class="h-5 w-5"></i>
                <span>Message sent successfully. I will get back to you soon.</span>
            </div>
        </div>
    </div>

    @livewireScripts
</body>

</html>