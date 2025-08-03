<div class="max-w-7xl mx-auto p-6 bg-white dark:bg-gray-800 rounded-xl shadow-md space-y-6">

    <!-- Appointment Form -->
    <h2 class="text-3xl font-bold text-gray-800 dark:text-white mb-6">{{ __('appointment.schedule_appointment') }}</h2>

    @if (session()->has('message'))
        <div class="p-4 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-lg">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="p-4 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <form wire:submit.prevent="createAppointment" class="space-y-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Date -->
<link type="text/css" rel="stylesheet" href="{{ asset('shamsi_calender/css/persianDatepicker-default.css') }}" />
<script type="text/javascript" src="{{ asset('shamsi_calender/js/jquery-1.10.1.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('shamsi_calender/js/persianDatepicker.min.js') }}"></script>
            <div x-data @shamsi-datepicker-ready.window="shamsiDatePicker('#shamsi-datepicker')">
                <label class="block text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('appointment.appointment_date') }}</label>
                @if($calendar_type === 'shamsi')
                    <input type="text" id="input1" wire:model="appointmentDate" wire:ignore
                           class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg">
                <script type="text/javascript">
                    $(function() {
                        $("#input1, #span1").persianDatepicker();       
                    });
                $("#input1").persianDatepicker({
     months: ["حمل", "ثور", "جوزا", "سرطان", "اسد", "سنبله", "میزان", "عقرب", "قوس", "جدی", "دلو", "حوت"],
        dowTitle: ["شنبه", "یکشنبه", "دوشنبه", "سه شنبه", "چهارشنبه", "پنج شنبه", "جمعه"],
        shortDowTitle: ["ش", "ی", "د", "س", "چ", "پ", "ج"],
        showGregorianDate: !1,
        persianNumbers: !0,
        formatDate: "YYYY/MM/DD",
        selectedBefore: !1,
        selectedDate: null,
        startDate: null,
        endDate: null,
        prevArrow: '\u25c4',
        nextArrow: '\u25ba',
        theme: 'default',
        alwaysShow: !1,
        selectableYears: null,
        selectableMonths: [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12],
        cellWidth: 25, // by px
        cellHeight: 20, // by px
        fontSize: 13, // by px                
        isRTL: !1,
        calendarPosition: {
            x: 0,
            y: 0,
        },
        onShow: function () { },
        onHide: function () { },
        onSelect: function () { },
        onRender: function () { }
});
                </script>

                           @else
                    <input type="date" wire:model="appointmentDate"
                           class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg">
                @endif
                @error('appointmentDate') <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span> @enderror
            </div>

            <!-- Time -->
            <div>
                <label class="block text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('appointment.appointment_time') }}</label>
                <input type="time" wire:model="appointmentTime"
                       class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg">
                @error('appointmentTime') <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Patient -->
            <div x-data="{ open: @entangle('showPatientDropdown') }" @click.away="open = false" class="relative">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ __('appointment.patient') }}</label>
                <input type="text" wire:model.live.debounce.300ms="patientSearch" @focus="open = true" 
                       class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <div x-show="open" class="absolute z-10 w-full mt-1 bg-white dark:bg-gray-700 rounded-md shadow-lg">
                    <ul class="max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm">
                        @forelse($patients as $patient)
                            <li wire:click="selectPatient({{ $patient->id }}, '{{ $patient->full_name }}')" class="text-gray-900 dark:text-white cursor-default select-none relative py-2 pl-3 pr-9 hover:bg-blue-500 hover:text-white">
                                {{ $patient->full_name }}
                            </li>
                        @empty
                            <li class="text-gray-500 cursor-default select-none relative py-2 pl-3 pr-9">{{ __('appointment.no_patients_found') }}</li>
                        @endforelse
                    </ul>
                </div>
                @error('patientId') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <!-- Dentist -->
            <div x-data="{ open: @entangle('showDentistDropdown') }" @click.away="open = false" class="relative">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">{{ __('appointment.dentist') }}</label>
                <input type="text" wire:model.live.debounce.300ms="dentistSearch" @focus="open = true"
                       class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <div x-show="open" class="absolute z-10 w-full mt-1 bg-white dark:bg-gray-700 rounded-md shadow-lg">
                    <ul class="max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm">
                        @forelse($dentists as $dentist)
                            <li wire:click="selectDentist({{ $dentist->id }}, '{{ $dentist->name }}')" class="text-gray-900 dark:text-white cursor-default select-none relative py-2 pl-3 pr-9 hover:bg-blue-500 hover:text-white">
                                {{ $dentist->name }}
                            </li>
                        @empty
                            <li class="text-gray-500 cursor-default select-none relative py-2 pl-3 pr-9">{{ __('appointment.no_dentists_found') }}</li>
                        @endforelse
                    </ul>
                </div>
                @error('dentistId') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Status -->
            <div>
                <label class="block text-lg font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('appointment.status') }}</label>
                <select wire:model="status"
                        class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg">
                    <option value="scheduled">{{ __('appointment.scheduled') }}</option>
                    <option value="completed">{{ __('appointment.completed') }}</option>
                    <option value="cancelled">{{ __('appointment.cancelled') }}</option>
                </select>
                @error('status') <span class="text-sm text-red-600 dark:text-red-400">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="px-6 py-3 bg-blue-600 text-white text-lg font-medium rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition-colors duration-200">
                {{ __('appointment.submit') }}
            </button>
        </div>
    </form>

    <!-- Appointments List -->
    <div class="mt-12">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-6 space-y-4 lg:space-y-0">
            <h3 class="text-2xl font-bold text-gray-800 dark:text-white">{{ __('appointment.appointments') }}</h3>
            <div class="flex items-center space-x-4">
                <label class="text-lg font-medium text-gray-700 dark:text-gray-300">{{ __('appointment.filter_by_date') }}</label>
                <input type="date" wire:model.live="filterDate"
                       class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg">
            </div>
            <div class="flex items-center space-x-4">
                <label class="text-lg font-medium text-gray-700 dark:text-gray-300">{{ __('appointment.filter_by_status') }}</label>
                <select wire:model.live="filterStatus" 
                        class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 text-lg">
                    <option value="all">{{ __('appointment.all') }}</option>
                    <option value="scheduled">{{ __('appointment.scheduled') }}</option>
                    <option value="completed">{{ __('appointment.completed') }}</option>
                    <option value="cancelled">{{ __('appointment.cancelled') }}</option>
                </select>
            </div>
        </div>
        
        <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg">
            <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($appointments as $appointment)
                    <li class="px-6 py-6 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between space-y-4 lg:space-y-0">
                            <div>
                                <p class="text-lg font-medium text-gray-900 dark:text-white">
                                    {{ $appointment->patient->full_name }} {{ __('appointment.with_doctor') }} {{ $appointment->dentist->name }}
                                </p>
                                <p class="text-base text-gray-500 dark:text-gray-400 mt-1">
                                    {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('F j, Y') }} at 
                                    {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('g:i A') }}
                                </p>
                            </div>
                            <div class="flex items-center space-x-4">
                                <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full 
                                    @if($appointment->status === 'scheduled') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                                    @elseif($appointment->status === 'completed') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                                    @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 @endif">
                                    {{ __('appointment.' . $appointment->status) }}
                                </span>
                                <button wire:click="updateStatus({{ $appointment->id }}, 'completed')"
                                        class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300 transition-colors duration-200"
                                        @if($appointment->status === 'completed') disabled @endif>
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </button>
                                <button wire:click="updateStatus({{ $appointment->id }}, 'cancelled')"
                                        class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 transition-colors duration-200"
                                        @if($appointment->status === 'cancelled') disabled @endif>
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="px-6 py-6 text-center text-gray-500 dark:text-gray-400 text-lg">
                        {{ __('appointment.no_appointments') }}
                    </li>
                @endforelse
            </ul>
        </div>
    </div>
</div>




        
