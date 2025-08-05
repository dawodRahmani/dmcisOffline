<?php

namespace App\Livewire\Admin;

use App\Models\Laboratory;
use App\Models\LabService;
use Livewire\Component;
use Livewire\WithPagination;

class LabServices extends Component
{
    use WithPagination;

    public Laboratory $lab;

    public $service_id;

    public $service_name;

    public $service_code;

    public $description;

    public $unit_price = 0;

    public $estimated_days = 7;

    public $is_active = true;

    public $isModalOpen = false;

    public $isDeleteModalOpen = false;

    public $search = '';

    public function mount(Laboratory $lab)
    {
        abort_unless(auth()->user()->can('lab.services.view'), 403);
        $this->lab = $lab;
    }

    protected function rules()
    {
        return [
            'service_name' => 'required|string|max:255',
            'service_code' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'unit_price' => 'numeric|min:0',
            'estimated_days' => 'integer|min:0',
            'is_active' => 'boolean',
        ];
    }

    public function render()
    {
        $services = $this->lab->services()
            ->when($this->search, function ($query) {
                $query->where('service_name', 'like', '%'.$this->search.'%')
                    ->orWhere('service_code', 'like', '%'.$this->search.'%');
            })
            ->paginate(10);

        return view('livewire.admin.lab-services', [
            'services' => $services,
        ]);
    }

    public function create()
    {
        $this->reset(['service_id', 'service_name', 'service_code', 'description', 'unit_price', 'estimated_days', 'is_active']);
        $this->is_active = true;
        $this->isModalOpen = true;
    }

    public function edit(LabService $service)
    {
        $this->service_id = $service->id;
        $this->service_name = $service->service_name;
        $this->service_code = $service->service_code;
        $this->description = $service->description;
        $this->unit_price = $service->unit_price;
        $this->estimated_days = $service->estimated_days;
        $this->is_active = (bool) $service->is_active;
        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'laboratory_id' => $this->lab->id,
            'service_name' => $this->service_name,
            'service_code' => $this->service_code,
            'description' => $this->description,
            'unit_price' => $this->unit_price,
            'estimated_days' => $this->estimated_days,
            'is_active' => (bool) $this->is_active,
        ];

        if ($this->service_id) {
            LabService::find($this->service_id)->update($data);
            session()->flash('message', __('lab.service_updated'));
        } else {
            LabService::create($data);
            session()->flash('message', __('lab.service_created'));
        }

        $this->closeModal();
    }

    public function delete(LabService $service)
    {
        $this->service_id = $service->id;
        $this->isDeleteModalOpen = true;
    }

    public function confirmDelete()
    {
        LabService::find($this->service_id)->delete();
        $this->isDeleteModalOpen = false;
        session()->flash('message', __('lab.service_deleted'));
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->reset(['service_id', 'service_name', 'service_code', 'description', 'unit_price', 'estimated_days', 'is_active']);
    }

    public function closeDeleteModal()
    {
        $this->isDeleteModalOpen = false;
    }
}
