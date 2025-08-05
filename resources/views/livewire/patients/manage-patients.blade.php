<div x-data="{ darkMode: false }" :class="{ 'dark': darkMode }" class="min-h-screen">
    <div class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen transition-colors duration-300">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <!-- Header -->
            <div class="flex justify-between items-center mb-4 flex-wrap gap-2">
                <h1 class="text-xl font-semibold">{{ __('patient.client_records') }}</h1>
                <div class="flex items-center gap-2">
                    <button wire:click="openCreateModal"
                        class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
                        {{ __('patient.create_new_entry') }}
                    </button>
                   
                </div>
            </div>
<script>
    window.Livewire

</script>
            <!-- Filters -->
            <div class="mb-4 flex flex-col md:flex-row md:items-end gap-4">
    <div class="flex-1 flex items-center">
        <input type="text" placeholder="{{ __('patient.search') }}"
            class="block w-full max-w-sm border border-gray-300 dark:border-gray-600 rounded px-3 py-2 bg-white dark:bg-gray-800 focus:outline-none focus:ring focus:border-blue-300 dark:focus:border-blue-500"
            wire:model.defer="search" />
    </div>
    <div class="flex gap-2 items-end">
        <div>
            <label class="text-sm text-gray-600 dark:text-gray-300">{{ __('patient.from') }}</label>
            @if($calendar_type === 'shamsi')
                <input type="text" id="from-shamsi-date" wire:model.defer="fromDate"
                    class="block w-full border border-gray-300 dark:border-gray-600 rounded px-2 py-1 bg-white dark:bg-gray-800"
                    placeholder="انتخاب تاریخ / Select Date" />
            @else
                <input type="date" wire:model.defer="fromDate"
                    class="block w-full border border-gray-300 dark:border-gray-600 rounded px-2 py-1 bg-white dark:bg-gray-800" />
            @endif
        </div>
        <div>
            <label class="text-sm text-gray-600 dark:text-gray-300">{{ __('patient.to') }}</label>
            @if($calendar_type === 'shamsi')
                <input type="text" id="to-shamsi-date" wire:model.defer="toDate"
                    class="block w-full border border-gray-300 dark:border-gray-600 rounded px-2 py-1 bg-white dark:bg-gray-800"
                    placeholder="انتخاب تاریخ / Select Date" />
            @else
                <input type="date" wire:model.defer="toDate"
                    class="block w-full border border-gray-300 dark:border-gray-600 rounded px-2 py-1 bg-white dark:bg-gray-800" />
            @endif
        </div>

        <button type="button" wire:click="applyFilters"
            class="px-3 py-1 bg-blue-500 text-white rounded text-sm hover:bg-blue-600">
            {{ __('patient.filter') }}
        </button>

        <button type="button" wire:click="resetFilters"
            class="px-3 py-1 bg-gray-200 dark:bg-gray-700 rounded text-sm">
            {{ __('patient.reset') }}
        </button>
    </div>
