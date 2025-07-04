@extends('admin.layouts.app')
@section('content')
<div class="space-y-6" x-data="dashboardData()" x-init="initCharts()">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-orange-100 dark:bg-orange-900/50 p-4 rounded-xl shadow flex flex-col items-center">
            <div class="text-3xl font-bold text-orange-600">{{ $patientsThisMonth }}</div>
            <div class="text-sm text-gray-700 dark:text-gray-300 mt-1">Patients This Month</div>
        </div>
        <div class="bg-orange-200 dark:bg-orange-700/50 p-4 rounded-xl shadow flex flex-col items-center">
            <div class="text-3xl font-bold text-orange-600">{{ $totalPatients }}</div>
            <div class="text-sm text-gray-700 dark:text-gray-300 mt-1">Total Patients</div>
        </div>
        <div class="bg-teal-100 dark:bg-teal-900/50 p-4 rounded-xl shadow flex flex-col items-center">
            <div class="text-3xl font-bold text-teal-600">{{ $activeAppointments }}</div>
            <div class="text-sm text-gray-700 dark:text-gray-300 mt-1">Active Appointments</div>
        </div>
        <div class="bg-teal-200 dark:bg-teal-700/50 p-4 rounded-xl shadow flex flex-col items-center">
            <div class="text-3xl font-bold text-teal-600">{{ $appointmentsThisMonth }}</div>
            <div class="text-sm text-gray-700 dark:text-gray-300 mt-1">Appointments This Month</div>
        </div>
        <div class="bg-purple-200 dark:bg-purple-900/50 p-4 rounded-xl shadow flex flex-col items-center">
            <div class="text-3xl font-bold text-purple-700">AFG{{ number_format($totalCollected,2) }}</div>
            <div class="text-sm text-gray-700 dark:text-gray-300 mt-1">Payments Collected</div>
        </div>
        <div class="bg-blue-200 dark:bg-blue-900/50 p-4 rounded-xl shadow flex flex-col items-center">
            <div class="text-3xl font-bold text-blue-700">AFG{{ number_format($totalRemaining,2) }}</div>
            <div class="text-sm text-gray-700 dark:text-gray-300 mt-1">Payments Pending</div>
        </div>
        <div class="bg-indigo-200 dark:bg-indigo-900/50 p-4 rounded-xl shadow flex flex-col items-center">
            <div class="text-3xl font-bold text-indigo-700">AFG{{ number_format($labPaid,2) }}</div>
            <div class="text-sm text-gray-700 dark:text-gray-300 mt-1">Paid to Labs</div>
        </div>
        <div class="bg-indigo-100 dark:bg-indigo-700/50 p-4 rounded-xl shadow flex flex-col items-center">
            <div class="text-3xl font-bold text-indigo-700">AFG{{ number_format($pendingLabPayments,2) }}</div>
            <div class="text-sm text-gray-700 dark:text-gray-300 mt-1">Pending Lab Payments</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
            <h3 class="text-lg font-semibold mb-2">Expenses This Month</h3>
            <div id="expenseChart" class="h-64"></div>
        </div>
        <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
            <h3 class="text-lg font-semibold mb-2">New Patients Trend</h3>
            <div id="patientsTrendChart" class="h-64"></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
function dashboardData(){
    return {
        expenses: @json($expenseChartData),
        patientsTrend: @json($patientsTrendData),
        initCharts(){
            new ApexCharts(document.querySelector('#expenseChart'), {
                chart: { type: 'pie', height: 250 },
                series: this.expenses.series,
                labels: this.expenses.labels
            }).render();
            new ApexCharts(document.querySelector('#patientsTrendChart'), {
                chart: { type: 'line', height: 250 },
                series: [{ name: 'Patients', data: this.patientsTrend.data }],
                xaxis: { categories: this.patientsTrend.labels }
            }).render();
        }
    };
}
</script>
@endsection
