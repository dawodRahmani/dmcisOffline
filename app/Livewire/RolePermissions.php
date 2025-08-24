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

    public $groupedPermissions = [];

    public bool $isRoleLoaded = false;

    public function mount()
    {
        // Check for role management permissions (more flexible)
        abort_unless(auth()->user()->can('role.edit') ||
                    auth()->user()->can('role.view') ||
                    auth()->user()->can('role.permissions.assign') ||
                    auth()->user()->hasRole('super_admin') ||
                    auth()->user()->hasRole('admin'), 403);

        $this->roles = Role::all();
        $this->permissions = Permission::all();
        $this->groupPermissions();
    }

    private function groupPermissions()
    {
        $this->groupedPermissions = [
            'Dashboard' => [
                'icon' => 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z',
                'permissions' => $this->permissions->filter(function ($permission) {
                    return str_starts_with($permission->name, 'dashboard.');
                }),
            ],
            'Patient Management' => [
                'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
                'permissions' => $this->permissions->filter(function ($permission) {
                    return str_starts_with($permission->name, 'patient.') ||
                           str_starts_with($permission->name, 'prescription.');
                }),
            ],
            'Appointments & Reminders' => [
                'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
                'permissions' => $this->permissions->filter(function ($permission) {
                    return str_starts_with($permission->name, 'appointment.');
                }),
            ],
            'Treatment Plans' => [
                'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                'permissions' => $this->permissions->filter(function ($permission) {
                    return str_starts_with($permission->name, 'treatment_plan.');
                }),
            ],
            'Financial Management' => [
                'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1',
                'permissions' => $this->permissions->filter(function ($permission) {
                    return str_starts_with($permission->name, 'payment.') ||
                           str_starts_with($permission->name, 'expense.');
                }),
            ],
            'Services & Laboratory' => [
                'icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z',
                'permissions' => $this->permissions->filter(function ($permission) {
                    return str_starts_with($permission->name, 'service.') ||
                           str_starts_with($permission->name, 'lab.');
                }),
            ],
            'User Management' => [
                'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z',
                'permissions' => $this->permissions->filter(function ($permission) {
                    return str_starts_with($permission->name, 'user.');
                }),
            ],
            'Roles & Permissions' => [
                'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                'permissions' => $this->permissions->filter(function ($permission) {
                    return str_starts_with($permission->name, 'role.') ||
                           str_starts_with($permission->name, 'permission.');
                }),
            ],
            'System Administration' => [
                'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z',
                'permissions' => $this->permissions->filter(function ($permission) {
                    return str_starts_with($permission->name, 'setting.') ||
                           str_starts_with($permission->name, 'shamsi.') ||
                           str_starts_with($permission->name, 'backup.');
                }),
            ],
            'Notifications' => [
                'icon' => 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9',
                'permissions' => $this->permissions->filter(function ($permission) {
                    return str_starts_with($permission->name, 'notification.') ||
                           str_starts_with($permission->name, 'realtime.');
                }),
            ],
            'Reports & Analytics' => [
                'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                'permissions' => $this->permissions->filter(function ($permission) {
                    return str_starts_with($permission->name, 'reports.');
                }),
            ],
            'Profile Management' => [
                'icon' => 'M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                'permissions' => $this->permissions->filter(function ($permission) {
                    return str_starts_with($permission->name, 'profile.');
                }),
            ],
        ];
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

        // Automatically load the role when selected
        if ($this->roleId) {
            $this->loadRole();
        }
    }

    public function toggleSectionPermissions($sectionName)
    {
        if (! isset($this->groupedPermissions[$sectionName])) {
            return;
        }

        $sectionPermissions = $this->groupedPermissions[$sectionName]['permissions'];
        $sectionPermissionIds = $sectionPermissions->pluck('id')->toArray();

        // Check if all permissions in this section are selected
        $allSelected = collect($sectionPermissionIds)->every(function ($permissionId) {
            return in_array($permissionId, $this->selectedPermissions);
        });

        if ($allSelected) {
            // Remove all section permissions
            $this->selectedPermissions = array_diff($this->selectedPermissions, $sectionPermissionIds);
        } else {
            // Add all section permissions
            $this->selectedPermissions = array_unique(array_merge($this->selectedPermissions, $sectionPermissionIds));
        }
    }

    public function clearAllPermissions()
    {
        $this->selectedPermissions = [];
    }

    public function save()
    {
        $this->validate([
            'roleId' => 'required|exists:roles,id',
            'selectedPermissions' => 'array',
        ]);

        try {
            $role = Role::find($this->roleId);
            $role->syncPermissions(array_map('intval', $this->selectedPermissions));

            $this->isRoleLoaded = true;
            session()->flash('message', 'Permissions updated successfully for role: '.$role->name);
        } catch (\Exception $e) {
            session()->flash('error', 'Error updating permissions: '.$e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.role-permissions', [
            'groupedPermissions' => $this->groupedPermissions,
        ]);
    }
}
