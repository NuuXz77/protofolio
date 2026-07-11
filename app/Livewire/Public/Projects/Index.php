<?php

namespace App\Livewire\Public\Projects;

use App\Models\Project;
use App\Support\PublicNavbarData;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $activeCategory = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'activeCategory' => ['except' => ''],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingActiveCategory(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->activeCategory = '';
        $this->resetPage();
    }

    #[Layout('components.layouts.portfolio')]
    public function render()
    {
        $query = Project::query()
            ->with('portfolioCategory:id,name,slug')
            ->where('is_visible', true);

        if (trim($this->search) !== '') {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->activeCategory !== '') {
            $query->where(function ($q) {
                $q->whereHas('portfolioCategory', function ($sub) {
                    $sub->where('slug', $this->activeCategory);
                })->orWhere(function ($sub) {
                    $sub->whereNull('category_id')->where('category', $this->activeCategory);
                });
            });
        }

        $projects = $query->orderBy('sort_order')->orderByDesc('id')->paginate(9);

        // Fetch categories for filtering
        $allProjects = Project::query()->where('is_visible', true)->with('portfolioCategory:id,name,slug')->get();
        $categories = $allProjects->map(function ($p) {
            return [
                'value' => trim((string) ($p->portfolioCategory?->slug ?? $p->category)),
                'label' => trim((string) ($p->portfolioCategory?->name ?? str_replace('-', ' ', $p->category))),
            ];
        })->filter(fn($c) => $c['value'] !== '')->unique('value')->values()->all();

        $brandName = PublicNavbarData::brandName();

        return view('public.projects.index', [
            ...PublicNavbarData::forJournal(),
            'projects' => $projects,
            'categories' => $categories,
        ])->title('Semua Proyek | ' . $brandName);
    }
}
