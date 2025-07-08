<div class="p-6">
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    <!-- Tabs -->
    <div class="mb-4 border-b border-gray-200 flex justify-between items-center">
        <ul class="flex flex-wrap -mb-px">
            <li class="mr-2">
                <button wire:click="$set('activeTab', 'general')"
                    class="inline-block p-4 {{ $activeTab === 'general' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700' }}">
                    {{ __('expense.tabs.general') }}
                </button>
            </li>
            <li class="mr-2">
                <button wire:click="$set('activeTab', 'clinic_purchase')"
                    class="inline-block p-4 {{ $activeTab === 'clinic_purchase' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700' }}">
                    {{ __('expense.tabs.clinic_purchase') }}
                </button>
            </li>
            <li class="mr-2">
                <button wire:click="$set('activeTab', 'staff')"
                    class="inline-block p-4 {{ $activeTab === 'staff' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-500 hover:text-gray-700' }}">
                    {{ __('expense.tabs.staff') }}
                </button>
            </li>
        </ul>
        <button wire:click="openReportModal" class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600">
            {{ __('expense.download_report') }}
        </button>
    </div>

    <!-- Filters -->
    <div class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <input type="text" wire:model.live="search" placeholder="{{ __('expense.search_expenses') }}" class="w-full rounded-md border-gray-300 shadow-sm">
        </div>
        <div>
            <input type="date" wire:model.live="dateFrom" class="w-full rounded-md border-gray-300 shadow-sm">
        </div>
        <div>
            <input type="date" wire:model.live="dateTo" class="w-full rounded-md border-gray-300 shadow-sm">
        </div>
        <div>
            <select wire:model.live="statusFilter" class="w-full rounded-md border-gray-300 shadow-sm">
                <option value="">{{ __('expense.all_status') }}</option>
                <option value="pending">{{ __('expense.status_options.pending') }}</option>
                <option value="approved">{{ __('expense.status_options.approved') }}</option>
                <option value="rejected">{{ __('expense.status_options.rejected') }}</option>
            </select>
        </div>
    </div>

    <!-- Add/Edit Form -->
    <div class="mb-6 bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-4">{{ $isEditing ? __('expense.edit_expense') : __('expense.add_new_expense') }}</h2>
        <form wire:submit="create">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('expense.title') }}</label>
                    <input type="text" wire:model="title" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('expense.amount') }}</label>
                    <input type="number" step="0.01" wire:model="amount" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    @error('amount') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('expense.date') }}</label>
                    <input type="date" wire:model="expense_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    @error('expense_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">{{ __('expense.payment_method') }}</label>
                    <select wire:model="payment_method" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        <option value="">{{ __('expense.select_payment_method') }}</option>
                        <option value="cash">{{ __('expense.cash') }}</option>
                        <option value="bank_transfer">{{ __('expense.bank_transfer') }}</option>
                        <option value="credit_card">{{ __('expense.credit_card') }}</option>
                    </select>
                    @error('payment_method') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">{{ __('expense.description') }}</label>
                    <textarea wire:model="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                </div>
            </div>
            <div class="mt-4 flex justify-end space-x-2">
                @if($isEditing)
                    <button type="button" wire:click="$reset(['isEditing', 'editingExpenseId'])" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">{{ __('expense.cancel') }}</button>
                @endif
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                    {{ $isEditing ? __('expense.update_expense') : __('expense.add_expense') }}
                </button>
            </div>
        </form>
    </div>

    <!-- Expenses List -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-4">
            <h2 class="text-lg font-semibold">{{ __('expense.expenses_list') }}</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('expense.title') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('expense.amount') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('expense.date') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('expense.status') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">{{ __('expense.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($expenses as $expense)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $expense->title }}</div>
                                <div class="text-sm text-gray-500">{{ $expense->description }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">AFG{{ number_format($expense->amount, 2) }}</div>
                                <div class="text-sm text-gray-500">{{ __('expense.' . $expense->payment_method) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $expense->expense_date->format('M d, Y') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $expense->status === 'approved' ? 'bg-green-100 text-green-800' : 
                                       ($expense->status === 'rejected' ? 'bg-red-100 text-red-800' : 
                                        'bg-yellow-100 text-yellow-800') }}">
                                    {{ __('expense.status_options.' . $expense->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button wire:click="edit({{ $expense->id }})" class="text-indigo-600 hover:text-indigo-900 mr-3">{{ __('expense.edit') }}</button>
                                @if($expense->status === 'pending')
                                    <button wire:click="approve({{ $expense->id }})" class="text-green-600 hover:text-green-900 mr-3">{{ __('expense.approve') }}</button>
                                    <button wire:click="reject({{ $expense->id }})" class="text-red-600 hover:text-red-900 mr-3">{{ __('expense.reject') }}</button>
                                @endif
                                <button wire:click="delete({{ $expense->id }})" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure?')">{{ __('expense.delete') }}</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4">
            {{ $expenses->links() }}
        </div>
    </div>

    @if($showReportModal)
        <div class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
            <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form wire:submit.prevent="downloadReport">
                        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('expense.generate_expense_report') }}</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">{{ __('expense.from') }}</label>
                                    <input type="date" wire:model="reportFrom" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">{{ __('expense.to') }}</label>
                                    <input type="date" wire:model="reportTo" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">{{ __('expense.categories') }}</label>
                                <div class="flex space-x-4">
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" value="general" wire:model="reportCategories" class="rounded">
                                        <span class="ml-2">{{ __('expense.general') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" value="clinic_purchase" wire:model="reportCategories" class="rounded">
                                        <span class="ml-2">{{ __('expense.clinic_purchases') }}</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" value="staff" wire:model="reportCategories" class="rounded">
                                        <span class="ml-2">{{ __('expense.staff') }}</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                            <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">{{ __('expense.generate') }}</button>
                            <button type="button" wire:click="closeReportModal" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">{{ __('expense.cancel') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
