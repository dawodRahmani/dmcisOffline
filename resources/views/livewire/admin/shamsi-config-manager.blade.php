<div>
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-200">Shamsi Calendar Configuration</h1>
        </div>

        <!-- Flash Messages -->
        @if (session()->has('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 dark:bg-green-900 dark:border-green-700 dark:text-green-200" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 dark:bg-red-900 dark:border-red-700 dark:text-red-200" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Current Configuration Display -->
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-200 mb-4">Current Configuration</h2>
                <div class="space-y-3">
                    <div><strong class="dark:text-gray-300">Year Offset:</strong> <span class="dark:text-gray-200">{{ $year_offset }}</span></div>
                    <div><strong class="dark:text-gray-300">Nowruz Date:</strong> <span class="dark:text-gray-200">{{ $nowruz_month }}/{{ $nowruz_day }}</span></div>
                    <div><strong class="dark:text-gray-300">Current Shamsi Year:</strong> <span class="dark:text-gray-200">{{ $current_shamsi_year }}</span></div>
                    <div><strong class="dark:text-gray-300">Current Gregorian Year:</strong> <span class="dark:text-gray-200">{{ $current_gregorian_year }}</span></div>
                </div>
            </div>

            <!-- Nowruz Date Settings -->
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-200 mb-4">Nowruz Date Settings</h2>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Month</label>
                            <input type="number" wire:model="nowruz_month" min="1" max="12" 
                                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            @error('nowruz_month') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Day</label>
                            <input type="number" wire:model="nowruz_day" min="1" max="31" 
                                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            @error('nowruz_day') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
                        <textarea wire:model="notes" rows="2" 
                                  class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                    </div>
                    <button wire:click="updateNowruz" wire:loading.attr="disabled" 
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        <span wire:loading.remove wire:target="updateNowruz">Update Nowruz</span>
                        <span wire:loading wire:target="updateNowruz">Updating...</span>
                    </button>
                </div>
            </div>

            <!-- Current Year Mapping -->
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-200 mb-4">Current Year Mapping</h2>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Shamsi Year</label>
                            <input type="number" wire:model="current_shamsi_year" min="1300" max="1500" 
                                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            @error('current_shamsi_year') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Gregorian Year</label>
                            <input type="number" wire:model="current_gregorian_year" min="1900" max="2100" 
                                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            @error('current_gregorian_year') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <button wire:click="updateCurrentYear" wire:loading.attr="disabled" 
                            class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        <span wire:loading.remove wire:target="updateCurrentYear">Update Current Year</span>
                        <span wire:loading wire:target="updateCurrentYear">Updating...</span>
                    </button>
                </div>
            </div>

            <!-- Date Conversion Testing -->
            <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-200 mb-4">Date Conversion Testing</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Conversion Direction</label>
                        <select wire:model="conversion_direction" 
                                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="shamsi_to_gregorian">Shamsi to Gregorian</option>
                            <option value="gregorian_to_shamsi">Gregorian to Shamsi</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Test Date</label>
                        <input type="text" wire:model="test_date" 
                               placeholder="{{ $conversion_direction === 'shamsi_to_gregorian' ? '1404/05/15' : '2025-08-06' }}"
                               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                    <button wire:click="testConversion" wire:loading.attr="disabled" 
                            class="bg-purple-500 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">
                        <span wire:loading.remove wire:target="testConversion">Test Conversion</span>
                        <span wire:loading wire:target="testConversion">Testing...</span>
                    </button>
                    @if($test_result)
                        <div class="bg-gray-100 dark:bg-gray-700 p-3 rounded border">
                            <strong class="dark:text-gray-300">Result:</strong> <span class="dark:text-gray-200">{{ $test_result }}</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Year Adjustments Section -->
        <div class="mt-6 bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-200 mb-4">Year Adjustments</h2>
            
            <!-- Add Year Mapping Form -->
            <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                <h3 class="text-md font-medium text-gray-900 dark:text-gray-200 mb-3">Add Year Mapping</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Gregorian Year</label>
                        <input type="number" wire:model="gregorian_year" min="1900" max="2100" 
                               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        @error('gregorian_year') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Shamsi Year</label>
                        <input type="number" wire:model="shamsi_year" min="1300" max="1500" 
                               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                        @error('shamsi_year') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex items-end">
                        <button wire:click="addYearMapping" wire:loading.attr="disabled" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            <span wire:loading.remove wire:target="addYearMapping">Add Mapping</span>
                            <span wire:loading wire:target="addYearMapping">Adding...</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Year Adjustments Table -->
            @if(!empty($year_adjustments))
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Gregorian Year</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Shamsi Year</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($year_adjustments as $gregYear => $shamsiYear)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-200">{{ $gregYear }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-200">{{ $shamsiYear }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button wire:click="removeYearMapping('{{ $gregYear }}')" 
                                                wire:confirm="Are you sure you want to remove this year mapping?"
                                                class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                            Remove
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-gray-500 dark:text-gray-400 text-center py-4">No year adjustments configured.</p>
            @endif
        </div>
    </div>
</div>
