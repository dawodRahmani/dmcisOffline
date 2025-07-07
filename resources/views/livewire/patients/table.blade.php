<!-- Table Container -->
<div class="overflow-x-auto">
    <div class="inline-block min-w-full py-2 align-middle">
        <div class="bg-white dark:bg-gray-800 shadow rounded-lg">
            <table id="dataTable" class="min-w-max w-full" wire:loading.class="opacity-50" wire:target="search,fromDate,toDate">
                <thead class="bg-gray-100 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                    <tr>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-600 dark:text-gray-300 uppercase">{{ __('patient.no') }}</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-600 dark:text-gray-300 uppercase">{{ __('patient.full_name') }}</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-600 dark:text-gray-300 uppercase">{{ __('patient.surname') }}</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-600 dark:text-gray-300 uppercase">{{ __('patient.sex') }}</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-600 dark:text-gray-300 uppercase">{{ __('patient.age') }}</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-600 dark:text-gray-300 uppercase">{{ __('patient.date') }}</th>
                        <th class="px-4 sm:px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($patients as $index => $patient)
                        <tr wire:key="patient-{{ $patient->id }}" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 sm:px-6 py-4 text-gray-800 dark:text-gray-200">{{ $patients->firstItem() + $index }}</td>
                            <td class="px-4 sm:px-6 py-4 text-gray-800 dark:text-gray-200">{{ $patient->full_name }}</td>
                            <td class="px-4 sm:px-6 py-4 text-gray-800 dark:text-gray-200">{{ $patient->surname }}</td>
                            <td class="px-4 sm:px-6 py-4 text-gray-800 dark:text-gray-200">{{ $patient->sex }}</td>
                            <td class="px-4 sm:px-6 py-4 text-gray-800 dark:text-gray-200">{{ $patient->age}}</td>
                            <td class="px-4 sm:px-6 py-4 text-gray-800 dark:text-gray-200">{{ $patient->created_at->format('Y-m-d') }}</td>
                            <td class="px-4 sm:px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-4">
                                    <button wire:click="edit({{ $patient->id }})"
                                        class="p-1 text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300 transition rounded-full hover:bg-indigo-50 dark:hover:bg-indigo-900/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                        </svg>
                                    </button>
                                    <a href="{{ route('patients.show', $patient->id) }}"
                                        class="p-1 text-green-600 dark:text-green-400 hover:text-green-900 dark:hover:text-green-300 transition rounded-full hover:bg-green-50 dark:hover:bg-green-900/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                            <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                        </svg>
                                    </a>
                                    <button wire:click="delete({{ $patient->id }})"
                                        onclick="return confirm('{{ __('patient.delete_confirmation') }}')"
                                        class="p-1 text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-300 transition rounded-full hover:bg-red-50 dark:hover:bg-red-900/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7"
                                class="px-4 py-2 border text-center text-gray-600 dark:text-gray-300 dark:border-gray-700">
                                {{ __('patient.no_patients_found') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination Controls -->
<div class="flex justify-between items-center py-2">
    <span class="text-sm text-gray-700 dark:text-gray-300">
        {{ $patients->links() }}
    </span>
</div>
