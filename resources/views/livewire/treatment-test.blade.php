<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-4">Treatment Test Page</h1>
            
            <div class="space-y-4">
                <div>
                    <h3 class="font-medium text-gray-700 dark:text-gray-300">Patient ID:</h3>
                    <p class="text-gray-600 dark:text-gray-400">
                        Type: {{ gettype($patientId) }}, 
                        Value: {{ json_encode($patientId) }}
                    </p>
                </div>
                
                <div>
                    <h3 class="font-medium text-gray-700 dark:text-gray-300">Treatment Plan ID:</h3>
                    <p class="text-gray-600 dark:text-gray-400">
                        Type: {{ gettype($treatmentPlanId) }}, 
                        Value: {{ json_encode($treatmentPlanId) }}
                    </p>
                </div>
            </div>
            
            <div class="mt-6">
                <a href="{{ route('patients.show', 1) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Back to Patient Show
                </a>
            </div>
        </div>
    </div>
</div>