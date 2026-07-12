<div>
    <div class="space-y-6">
        <!-- Page Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Pengaturan Akun</h1>
                <p class="mt-1 text-sm text-base-content/60">Kelola informasi akun dan keamanan Anda.</p>
            </div>
            <div class="flex items-center gap-2 rounded-xl bg-base-300/30 px-4 py-2">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-info/20 text-info">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <span class="text-sm font-medium text-base-content">{{ Auth::user()->name }}</span>
            </div>
        </div>

        <!-- Profile Form -->
        <section class="glass-card rounded-2xl border border-base-content/10 bg-base-100 p-6 shadow-sm">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-info/10 text-info">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <h2 class="text-lg font-semibold text-white">Informasi Profil</h2>
                    <p class="text-sm text-base-content/60">Perbarui informasi profil akun Anda.</p>
                </div>
            </div>

            <form wire:submit="updateProfile" class="mt-6 space-y-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.input-field
                        label="Nama Lengkap"
                        name="name"
                        wire:model.defer="name"
                        required
                    />

                    <x-ui.input-field
                        label="Email"
                        name="email"
                        type="email"
                        wire:model.defer="email"
                        required
                    />
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="btn btn-info rounded-xl px-6 text-white">
                        <span wire:loading.remove wire:target="updateProfile">Simpan Perubahan</span>
                        <span wire:loading wire:target="updateProfile">Menyimpan...</span>
                    </button>
                    @if(session()->has('success'))
                        <span class="text-sm text-success">{{ session('success') }}</span>
                    @endif
                </div>
            </form>
        </section>

        <!-- Password Form -->
        <section class="glass-card rounded-2xl border border-base-content/10 bg-base-100 p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <div class="flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-warning/10 text-warning">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-semibold text-white">Keamanan Akun</h2>
                        <p class="text-sm text-base-content/60">Ganti password akun Anda.</p>
                    </div>
                </div>
                <button
                    type="button"
                    wire:click="$toggle('showPasswordForm')"
                    class="btn btn-ghost rounded-xl btn-sm"
                >
                    <span class="text-sm">
                        {{ $showPasswordForm ? 'Sembunyikan' : 'Ganti Password' }}
                    </span>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                </button>
            </div>

            @if($showPasswordForm)
                <form wire:submit="updatePassword" class="mt-6 space-y-4">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-ui.input-field
                            label="Password Saat Ini"
                            name="currentPassword"
                            type="password"
                            wire:model.defer="currentPassword"
                            required
                            autocomplete="current-password"
                        />

                        <div></div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <x-ui.input-field
                            label="Password Baru"
                            name="newPassword"
                            type="password"
                            wire:model.defer="newPassword"
                            required
                            autocomplete="new-password"
                        />

                        <x-ui.input-field
                            label="Konfirmasi Password Baru"
                            name="newPasswordConfirmation"
                            type="password"
                            wire:model.defer="newPasswordConfirmation"
                            required
                            autocomplete="new-password"
                        />
                    </div>

                    <!-- Password Strength Indicator -->
                    @if(strlen($newPassword) > 0)
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-base-300">
                                    @php
                                        $strength = 0;
                                        $length = strlen($newPassword);
                                        $hasLower = preg_match('/[a-z]/', $newPassword);
                                        $hasUpper = preg_match('/[A-Z]/', $newPassword);
                                        $hasNumber = preg_match('/[0-9]/', $newPassword);
                                        $hasSymbol = preg_match('/[^a-zA-Z0-9]/', $newPassword);

                                        if ($length >= 8) $strength += 25;
                                        if ($hasLower && $hasUpper) $strength += 25;
                                        if ($hasNumber) $strength += 25;
                                        if ($hasSymbol) $strength += 25;

                                        $color = $strength <= 25 ? 'bg-error' : ($strength <= 50 ? 'bg-warning' : ($strength <= 75 ? 'bg-info' : 'bg-success'));
                                        $label = $strength <= 25 ? 'Lemah' : ($strength <= 50 ? 'Sedang' : ($strength <= 75 ? 'Kuat' : 'Sangat Kuat'));
                                    @endphp
                                    <div class="h-full rounded-full {{ $color }} transition-all duration-300" style="width: {{ $strength }}%"></div>
                                </div>
                                <span class="text-xs font-medium text-base-content/60">{{ $label }}</span>
                            </div>
                            <div class="flex flex-wrap gap-2 text-xs text-base-content/50">
                                <span class="{{ $length >= 8 ? 'text-success' : '' }}">• Minimal 8 karakter</span>
                                <span class="{{ ($hasLower && $hasUpper) ? 'text-success' : '' }}">• Huruf besar & kecil</span>
                                <span class="{{ $hasNumber ? 'text-success' : '' }}">• Angka</span>
                                <span class="{{ $hasSymbol ? 'text-success' : '' }}">• Simbol</span>
                            </div>
                        </div>
                    @endif

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="btn btn-warning rounded-xl px-6 text-white">
                            <span wire:loading.remove wire:target="updatePassword">Perbarui Password</span>
                            <span wire:loading wire:target="updatePassword">Memperbarui...</span>
                        </button>
                        <button
                            type="button"
                            wire:click="resetPasswordFields"
                            class="btn btn-ghost rounded-xl btn-sm text-base-content/60"
                        >
                            Reset
                        </button>
                    </div>
                </form>
            @endif
        </section>

        <!-- Session Info -->
        <section class="glass-card rounded-2xl border border-base-content/10 bg-base-100 p-6 shadow-sm">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-success/10 text-success">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-semibold text-white">Informasi Sesi</h2>
                    <div class="mt-2 space-y-1 text-sm text-base-content/60">
                        <p>Login sebagai: <span class="font-medium text-base-content">{{ Auth::user()->role ?? 'User' }}</span></p>
                        <p>Email terverifikasi: 
                            <span class="{{ Auth::user()->email_verified_at ? 'text-success' : 'text-warning' }}">
                                {{ Auth::user()->email_verified_at ? '✓ Ya' : '✗ Belum' }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>