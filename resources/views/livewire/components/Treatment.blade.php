<div>
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg">
        <!-- Header -->
        <div class="px-4 py-5 border-b border-gray-200 dark:border-gray-700 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">
                {{ __('patient.tab_titles.treatment_plans') }}
            </h3>
        </div>

        <!-- Treatment Plans List -->
        <div class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($patient->treatement_plans as $plan)
                <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700">
                    <div class="flex flex-col sm:flex-row justify-between items-start">
                        <div class="w-full sm:w-auto">
                            <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                {{ __('patient.treatment_plan_number', ['id' => $plan->id]) }}
                            </h4>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                {{ $plan->description }}
                            </p>
                            <div class="mt-2 flex flex-col sm:flex-row sm:items-center sm:space-x-4 text-sm text-gray-500 dark:text-gray-400">
                                <div class="flex items-center mt-2 sm:mt-0">
                                    <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ $plan->start_date ? $plan->start_date->format('M d, Y') : 'N/A' }} - {{ $plan->end_date ? $plan->end_date->format('M d, Y') : 'N/A' }}
                                </div>
                                <div class="flex items-center mt-2 sm:mt-0">
                                    <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Dr. {{ $plan->doctor ? $plan->doctor->name : 'N/A' }}
                                </div>
                                <div class="flex items-center mt-2 sm:mt-0">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        {{ $plan->status === 'completed' ? 'bg-green-100 text-green-800' : 
                                           ($plan->status === 'in_progress' ? 'bg-blue-100 text-blue-800' : 
                                           ($plan->status === 'cancelled' ? 'bg-red-100 text-red-800' : 
                                           'bg-yellow-100 text-yellow-800')) }}">
                                        {{ ucfirst(str_replace('_', ' ', $plan->status)) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="text-left sm:text-right space-y-1 mt-4 sm:mt-0">
                            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                AFG{{ number_format($plan->total_amount, 2) }}
                            </p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('patient.total_amount') }}</p>
                            <div class="flex items-center justify-start sm:justify-end space-x-2 mt-1">
                                <a href="{{ route('treatment-plan.edit', $plan->id) }}" class="text-blue-600 hover:text-blue-800" title="{{ __('patient.edit') }}">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                <button wire:click="deleteTreatmentPlan({{ $plan->id }})" onclick="return confirm('{{ __('patient.delete_service_confirmation') }}')" class="text-red-600 hover:text-red-800 ml-2" title="{{ __('patient.delete') }}">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Treatment Items -->
                    <div class="mt-4">
                        <h5 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">{{ __('patient.treatment_items') }}</h5>
                        <div class="space-y-2">
                            @foreach($plan->treatement_plan_items as $item)
                                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center text-sm">
                                    <div class="flex items-center">
                                        @if(!$item->is_general_service)
                                            <span class="mr-2 px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded">
                                                {{ $item->quadrant }}-{{ $item->tooth_number }}
                                            </span>
                                        @endif
                                        <span>{{ $item->service ? $item->service->name : 'Service not found' }}</span>
                                    </div>
                                    <span class="text-gray-600 dark:text-gray-400 mt-1 sm:mt-0">AFG{{ number_format($item->services_price, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-4 text-center text-gray-500 dark:text-gray-400">
                    {{ __('patient.no_treatment_plans') }}
                </div>
            @endforelse
        </div>
    </div>
</div>
