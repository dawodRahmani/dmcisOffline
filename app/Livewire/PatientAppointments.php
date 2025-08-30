<?php

namespace App\Livewire;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Setting;
use App\Models\User;
use App\Notifications\AppointmentNotification;
use App\Services\ShamsiDateConverter;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Livewire\Component;
use Livewire\WithPagination;

class PatientAppointments extends Component
{
    use WithPagination;

    public $patient;

    public $showModal = false;

    public $appointmentDate;

    public $appointmentTime;

    public $dentistId;

    public $status = 'scheduled';

    public $filterStatus = 'all';

    public $filterDate;

    public $dentistSearch = '';

    public $selectedDentistName = '';

    public $showDentistDropdown = false;

    protected $listeners = ['shamsiDateSelected'];

    protected $rules = [
        'appointmentDate' => 'required',
        'appointmentTime' => 'required',
        'dentistId' => 'required|exists:users,id',
        'status' => 'in:scheduled,completed,cancelled',
    ];

    public function messages()
    {
        return [
            'appointmentDate.after_or_equal' => __('appointment.date_future'),
        ];
    }

    public function mount(Patient $patient)
    {
        abort_unless(auth()->user()->can('appointment.view'), 403);
        $this->patient = $patient;

        // Set default date based on calendar type
        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        if ($calendar_type === 'shamsi') {
            $this->appointmentDate = ShamsiDateConverter::getCurrentShamsiDate();
        }
    }

