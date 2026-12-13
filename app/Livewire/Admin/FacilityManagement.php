<?php

namespace App\Livewire\Admin;

use App\Models\Facility;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithPagination;

class FacilityManagement extends Component
{
    use WithPagination;

    public string $search = '';

    public int $perPage = 10;

    public bool $showModal = false;

    public bool $isEdit = false;

    public ?int $facilityId = null;

    public string $name = '';

    public string $category = 'Furnitur';

    public string $description = '';

    public bool $is_active = true;

    public bool $show_on_landing = false;

    public bool $showDeleteModal = false;

    public ?int $deleteId = null;

    public string $deleteLabel = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedPerPage(): void
    {
        $this->resetPage();
    }

    public function openCreateModal(): void
    {
        $this->reset(['facilityId', 'name', 'description']);
        $this->category = 'Furnitur';
        $this->is_active = true;
        $this->show_on_landing = false;
        $this->resetValidation();
        $this->isEdit = false;
        $this->showModal = true;
    }

    public function openEditModal(int $id): void
    {
        $facility = Facility::findOrFail($id);
        $this->facilityId = $facility->id;
        $this->name = $facility->name;
        $this->category = $facility->category ?? 'Umum';
        $this->description = (string) ($facility->description ?? '');
        $this->is_active = (bool) $facility->is_active;
        $this->show_on_landing = (bool) ($facility->show_on_landing ?? false);
        $this->resetValidation();

        $this->isEdit = true;
        $this->showModal = true;
    }

    public function saveFacility(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('facilities', 'name')->ignore($this->facilityId)],
            'category' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:255',
            'show_on_landing' => 'boolean',
        ]);

        $newName = trim($this->name);
        $cleanDescription = trim($this->description);

        $payload = [
            'name' => $newName,
            'category' => $this->category,
            'description' => $cleanDescription !== '' ? $cleanDescription : null,
            'is_active' => $this->is_active,
            'show_on_landing' => $this->show_on_landing,
        ];

        if ($this->isEdit) {
            $facility = Facility::findOrFail($this->facilityId);
            $facility->update($payload);

            session()->flash('success', "Fasilitas '{$newName}' berhasil diperbarui.");
        } else {
            Facility::create($payload);

            session()->flash('success', "Fasilitas '{$newName}' berhasil ditambahkan.");
        }

        $this->showModal = false;
    }

    public function confirmDelete(int $id): void
    {
        $facility = Facility::findOrFail($id);
        $this->deleteId = $facility->id;
        $this->deleteLabel = $facility->name;
        $this->showDeleteModal = true;
    }

    public function deleteFacility(): void
    {
        if ($this->deleteId) {
            $facility = Facility::findOrFail($this->deleteId);
            $name = $facility->name;
            $facility->delete();
            session()->flash('success', "Fasilitas '{$name}' berhasil dihapus.");
        }

        $this->showDeleteModal = false;
        $this->deleteId = null;
        $this->deleteLabel = '';
    }

    public function render()
    {
        $facilities = Facility::query()
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%")->orWhere('category', 'like', "%{$this->search}%"))
            ->orderBy('name', 'asc')
            ->paginate($this->perPage);

        // Hitung jumlah kamar per nama fasilitas lewat tabel pivot facility_room
        $roomCounts = DB::table('facility_room')
            ->join('facilities', 'facility_room.facility_id', '=', 'facilities.id')
            ->select('facilities.name', DB::raw('count(facility_room.room_id) as total'))
            ->groupBy('facilities.name')
            ->pluck('total', 'name');

        return view('livewire.admin.facility-management', compact('facilities', 'roomCounts'))
            ->layout('layouts.tms-admin', ['title' => 'Fasilitas Kamar']);
    }
}
