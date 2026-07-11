<?php

namespace App\Livewire\Public\ServiceResults;

use App\Models\ServiceResult;
use App\Support\PublicNavbarData;
use Illuminate\Support\Collection;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Show extends Component
{
    public ServiceResult $serviceResult;

    public Collection $relatedServiceResults;

    public function mount(string $slug): void
    {
        $serviceResult = ServiceResult::query()
            ->where('slug', $slug)
            ->where('is_visible', true)
            ->firstOrFail();

        $this->serviceResult = $serviceResult;
        $this->relatedServiceResults = ServiceResult::query()
            ->where('id', '!=', $serviceResult->id)
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->take(3)
            ->get();
    }

    #[Layout('components.layouts.portfolio')]
    public function render()
    {
        return view('public.service-results.show', [
            ...PublicNavbarData::forJournal(),
            'serviceResult' => $this->serviceResult,
            'relatedServiceResults' => $this->relatedServiceResults,
        ]);
    }
}
