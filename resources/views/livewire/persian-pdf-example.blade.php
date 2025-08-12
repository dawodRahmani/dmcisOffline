<div class="p-6">
    <div class="bg-white shadow-md rounded-lg p-6">
        <h2 class="text-xl font-bold mb-4">تست PDF فارسی</h2>
        
        @if (session()->has('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">نام:</label>
                <input wire:model="patient_name" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="نام بیمار">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">نام خانوادگی:</label>
                <input wire:model="patient_family" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="نام خانوادگی">
            </div>
            
            <div class="col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">شماره تماس:</label>
                <input wire:model="phone" 
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="شماره تماس">
            </div>
        </div>

        <div class="flex justify-center">
            <button wire:click="generatePdf" 
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                تولید PDF فارسی
            </button>
        </div>
    </div>
</div>