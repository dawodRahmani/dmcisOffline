<?php

namespace App\Livewire;

use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissions extends Component
{
    public ?int $roleId = null;

    public array $selectedPermissions = [];

    public $roles = [];

    public $permissions = [];

    public bool $isRoleLoaded = false;

    public function mount()
    {
        abort_unless(auth()->user()->can('role.edit'), 403);
        $this->roles = Role::all();
        $this->permissions = Permission::all();
    }

    public function loadRole()
    {
        $this->validate([
            'roleId' => 'required|exists:roles,id',
        ]);

        $role = Role::find($this->roleId);
        $this->selectedPermissions = $role ? $role->permissions()->pluck('id')->toArray() : [];
        $this->isRoleLoaded = true;
    }

    public function updatedRoleId()
    {
        $this->isRoleLoaded = false;
    }

    public function save()
    {
        $this->validate([
            'roleId' => 'required|exists:roles,id',
            'selectedPermissions' => 'array',
        ]);

        $role = Role::find($this->roleId);
        $role->syncPermissions(array_map('intval', $this->selectedPermissions));

        $this->isRoleLoaded = true;
        session()->flash('message', 'Permissions updated successfully.');
    }

    public function render()
    {
        return view('livewire.role-permissions');
    }
}
