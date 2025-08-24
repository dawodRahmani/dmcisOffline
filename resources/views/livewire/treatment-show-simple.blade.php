<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <!-- Header -->
    <div class="bg-white dark:bg-gray-800 shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-6">
                <div class="flex items-center">
                    <a href="{{ route('patients.show', $patientId) }}" class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Treatment Plan View (Simple)</h1>
                        @if($patient)
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Patient: {{ $patient->first_name }} {{ $patient->last_name }}
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if($selectedTreatmentPlan)
            <!-- Treatment Plan Info -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6 p-6">
                <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-4">Treatment Plan Information</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Plan ID</h3>
                        <p class="mt-1 text-lg font-semibold text-gray-900 dark:text-gray-100">#{{ $selectedTreatmentPlan->id }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</h3>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $selectedTreatmentPlan->status ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Doctor</h3>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                            @if($selectedTreatmentPlan->doctor)
                                {{ $selectedTreatmentPlan->doctor->name }}
                            @else
                                Not assigned
                            @endif
                        </p>
                    </div>
                </div>
                
                @if($selectedTreatmentPlan->description)
                    <div class="mt-4">
                        <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400">Description</h3>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $selectedTreatmentPlan->description }}</p>
                    </div>
                @endif
            </div>

            <!-- Treatment Items List -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
                <div class="p-6">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-6">Treatment Items</h2>
                    
                    @if($selectedTreatmentPlan->treatement_plan_items->count() > 0)
                        <div class="space-y-4">
                            @foreach($selectedTreatmentPlan->treatement_plan_items as $item)
                                <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-medium text-gray-900 dark:text-gray-100">
                                                @if($item->service)
                                                    {{ $item->service->name }}
                                                @else
                                                    Unknown Service
                                                @endif
                                            </h4>
                                            @if($item->quadrant && $item->tooth_number)
                                                <p class="text-sm text-gray-600 dark:text-gray-400">
                                                    Location: {{ $item->quadrant }}-{{ $item->tooth_number }}
                                                </p>
                                            @endif
                                            @if($item->note)
                                                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                                    Note: {{ is_string($item->note) ? $item->note : 'Complex note data' }}
                                                </p>
                                            @endif
                                        </div>
                                        <div class="text-right">
                                            <p class="font-semibold text-gray-900 dark:text-gray-100">
                                                AFG{{ number_format($item->final_price ?? $item->services_price ?? 0, 2) }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 dark:text-gray-400">No treatment items found.</p>
                    @endif
                </div>
            </div>
        @else
            <!-- No Treatment Plan -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 text-center">
                <div class="text-gray-500 dark:text-gray-400">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">No Treatment Plan Available</h3>
                    <p>This patient doesn't have any treatment plans yet.</p>
                </div>
            </div>
        @endif
    </div>
</div>