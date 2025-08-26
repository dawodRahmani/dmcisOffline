<?php

namespace App\Livewire;

use App\Models\Appointment;
use App\Models\Patient; // Assuming User model is used for dentists
use App\Models\Setting;
use App\Models\User;
use App\Notifications\AppointmentNotification;
use App\Services\ShamsiDateConverter; // For logging errors
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Livewire\Component;
use Livewire\WithPagination;

class AppointmentBooking extends Component
{
    use WithPagination;

    public $appointmentDate;

    public $appointmentTime;

    public $patientId;

    public $dentistId;

    public $status = 'scheduled';

    protected $listeners = ['shamsiDateSelected'];

    public $filterStatus = 'all';

    public $filterDate;

    public $patientSearch = '';

    public $dentistSearch = '';

    public $selectedPatientName = '';

    public $selectedDentistName = '';

    public $showPatientDropdown = false;

    public $showDentistDropdown = false;

    public $perPage = 10;

    protected $rules = [
        'appointmentDate' => 'required',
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

        // Set default date based on calendar type
        $calendar_type = Setting::first()->calendar_type ?? 'AD';
        if ($calendar_type === 'shamsi') {
            $this->appointmentDate = ShamsiDateConverter::getCurrentShamsiDate();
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

    public function getAppointmentsProperty()
    {
        $query = Appointment::with(['patient', 'dentist'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc');

        if ($this->filterStatus !== 'all') {
            $query->where('status', $this->filterStatus);
        }

        if ($this->filterDate) {
            $filterDate = $this->convertDateForDatabase($this->filterDate);
            $query->whereDate('appointment_date', $filterDate);
        }

        return $query->paginate($this->perPage);
    }

    public function createAppointment()
    {
        // Check permission
        abort_unless(auth()->user()->can('appointment.create'), 403);
        
        // Debug: Log what we received
        Log::info('createAppointment called with:', [
            'appointmentDate' => $this->appointmentDate,
            'type' => gettype($this->appointmentDate),
            'empty' => empty($this->appointmentDate),
            'is_null' => is_null($this->appointmentDate),
        ]);

        // Convert Shamsi date to Gregorian if needed
        $appointmentDate = $this->convertDateForDatabase($this->appointmentDate);

        Log::info('After conversion:', [
            'original' => $this->appointmentDate,
            'converted' => $appointmentDate,
            'conversion_result_empty' => empty($appointmentDate),
        ]);

        // Custom validation for appointment date
        if (! $appointmentDate) {
            $this->addError('appointmentDate', 'Date conversion failed. Please select a valid date. Original: '.($this->appointmentDate ?? 'null'));

            return;
        }

        $calendarType = Setting::first()->calendar_type ?? 'AD';
        if ($calendarType === 'shamsi') {
            // For shamsi calendar, validate the shamsi date directly
            if (! $this->validateShamsiDate($this->appointmentDate)) {
                $currentShamsiYear = ShamsiDateConverter::getCurrentShamsiYear();
                $this->addError('appointmentDate', __('appointment.invalid_shamsi_date_dynamic', ['year' => $currentShamsiYear]));

                return;
            }
        } else {
            // For gregorian calendar, validate the converted date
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
            $this->appointmentDate = $originalDate; // Restore original date
            $this->addError('appointmentTime', __('appointment.slot_unavailable'));

            return;
        }

        try {
            DB::beginTransaction();

            $appointment = Appointment::create([
                'appointment_date' => $appointmentDate,
                'appointment_time' => $this->appointmentTime,
                'patient_id' => $this->patientId,
                'dentist_id' => $this->dentistId,
                'status' => $this->status,
            ]);

            // Load the appointment with relationships for notifications
            $appointment = $appointment->load(['patient', 'dentist']);

            // Send instant notifications to relevant users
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
            $this->reset(['appointmentDate', 'appointmentTime', 'patientId', 'dentistId', 'status', 'patientSearch', 'dentistSearch', 'selectedPatientName', 'selectedDentistName']);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Appointment creation failed: '.$e->getMessage());
            session()->flash('error', __('appointment.error_create'));
        }
    }

    public function updateStatus($appointmentId, $newStatus)
    {
        // Check permission
        abort_unless(auth()->user()->can('appointment.edit'), 403);
        
        try {
            $appointment = Appointment::findOrFail($appointmentId);
            $appointment->update(['status' => $newStatus]);
            session()->flash('message', __('appointment.success_update'));
        } catch (\Exception $e) {
            Log::error('Appointment status update failed: '.$e->getMessage());
            session()->flash('error', __('appointment.error_update'));
        }
    }

    public function updatedAppointmentDate($value)
    {
        Log::info('updatedAppointmentDate called:', [
            'value' => $value,
            'type' => gettype($value),
            'empty' => empty($value),
        ]);
    }

    public function shamsiDateSelected($date)
    {
        Log::info('shamsiDateSelected event received:', ['date' => $date]);
        $this->appointmentDate = $date;
    }

    /**
     * Convert date to Gregorian format for database storage
     */
    private function convertDateForDatabase($date)
    {
        if (empty($date)) {
            Log::info('convertDateForDatabase: Empty date provided');

            return null;
        }

        $calendarType = Setting::first()->calendar_type ?? 'AD';

        Log::info('convertDateForDatabase:', [
            'input_date' => $date,
            'calendar_type' => $calendarType,
        ]);

        if ($calendarType === 'shamsi') {
            // If date is in Shamsi format (e.g., "1404/05/15"), convert to Gregorian
            if (preg_match('/^\d{4}\/\d{1,2}\/\d{1,2}$/', $date)) {
                $gregorianDate = ShamsiDateConverter::toGregorian($date);
                Log::info('Date conversion result:', [
                    'shamsi' => $date,
                    'gregorian' => $gregorianDate,
                ]);

                return $gregorianDate;
            } else {
                Log::info('Date does not match Shamsi pattern', ['date' => $date]);
            }
        }

        // Return as-is if already in Gregorian format or conversion not needed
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

            // Allow appointments for today and future dates
            // Use startOfDay() to compare just the date part, ignoring time
            return $appointmentDate->startOfDay()->greaterThanOrEqualTo($today->startOfDay());
        } catch (\Exception $e) {
            Log::error('Date validation failed: '.$e->getMessage(), [
                'original_input' => $this->appointmentDate,
                'converted_date' => $date,
            ]);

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
            // Parse shamsi date
            $parts = explode('/', $shamsiDate);
            if (count($parts) !== 3) {
                return false;
            }

            [$jy, $jm, $jd] = array_map('intval', $parts);

            // Validate basic format
            if ($jy < 1 || $jm < 1 || $jm > 12 || $jd < 1 || $jd > 31) {
                return false;
            }

            // Get current shamsi date for comparison
            $currentShamsiDate = ShamsiDateConverter::getCurrentShamsiDate();
            $currentParts = explode('/', $currentShamsiDate);
            [$currentYear, $currentMonth, $currentDay] = array_map('intval', $currentParts);

            // Check if the year is current or future
            if ($jy < $currentYear) {
                return false;
            }

            // If it's the current year, check month and day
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
            Log::error('Shamsi date validation failed: '.$e->getMessage(), [
                'shamsi_date' => $shamsiDate,
            ]);

            return false;
        }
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

    /**
     * Send notifications for new appointment
     */
    private function sendAppointmentNotifications(Appointment $appointment)
    {
        try {
            // Format the appointment date for display based on calendar type
            $calendar_type = Setting::first()->calendar_type ?? 'AD';
            $displayDate = ShamsiDateConverter::formatForDisplay($appointment->appointment_date, $calendar_type);
            $displayTime = Carbon::parse($appointment->appointment_time)->format('g:i A');

            // Create notification message
            $message = __('appointment.new_appointment_notification', [
                'patient' => $appointment->patient->full_name,
                'doctor' => $appointment->dentist->name,
                'date' => $displayDate,
                'time' => $displayTime,
            ]);

            // Fallback message if translation doesn't exist
            if (str_contains($message, 'appointment.new_appointment_notification')) {
                $message = "New appointment scheduled: {$appointment->patient->full_name} with Dr. {$appointment->dentist->name} on {$displayDate} at {$displayTime}";
            }

            // 1. Notify the assigned doctor
            if ($appointment->dentist) {
                $appointment->dentist->notify(new AppointmentNotification($appointment, $message));
            }

            // 2. Notify all users with admin roles
            $admins = User::whereHas('roles', function ($query) {
                $query->whereIn('name', ['admin', 'super_admin']);
            })->get();

            if ($admins->count() > 0) {
                Notification::send($admins, new AppointmentNotification($appointment, $message));
            }

            // 3. Notify all users with 'receptionist' role
            $receptionists = User::whereHas('roles', function ($query) {
                $query->where('name', 'receptionist');
            })->get();

            if ($receptionists->count() > 0) {
                Notification::send($receptionists, new AppointmentNotification($appointment, $message));
            }

            // 4. Schedule reminder notifications if appointment is more than 1 day away
            $appointmentDateTime = Carbon::parse($appointment->appointment_date.' '.$appointment->appointment_time);
            $now = Carbon::now();

            if ($appointmentDateTime->diffInDays($now) >= 1) {
                // This would be handled by the existing SendAppointmentReminders command
                // which runs as a scheduled task
                Log::info('Appointment scheduled for future date, reminders will be sent by scheduled command', [
                    'appointment_id' => $appointment->id,
                    'appointment_date' => $appointment->appointment_date,
                    'appointment_time' => $appointment->appointment_time,
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Failed to send appointment notifications: '.$e->getMessage(), [
                'appointment_id' => $appointment->id ?? null,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function render()
    {
        $patients = Patient::where('full_name', 'like', '%'.$this->patientSearch.'%')
            ->select('id', 'full_name')
            ->orderBy('full_name')
            ->take(5)
            ->get();

        $dentists = User::whereHas('roles', function ($query) {
            $query->where('name', 'Doctor');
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

        return view('livewire.appointment-booking', [
            'patients' => $patients,
            'dentists' => $dentists,
            'appointments' => $this->appointments,
            'calendar_type' => $calendar_type,
            'current_shamsi_year' => ShamsiDateConverter::getCurrentShamsiYear(),
            'current_shamsi_date' => ShamsiDateConverter::getCurrentShamsiDate(),
        ]);
    }
}
