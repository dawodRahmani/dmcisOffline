<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use App\Models\User;
use App\Notifications\AppointmentNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class SendAppointmentReminders extends Command
{
    protected $signature = 'appointments:remind';

    protected $description = 'Send upcoming appointment reminders';

    public function handle(): int
    {
        $now = now();
        $this->info('Starting appointment reminder check at: ' . $now->format('Y-m-d H:i:s'));
        
        // Check for appointments in the next 24 hours (with some buffer)  
        $tomorrow = $now->copy()->addHours(24);
        
        $appointments = Appointment::with(['patient', 'dentist'])
            ->whereBetween('appointment_date', [$now->startOfDay(), $tomorrow->endOfDay()])
            ->where('status', 'scheduled')
            ->get();

        $this->info('Found ' . $appointments->count() . ' scheduled appointments in the next 24 hours');

        $sentCount = 0;
        foreach ($appointments as $appointment) {
            try {
                // Handle the case where appointment_time might contain a full datetime
                $dateStr = is_string($appointment->appointment_date) ? $appointment->appointment_date : $appointment->appointment_date->format('Y-m-d');
                $timeStr = $appointment->appointment_time;
                
                // If appointment_time contains a date part, extract just the time
                if (strlen($timeStr) > 8 && strpos($timeStr, ' ') !== false) {
                    $timeParts = explode(' ', $timeStr);
                    $timeStr = end($timeParts); // Get the last part which should be the time
                }
                
                $appointmentDateTime = \Carbon\Carbon::parse($dateStr . ' ' . $timeStr);
                $hoursUntil = $now->diffInHours($appointmentDateTime, false);
                
                $this->info('Checking appointment ' . $appointment->id . ': ' . $appointmentDateTime->format('Y-m-d H:i') . ' (' . $hoursUntil . ' hours away)');
            } catch (\Exception $e) {
                $this->error('Failed to parse appointment ' . $appointment->id . ' datetime: ' . $e->getMessage());
                continue;
            }
            
            // Send reminder if appointment is 24 hours away (with 1 hour tolerance)
            if ($hoursUntil >= 23 && $hoursUntil <= 25) {
                $message = 'Reminder: You have an appointment tomorrow at ' . $appointmentDateTime->format('Y-m-d H:i');
                
                try {
                    // Send to admins
                    $admins = User::whereHas('roles', function($query) {
                        $query->where('name', 'Admin');
                    })->get();
                    
                    if ($admins->count() > 0) {
                        Notification::send($admins, new AppointmentNotification($appointment, $message));
                        $this->info('Sent reminder to ' . $admins->count() . ' admin(s)');
                    }

                    // Send to dentist
                    if ($appointment->dentist) {
                        $appointment->dentist->notify(new AppointmentNotification($appointment, $message));
                        $this->info('Sent reminder to dentist: ' . $appointment->dentist->name);
                    }

                    // Send to patient (if they have user account)
                    if ($appointment->patient && $appointment->patient->user_id) {
                        $patientUser = User::find($appointment->patient->user_id);
                        if ($patientUser) {
                            $patientUser->notify(new AppointmentNotification($appointment, $message));
                            $this->info('Sent reminder to patient: ' . $appointment->patient->full_name);
                        }
                    }
                    
                    $sentCount++;
                } catch (\Exception $e) {
                    $this->error('Failed to send reminder for appointment ' . $appointment->id . ': ' . $e->getMessage());
                }
            }
        }

        $this->info('Sent ' . $sentCount . ' appointment reminders');
        return static::SUCCESS;
    }
}
