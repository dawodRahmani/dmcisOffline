<?php

namespace App\Livewire\Admin;

use App\Models\Laboratory;
use Livewire\Component;
use Livewire\WithPagination;

class Laboratories extends Component
{
    use WithPagination;

    public $lab_id;

    public $name;

    public $contact_person;

    public $email;

    public $phone;

    public $address;

    public $payment_terms = 30;

    public $discount_percentage = 0;

    public $is_active = true;

    public $notes;

    public $isModalOpen = false;

    public $isDeleteModalOpen = false;

    public $search = '';

    public function mount()
    {
        abort_unless(auth()->user()->can('lab.view'), 403);
    }

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'payment_terms' => 'integer|min:0',
            'discount_percentage' => 'numeric|min:0',
            'is_active' => 'boolean',
            'notes' => 'nullable|string',
        ];
    }

    public function render()
    {
        $labs = Laboratory::when($this->search, function ($query) {
            $query->where('name', 'like', '%'.$this->search.'%');
        })->paginate(10);

        return view('livewire.admin.laboratories', [
            'labs' => $labs,
        ]);
    }

    public function create()
    {
        // Check permission
        abort_unless(auth()->user()->can('lab.create'), 403);
        
        $this->resetExcept('search');
        $this->is_active = true;
        $this->isModalOpen = true;
    }

    public function edit(Laboratory $lab)
    {
        // Check permission
        abort_unless(auth()->user()->can('lab.edit'), 403);
        
        $this->lab_id = $lab->id;
        $this->name = $lab->name;
        $this->contact_person = $lab->contact_person;
        $this->email = $lab->email;
        $this->phone = $lab->phone;
        $this->address = $lab->address;
        $this->payment_terms = $lab->payment_terms;
        $this->discount_percentage = $lab->discount_percentage;
        $this->is_active = (bool) $lab->is_active;
        $this->notes = $lab->notes;
        $this->isModalOpen = true;
    }

    public function save()
    {
        $this->validate();

        Laboratory::updateOrCreate(
            ['id' => $this->lab_id],
            [
                'name' => $this->name,
                'contact_person' => $this->contact_person,
                'email' => $this->email,
                'phone' => $this->phone,
                'address' => $this->address,
                'payment_terms' => $this->payment_terms,
                'discount_percentage' => $this->discount_percentage,
                'is_active' => (bool) $this->is_active,
                'notes' => $this->notes,
            ]
        );

        session()->flash('message', __($this->lab_id ? 'lab.laboratory_updated' : 'lab.laboratory_created'));
        $this->closeModal();
    }

    public function delete(Laboratory $lab)
    {
        // Check permission
        abort_unless(auth()->user()->can('lab.delete'), 403);
        
        $this->lab_id = $lab->id;
        $this->isDeleteModalOpen = true;
    }

    public function confirmDelete()
    {
        Laboratory::find($this->lab_id)->delete();
        $this->isDeleteModalOpen = false;
        session()->flash('message', __('lab.laboratory_deleted'));
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetExcept('search');
    }

    public function closeDeleteModal()
    {
        $this->isDeleteModalOpen = false;
        $this->resetExcept('search');
    }
}
