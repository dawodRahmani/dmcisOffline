<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-4">Treatment Debug Page</h1>
            
            <div class="space-y-4">
                <h3 class="font-medium text-gray-700 dark:text-gray-300">Debug Information:</h3>
                @foreach($debugInfo as $info)
                    <div class="p-3 bg-gray-100 dark:bg-gray-700 rounded text-sm">
                        {{ $info }}
                    </div>
                @endforeach
            </div>
            
            <div class="mt-6">
                <a href="{{ route('patients.show', 8) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Back to Patient Show
                </a>
            </div>
        </div>
    </div>
</div>