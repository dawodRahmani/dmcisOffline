<?php

namespace App\Livewire;

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissions extends Component
{
    public ?int $roleId = null;
    public array $selectedPermissions = [];
    public $roles = [];
    public $permissions = [];

    public function mount()
    {
        $this->roles = Role::all();
        $this->permissions = Permission::all();

        if ($this->roles->isNotEmpty()) {
            $this->loadRole($this->roles->first()->id);
        }
    }

    public function loadRole($roleId)
    {
        $this->roleId = (int) $roleId;

        $role = Role::find($this->roleId);
        $this->selectedPermissions = $role ? $role->permissions()->pluck('id')->toArray() : [];
    }

    public function save()
    {
        $this->validate([
            'roleId' => 'required|exists:roles,id',
            'selectedPermissions' => 'array',
        ]);

        $role = Role::find($this->roleId);
        $role->syncPermissions($this->selectedPermissions);

        session()->flash('message', 'Permissions updated successfully.');
    }

    public function render()
    {
        return view('livewire.role-permissions');
    }
}
