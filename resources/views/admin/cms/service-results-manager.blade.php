<section class="space-y-4">
    @php
        $columns = [
            ['label' => 'Judul', 'field' => 'title', 'sortable' => true],
            ['label' => 'Perangkat'],
            ['label' => 'Keluhan'],
            ['label' => 'Status'],
            ['label' => 'Urutan'],
            ['label' => 'Aksi', 'class' => 'text-right w-20'],
        ];
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-3">
        <x-ui.input-field name="search" wire:model.live.debounce.300ms="search" placeholder="Cari hasil service" />
        <button wire:click="openCreateModal" class="btn btn-info rounded-xl text-white">Tambah Hasil Service</button>
    </div>

    <x-ui.table
        :columns="$columns"
        :data="$serviceResults"
        :sortField="$sortField"
        :sortDirection="$sortDirection"
        emptyMessage="Belum ada data hasil service."
    >
        @foreach ($serviceResults as $result)
            <tr wire:key="service-result-{{ $result->id }}">
                <td>
                    <div class="font-medium">{{ $result->title }}</div>
                    <div class="text-xs text-base-content/60">{{ $result->completed_at?->format('d M Y') ?? '-' }}</div>
                </td>
                <td>
                    <div class="text-sm">{{ $result->device_name ?: '-' }}</div>
                    <div class="text-xs text-base-content/60">{{ $result->device_type ?: '-' }}</div>
                </td>
                <td class="max-w-md truncate">{{ $result->issue }}</td>
                <td><span class="badge badge-soft {{ $result->is_visible ? 'badge-success' : 'badge-ghost' }}">{{ $result->is_visible ? 'Tampil' : 'Sembunyi' }}</span></td>
                <td>{{ $result->sort_order }}</td>
                <td class="text-right">
                    <x-ui.dropdown-action>
                        <li><button type="button" wire:click="openEditModal({{ $result->id }})">Edit</button></li>
                        <li><button type="button" wire:click="delete({{ $result->id }})" wire:confirm="Hapus hasil service ini?" class="text-error">Hapus</button></li>
                    </x-ui.dropdown-action>
                </td>
            </tr>
        @endforeach
    </x-ui.table>

    <div>{{ $serviceResults->links() }}</div>

    <x-ui.modal :open="$showModal" :title="$serviceResultId ? 'Edit Hasil Service' : 'Tambah Hasil Service'" closeAction="$set('showModal', false)">
        <form wire:submit="save" class="mt-4 grid gap-3">
            <x-ui.input-field label="Judul" name="title" wire:model.defer="title" required />
            <div class="grid gap-3 sm:grid-cols-2">
                <x-ui.input-field label="Nama Perangkat" name="deviceName" wire:model.defer="deviceName" placeholder="Samsung A12" />
                <x-ui.input-field label="Jenis Perangkat" name="deviceType" wire:model.defer="deviceType" placeholder="HP / Laptop / Komputer" />
            </div>
            <x-ui.textarea-field label="Keluhan" name="issue" wire:model.defer="issue" :rows="4" required />
            <x-ui.textarea-field label="Solusi" name="solution" wire:model.defer="solution" :rows="4" required />
            <x-ui.textarea-field label="Catatan Tambahan" name="notes" wire:model.defer="notes" :rows="3" />
            <div class="grid gap-3 sm:grid-cols-3">
                <x-ui.input-field label="Foto Sebelum" name="beforeImage" type="file" wire:model="beforeImage" />
                <x-ui.input-field label="Foto Sesudah" name="afterImage" type="file" wire:model="afterImage" />
                <x-ui.input-field label="Tanggal Selesai" name="completedAt" type="date" wire:model.defer="completedAt" />
            </div>
            <div class="grid gap-3 sm:grid-cols-2">
                <x-ui.input-field label="Urutan" name="sortOrder" type="number" min="0" wire:model.defer="sortOrder" required />
                <label class="label cursor-pointer justify-start gap-2 pt-8">
                    <input wire:model.defer="isVisible" type="checkbox" class="checkbox checkbox-info checkbox-sm">
                    <span class="label-text">Tampil</span>
                </label>
            </div>

            <div class="modal-action">
                <button type="button" class="btn" wire:click="$set('showModal', false)">Batal</button>
                <button type="submit" class="btn btn-info text-white">Simpan</button>
            </div>
        </form>
    </x-ui.modal>
</section>
