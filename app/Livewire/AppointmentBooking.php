<?php

namespace App\Livewire;

use App\Models\Patient;
use App\Models\User; // Assuming User model is used for dentists
use App\Models\Appointment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log; // For logging errors
use Livewire\Component;
use App\Models\Setting;
use Carbon\Carbon;

class AppointmentBooking extends Component
{
    public $appointmentDate, $appointmentTime, $patientId, $dentistId, $status = 'scheduled';
    public $appointments;
    public $filterStatus = 'all';
    public $filterDate;

    public $patientSearch = '';
    public $dentistSearch = '';
    public $selectedPatientName = '';
    public $selectedDentistName = '';
    public $showPatientDropdown = false;
    public $showDentistDropdown = false;

    protected $rules = [
        'appointmentDate' => 'required|date|after_or_equal:today',
        'appointmentTime' => 'required',
        'patientId' => 'required|exists:patients,id',
        'dentistId' => 'required|exists:users,id',
        'status' => 'in:scheduled,completed,cancelled',
    ];

    public function messages()
    {
        return [
            'appointmentDate.after_or_equal' => __('appointment.date_future'),
        ];
    }

    public function mount()
    {
        abort_unless(auth()->user()->can('appointment.view'), 403);
        $this->loadAppointments();
    }

    public function loadAppointments()
    {
        $query = Appointment::with(['patient', 'dentist'])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time');

        if ($this->filterStatus !== 'all') {
            $query->where('status', $this->filterStatus);
        }

        if ($this->filterDate) {
            $query->whereDate('appointment_date', $this->filterDate);
        }

        $this->appointments = $query->get();
    }

    public function createAppointment()
    {
        $this->validate();

        // Check if the time slot is available
        $isSlotAvailable = Appointment::where('dentist_id', $this->dentistId)
            ->where('appointment_date', $this->appointmentDate)
            ->where('appointment_time', $this->appointmentTime)
            ->where('status', '!=', 'cancelled')
            ->doesntExist();

        if (!$isSlotAvailable) {
            $this->addError('appointmentTime', __('appointment.slot_unavailable'));
            return;
        }

        try {
            DB::beginTransaction();

            Appointment::create([
                'appointment_date' => $this->appointmentDate,
                'appointment_time' => $this->appointmentTime,
                'patient_id' => $this->patientId,
                'dentist_id' => $this->dentistId,
                'status' => $this->status,
            ]);

            DB::commit();
            session()->flash('message', __('appointment.success_create'));
            $this->reset(['appointmentDate', 'appointmentTime', 'patientId', 'dentistId', 'status', 'patientSearch', 'dentistSearch', 'selectedPatientName', 'selectedDentistName']);
            $this->loadAppointments();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Appointment creation failed: ' . $e->getMessage());
            session()->flash('error', __('appointment.error_create'));
        }
    }

    public function updateStatus($appointmentId, $newStatus)
    {
        try {
            $appointment = Appointment::findOrFail($appointmentId);
            $appointment->update(['status' => $newStatus]);
            $this->loadAppointments();
            session()->flash('message', __('appointment.success_update'));
        } catch (\Exception $e) {
            Log::error('Appointment status update failed: ' . $e->getMessage());
            session()->flash('error', __('appointment.error_update'));
        }
    }

    public function updatedFilterStatus()
    {
        $this->loadAppointments();
    }

    public function updatedFilterDate()
    {
        $this->loadAppointments();
    }

    public function updatedPatientSearch()
    {
        $this->showPatientDropdown = true;
    }

    public function selectPatient($id, $name)
    {
        $this->patientId = $id;
        $this->selectedPatientName = $name;
        $this->patientSearch = $name;
        $this->showPatientDropdown = false;
    }

    public function updatedDentistSearch()
    {
        $this->showDentistDropdown = true;
    }

    public function selectDentist($id, $name)
    {
        $this->dentistId = $id;
        $this->selectedDentistName = $name;
        $this->dentistSearch = $name;
        $this->showDentistDropdown = false;
    }

    public function render()
    {
        $patients = Patient::where('full_name', 'like', '%' . $this->patientSearch . '%')
            ->select('id', 'full_name')
            ->orderBy('full_name')
            ->take(5)
            ->get();

        $dentists = User::where('rolename', 'doctor')
            ->where('name', 'like', '%' . $this->dentistSearch . '%')
            ->select('id', 'name')
            ->orderBy('name')
            ->take(5)
            ->get();

        $calendar_type = Setting::first()->calendar_type ?? 'AD';

        if ($calendar_type === 'shamsi') {
            $this->dispatch('shamsi-datepicker-init');
        }

        return view('livewire.appointment-booking', [
            'patients' => $patients,
            'dentists' => $dentists,
            'calendar_type' => $calendar_type,
        ]);
    }
}