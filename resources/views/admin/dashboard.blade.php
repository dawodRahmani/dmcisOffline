@extends('admin.layouts.app')
@section('content')
<div class="space-y-6" x-data="dashboardData()" x-init="$nextTick(() => initCharts())">
    <!-- Header Section -->
    <div class="bg-gradient-to-r {{ app()->getLocale() === 'en' ? 'from-blue-600 to-purple-600' : 'from-purple-600 to-blue-600' }} rounded-2xl p-6 text-white shadow-lg">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold mb-2">{{ __('dashboard.welcome') }}</h1>
                <p class="text-blue-100 text-sm md:text-base">{{ __('dashboard.overview') }} - {{ $currentDate }}</p>
            </div>
            <div class="mt-4 md:mt-0 flex items-center gap-2">
                <div class="bg-white/10 backdrop-blur-sm rounded-lg p-3">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <span class="text-sm font-medium">{{ $calendarType === 'shamsi' ? 'شمسی' : 'میلادی' }}</span>
            </div>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Today's Appointments -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-lg transition-shadow duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ __('dashboard.appointments_today') }}</p>
                        <p class="text-3xl font-bold text-emerald-600 mt-1">{{ $appointmentsToday }}</p>
                    </div>
                    <div class="bg-emerald-100 dark:bg-emerald-900/50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- This Week's Appointments -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-lg transition-shadow duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ __('dashboard.appointments_this_week') }}</p>
                        <p class="text-3xl font-bold text-blue-600 mt-1">{{ $appointmentsThisWeek }}</p>
                    </div>
                    <div class="bg-blue-100 dark:bg-blue-900/50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Patients This Month -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-lg transition-shadow duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ __('dashboard.patients_this_month') }}</p>
                        <p class="text-3xl font-bold text-purple-600 mt-1">{{ $patientsThisMonth }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ __('dashboard.total_patients') }}: {{ $totalPatients }}</p>
                    </div>
                    <div class="bg-purple-100 dark:bg-purple-900/50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-.5a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Financial Summary -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-lg transition-shadow duration-300">
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ __('dashboard.payments_collected') }}</p>
                        <p class="text-2xl font-bold text-green-600 mt-1">AFG{{ number_format($totalCollected, 0) }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ __('dashboard.payments_pending') }}: AFG{{ number_format($totalRemaining, 0) }}</p>
                    </div>
                    <div class="bg-green-100 dark:bg-green-900/50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Secondary Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Active Appointments -->
        <div class="bg-gradient-to-br from-amber-50 to-amber-100 dark:from-amber-900/20 dark:to-amber-800/20 rounded-xl p-6 border border-amber-200 dark:border-amber-800">
            <div class="flex items-center">
                <div class="bg-amber-500 p-2 rounded-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                </div>
                <div class="ms-4">
                    <p class="text-sm font-medium text-amber-800 dark:text-amber-200">{{ __('dashboard.active_appointments') }}</p>
                    <p class="text-2xl font-bold text-amber-900 dark:text-amber-100">{{ $activeAppointments }}</p>
                </div>
            </div>
        </div>

        <!-- Appointments This Month -->
        <div class="bg-gradient-to-br from-teal-50 to-teal-100 dark:from-teal-900/20 dark:to-teal-800/20 rounded-xl p-6 border border-teal-200 dark:border-teal-800">
            <div class="flex items-center">
                <div class="bg-teal-500 p-2 rounded-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div class="ms-4">
                    <p class="text-sm font-medium text-teal-800 dark:text-teal-200">{{ __('dashboard.appointments_this_month') }}</p>
                    <p class="text-2xl font-bold text-teal-900 dark:text-teal-100">{{ $appointmentsThisMonth }}</p>
                </div>
            </div>
        </div>

        <!-- Lab Payments -->
        <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 dark:from-indigo-900/20 dark:to-indigo-800/20 rounded-xl p-6 border border-indigo-200 dark:border-indigo-800">
            <div class="flex items-center">
                <div class="bg-indigo-500 p-2 rounded-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                    </svg>
                </div>
                <div class="ms-4">
                    <p class="text-sm font-medium text-indigo-800 dark:text-indigo-200">{{ __('dashboard.paid_to_labs') }}</p>
                    <p class="text-xl font-bold text-indigo-900 dark:text-indigo-100">AFG{{ number_format($labPaid, 0) }}</p>
                </div>
            </div>
        </div>

        <!-- Pending Lab Payments -->
        <div class="bg-gradient-to-br from-rose-50 to-rose-100 dark:from-rose-900/20 dark:to-rose-800/20 rounded-xl p-6 border border-rose-200 dark:border-rose-800">
            <div class="flex items-center">
                <div class="bg-rose-500 p-2 rounded-lg">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div class="ms-4">
                    <p class="text-sm font-medium text-rose-800 dark:text-rose-200">{{ __('dashboard.pending_lab_payments') }}</p>
                    <p class="text-xl font-bold text-rose-900 dark:text-rose-100">AFG{{ number_format($pendingLabPayments, 0) }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytics Section -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Charts Grid -->
        <div class="xl:col-span-2">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Expenses Chart -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('dashboard.expenses_this_month') }}</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('dashboard.includes_pending_approved') }}</p>
                        </div>
                        <div class="bg-blue-100 dark:bg-blue-900/50 p-2 rounded-lg">
                            <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                        </div>
                    </div>
                    <div id="expenseChart" class="h-64 flex items-center justify-center">
                        @if(array_sum($expenseChartData['series']) == 0)
                            <p class="text-gray-500 dark:text-gray-400 text-sm">{{ __('dashboard.no_expense_data') }}</p>
                        @endif
                    </div>
                </div>

                <!-- Patients Trend Chart -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('dashboard.new_patients_trend') }}</h3>
                        <div class="bg-purple-100 dark:bg-purple-900/50 p-2 rounded-lg">
                            <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                            </svg>
                        </div>
                    </div>
                    <div id="patientsTrendChart" class="h-64 flex items-center justify-center">
                        @if(collect($patientsTrendData['data'])->sum() == 0)
                            <p class="text-gray-500 dark:text-gray-400 text-sm">No patient data available</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity Sidebar -->
        <div class="space-y-6">
            <!-- Recent Patients -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('dashboard.recent_patients') }}</h3>
                        <a href="{{ route('patients.index') }}" class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                            {{ __('dashboard.view_all') }}
                        </a>
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    @forelse($recentPatients as $patient)
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-400 to-purple-500 rounded-full flex items-center justify-center text-white text-sm font-medium">
                                {{ substr($patient->first_name, 0, 1) }}{{ substr($patient->last_name ?? '', 0, 1) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $patient->full_name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $patient->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">{{ __('dashboard.no_recent_patients') }}</p>
                    @endforelse
                </div>
            </div>

            <!-- Recent Appointments -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ __('dashboard.recent_appointments') }}</h3>
                        <a href="{{ route('Appointment.index') }}" class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                            {{ __('dashboard.view_all') }}
                        </a>
                    </div>
                </div>
                <div class="p-6 space-y-4">
                    @forelse($recentAppointments as $appointment)
                        <div class="flex items-center gap-3">
                            <div class="w-2 h-2 rounded-full {{ $appointment->status === 'scheduled' ? 'bg-green-400' : ($appointment->status === 'completed' ? 'bg-blue-400' : 'bg-gray-400') }}"></div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">
                                    {{ $appointment->patient->full_name ?? 'N/A' }}
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $appointment->formatted_date }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 dark:text-gray-400 text-center py-4">{{ __('dashboard.no_recent_appointments') }}</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>

