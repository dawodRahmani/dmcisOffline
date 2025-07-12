<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Payment;
use App\Models\Expense;
use App\Models\LabPayment;
use App\Models\LabOrder;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->can('dashboard.view'), 403);

        $now = Carbon::now();
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd   = $now->copy()->endOfMonth();

        $totalPatients      = Patient::count();
        $patientsThisMonth  = Patient::whereBetween('created_at', [$monthStart, $monthEnd])->count();

        $activeAppointments = Appointment::where('status', 'scheduled')->count();
        $appointmentsThisMonth = Appointment::whereBetween('appointment_date', [$monthStart, $monthEnd])->count();

        $totalCollected  = Payment::sum('paid_amount');
        $totalRemaining  = Payment::sum('remaining_amount');

        $expenseTotals = Expense::whereBetween('expense_date', [$monthStart, $monthEnd])
            ->selectRaw('type, SUM(amount) as total')
            ->groupBy('type')
            ->pluck('total', 'type');
        // Cast totals to float to ensure ApexCharts receives numeric values
        $expenseTotals = $expenseTotals->map(function ($total) {
            return (float) $total;
        });

        $expenseChartData = [
            'labels' => [
                'Clinic Purchases',
                'General Expenses',
                'Staff Expenses',
            ],
            'series' => [
                $expenseTotals->get(Expense::TYPE_CLINIC_PURCHASE, 0),
                $expenseTotals->get(Expense::TYPE_GENERAL, 0),
                $expenseTotals->get(Expense::TYPE_STAFF, 0),
            ],
        ];

        $patientsTrendCollection = Patient::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count")
            ->whereBetween('created_at', [$now->copy()->subMonths(5)->startOfMonth(), $monthEnd])
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $patientsTrendData = [
            'labels' => $patientsTrendCollection->pluck('month'),
            'data'   => $patientsTrendCollection->pluck('count'),
        ];

        $labPaid = LabPayment::sum('amount');
        $pendingLabPayments = LabOrder::where('balance_due', '>', 0)
            ->whereBetween('order_date', [$monthStart, $monthEnd])
            ->sum('balance_due');
        return view('admin.dashboard', [
            'totalPatients'        => $totalPatients,
            'patientsThisMonth'    => $patientsThisMonth,
            'activeAppointments'   => $activeAppointments,
            'appointmentsThisMonth'=> $appointmentsThisMonth,
            'totalCollected'       => $totalCollected,
            'totalRemaining'       => $totalRemaining,
            'expenseChartData'     => $expenseChartData,
            'patientsTrendData'    => $patientsTrendData,
            'labPaid'              => $labPaid,
            'pendingLabPayments'   => $pendingLabPayments,
        ]);
    }
}