<?php

namespace App\Livewire\Public\Projects;

use App\Models\Project;
use App\Support\PublicNavbarData;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Show extends Component
{
    public Project $project;

    public Collection $relatedProjects;

    public function mount(string $slug): void
    {
        $project = Project::query()
            ->with('portfolioCategory:id,name,slug')
            ->where('slug', $slug)
            ->where('is_visible', true)
            ->firstOrFail();

        $this->project = $project;
        $this->relatedProjects = Project::query()
            ->with('portfolioCategory:id,name,slug')
            ->where('id', '!=', $project->id)
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->take(3)
            ->get();
    }

    #[Layout('components.layouts.portfolio')]
    public function render()
    {
        return view('public.projects.show', [
            ...PublicNavbarData::forJournal(),
            'project' => $this->project,
            'relatedProjects' => $this->relatedProjects,
        ]);
    }
}