<script src="{{ asset('js/apexcharts.min.js') }}"></script>
<script>
function dashboardData(){
    return {
        expenses: @json($expenseChartData),
        patientsTrend: @json($patientsTrendData),
        initCharts(){
            try {
                // Check if ApexCharts is loaded
                if (typeof ApexCharts === 'undefined') {
                    console.error('ApexCharts library is not loaded');
                    return;
                }

                // Check if expense chart has data
                const hasExpenseData = this.expenses.series.some(value => value > 0);
                
                // Only render expense chart if there's data and element exists
                const expenseChartElement = document.querySelector('#expenseChart');
                if (hasExpenseData && expenseChartElement) {
                // Expense Chart Configuration
                const expenseOptions = {
                    chart: { 
                        type: 'donut', 
                        height: 250,
                        background: 'transparent'
                    },
                    series: this.expenses.series,
                    labels: this.expenses.labels,
                    colors: ['#3B82F6', '#EF4444', '#10B981'],
                    dataLabels: {
                        enabled: false
                    },
                    legend: {
                        position: 'bottom',
                        horizontalAlign: 'center',
                        labels: {
                            colors: document.documentElement.classList.contains('dark') ? '#9CA3AF' : '#374151'
                        }
                    },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '70%',
                                labels: {
                                    show: true,
                                    total: {
                                        show: true,
                                        label: '{{ __("dashboard.expenses") }}',
                                        color: document.documentElement.classList.contains('dark') ? '#9CA3AF' : '#374151'
                                    }
                                }
                            }
                        }
                    },
                    responsive: [{
                        breakpoint: 480,
                        options: {
                            chart: {
                                height: 200
                            },
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }]
                };

                    new ApexCharts(expenseChartElement, expenseOptions).render();
                }

                // Check if patients trend chart has data
                const hasPatientsData = this.patientsTrend.data && this.patientsTrend.data.length > 0 && 
                                       this.patientsTrend.data.some(value => value > 0);
                
                const patientsTrendElement = document.querySelector('#patientsTrendChart');
                if (hasPatientsData && patientsTrendElement) {
                // Patients Trend Chart Configuration
                const patientsTrendOptions = {
                    chart: { 
                        type: 'area', 
                        height: 250,
                        background: 'transparent',
                        toolbar: {
                            show: false
                        }
                    },
                    series: [{ 
                        name: '{{ __("dashboard.patients") }}', 
                        data: this.patientsTrend.data 
                    }],
                    xaxis: { 
                        categories: this.patientsTrend.labels,
                        labels: {
                            style: {
                                colors: document.documentElement.classList.contains('dark') ? '#9CA3AF' : '#374151'
                            }
                        }
                    },
                    yaxis: {
                        labels: {
                            style: {
                                colors: document.documentElement.classList.contains('dark') ? '#9CA3AF' : '#374151'
                            }
                        }
                    },
                    colors: ['#8B5CF6'],
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shadeIntensity: 1,
                            type: "vertical",
                            colorStops: [
                                {
                                    offset: 0,
                                    color: "#8B5CF6",
                                    opacity: 0.8
                                },
                                {
                                    offset: 100,
                                    color: "#8B5CF6",
                                    opacity: 0.1
                                }
                            ]
                        }
                    },
                    stroke: {
                        curve: 'smooth',
                        width: 2
                    },
                    grid: {
                        borderColor: document.documentElement.classList.contains('dark') ? '#374151' : '#E5E7EB'
                    },
                    dataLabels: {
                        enabled: false
                    }
                };

                    new ApexCharts(patientsTrendElement, patientsTrendOptions).render();
                }
            } catch (error) {
                console.error('Error initializing dashboard charts:', error);
            }
        }
    };
}
</script>
@endsection