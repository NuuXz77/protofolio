@php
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
        <section class="mx-auto max-w-3xl">
            <!-- Header -->
            <div class="text-center" wire:ignore>
                <p class="text-sm uppercase tracking-[0.24em] text-info">Ajukan Testimoni</p>
                <h1 class="mt-3 text-4xl font-semibold text-base-content sm:text-5xl">Bagikan Pengalaman Anda</h1>
                <p class="mx-auto mt-4 max-w-2xl text-base text-base-content/70 sm:text-lg">
                    Ceritakan pengalaman Anda menggunakan layanan kami. Testimoni Anda akan sangat berarti bagi kami dan calon klien lainnya.
                </p>
            </div>

            <!-- Form -->
            <div class="portfolio-glass mt-10 rounded-3xl border border-white/10 p-6 shadow-xl backdrop-blur-lg sm:p-8">
                <form wire:submit="submit" enctype="multipart/form-data">
                    <div class="space-y-6">
                        <!-- Nama -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-base-content/80">
                                Nama Lengkap <span class="text-error">*</span>
                            </label>
                            <div class="mt-1.5">
                                <input
                                    id="name"
                                    type="text"
                                    wire:model="name"
                                    placeholder="Masukkan nama lengkap Anda"
                                    class="w-full rounded-xl border border-white/15 bg-base-100/40 px-4 py-3 text-sm text-base-content placeholder:text-base-content/40 focus:border-info focus:outline-none focus:ring-2 focus:ring-info/20 transition duration-200"
                                    required
                                />
                            </div>
                            @error('name')
                                <p class="mt-1 text-xs text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Peran / Pekerjaan -->
                        <div>
                            <label for="role" class="block text-sm font-medium text-base-content/80">
                                Peran / Pekerjaan
                            </label>
                            <div class="mt-1.5">
                                <input
                                    id="role"
                                    type="text"
                                    wire:model="role"
                                    placeholder="Contoh: Owner, Manager, Freelancer"
                                    class="w-full rounded-xl border border-white/15 bg-base-100/40 px-4 py-3 text-sm text-base-content placeholder:text-base-content/40 focus:border-info focus:outline-none focus:ring-2 focus:ring-info/20 transition duration-200"
                                />
                            </div>
                            @error('role')
                                <p class="mt-1 text-xs text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Pesan -->
                        <div>
                            <label for="message" class="block text-sm font-medium text-base-content/80">
                                Pesan Testimoni <span class="text-error">*</span>
                            </label>
                            <div class="mt-1.5">
                                <textarea
                                    id="message"
                                    wire:model="message"
                                    rows="5"
                                    class="w-full rounded-xl border border-white/15 bg-base-100/40 px-4 py-3 text-sm text-base-content placeholder:text-base-content/40 focus:border-info focus:outline-none focus:ring-2 focus:ring-info/20 transition duration-200"
                                    placeholder="Ceritakan pengalaman Anda menggunakan layanan kami..."
                                    required
                                ></textarea>
                                <div class="mt-1 text-right">
                                    <span class="text-xs text-base-content/40">
                                        {{ strlen($message) }} / 2000 karakter
                                    </span>
                                </div>
                            </div>
                            @error('message')
                                <p class="mt-1 text-xs text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Avatar -->
                        <div>
                            <label for="avatar" class="block text-sm font-medium text-base-content/80">
                                Foto Profil (Opsional)
                            </label>
                            <div class="mt-1.5">
                                <div class="flex items-center gap-4">
                                    <div class="relative">
                                        @if ($avatar)
                                            <img
                                                src="{{ $avatar->temporaryUrl() }}"
                                                alt="Preview avatar"
                                                class="h-20 w-20 rounded-full object-cover border-2 border-info/30"
                                            />
                                        @else
                                            <div class="flex h-20 w-20 items-center justify-center rounded-full bg-base-300/30 border-2 border-dashed border-white/20">
                                                <svg class="h-8 w-8 text-base-content/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <input
                                            type="file"
                                            id="avatar"
                                            wire:model="avatar"
                                            accept="image/*"
                                            class="w-full rounded-xl border border-white/15 bg-base-100/40 px-4 py-2.5 text-sm text-base-content/70 file:mr-4 file:rounded-lg file:border-0 file:bg-info/10 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-info hover:file:bg-info/20 transition duration-200 focus:border-info focus:outline-none focus:ring-2 focus:ring-info/20"
                                        />
                                        <p class="mt-1 text-xs text-base-content/40">Format: JPG, PNG, SVG. Maks 2MB</p>
                                    </div>
                                </div>
                            </div>
                            @error('avatar')
                                <p class="mt-1 text-xs text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Info -->
                        <div class="rounded-xl border border-info/20 bg-info/5 p-4">
                            <div class="flex items-start gap-3">
                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-info" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div class="text-xs text-base-content/60">
                                    <p>Testimoni Anda akan ditinjau terlebih dahulu oleh admin sebelum dipublikasikan.</p>
                                    <p class="mt-0.5">Jika sudah disetujui, testimoni akan muncul di halaman utama testimoni.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol Submit -->
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <a
                                href="{{ route('testimonials.index') }}"
                                wire:navigate
                                class="inline-flex items-center gap-2 text-sm text-base-content/50 transition-colors hover:text-base-content"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                Kembali ke Daftar Testimoni
                            </a>

                            <button
                                type="submit"
                                wire:loading.attr="disabled"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-info to-blue-600 px-8 py-3 text-sm font-semibold text-white shadow-lg shadow-info/20 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-info/30 disabled:cursor-not-allowed disabled:opacity-70"
                            >
                                <span wire:loading.remove wire:target="submit">Ajukan Testimoni</span>
                                <span wire:loading wire:target="submit">Mengirim...</span>
                                <svg wire:loading.remove wire:target="submit" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                                <svg wire:loading wire:target="submit" class="h-4 w-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </main>
</div>