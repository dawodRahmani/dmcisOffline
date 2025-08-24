<?php

namespace App\Livewire;

use App\Models\Appointment;
use Carbon\Carbon;
use Livewire\Attributes\On;
use Livewire\Component;

class AppointmentReminders extends Component
{
    public $upcomingAppointments = [];

    public $reminderCount = 0;

    public $showOnlyDropdown = false;

    public function mount($showOnlyDropdown = false)
    {
        $this->showOnlyDropdown = $showOnlyDropdown;
        $this->loadUpcomingAppointments();
    }

    public function loadUpcomingAppointments()
    {
        $now = Carbon::now();
        $next24Hours = $now->copy()->addHours(24);

        // Get all non-cancelled appointments
        $allAppointments = Appointment::with(['patient', 'dentist'])
            ->where('status', '!=', 'cancelled')
            ->get();

        // Filter appointments that are within the next 24 hours
        $this->upcomingAppointments = $allAppointments->filter(function ($appointment) use ($now, $next24Hours) {
            try {
                // Extract date part from appointment_date and time part from appointment_time
                $dateOnly = Carbon::parse($appointment->appointment_date)->format('Y-m-d');
                $timeOnly = Carbon::parse($appointment->appointment_time)->format('H:i:s');

                // Combine them properly
                $appointmentDateTime = Carbon::parse($dateOnly.' '.$timeOnly);

                $isInFuture = $appointmentDateTime->greaterThan($now);
                $isWithin24Hours = $appointmentDateTime->lessThanOrEqualTo($next24Hours);

                return $isInFuture && $isWithin24Hours;
            } catch (\Exception $e) {
                \Log::error('Error parsing appointment date/time', [
                    'appointment_id' => $appointment->id,
                    'date' => $appointment->appointment_date,
                    'time' => $appointment->appointment_time,
                    'error' => $e->getMessage(),
                ]);

                return false;
            }
        })
            ->sortBy(function ($appointment) {
                try {
                    $dateOnly = Carbon::parse($appointment->appointment_date)->format('Y-m-d');
                    $timeOnly = Carbon::parse($appointment->appointment_time)->format('H:i:s');

                    return Carbon::parse($dateOnly.' '.$timeOnly);
                } catch (\Exception $e) {
                    return Carbon::now()->addYears(10); // Put error appointments at the end
                }
            })
            ->values();

        $this->reminderCount = $this->upcomingAppointments->count();
    }

    public function getTimeUntilAppointment($appointmentDate, $appointmentTime)
    {
        try {
            // Extract date part from appointment_date and time part from appointment_time
            $dateOnly = Carbon::parse($appointmentDate)->format('Y-m-d');
            $timeOnly = Carbon::parse($appointmentTime)->format('H:i:s');

            $appointmentDateTime = Carbon::parse($dateOnly.' '.$timeOnly);
            $now = Carbon::now();

            if ($appointmentDateTime->isPast()) {
                return 'Overdue';
            }

            $totalMinutes = $now->diffInMinutes($appointmentDateTime);
            $hours = intval($totalMinutes / 60);
            $minutes = $totalMinutes % 60;

            if ($hours >= 1) {
                return $hours.'h '.$minutes.'m';
            } else {
                return $minutes.' minutes';
            }
        } catch (\Exception $e) {
            return 'Unknown';
        }
    }

    #[On('appointment-created')]
    public function refreshReminders($data)
    {
        $this->loadUpcomingAppointments();
    }

    public function markAsCompleted($appointmentId)
    {
        $appointment = Appointment::find($appointmentId);
        if ($appointment) {
            $appointment->update(['status' => 'completed']);
            $this->loadUpcomingAppointments();
            session()->flash('message', __('appointment.appointment_marked_completed'));
        }
    }

    public function render()
    {
        return view('livewire.appointment-reminders');
    }
}
