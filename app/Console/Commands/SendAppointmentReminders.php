<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use App\Models\User;
use App\Notifications\AppointmentNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class SendAppointmentReminders extends Command
{
    protected $signature = 'appointments:remind';
    protected $description = 'Send upcoming appointment reminders';

    public function handle(): int
    {
        $now = now();
        $checkTimes = [
            $now->copy()->addDay()->startOfHour(),
            $now->copy()->addHours(8)->startOfHour(),
        ];

        foreach ($checkTimes as $time) {
            $appointments = Appointment::whereDate('appointment_date', $time->toDateString())
                ->whereTime('appointment_time', $time->toTimeString())
                ->where('status', 'scheduled')
                ->get();

            foreach ($appointments as $appointment) {
                $message = 'Reminder: appointment at '.$appointment->appointment_date.' '.$appointment->appointment_time;
                $admins = User::role('admin')->get();
                Notification::send($admins, new AppointmentNotification($appointment, $message));
                $appointment->dentist?->notify(new AppointmentNotification($appointment, $message));
                $appointment->patient?->notify(new AppointmentNotification($appointment, $message));
            }
        }

        return static::SUCCESS;
    }
}
