<?php

namespace App\Livewire\Admin\Cms;

use App\Models\User;
use App\Support\AdminActivity;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('components.layouts.admin')]
#[Title('Pengaturan Akun')]
class AkunManager extends Component
{
    public string $name = '';
    public string $email = '';
    public string $currentPassword = '';
    public string $newPassword = '';
    public string $newPasswordConfirmation = '';
    public bool $showPasswordForm = false;

    protected $rules = [
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255'],
    ];

    protected $messages = [
        'name.required' => 'Nama wajib diisi.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'currentPassword.required' => 'Password saat ini wajib diisi.',
        'currentPassword.current_password' => 'Password saat ini salah.',
        'newPassword.required' => 'Password baru wajib diisi.',
        'newPassword.min' => 'Password baru minimal 8 karakter.',
        'newPassword.confirmed' => 'Konfirmasi password tidak cocok.',
    ];

    public function mount(): void
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->email = $user->email;
    }

    public function updatedShowPasswordForm(): void
    {
        if (!$this->showPasswordForm) {
            $this->resetPasswordFields();
        }
    }

    public function resetPasswordFields(): void
    {
        $this->currentPassword = '';
        $this->newPassword = '';
        $this->newPasswordConfirmation = '';
    }

    public function updateProfile(): void
    {
        $this->validate($this->rules);

        $user = Auth::user();

        // Check if email is being changed and if it's already taken
        if ($user->email !== $this->email) {
            $exists = User::where('email', $this->email)
                ->where('id', '!=', $user->id)
                ->exists();

            if ($exists) {
                $this->addError('email', 'Email sudah digunakan oleh akun lain.');
                return;
            }
        }

        $user->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        AdminActivity::log('updated', 'account', 'Updated profile information.');

        session()->flash('success', 'Profil berhasil diperbarui.');
        $this->dispatch('app-toast', type: 'success', message: 'Profil berhasil diperbarui.');
    }

    public function updatePassword(): void
    {
        $this->validate([
            'currentPassword' => ['required', 'string', 'current_password'],
            'newPassword' => ['required', 'string', 'min:8', 'confirmed'],
            'newPasswordConfirmation' => ['required', 'string'],
        ]);

        $user = Auth::user();

        $user->update([
            'password' => Hash::make($this->newPassword),
        ]);

        AdminActivity::log('updated', 'account', 'Updated password.');

        $this->resetPasswordFields();
        $this->showPasswordForm = false;

        session()->flash('success', 'Password berhasil diperbarui.');
        $this->dispatch('app-toast', type: 'success', message: 'Password berhasil diperbarui.');
    }

    public function render()
    {
        return view('admin.cms.akun-manager');
    }
}