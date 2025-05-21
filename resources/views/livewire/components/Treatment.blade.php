<div>
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg">
        <!-- Header -->
        <div class="px-4 py-5 border-b border-gray-200 dark:border-gray-700 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">
                Treatment Plans
            </h3>
        </div>

        <!-- Treatment Plans List -->
        <div class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($patient->treatement_plans as $plan)
                <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700">
                    <div class="flex justify-between items-start">
                        <div>
                            <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                                Treatment Plan #{{ $plan->id }}
                            </h4>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                {{ $plan->description }}
                            </p>
                            <div class="mt-2 flex items-center space-x-4 text-sm text-gray-500 dark:text-gray-400">
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ $plan->start_date->format('M d, Y') }} - {{ $plan->end_date->format('M d, Y') }}
                                </div>
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Dr. {{ $plan->doctor->name }}
                                </div>
                                <div class="flex items-center">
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
                        <div class="text-right">
                            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                ${{ number_format($plan->total_amount, 2) }}
                            </p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Total Amount
                            </p>
                        </div>
                    </div>

                    <!-- Treatment Items -->
                    <div class="mt-4">
                        <h5 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Treatment Items:</h5>
                        <div class="space-y-2">
                            @foreach($plan->treatement_plan_items as $item)
                                <div class="flex justify-between items-center text-sm">
                                    <div class="flex items-center">
                                        @if(!$item->is_general_service)
                                            <span class="mr-2 px-2 py-1 bg-gray-100 dark:bg-gray-700 rounded">
                                                {{ $item->quadrant }}-{{ $item->tooth_number }}
                                            </span>
                                        @endif
                                        <span>{{ $item->service->name }}</span>
                                    </div>
                                    <span class="text-gray-600 dark:text-gray-400">${{ number_format($item->services_price, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-4 text-center text-gray-500 dark:text-gray-400">
                    No treatment plans found for this patient.
                </div>
            @endforelse
        </div>
    </div>
</div>
