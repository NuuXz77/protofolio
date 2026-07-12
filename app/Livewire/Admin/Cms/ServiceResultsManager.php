<?php

namespace App\Livewire\Admin\Cms;

use App\Models\ServiceResult;
use App\Support\AdminActivity;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;
use Livewire\WithPagination;

class ServiceResultsManager extends Component
{
    use WithFileUploads;
    use WithPagination;

    public string $search = '';

    public string $sortField = 'sort_order';

    public string $sortDirection = 'asc';

    public bool $showModal = false;

    public ?int $serviceResultId = null;

    public string $title = '';

    public string $deviceName = '';

    public string $deviceType = '';

    public string $issue = '';

    public string $solution = '';

    public string $notes = '';

    public string $completedAt = '';

    public int $sortOrder = 0;

    public bool $isVisible = true;

    public ?string $existingBeforeImage = null;

    public ?string $existingAfterImage = null;

    public $beforeImage;

    public $afterImage;

    #[Layout('components.layouts.admin')]
    #[Title('Hasil Service')]
    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function sortBy(string $field): void
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';

            return;
        }

        $this->sortField = $field;
        $this->sortDirection = 'asc';
    }

    public function openCreateModal(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEditModal(int $serviceResultId): void
    {
        $item = ServiceResult::query()->findOrFail($serviceResultId);

        $this->serviceResultId = $item->id;
        $this->title = $item->title;
        $this->deviceName = $item->device_name ?? '';
        $this->deviceType = $item->device_type ?? '';
        $this->issue = $item->issue;
        $this->solution = $item->solution;
        $this->notes = $item->notes ?? '';
        $this->completedAt = optional($item->completed_at)->format('Y-m-d') ?? '';
        $this->sortOrder = $item->sort_order;
        $this->isVisible = $item->is_visible;
        $this->existingBeforeImage = $item->before_image_path;
        $this->existingAfterImage = $item->after_image_path;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate([
            'title' => ['required', 'string', 'max:160'],
            'deviceName' => ['nullable', 'string', 'max:160'],
            'deviceType' => ['nullable', 'string', 'max:120'],
            'issue' => ['required', 'string', 'max:4000'],
            'solution' => ['required', 'string', 'max:4000'],
            'notes' => ['nullable', 'string', 'max:4000'],
            'completedAt' => ['nullable', 'date'],
            'sortOrder' => ['required', 'integer', 'min:0'],
            'isVisible' => ['required', 'boolean'],
            'beforeImage' => ['nullable', 'image', 'max:10240'],
            'afterImage' => ['nullable', 'image', 'max:10240'],
        ]);

        $beforeImagePath = $this->existingBeforeImage;
        $afterImagePath = $this->existingAfterImage;

        if ($this->beforeImage) {
            $beforeImagePath = $this->beforeImage->store('portfolio/service-results', 'public');
        }

        if ($this->afterImage) {
            $afterImagePath = $this->afterImage->store('portfolio/service-results', 'public');
        }

        // Generate unique slug
        $slug = Str::slug($this->title);
        
        // Jika sedang update, exclude record saat ini dari pengecekan unique
        if ($this->serviceResultId) {
            $existing = ServiceResult::query()
                ->where('slug', $slug)
                ->where('id', '!=', $this->serviceResultId)
                ->exists();
                
            if ($existing) {
                $slug = $slug . '-' . uniqid();
            }
        } else {
            // Jika create baru, cek apakah slug sudah ada
            $existing = ServiceResult::query()
                ->where('slug', $slug)
                ->exists();
                
            if ($existing) {
                $slug = $slug . '-' . uniqid();
            }
        }

        ServiceResult::query()->updateOrCreate(
            ['id' => $this->serviceResultId],
            [
                'slug' => $slug,
                'title' => $this->title,
                'device_name' => $this->deviceName !== '' ? $this->deviceName : null,
                'device_type' => $this->deviceType !== '' ? $this->deviceType : null,
                'issue' => $this->issue,
                'solution' => $this->solution,
                'notes' => $this->notes !== '' ? $this->notes : null,
                'before_image_path' => $beforeImagePath,
                'after_image_path' => $afterImagePath,
                'completed_at' => $this->completedAt !== '' ? Carbon::parse($this->completedAt) : null,
                'sort_order' => $this->sortOrder,
                'is_visible' => $this->isVisible,
            ]
        );

        AdminActivity::log('saved', 'service-results', 'Saved service result record.', [
            'title' => $this->title,
        ]);

        $this->showModal = false;
        $this->resetForm();
        session()->flash('success', 'Hasil service berhasil disimpan.');
        $this->dispatch('app-toast', type: 'success', message: 'Hasil service berhasil disimpan.');
    }

    public function delete(int $serviceResultId): void
    {
        $item = ServiceResult::query()->findOrFail($serviceResultId);
        $title = $item->title;
        $item->delete();

        AdminActivity::log('deleted', 'service-results', 'Deleted service result record.', [
            'title' => $title,
        ]);

        session()->flash('success', 'Hasil service berhasil dihapus.');
        $this->dispatch('app-toast', type: 'success', message: 'Hasil service berhasil dihapus.');
    }

    public function resetForm(): void
    {
        $this->reset([
            'serviceResultId',
            'title',
            'deviceName',
            'deviceType',
            'issue',
            'solution',
            'notes',
            'completedAt',
            'existingBeforeImage',
            'existingAfterImage',
            'beforeImage',
            'afterImage',
        ]);

        $this->sortOrder = 0;
        $this->isVisible = true;
        $this->resetValidation();
    }

    public function render()
    {
        $query = ServiceResult::query()
            ->when($this->search !== '', function ($builder) {
                $builder->where(function ($inner) {
                    $inner->where('title', 'like', '%'.$this->search.'%')
                        ->orWhere('device_name', 'like', '%'.$this->search.'%')
                        ->orWhere('device_type', 'like', '%'.$this->search.'%');
                });
            })
            ->orderBy($this->sortField, $this->sortDirection)
            ->orderBy('id');

        return view('admin.cms.service-results-manager', [
            'serviceResults' => $query->paginate(10),
        ]);
    }
}