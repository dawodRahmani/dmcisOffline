<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPatients = Patient::count();
        $totalAppointments = Appointment::count();
        $totalCollected = Payment::sum('paid_amount');
        $totalRemaining = Payment::sum('remaining_amount');

        return view('admin.dashboard', [
            'totalPatients' => $totalPatients,
            'totalAppointments' => $totalAppointments,
            'totalCollected' => $totalCollected,
            'totalRemaining' => $totalRemaining,
          
        ]);
    }
}
