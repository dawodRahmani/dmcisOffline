<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">{{ __('patient.tab_titles.follow_up_treatments') }}</h3>
        <button wire:click="openModal" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-700 dark:hover:bg-blue-800 text-white rounded-lg text-sm font-medium">
            {{ __('patient.schedule_follow_up') }}
        </button>
    </div>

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

    <div class="flex items-center space-x-4 mb-4">
        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('patient.filter_by_status') }}</label>
        <select wire:model.live="filterStatus" 
                class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500 text-sm">
            <option value="all">{{ __('patient.all') }}</option>
            <option value="scheduled">{{ __('patient.scheduled') }}</option>
            <option value="completed">{{ __('patient.completed') }}</option>
            <option value="cancelled">{{ __('patient.cancelled') }}</option>
        </select>
    </div>

    <div class="space-y-4">
        @forelse($this->followUps as $followUp)
            <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-800 rounded-full flex items-center justify-center">
                                <span class="text-blue-600 dark:text-blue-400 font-semibold">
                                    {{ $followUp->follow_up_date->format('d') }}
                                </span>
                            </div>
                        </div>
                        <div>
                            <h5 class="text-sm font-medium text-gray-900 dark:text-gray-200">
                                {{ __('patient.follow_up_appointment') }}
                            </h5>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Dr. {{ $followUp->dentist->name }} - {{ date('g:i A', strtotime($followUp->follow_up_time)) }}
                            </p>
                            @if($followUp->notes)
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                    {{ __('patient.notes_label') }} {{ $followUp->notes }}
                                </p>
                            @endif
                        </div>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                            @if($followUp->status === 'scheduled') bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200
                            @elseif($followUp->status === 'completed') bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200
                            @else bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 @endif">
                            {{ ucfirst($followUp->status) }}
                        </span>
                        @if($followUp->status === 'scheduled')
                            <button wire:click="updateStatus({{ $followUp->id }}, 'completed')"
                                    class="text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300">
                                {{ __('patient.complete') }}
                            </button>
                            <button wire:click="updateStatus({{ $followUp->id }}, 'cancelled')"
                                    class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                                {{ __('patient.cancel') }}
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center text-gray-500 dark:text-gray-400 py-4">
                {{ __('patient.no_follow_ups_found') }}
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $this->followUps->links() }}
    </div>

    <!-- Follow-up Modal -->
    @if($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form wire:submit.prevent="createFollowUp">
                        <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="mb-4">
                                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-200">{{ __('patient.schedule_new_follow_up') }}</h3>
                            </div>
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('patient.date') }}</label>
                                    <input type="date" wire:model="followUpDate"
                                           class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                    @error('followUpDate') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('patient.time') }}</label>
                                    <input type="time" wire:model="followUpTime"
                                           class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                    @error('followUpTime') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('patient.doctor') }}</label>
                                    <select wire:model="dentistId"
                                            class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                        <option value="">{{ __('patient.select_a_doctor') }}</option>
                                        @foreach($this->dentists as $dentist)
                                            <option value="{{ $dentist->id }}">Dr. {{ $dentist->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('dentistId') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('patient.notes') }}</label>
                                    <textarea wire:model="notes"
                                              class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                              rows="3"></textarea>
                                    @error('notes') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('patient.treatment_progress') }}</label>
                                    <textarea wire:model="treatmentProgress"
                                              class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                              rows="3"></textarea>
                                    @error('treatmentProgress') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit"
                                    class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                                {{ __('patient.schedule') }}
                            </button>
                            <button type="button" wire:click="closeModal"
                                    class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                                {{ __('patient.cancel') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
