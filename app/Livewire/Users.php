<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class Users extends Component
{
    use WithPagination;

    public $user_id;

    public $name;

    public $email;

    public $password;

    public $password_confirmation;

    public $rolename; // Selected role name

    public $roles = [];
    // public $current_team_id; // If you want to manage this

    public $isModalOpen = false;

    public $isDeleteModalOpen = false;

    public $search = '';

    // protected $paginationTheme = 'tailwind'; // Or your preferred theme

    public function mount()
    {
        abort_unless(auth()->user()->can('user.view'), 403);
        $this->roles = Role::pluck('name')->toArray();
    }

    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$this->user_id,
            'rolename' => 'required|exists:roles,name',
            // 'current_team_id' => 'nullable|exists:teams,id', // If you manage teams
        ];

        // Password rules: required on create, optional on update
        if (! $this->user_id || ! empty($this->password)) { // If creating new user or password field is filled for update
            $rules['password'] = ['required', 'string', Password::min(8)->mixedCase()->numbers()->symbols(), 'confirmed'];
            $rules['password_confirmation'] = 'required';
        } else {
            $rules['password'] = ['nullable', 'string', Password::min(8)->mixedCase()->numbers()->symbols(), 'confirmed'];
            // password_confirmation is only needed if password is being set
        }

        return $rules;
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function create()
    {
        // Check permission
        abort_unless(auth()->user()->can('user.create'), 403);
        
        $this->resetInputFields();
        $this->isModalOpen = true;
    }

    public function edit(User $user)
    {
        // Check permission
        abort_unless(auth()->user()->can('user.edit'), 403);
        
        $this->user_id = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->password = null; // Do not pre-fill password for editing
        $this->password_confirmation = null;
        $this->rolename = $user->getRoleNames()->first();
        // $this->current_team_id = $user->current_team_id;
        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->validate();

        $userData = [
            'name' => $this->name,
            'email' => $this->email,
            'rolename' => $this->rolename,
            // 'current_team_id' => $this->current_team_id,
        ];

        if (! empty($this->password)) {
            $userData['password'] = Hash::make($this->password);
        }

        if ($this->user_id) {
            $user = User::find($this->user_id);
            if ($user) {
                $user->update($userData);
                $user->syncRoles([$this->rolename]);
                session()->flash('message', __('messages.user_updated'));
            }
        } else {
            $user = User::create($userData);
            $user->assignRole($this->rolename);
            session()->flash('message', __('messages.user_created'));
        }

        $this->closeModal();
    }

    public function delete(User $user)
    {
        // Check permission
        abort_unless(auth()->user()->can('user.delete'), 403);
        
        $this->user_id = $user->id; // Store ID for confirmation
        $this->name = $user->name; // Store name for display in modal
        $this->isDeleteModalOpen = true;
    }

    public function confirmDelete()
    {
        if ($this->user_id) {
            $user = User::find($this->user_id);
            if ($user) {
                // Optional: Prevent deleting the currently logged-in user or a superadmin
                // if (auth()->id() == $user->id) {
                //     session()->flash('error', 'You cannot delete your own account.');
                //     $this->closeDeleteModal();
                //     return;
                // }
                $user->delete();
                session()->flash('message', __('messages.user_deleted'));
            }
        }
        $this->closeDeleteModal();
    }

    public function verify(User $user)
    {
        if (! $user->email_verified_at) {
            $user->email_verified_at = now();
            $user->save();
            session()->flash('message', __('messages.user_verified'));
        }
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetInputFields();
        $this->resetValidation(); // Reset validation errors
    }

    public function closeDeleteModal()
    {
        $this->isDeleteModalOpen = false;
        $this->resetInputFields(); // Might not be necessary here, but good practice
    }

    private function resetInputFields()
    {
        $this->user_id = null;
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->password_confirmation = '';
        $this->rolename = 'user'; // Reset to default
        // $this->current_team_id = null;
    }

    public function render()
    {

        $users = User::whereNull('deleted_at')->when($this->search, function ($query) {
            $query->where('name', 'like', '%'.$this->search.'%')
                ->orWhere('email', 'like', '%'.$this->search.'%')
                ->orWhere('rolename', 'like', '%'.$this->search.'%');
        })->paginate(10);

        return view('livewire.users', [
            'users' => $users,
            'roles' => $this->roles,
        ]);
    }
}
