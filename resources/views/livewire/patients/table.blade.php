<!-- Table Container -->
<div class="overflow-x-auto shadow-md rounded-lg">
    <table id="dataTable" class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800" wire:loading.class="opacity-50" wire:target="search,fromDate,toDate">
        <thead class="bg-gray-50 dark:bg-gray-700">
            <tr>
                
                <th class="px-4 sm:px-6 py-3 text-left rtl:text-right text-xs font-medium              
                          text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('patient.no') }}</th>
                <th class="px-4 sm:px-6 py-3 text-left rtl:text-right text-xs font-medium              
                           text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('patient.full_name')              
                           }}</th>         
                 <th class="px-4 sm:px-6 py-3 text-left rtl:text-right text-xs font-medium              
                          text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('patient.surname')                
                          }}</th>            
                  <th class="px-4 sm:px-6 py-3 text-left rtl:text-right text-xs font-medium              
                             text-gray-500 dark:text-gray-300 uppercase tracking-wider hidden lg:table-cell">{{                 
                            __('patient.sex') }}</th> 
                  <th class="px-4 sm:px-6 py-3 text-left rtl:text-right text-xs font-medium              
                            text-gray-500 dark:text-gray-300 uppercase tracking-wider hidden lg:table-cell">{{                 
                          __('patient.age') }}</th>
                   <th class="px-4 sm:px-6 py-3 text-left rtl:text-right text-xs font-medium              
                              text-gray-500 dark:text-gray-300 uppercase tracking-wider hidden md:table-cell">{{                 
                            __('patient.date') }}</th> 
                            <th class="px-4 sm:px-6 py-3 text-left rtl:text-right text-xs font-medium              
                            text-gray-500 dark:text-gray-300 uppercase tracking-wider hidden md:table-cell">{{                 
                          __('service.actions') }}</th> 
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
            @forelse($patients as $index => $patient)
                <tr wire:key="patient-{{ $patient->id }}" class="hover:bg-gray-100 dark:hover:bg-gray-700">
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-200">{{ $patients->firstItem() + $index }}</td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-900 dark:text-gray-200">
                        <div class="font-medium">{{ $patient->full_name }}</div>
                        <div class="md:hidden text-xs text-gray-500 dark:text-gray-400 mt-1">
                            {{ __('patient.sex') }}: {{ $patient->sex }} | {{ __('patient.age') }}: {{ $patient->age }}
                        </div>
                        <div class="md:hidden text-xs text-gray-500 dark:text-gray-400 mt-1">
                            {{ \App\Services\ShamsiDateConverter::formatForDisplay($patient->created_at, $calendar_type) }}
                        </div>
                    </td>
                    <td class="px-4 sm:px-6 py-4 text-sm text-gray-900 dark:text-gray-200">
                        <div>{{ $patient->surname }}</div>
                        <div class="md:hidden mt-2">
                            <div class="flex items-center ltr:justify-start rtl:justify-end ltr:space-x-2 rtl:space-x-reverse space-x-2">
                                <button wire:click="edit({{ $patient->id }})" class="p-1 text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 transition rounded-full focus:outline-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" /></svg>
                                </button>
                                <a href="{{ route('patients.show', $patient->id) }}" class="p-1 text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300 transition rounded-full focus:outline-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z" /><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" /></svg>
                                </a>
                                <button wire:click="delete({{ $patient->id }})" onclick="return confirm('{{ __('patient.delete_confirmation') }}')" class="p-1 text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 transition rounded-full focus:outline-none">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                                </button>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-200 hidden lg:table-cell">{{ $patient->sex }}</td>
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-200 hidden lg:table-cell">{{ $patient->age}}</td>
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-200 hidden md:table-cell">{{ \App\Services\ShamsiDateConverter::formatForDisplay($patient->created_at, $calendar_type) }}</td>
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap ltr:text-right rtl:text-left text-sm font-medium hidden md:table-cell">
                        <div class="flex items-center ltr:justify-end rtl:justify-start ltr:space-x-2 rtl:space-x-reverse space-x-2">
                            <button wire:click="edit({{ $patient->id }})" class="p-1 text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 transition rounded-full focus:outline-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" /></svg>
                            </button>
                            <a href="{{ route('patients.show', $patient->id) }}" class="p-1 text-green-600 hover:text-green-900 dark:text-green-400 dark:hover:text-green-300 transition rounded-full focus:outline-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z" /><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" /></svg>
                            </a>
                            <button wire:click="delete({{ $patient->id }})" onclick="return confirm('{{ __('patient.delete_confirmation') }}')" class="p-1 text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300 transition rounded-full focus:outline-none">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 sm:px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-300">
                        {{ __('patient.no_patients_found') }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination Controls -->
<div class="mt-4">
    {{ $patients->links() }}
</div>
