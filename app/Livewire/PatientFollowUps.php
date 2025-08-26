<?php

namespace App\Livewire;

use App\Models\FollowUp;
use App\Models\Setting;
use App\Models\User;
use App\Services\ShamsiDateConverter;
use Livewire\Component;
use Livewire\WithPagination;

class PatientFollowUps extends Component
{
    use WithPagination;

    public $patientId;

    public $showModal = false;

    public $followUpDate;

    public $followUpTime;

    public $dentistId;

    public $status = 'scheduled';

    public $notes;

    public $treatmentProgress;

    public $appointmentId;

    public $filterStatus = 'all';

    // Doctor search properties
    public $dentistSearch = '';

    public $selectedDentistName = '';

    public $showDentistDropdown = false;

    protected $rules = [
        'followUpTime' => 'required',
        'dentistId' => 'required|exists:users,id',
        'status' => 'required|in:scheduled,completed,cancelled',
        'notes' => 'nullable|string',
        'treatmentProgress' => 'nullable|string',
        'appointmentId' => 'nullable|exists:appointments,id',
    ];

    public function mount($patientId)
    {
        abort_unless(auth()->user()->can('patient.follow_ups.view'), 403);
        $this->patientId = $patientId;
    }

    public function openModal()
    {
        $this->resetValidation();
        $this->reset(['followUpDate', 'followUpTime', 'dentistId', 'status', 'notes', 'treatmentProgress', 'appointmentId']);
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->reset(['dentistSearch', 'selectedDentistName', 'showDentistDropdown']);
    }

    public function selectDentist($doctorId, $doctorName)
    {
        $this->dentistId = $doctorId;
        $this->selectedDentistName = $doctorName;
        $this->showDentistDropdown = false;
        $this->dentistSearch = '';
    }

    public function createFollowUp()
    {
        $this->validate();

        FollowUp::create([
            'patient_id' => $this->patientId,
            'doctor_id' => $this->dentistId,
            'appointment_id' => $this->appointmentId,
            'follow_up_date' => now(), // Auto-set current date
            'follow_up_time' => $this->followUpTime,
            'status' => $this->status,
            'notes' => $this->notes,
            'treatment_progress' => $this->treatmentProgress,
        ]);

        $this->closeModal();
        session()->flash('message', __('messages.follow_up_scheduled'));
    }

    public function updateStatus($followUpId, $status)
    {
        $followUp = FollowUp::findOrFail($followUpId);
        $followUp->update(['status' => $status]);
        session()->flash('message', __('messages.follow_up_status_updated'));
    }

    public function getDentistsProperty()
    {
        return User::where('rolename', 'doctor')->get();
    }

    public function getFollowUpsProperty()
    {
        $query = FollowUp::where('patient_id', $this->patientId)
            ->with(['dentist', 'appointment']);

        if ($this->filterStatus !== 'all') {
            $query->where('status', $this->filterStatus);
        }

        return $query->orderBy('follow_up_date', 'desc')
            ->orderBy('follow_up_time', 'desc')
            ->paginate(10);
    }

    public function getSearchedDentistsProperty()
    {
        if (empty($this->dentistSearch)) {
            return collect();
        }

        return User::where('rolename', 'doctor')
            ->where('name', 'like', '%'.$this->dentistSearch.'%')
            ->limit(10)
            ->get();
    }

    public function updatedDentistSearch()
    {
        $this->showDentistDropdown = ! empty($this->dentistSearch);
    }

    public function render()
    {
        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        
        return view('livewire.components.patient-tabs-follow-up', [
            'followUps' => $this->followUps,
            'dentists' => $this->dentists,
            'calendar_type' => $calendar_type,
            'current_shamsi_year' => ShamsiDateConverter::getCurrentShamsiYear(),
            'current_shamsi_date' => ShamsiDateConverter::getCurrentShamsiDate(),
        ]);
    }
}
