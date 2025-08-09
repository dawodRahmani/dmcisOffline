<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Expense;
use App\Models\LabOrder;
use App\Models\LabPayment;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Setting;
use App\Services\ShamsiDateConverter;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->can('dashboard.view'), 403);

        $settings = Setting::first();
        $calendarType = $settings->calendar_type ?? 'AD';

        $now = Carbon::now();
        $monthStart = $now->copy()->startOfMonth();
        $monthEnd = $now->copy()->endOfMonth();

        // Get date range in appropriate format
        if ($calendarType === 'shamsi') {
            $currentShamsiDate = ShamsiDateConverter::getCurrentShamsiDate();
            $shamsiParts = explode('/', $currentShamsiDate);
            $currentShamsiMonth = $shamsiParts[1];
            $currentShamsiYear = $shamsiParts[0];

            // For Shamsi, we still use Gregorian dates in database queries but with appropriate filters
            // This is a simplified approach - in production you'd want more precise date calculations
        }

        // Basic counts
        $totalPatients = Patient::count();
        $patientsThisMonth = Patient::whereBetween('created_at', [$monthStart, $monthEnd])->count();

        $activeAppointments = Appointment::where('status', 'scheduled')->count();
        $appointmentsThisMonth = Appointment::whereBetween('appointment_date', [$monthStart, $monthEnd])->count();

        // Payment statistics
        $totalCollected = Payment::sum('paid_amount');
        $totalRemaining = Payment::sum('remaining_amount');

        // Expense data with calendar awareness - show all non-rejected expenses for better visibility
        $expenseTotals = Expense::where('status', '!=', Expense::STATUS_REJECTED)
            ->whereBetween('expense_date', [$monthStart, $monthEnd])
            ->selectRaw('type, SUM(amount) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        // If no expenses this month, try without date restriction to show some data
        if ($expenseTotals->isEmpty()) {
            $expenseTotals = Expense::where('status', '!=', Expense::STATUS_REJECTED)
                ->selectRaw('type, SUM(amount) as total')
                ->groupBy('type')
                ->pluck('total', 'type');
        }

        $expenseTotals = $expenseTotals->map(function ($total) {
            return (float) $total;
        });

        $expenseChartData = [
            'labels' => [
                __('expense.clinic_purchase'),
                __('expense.general'),
                __('expense.staff'),
            ],
            'series' => [
                $expenseTotals->get(Expense::TYPE_CLINIC_PURCHASE, 0),
                $expenseTotals->get(Expense::TYPE_GENERAL, 0),
                $expenseTotals->get(Expense::TYPE_STAFF, 0),
            ],
        ];

        // Patients trend - last 6 months
        $patientsTrendCollection = Patient::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count")
            ->whereBetween('created_at', [$now->copy()->subMonths(5)->startOfMonth(), $monthEnd])
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Format month labels based on calendar type
        $patientsTrendLabels = $patientsTrendCollection->pluck('month')->map(function ($month) use ($calendarType) {
            if ($calendarType === 'shamsi') {
                try {
                    // Convert Gregorian month to approximate Shamsi display
                    $carbonDate = Carbon::createFromFormat('Y-m', $month);
                    $shamsiDate = ShamsiDateConverter::toShamsi($carbonDate->format('Y-m-15'));
                    
                    return substr($shamsiDate, 0, 7); // Return YYYY/MM format
                } catch (\Exception $e) {
                    // Fallback to original month if conversion fails
                    return $month;
                }
            }

            // Return formatted Gregorian date
            return Carbon::createFromFormat('Y-m', $month)->format('M Y');
        });

        $patientsTrendData = [
            'labels' => $patientsTrendLabels,
            'data' => $patientsTrendCollection->pluck('count'),
        ];

        // Lab payment statistics
        $labPaid = LabPayment::sum('amount');
        $pendingLabPayments = LabOrder::where('balance_due', '>', 0)
            ->sum('balance_due');

        // Appointment statistics for today and this week
        $today = $now->format('Y-m-d');
        $weekStart = $now->copy()->startOfWeek();
        $weekEnd = $now->copy()->endOfWeek();

        $appointmentsToday = Appointment::whereDate('appointment_date', $today)->count();
        $appointmentsThisWeek = Appointment::whereBetween('appointment_date', [$weekStart, $weekEnd])->count();

        // Recent activity data
        $recentPatients = Patient::latest()->take(5)->get();
        $recentAppointments = Appointment::with('patient')->latest()->take(5)->get()->map(function ($appointment) use ($calendarType) {
            $appointment->formatted_date = ShamsiDateConverter::formatForDisplay($appointment->appointment_date, $calendarType);

            return $appointment;
        });

        return view('admin.dashboard', [
            'totalPatients' => $totalPatients,
            'patientsThisMonth' => $patientsThisMonth,
            'activeAppointments' => $activeAppointments,
            'appointmentsThisMonth' => $appointmentsThisMonth,
            'appointmentsToday' => $appointmentsToday,
            'appointmentsThisWeek' => $appointmentsThisWeek,
            'totalCollected' => $totalCollected,
            'totalRemaining' => $totalRemaining,
            'expenseChartData' => $expenseChartData,
            'patientsTrendData' => $patientsTrendData,
            'labPaid' => $labPaid,
            'pendingLabPayments' => $pendingLabPayments,
            'recentPatients' => $recentPatients,
            'recentAppointments' => $recentAppointments,
            'calendarType' => $calendarType,
            'currentDate' => ShamsiDateConverter::getCurrentDate($calendarType),
        ]);
    }
}