    public function openModal()
    {
        $this->reset(['appointmentDate', 'appointmentTime', 'dentistId', 'status', 'dentistSearch', 'selectedDentistName']);

        // Set default date based on calendar type
        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        if ($calendar_type === 'shamsi') {
            $this->appointmentDate = ShamsiDateConverter::getCurrentShamsiDate();
        }

        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function createAppointment()
    {
        // Convert date for database storage
        $appointmentDate = $this->convertDateForDatabase($this->appointmentDate);

        // Custom validation for appointment date
        if (! $appointmentDate) {
            $this->addError('appointmentDate', 'Date conversion failed. Please select a valid date.');

            return;
        }

        $calendarType = Setting::first()->calendar_type ?? 'AD';
        if ($calendarType === 'shamsi') {
            if (! $this->validateShamsiDate($this->appointmentDate)) {
                $currentShamsiYear = ShamsiDateConverter::getCurrentShamsiYear();
                $this->addError('appointmentDate', __('appointment.invalid_shamsi_date_dynamic', ['year' => $currentShamsiYear]));

                return;
            }
        } else {
            if (! $this->validateAppointmentDate($appointmentDate)) {
                $this->addError('appointmentDate', __('appointment.invalid_date'));

                return;
            }
        }

        // Temporarily set the converted date for validation
        $originalDate = $this->appointmentDate;
        $this->appointmentDate = $appointmentDate;

        $this->validate();

        // Check if the time slot is available
        $isSlotAvailable = Appointment::where('dentist_id', $this->dentistId)
            ->where('appointment_date', $appointmentDate)
            ->where('appointment_time', $this->appointmentTime)
            ->where('status', '!=', 'cancelled')
            ->doesntExist();

        if (! $isSlotAvailable) {
            $this->appointmentDate = $originalDate;
            $this->addError('appointmentTime', __('appointment.slot_unavailable'));

            return;
        }

        try {
            DB::beginTransaction();

            $appointment = Appointment::create([
                'appointment_date' => $appointmentDate,
                'appointment_time' => $this->appointmentTime,
                'patient_id' => $this->patient->id,
                'dentist_id' => $this->dentistId,
                'status' => $this->status,
            ]);

            // Load the appointment with relationships for notifications
            $appointment = $appointment->load(['patient', 'dentist']);

            // Send notifications
            $this->sendAppointmentNotifications($appointment);

            DB::commit();

            // Dispatch browser event for real-time updates
            $this->dispatch('appointment-created', [
                'appointment_id' => $appointment->id,
                'patient_name' => $appointment->patient->full_name,
                'dentist_name' => $appointment->dentist->name,
                'date' => $appointmentDate,
                'time' => $this->appointmentTime,
            ]);

            session()->flash('message', __('appointment.success_create'));
            $this->reset(['appointmentDate', 'appointmentTime', 'dentistId', 'status', 'dentistSearch', 'selectedDentistName']);
            $this->closeModal();

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Appointment creation failed: '.$e->getMessage());
            session()->flash('error', __('appointment.error_create'));
        }
    }

    public function updateStatus($appointmentId, $newStatus)
    {
        try {
            $appointment = Appointment::findOrFail($appointmentId);
            $appointment->update(['status' => $newStatus]);
            session()->flash('message', __('appointment.success_update'));
        } catch (\Exception $e) {
            Log::error('Appointment status update failed: '.$e->getMessage());
            session()->flash('error', __('appointment.error_update'));
        }
    }

    public function updatedFilterStatus()
    {
        $this->resetPage();
    }

    public function updatedFilterDate()
    {
        $this->resetPage();
    }

    public function shamsiDateSelected($date)
    {
        Log::info('shamsiDateSelected event received:', ['date' => $date]);
        $this->appointmentDate = $date;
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

    /**
     * Convert date to Gregorian format for database storage
     */
    private function convertDateForDatabase($date)
    {
        if (empty($date)) {
            return null;
        }

        $calendarType = Setting::first()->calendar_type ?? 'AD';

        if ($calendarType === 'shamsi') {
            if (preg_match('/^\d{4}\/\d{1,2}\/\d{1,2}$/', $date)) {
                return ShamsiDateConverter::toGregorian($date);
            }
        }

        return $date;
    }

    /**
     * Validate appointment date (Gregorian)
     */
    private function validateAppointmentDate($date)
    {
        if (empty($date)) {
            return false;
        }

        try {
            $appointmentDate = Carbon::parse($date);
            $today = Carbon::today();

            return $appointmentDate->startOfDay()->greaterThanOrEqualTo($today->startOfDay());
        } catch (\Exception $e) {
            Log::error('Date validation failed: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Validate shamsi appointment date
     */
    private function validateShamsiDate($shamsiDate)
    {
        if (empty($shamsiDate)) {
            return false;
        }

        try {
            $parts = explode('/', $shamsiDate);
            if (count($parts) !== 3) {
                return false;
            }

            [$jy, $jm, $jd] = array_map('intval', $parts);

            if ($jy < 1 || $jm < 1 || $jm > 12 || $jd < 1 || $jd > 31) {
                return false;
            }

            $currentShamsiDate = ShamsiDateConverter::getCurrentShamsiDate();
            $currentParts = explode('/', $currentShamsiDate);
            [$currentYear, $currentMonth, $currentDay] = array_map('intval', $currentParts);

            if ($jy < $currentYear) {
                return false;
            }

            if ($jy == $currentYear) {
                if ($jm < $currentMonth) {
                    return false;
                }
                if ($jm == $currentMonth && $jd < $currentDay) {
                    return false;
                }
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Shamsi date validation failed: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Send notifications for new appointment
     */
    private function sendAppointmentNotifications(Appointment $appointment)
    {
        try {
            $calendar_type = Setting::first()->calendar_type ?? 'AD';
            $displayDate = ShamsiDateConverter::formatForDisplay($appointment->appointment_date, $calendar_type);
            $displayTime = Carbon::parse($appointment->appointment_time)->format('g:i A');

            $message = __('appointment.new_appointment_notification', [
                'patient' => $appointment->patient->full_name,
                'doctor' => $appointment->dentist->name,
                'date' => $displayDate,
                'time' => $displayTime,
            ]);

            if (str_contains($message, 'appointment.new_appointment_notification')) {
                $message = "New appointment scheduled: {$appointment->patient->full_name} with Dr. {$appointment->dentist->name} on {$displayDate} at {$displayTime}";
            }

            if ($appointment->dentist) {
                $appointment->dentist->notify(new AppointmentNotification($appointment, $message));
            }

            $admins = User::whereHas('roles', function ($query) {
                $query->whereIn('name', ['admin', 'super_admin']);
            })->get();

            if ($admins->count() > 0) {
                Notification::send($admins, new AppointmentNotification($appointment, $message));
            }

            $receptionists = User::whereHas('roles', function ($query) {
                $query->where('name', 'receptionist');
            })->get();

            if ($receptionists->count() > 0) {
                Notification::send($receptionists, new AppointmentNotification($appointment, $message));
            }

        } catch (\Exception $e) {
            Log::error('Failed to send appointment notifications: '.$e->getMessage());
        }
    }

    public function render()
    {
        $query = Appointment::with(['dentist'])
            ->where('patient_id', $this->patient->id)
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc');

        if ($this->filterStatus !== 'all') {
            $query->where('status', $this->filterStatus);
        }

        if ($this->filterDate) {
            $filterDate = $this->convertDateForDatabase($this->filterDate);
            if ($filterDate) {
                $query->whereDate('appointment_date', $filterDate);
            }
        }

        $dentists = User::whereHas('roles', function ($query) {
            $query->where('name', 'doctor');
        })
            ->where('name', 'like', '%'.$this->dentistSearch.'%')
            ->select('id', 'name')
            ->orderBy('name')
            ->take(5)
            ->get();

        $calendar_type = Setting::first()->calendar_type ?? 'AD';

        if ($calendar_type === 'shamsi') {
            $this->dispatch('shamsi-datepicker-init');
        }

        return view('livewire.components.patient-tabs-sessions', [
            'appointments' => $query->paginate(10),
            'dentists' => $dentists,
            'calendar_type' => $calendar_type,
            'current_shamsi_year' => ShamsiDateConverter::getCurrentShamsiYear(),
            'current_shamsi_date' => ShamsiDateConverter::getCurrentShamsiDate(),
        ]);
    }
}
