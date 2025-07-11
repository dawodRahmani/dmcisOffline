<div class="container mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ __('lab.order_number') }} {{ $order->order_number }}</h1>
        <div>
            <a href="{{ route('LabOrders.edit', [$lab->id, $order->id]) }}" class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 mr-4">{{ __('lab.edit') }}</a>
            <a href="{{ route('Laboratories.orders', $lab->id) }}" class="text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-gray-100">{{ __('lab.back') }}</a>
        </div>
    </div>
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6 mb-4">
        <p class="mb-2 dark:text-gray-200"><strong>{{ __('lab.patient') }}:</strong> {{ $order->patient->full_name ?? 'N/A' }}</p>
        <p class="mb-2 dark:text-gray-200"><strong>{{ __('lab.order_date') }}:</strong> {{ $order->order_date->format('Y-m-d') }}</p>
        <p class="mb-2 dark:text-gray-200"><strong>{{ __('lab.due_date') }}:</strong> {{ optional($order->due_date)->format('Y-m-d') }}</p>
        <p class="mb-2 dark:text-gray-200"><strong>{{ __('lab.status') }}:</strong>
            @php
                $color = match($order->status) {
                    'completed', 'delivered' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                    'in_progress' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                    default => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200'
                };
            @endphp
            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $color }}">
                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
            </span>
        </p>
    </div>
    <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('lab.service') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('lab.teeth') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('lab.qty') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('lab.price') }}</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">{{ __('lab.total') }}</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($order->items as $item)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap dark:text-gray-200">{{ $item->service->service_name ?? '' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap dark:text-gray-200">{{ $item->tooth_numbers }}</td>
                        <td class="px-6 py-4 whitespace-nowrap dark:text-gray-200">{{ $item->quantity }}</td>
                        <td class="px-6 py-4 whitespace-nowrap dark:text-gray-200">AFG{{ number_format($item->unit_price,2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap dark:text-gray-200">AFG{{ number_format($item->total_price,2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        <p class="text-sm dark:text-gray-200">{{ __('lab.subtotal') }}: AFG{{ number_format($order->subtotal, 2) }}</p>
        <p class="text-sm font-semibold dark:text-gray-200">{{ __('lab.total') }}: AFG{{ number_format($order->total_amount, 2) }}</p>
    </div>
    <div class="mt-8">
        <livewire:admin.lab-order-payments :lab="$lab" :order="$order" />
    </div>

</div>

