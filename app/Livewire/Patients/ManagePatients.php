<?php

namespace App\Livewire\Patients;

use Livewire\Component;
use App\Models\Patient;
use Livewire\WithPagination; // Import WithPagination
use Illuminate\Validation\Rule; // Import Rule for unique validation
class ManagePatients extends Component
{
    // use WithPagination; // Use pagination

    public $full_name, $father_name, $surname, $date_of_birth, $sex, $marital_status, $phone, $blood_type, $address, $national_id
    , $patient_code;
    
    public $showModal = false;
    
    public $successMessageUpdate = '';
    public $successMessage = '';
    public $errorMessage = '';
   
    protected $rules = [
        'full_name' => 'required|string|max:255',
        'father_name' => 'required|string|max:255',
        'surname' => 'required|string|max:255',
        'date_of_birth' => 'nullable|date',
        'sex' => 'required|in:Male,Female',
        'marital_status' => 'nullable|in:Single,Married,Divorced,Widowed',
        'phone' => 'nullable|string|max:20',
        'blood_type' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-,Unknown',
        'address' => 'nullable|string|max:255',
        'national_id' => 'nullable|string|max:50',
    ];
    public function updated($propertyName)
{
    $this->validateOnly($propertyName);
}
    public function generatePatientCode()
    {
        return 'P' . uniqid();
    }

    // public function mount()
    // {
    //     $this->patient_code = $this->generatePatientCode();
    // }
   
    public function save()
    {
        $this->validate();
        try {
            Patient::create([
                'full_name' => $this->full_name,
                'father_name' => $this->father_name,
                'surname' => $this->surname,
                'date_of_birth' => $this->date_of_birth,
                'sex' => $this->sex == 'Male' ? 'M' : 'F',
                'marital_status' => $this->marital_status,
                'phone' => $this->phone,
                'blood_type' => $this->blood_type,
                'address' => $this->address,
                'national_id' => $this->national_id,
                'patient_code' => $this->generatePatientCode(), // Generate a unique patient code
            ]);

            $this->reset(); // Clear all input fields
            $this->successMessage = 'Patient created successfully!';
        } catch (\Exception $e) {
            throw $e; // very important to still throw the validation exception!
            $this->errorMessage = 'Something went wrong. Please try again.';

        }
        
    }

    public function saveEdit()
{
    $this->validate();

    $patient = Patient::where('patient_code', $this->patient_code)->firstOrFail();

    $patient->update([
        'full_name' => $this->full_name,
        'father_name' => $this->father_name,
        'surname' => $this->surname,
        'date_of_birth' => $this->date_of_birth,
        'sex' => $this->sex == 'Male' ? 'M' : 'F',
        'marital_status' => $this->marital_status,
        'phone' => $this->phone,
        'blood_type' => $this->blood_type,
        'address' => $this->address,
        'national_id' => $this->national_id,
    ]);

    $this->showModal = false;
    $this->successMessageUpdate = 'Patient updated successfully!';
    $this->reset(); 
}

    public function edit($id)
    {
        $patient = Patient::findOrFail($id);
        $this->full_name = $patient->full_name;
        $this->father_name = $patient->father_name;
        $this->surname = $patient->surname;
        $this->date_of_birth = $patient->date_of_birth;
        $this->sex = $patient->sex == 'M' ? 'Male' : 'Female';
        $this->marital_status = $patient->marital_status;
        $this->phone = $patient->phone;
        $this->blood_type = $patient->blood_type;
        $this->address = $patient->address;
        $this->national_id = $patient->national_id;
        $this->patient_code = $patient->patient_code;
        
        $this->showModal = true; // Show modal
    }
     
    public function render()
    {
        // // Fetch patients with search and pagination
        // $patients = Patient::where('full_name', 'like', '%'.$this->search.'%')
        //                    ->orWhere('patient_code', 'like', '%'.$this->search.'%')
        //                    ->orWhere('national_id', 'like', '%'.$this->search.'%')
        //                    ->orderBy('created_at', 'desc') // Order by creation date
        //                    ->paginate(10); // Paginate results

        // return view('livewire.patients.manage-patients', [
        //     'patients' => $patients,
        //     // Pass enum options to the view for dropdowns
        //     'sexOptions' => Patient::SEX_OPTIONS,
        //     'maritalStatusOptions' => Patient::MARITAL_STATUS_OPTIONS,
        //     'bloodTypeOptions' => Patient::BLOOD_TYPE_OPTIONS,
        // ])->layout('layouts.app'); // Assuming you have a layout file 'layouts.app'
    return view('livewire.patients.manage-patients', [
        'patients' => Patient::orderBy('created_at', 'desc')->paginate(10), 
    ]);
    }
}
