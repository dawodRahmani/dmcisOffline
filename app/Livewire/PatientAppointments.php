<?php

namespace App\Livewire;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use App\Notifications\AppointmentNotification;
use Carbon\Carbon;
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

    protected $rules = [
        'appointmentDate' => 'required|date|after_or_equal:today',
        'appointmentTime' => 'required',
        'dentistId' => 'required|exists:users,id',
        'status' => 'in:scheduled,completed,cancelled',
    ];

    protected $messages = [
        'appointmentDate.after_or_equal' => 'Appointment date must be today or a future date.',
    ];

    public function mount(Patient $patient)
    {
        abort_unless(auth()->user()->can('appointment.view'), 403);
        $this->patient = $patient;
    }

    public function openModal()
    {
        $this->reset(['appointmentDate', 'appointmentTime', 'dentistId', 'status']);
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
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

        if (! $isSlotAvailable) {
            $this->addError('appointmentTime', 'This time slot is already booked. Please choose another time.');

            return;
        }

        try {
            $appointment = Appointment::create([
                'appointment_date' => $this->appointmentDate,
                'appointment_time' => $this->appointmentTime,
                'patient_id' => $this->patient->id,
                'dentist_id' => $this->dentistId,
                'status' => $this->status,
            ]);

            $appointmentDateTime = Carbon::parse($this->appointmentDate.' '.$this->appointmentTime);
            if ($appointmentDateTime->diffInHours(now()) >= 8) {
                $message = 'New appointment scheduled for '.$appointmentDateTime->format('Y-m-d H:i');
                $admins = User::role('admin')->get();
                Notification::send($admins, new AppointmentNotification($appointment, $message));
                $appointment->dentist?->notify(new AppointmentNotification($appointment, $message));
                $appointment->patient?->notify(new AppointmentNotification($appointment, $message));
            }

            $this->closeModal();
            session()->flash('message', 'Appointment scheduled successfully!');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to schedule appointment. Please try again.');
        }
    }

    public function updateStatus($appointmentId, $newStatus)
    {
        try {
            $appointment = Appointment::findOrFail($appointmentId);
            $appointment->update(['status' => $newStatus]);
            session()->flash('message', 'Appointment status updated successfully!');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to update appointment status. Please try again.');
        }
    }

    public function updatedFilterStatus()
    {
        $this->resetPage();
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

        return view('livewire.components.patient-tabs-sessions', [
            'appointments' => $query->paginate(10),
            'dentists' => User::where('rolename', 'doctor')->get(),
        ]);
    }
}
