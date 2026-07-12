<?php

namespace App\Livewire\Public\Testimonials;

use App\Models\Testimonial;
use App\Support\PublicNavbarData;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $sortBy = 'sort_order'; // sort_order, name, created_at

    protected $queryString = [
        'search' => ['except' => ''],
        'sortBy' => ['except' => 'sort_order'],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingSortBy(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->sortBy = 'sort_order';
        $this->resetPage();
    }

    #[Layout('components.layouts.portfolio')]
    public function render()
    {
        $query = Testimonial::query()->where('is_visible', true);

        // Search filter
        if (trim($this->search) !== '') {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('role', 'like', '%' . $this->search . '%')
                  ->orWhere('message', 'like', '%' . $this->search . '%');
            });
        }

        // Sorting
        if ($this->sortBy === 'name') {
            $query->orderBy('name');
        } elseif ($this->sortBy === 'created_at') {
            $query->orderByDesc('created_at');
        } else {
            $query->orderBy('sort_order')->orderByDesc('id');
        }

        $testimonials = $query->paginate(9);

        $brandName = PublicNavbarData::brandName();

        return view('public.testimonials.index', [
            ...PublicNavbarData::forJournal(),
            'testimonials' => $testimonials,
        ])->title('Testimoni | ' . $brandName);
    }
}