</div>

            <!-- Flash Messages -->
            @if ($successMessage)
                <div class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 p-3 rounded mb-4">{{ $successMessage }}</div>
            @endif
            @if ($successMessageUpdate)
                <div class="bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 p-3 rounded mb-4">{{ $successMessageUpdate }}</div>
            @endif
            @if ($errorMessage)
                <div class="bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 p-3 rounded mb-4">{{ $errorMessage }}</div>
            @endif

            @include('livewire.patients.table')
        </div>
    </div>

    <!-- Create Entry Modal -->
    @include('livewire.patients.create')

    <!-- Edit Entry Modal -->
    @include('livewire.patients.edit')

    @if($calendar_type === 'shamsi')
        <!-- Shamsi Calendar Styles and Scripts -->
        <link type="text/css" rel="stylesheet" href="{{ asset('shamsi_calender/css/persianDatepicker-default.css') }}" />
        
        <script type="text/javascript" src="{{ asset('shamsi_calender/js/jquery-1.10.1.min.js') }}"></script>
        <script type="text/javascript" src="{{ asset('shamsi_calender/js/persianDatepicker.min.js') }}"></script>
        
        <script type="text/javascript">
            var shamsiJQuery = jQuery.noConflict(true);
            
            shamsiJQuery(document).ready(function($) {
                setTimeout(function() {
                    var fromInput = $("#from-shamsi-date");
                    var toInput = $("#to-shamsi-date");
                    
                    // Initialize From Date picker
                    if (fromInput.length && !fromInput.hasClass('shamsi-initialized')) {
                        fromInput.addClass('shamsi-initialized').persianDatepicker({
                            months: ["حمل", "ثور", "جوزا", "سرطان", "اسد", "سنبله", "میزان", "عقرب", "قوس", "جدی", "دلو", "حوت"],
                            dowTitle: ["شنبه", "یکشنبه", "دوشنبه", "سه شنبه", "چهارشنبه", "پنج شنبه", "جمعه"],
                            shortDowTitle: ["ش", "ی", "د", "س", "چ", "پ", "ج"],
                            showGregorianDate: false,
                            persianNumbers: true,
                            formatDate: "YYYY/MM/DD",
                            selectedBefore: false,
                            startDate: "{{ \App\Services\ShamsiDateConverter::getCurrentShamsiYear() }}/01/01",
                            endDate: "{{ \App\Services\ShamsiDateConverter::getCurrentShamsiYear() + 4 }}/12/29",
                            theme: 'default',
                            alwaysShow: false,
                            onSelect: function () {
                                setTimeout(function() {
                                    var inputElement = document.getElementById('from-shamsi-date');
                                    if (inputElement) {
                                        var selectedDate = inputElement.value;
                                        if (selectedDate && selectedDate.trim() !== '') {
                                            var inputEvent = new Event('input', { bubbles: true, cancelable: true });
                                            inputElement.dispatchEvent(inputEvent);
                                            var changeEvent = new Event('change', { bubbles: true, cancelable: true });
                                            inputElement.dispatchEvent(changeEvent);
                                        }
                                    }
                                }, 100);
                            }
                        });
                    }
                    
                    // Initialize To Date picker
                    if (toInput.length && !toInput.hasClass('shamsi-initialized')) {
                        toInput.addClass('shamsi-initialized').persianDatepicker({
                            months: ["حمل", "ثور", "جوزا", "سرطان", "اسد", "سنبله", "میزان", "عقرب", "قوس", "جدی", "دلو", "حوت"],
                            dowTitle: ["شنبه", "یکشنبه", "دوشنبه", "سه شنبه", "چهارشنبه", "پنج شنبه", "جمعه"],
                            shortDowTitle: ["ش", "ی", "د", "س", "چ", "پ", "ج"],
                            showGregorianDate: false,
                            persianNumbers: true,
                            formatDate: "YYYY/MM/DD",
                            selectedBefore: false,
                            startDate: "{{ \App\Services\ShamsiDateConverter::getCurrentShamsiYear() }}/01/01",
                            endDate: "{{ \App\Services\ShamsiDateConverter::getCurrentShamsiYear() + 4 }}/12/29",
                            theme: 'default',
                            alwaysShow: false,
                            onSelect: function () {
                                setTimeout(function() {
                                    var inputElement = document.getElementById('to-shamsi-date');
                                    if (inputElement) {
                                        var selectedDate = inputElement.value;
                                        if (selectedDate && selectedDate.trim() !== '') {
                                            var inputEvent = new Event('input', { bubbles: true, cancelable: true });
                                            inputElement.dispatchEvent(inputEvent);
                                            var changeEvent = new Event('change', { bubbles: true, cancelable: true });
                                            inputElement.dispatchEvent(changeEvent);
                                        }
                                    }
                                }, 100);
                            }
                        });
                    }
                }, 500);
            });
        </script>
    @endif

</div>
