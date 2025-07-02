<?php

namespace App\Livewire;

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissions extends Component
{
    public $roleId;
    public $selectedPermissions = [];
    public $roles = [];
    public $permissions = [];

    public function mount()
    {
        $this->roles = Role::all();
        $this->permissions = Permission::all();
    }

    public function updatedRoleId($value)
    {
        $role = Role::find($value);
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
