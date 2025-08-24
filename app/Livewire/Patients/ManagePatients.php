<?php

namespace App\Livewire\Patients;

use App\Models\Patient;
use App\Models\Setting;
use App\Services\ShamsiDateConverter;
use Illuminate\Validation\Rule;
use Livewire\Component; // Import WithPagination
use Livewire\WithPagination; // Import Rule for unique validation

class ManagePatients extends Component
{
    use WithPagination; // Use pagination

    protected $paginationTheme = 'tailwind';

    public $full_name;

    public $surname;

    public $age;

    public $sex;

    public $marital_status;

    public $phone;

    public $blood_type;

    public $address;

    public $patient_code;

    public $CreateModal = false;

    public $showModal = false;

    public $search = '';

    public $fromDate;

    public $toDate;

    /**
     * Persist filter state in the query string so filters remain active when
     * navigating through paginated results or refreshing the page.
     */
    protected $queryString = ['search', 'fromDate', 'toDate'];

    public $successMessageUpdate = '';

    public $successMessage = '';

    public $errorMessage = '';

    protected $rules = [
        'full_name' => 'required|string|max:255',
        'surname' => 'required|string|max:255',
        'age' => 'nullable|integer|min:2|max:100',
        'sex' => 'required|in:Male,Female',
        'marital_status' => 'nullable|in:single,married,divorced,widowed',
        'phone' => 'nullable|string|max:20',
        'blood_type' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-,Unknown',
        'address' => 'nullable|string|max:255',
    ];

    public function updated($propertyName)
    {
        // Convert Persian/Arabic numerals to English for age field
        if ($propertyName === 'age') {
            $this->age = $this->convertPersianToEnglish($this->age);
        }

        $this->validateOnly($propertyName);
    }

    /**
     * Convert Persian/Arabic numerals to English numbers
     */
    private function convertPersianToEnglish($str)
    {
        if (empty($str)) {
            return $str;
        }

        $persianNumbers = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $arabicNumbers = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        $englishNumbers = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

        // Convert Persian and Arabic numbers to English
        for ($i = 0; $i < count($persianNumbers); $i++) {
            $str = str_replace($persianNumbers[$i], $englishNumbers[$i], $str);
            $str = str_replace($arabicNumbers[$i], $englishNumbers[$i], $str);
        }

        // Remove any non-numeric characters and return as integer if valid
        $str = preg_replace('/[^0-9]/', '', $str);

        return $str === '' ? null : (int) $str;
    }

    public function generatePatientCode()
    {
        return 'P'.uniqid();
    }

    public function mount()
    {
        abort_unless(auth()->user()->can('patient.view'), 403);
    }

    public function save()
    {
        // Check permission
        abort_unless(auth()->user()->can('patient.create'), 403);
        
        $this->validate();

        try {
            Patient::create([
                'full_name' => $this->full_name,
                'surname' => $this->surname,
                'age' => $this->age,
                'sex' => $this->sex == 'Male' ? 'M' : 'F',
                'marital_status' => $this->marital_status,
                'phone' => $this->phone,
                'blood_type' => $this->blood_type,
                'address' => $this->address,
                'patient_code' => $this->generatePatientCode(), // Generate a unique patient code
            ]);

            $this->reset([
                'full_name',
                'surname',
                'age',
                'sex',
                'marital_status',
                'phone',
                'blood_type',
                'address',
                'patient_code',
                'CreateModal',
                'showModal',
            ]);
            $this->successMessage = __('patient.patient_created_successfully');
        } catch (\Exception $e) {
            // Log the exception if needed but keep the component running so the
            // error message can be displayed to the user.
            $this->errorMessage = __('patient.error_generic');
        }

    }

    public function saveEdit()
    {
        // Check permission
        abort_unless(auth()->user()->can('patient.edit'), 403);
        
        $this->validate();

        $patient = Patient::where('patient_code', $this->patient_code)->firstOrFail();

        $patient->update([
            'full_name' => $this->full_name,
            'surname' => $this->surname,
            'age' => $this->age,
            'sex' => $this->sex == 'Male' ? 'M' : 'F',
            'marital_status' => $this->marital_status,
            'phone' => $this->phone,
            'blood_type' => $this->blood_type,
            'address' => $this->address,
        ]);

        $this->showModal = false;
        $this->successMessageUpdate = __('patient.patient_updated_successfully');
        $this->reset([
            'full_name',
            'surname',
            'age',
            'sex',
            'marital_status',
            'phone',
            'blood_type',
            'address',
            'patient_code',
            'CreateModal',
            'showModal',
        ]);
    }

    public function edit($id)
    {
        // Check permission
        abort_unless(auth()->user()->can('patient.edit'), 403);
        
        $patient = Patient::findOrFail($id);
        $this->full_name = $patient->full_name;
        $this->surname = $patient->surname;
        $this->age = $patient->age;
        $this->sex = $patient->sex == 'M' ? 'Male' : 'Female';
        $this->marital_status = $patient->marital_status;
        $this->phone = $patient->phone;
        $this->blood_type = $patient->blood_type;
        $this->address = $patient->address;
        $this->patient_code = $patient->patient_code;

        $this->showModal = true; // Show modal
    }

    public function openCreateModal()
    {
        $this->resetValidation();
        $this->resetErrorBag();
        $this->CreateModal = true;
    }

    public function closeCreateModal()
    {
        $this->CreateModal = false;
    }

    public function resetFilters()
    {
        $this->reset(['search', 'fromDate', 'toDate']);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFromDate()
    {
        $this->resetPage();
    }

    public function updatingToDate()
    {
        $this->resetPage();
    }

    public function applyFilters()
    {
        $this->resetPage();
    }

    public function render()
    {
        $calendar_type = Setting::first()->calendar_type ?? 'AD';

        // Convert shamsi dates to gregorian for database queries
        $fromDateForQuery = $this->fromDate;
        $toDateForQuery = $this->toDate;

        if ($calendar_type === 'shamsi') {
            if ($this->fromDate) {
                $fromDateForQuery = ShamsiDateConverter::toGregorian($this->fromDate);
            }
            if ($this->toDate) {
                $toDateForQuery = ShamsiDateConverter::toGregorian($this->toDate);
            }
        }

        $patients = Patient::query()
            ->when($this->search, function ($query) {
                $term = '%'.trim($this->search).'%';
                $query->where(function ($q) use ($term) {
                    $q->where('full_name', 'like', $term)
                        ->orWhere('surname', 'like', $term)
                        ->orWhere('patient_code', 'like', $term);
                });
            })
            ->when($fromDateForQuery && $toDateForQuery, function ($query) use ($fromDateForQuery, $toDateForQuery) {
                $query->whereBetween('created_at', [$fromDateForQuery, $toDateForQuery]);
            })
            ->when($fromDateForQuery && ! $toDateForQuery, function ($query) use ($fromDateForQuery) {
                $query->whereDate('created_at', '>=', $fromDateForQuery);
            })
            ->when(! $fromDateForQuery && $toDateForQuery, function ($query) use ($toDateForQuery) {
                $query->whereDate('created_at', '<=', $toDateForQuery);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.patients.manage-patients', compact('patients', 'calendar_type'));
    }

    public function delete($id)
    {
        // Check permission
        abort_unless(auth()->user()->can('patient.delete'), 403);
        
        try {
            $patient = Patient::findOrFail($id);
            $patient->delete();
            $this->successMessage = __('patient.patient_deleted_successfully');
        } catch (\Exception $e) {
            $this->errorMessage = 'Error deleting patient: '.$e->getMessage();
        }
    }
}
