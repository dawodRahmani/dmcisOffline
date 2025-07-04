<div class="container mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">Order {{ $order->order_number }}</h1>
        <div>
            <a href="{{ route('LabOrders.edit', [$lab->id, $order->id]) }}" class="text-indigo-600 hover:text-indigo-900 mr-4">Edit</a>
            <a href="{{ route('Laboratories.orders', $lab->id) }}" class="text-gray-600 hover:text-gray-900">Back</a>
        </div>
    </div>
    <div class="bg-white shadow rounded-lg p-6 mb-4">
        <p class="mb-2"><strong>Patient:</strong> {{ $order->patient->full_name ?? 'N/A' }}</p>
        <p class="mb-2"><strong>Order Date:</strong> {{ $order->order_date->format('Y-m-d') }}</p>
        <p class="mb-2"><strong>Due Date:</strong> {{ optional($order->due_date)->format('Y-m-d') }}</p>
        <p class="mb-2"><strong>Status:</strong>
            @php
                $color = match($order->status) {
                    'completed', 'delivered' => 'bg-green-100 text-green-800',
                    'in_progress' => 'bg-blue-100 text-blue-800',
                    default => 'bg-yellow-100 text-yellow-800'
                };
            @endphp
            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $color }}">
                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
            </span>
        </p>
    </div>
    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Teeth</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qty</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($order->items as $item)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $item->service->service_name ?? '' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $item->tooth_numbers }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $item->quantity }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">AFG{{ number_format($item->unit_price,2) }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">AFG{{ number_format($item->total_price,2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">
        <p class="text-sm">Subtotal: AFG{{ number_format($order->subtotal, 2) }}</p>
        <p class="text-sm font-semibold">Total: AFG{{ number_format($order->total_amount, 2) }}</p>
    </div>
    <div class="mt-8">
        <livewire:admin.lab-order-payments :lab="$lab" :order="$order" />
    </div>

</div>

