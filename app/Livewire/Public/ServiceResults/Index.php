<?php

namespace App\Livewire\Public\ServiceResults;

use App\Models\ServiceResult;
use App\Support\PublicNavbarData;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public string $deviceType = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'deviceType' => ['except' => ''],
    ];

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingDeviceType(): void
    {
        $this->resetPage();
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->deviceType = '';
        $this->resetPage();
    }

    #[Layout('components.layouts.portfolio')]
    public function render()
    {
        $query = ServiceResult::query()->where('is_visible', true);

        if (trim($this->search) !== '') {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                  ->orWhere('issue', 'like', '%' . $this->search . '%')
                  ->orWhere('solution', 'like', '%' . $this->search . '%')
                  ->orWhere('device_name', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->deviceType !== '') {
            $query->where('device_type', $this->deviceType);
        }

        $serviceResults = $query->orderBy('sort_order')->orderByDesc('id')->paginate(9);

        // Fetch distinct device types for filter
        $deviceTypes = ServiceResult::query()
            ->where('is_visible', true)
            ->whereNotNull('device_type')
            ->where('device_type', '!=', '')
            ->distinct()
            ->pluck('device_type')
            ->all();

        $brandName = PublicNavbarData::brandName();

        return view('public.service-results.index', [
            ...PublicNavbarData::forJournal(),
            'serviceResults' => $serviceResults,
            'deviceTypes' => $deviceTypes,
        ])->title('Hasil Service | ' . $brandName);
    }
}
