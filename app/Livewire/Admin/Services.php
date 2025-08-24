<?php

namespace App\Livewire\Admin;

use App\Models\Service;
use Livewire\Component;
use Livewire\WithPagination;

class Services extends Component
{
    use WithPagination;

    public $service_id;

    public $code;

    public $name;

    public $description;

    public $base_price;

    public $is_active = true;

    public $isModalOpen = false;

    public $isDeleteModalOpen = false;

    public $search = '';

    public function mount()
    {
        abort_unless(auth()->user()->can('service.view'), 403);
    }

    protected function rules()
    {
        return [
            'code' => 'required|string|max:20|unique:services,code,'.$this->service_id,
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'base_price' => 'required|numeric|min:0',
            'is_active' => 'boolean',
        ];
    }

    public function render()
    {
        $services = Service::when($this->search, function ($query) {
            $query->where('name', 'like', '%'.$this->search.'%')
                ->orWhere('code', 'like', '%'.$this->search.'%');
        })->paginate(10);

        return view('livewire.admin.services', [
            'services' => $services,
        ]);
    }

    public function create()
    {
        // Check permission
        abort_unless(auth()->user()->can('service.create'), 403);
        
        $this->reset();
        $this->is_active = true;
        $this->isModalOpen = true;
    }

    public function edit(Service $service)
    {
        // Check permission
        abort_unless(auth()->user()->can('service.edit'), 403);
        
        $this->service_id = $service->id;
        $this->code = $service->code;
        $this->name = $service->name;
        $this->description = $service->description;
        $this->base_price = $service->base_price;
        $this->is_active = (bool) $service->is_active;
        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->service_id) {
            $service = Service::find($this->service_id);
            $service->update([
                'code' => $this->code,
                'name' => $this->name,
                'description' => $this->description,
                'base_price' => $this->base_price,
                'is_active' => (bool) $this->is_active,
            ]);
            session()->flash('message', __('service.service_updated'));
        } else {
            Service::create([
                'code' => $this->code,
                'name' => $this->name,
                'description' => $this->description,
                'base_price' => $this->base_price,
                'is_active' => (bool) $this->is_active,
            ]);
            session()->flash('message', __('service.service_created'));
        }

        $this->closeModal();
    }

    public function delete(Service $service)
    {
        // Check permission
        abort_unless(auth()->user()->can('service.delete'), 403);
        
        $this->service_id = $service->id;
        $this->isDeleteModalOpen = true;
    }

    public function confirmDelete()
    {
        Service::find($this->service_id)->delete();
        $this->isDeleteModalOpen = false;
        session()->flash('message', __('service.service_deleted'));
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->reset();
    }

    public function closeDeleteModal()
    {
        $this->isDeleteModalOpen = false;
        $this->reset();
    }
}
