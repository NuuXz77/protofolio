<?php

namespace App\Livewire\Public\Testimonials;

use App\Models\Testimonial;
use App\Support\PublicNavbarData;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads;

    public string $name = '';
    public string $role = '';
    public string $message = '';
    public $avatar = null;

    protected $rules = [
        'name' => ['required', 'string', 'max:255'],
        'role' => ['nullable', 'string', 'max:255'],
        'message' => ['required', 'string', 'min:10', 'max:2000'],
        'avatar' => ['nullable', 'image', 'max:2048'], // 2MB max
    ];

    protected $messages = [
        'name.required' => 'Nama wajib diisi.',
        'message.required' => 'Pesan testimoni wajib diisi.',
        'message.min' => 'Pesan testimoni minimal 10 karakter.',
        'avatar.image' => 'File harus berupa gambar.',
        'avatar.max' => 'Ukuran gambar maksimal 2MB.',
    ];

    public function submit()
    {
        $this->validate();

        $avatarPath = null;
        if ($this->avatar) {
            $avatarPath = $this->avatar->store('testimonials/avatars', 'public');
        }

        // Get max sort_order
        $maxSortOrder = Testimonial::max('sort_order') ?? 0;

        Testimonial::create([
            'name' => $this->name,
            'role' => $this->role ?: null,
            'message' => $this->message,
            'avatar_path' => $avatarPath,
            'sort_order' => $maxSortOrder + 1,
            'is_visible' => false, // Default tidak aktif, menunggu konfirmasi admin
        ]);

        // Reset form
        $this->reset(['name', 'role', 'message', 'avatar']);
        $this->resetValidation();

        session()->flash('success', 'Testimoni berhasil diajukan! Menunggu konfirmasi dari admin.');
        $this->dispatch('app-toast', type: 'success', message: 'Testimoni berhasil diajukan! Menunggu konfirmasi admin.');
        
        return redirect()->route('testimonials.index');
    }

    #[Layout('components.layouts.portfolio')]
    public function render()
    {
        $brandName = PublicNavbarData::brandName();

        return view('public.testimonials.create', [
            ...PublicNavbarData::forJournal(),
        ])->title('Ajukan Testimoni | ' . $brandName);
    }
}