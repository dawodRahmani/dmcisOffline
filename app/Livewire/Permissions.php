<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Permission;

class Permissions extends Component
{
    use WithPagination;

    public $permission_id;
    public $name;

    public $isModalOpen = false;
    public $isDeleteModalOpen = false;
    public $search = '';

    public function mount()
    {
        abort_unless(auth()->user()->can('permission.view'), 403);
    }

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255|unique:permissions,name,' . $this->permission_id,
        ];
    }

    public function updated($property)
    {
        $this->validateOnly($property);
    }

    public function create()
    {
        $this->resetInput();
        $this->isModalOpen = true;
    }

    public function edit(Permission $permission)
    {
        $this->permission_id = $permission->id;
        $this->name = $permission->name;
        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->permission_id) {
            Permission::find($this->permission_id)->update(['name' => $this->name]);
            session()->flash('message', 'Permission updated successfully.');
        } else {
            // Permission::create(['name' => $this->name]);
            Permission::create([
                'name' => $this->name,
                'guard_name' => 'web' // or 'api', 'admin', etc., depending on your use case
            ]);
            session()->flash('message', 'Permission created successfully.');
        }

        $this->closeModal();
    }

    public function delete(Permission $permission)
    {
        $this->permission_id = $permission->id;
        $this->name = $permission->name;
        $this->isDeleteModalOpen = true;
    }

    public function confirmDelete()
    {
        Permission::find($this->permission_id)->delete();
        session()->flash('message', 'Permission deleted successfully.');
        $this->closeDeleteModal();
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetInput();
        $this->resetValidation();
    }

    public function closeDeleteModal()
    {
        $this->isDeleteModalOpen = false;
        $this->resetInput();
    }

    private function resetInput()
    {
        $this->permission_id = null;
        $this->name = '';
    }

    public function render()
    {
        $permissions = Permission::when($this->search, function ($query) {
            $query->where('name', 'like', '%' . $this->search . '%');
        })->paginate(10);

        return view('livewire.permissions', [
            'permissions' => $permissions,
        ]);
    }
}
