<?php

namespace App\Livewire\Public\Testimonials;

use App\Models\Testimonial;
use App\Support\PublicNavbarData;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Response;

class Detail extends Component
{
    use AuthorizesRequests; // opsional, untuk keamanan

    public Testimonial $testimonial;

    public function mount(Testimonial $testimonial): void
    {
        // Pastikan testimoni terlihat, jika tidak tampilkan 404
        if (! $testimonial->is_visible) {
            abort(Response::HTTP_NOT_FOUND);
        }

        $this->testimonial = $testimonial;
    }

    #[Layout('components.layouts.portfolio')]
    public function render()
    {
        $brandName = PublicNavbarData::brandName();

        return view('public.testimonials.detail', [
            ...PublicNavbarData::forJournal(),
            'testimonial' => $this->testimonial,
        ])->title('Detail Testimoni | ' . $brandName);
    }
}