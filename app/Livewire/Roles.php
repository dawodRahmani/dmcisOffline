<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class Roles extends Component
{
    use WithPagination;

    public $role_id;

    public $name;

    public $isModalOpen = false;

    public $isDeleteModalOpen = false;

    public $search = '';

    public function mount()
    {
        abort_unless(auth()->user()->can('role.view'), 403);
    }

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255|unique:roles,name,'.$this->role_id,
        ];
    }

    public function updated($property)
    {
        $this->validateOnly($property);
    }

    public function create()
    {
        // Check permission
        abort_unless(auth()->user()->can('role.create'), 403);
        
        $this->resetInput();
        $this->isModalOpen = true;
    }

    public function edit(Role $role)
    {
        // Check permission
        abort_unless(auth()->user()->can('role.edit'), 403);
        
        $this->role_id = $role->id;
        $this->name = $role->name;
        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->role_id) {
            $role = Role::find($this->role_id);
            $role->update(['name' => $this->name]);
            session()->flash('message', __('messages.role_updated'));
        } else {
            Role::create(['name' => $this->name]);
            session()->flash('message', __('messages.role_created'));
        }

        $this->closeModal();
    }

    public function delete(Role $role)
    {
        // Check permission
        abort_unless(auth()->user()->can('role.delete'), 403);
        
        $this->role_id = $role->id;
        $this->name = $role->name;
        $this->isDeleteModalOpen = true;
    }

    public function confirmDelete()
    {
        Role::find($this->role_id)->delete();
        session()->flash('message', __('messages.role_deleted'));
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
        $this->role_id = null;
        $this->name = '';
    }

    public function render()
    {
        $roles = Role::when($this->search, function ($query) {
            $query->where('name', 'like', '%'.$this->search.'%');
        })->paginate(10);

        return view('livewire.roles', [
            'roles' => $roles,
        ]);
    }
}
