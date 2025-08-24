@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-4">Treatment Show Controller Test</h1>
            
            <!-- Debug Information -->
            <div class="mb-6">
                <h3 class="font-medium text-gray-700 dark:text-gray-300 mb-3">Debug Information:</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($debugInfo as $key => $value)
                        <div class="p-3 bg-gray-100 dark:bg-gray-700 rounded">
                            <strong>{{ $key }}:</strong> {{ is_array($value) ? json_encode($value) : $value }}
                        </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Patient Information -->
            @if($patientModel)
                <div class="mb-6">
                    <h3 class="font-medium text-gray-700 dark:text-gray-300 mb-3">Patient Information:</h3>
                    <p>{{ $patientModel->first_name }} {{ $patientModel->last_name }}</p>
                </div>
            @endif
            
            <!-- Treatment Plan Information -->
            @if($selectedTreatmentPlan)
                <div class="mb-6">
                    <h3 class="font-medium text-gray-700 dark:text-gray-300 mb-3">Treatment Plan:</h3>
                    <p>ID: {{ $selectedTreatmentPlan->id }}</p>
                    <p>Status: {{ $selectedTreatmentPlan->status ?? 'N/A' }}</p>
                    <p>Items: {{ $selectedTreatmentPlan->treatement_plan_items->count() }}</p>
                </div>
            @endif
            
            <!-- Teeth Treatments -->
            @if(!empty($teethTreatments))
                <div class="mb-6">
                    <h3 class="font-medium text-gray-700 dark:text-gray-300 mb-3">Teeth Treatments:</h3>
                    @foreach($teethTreatments as $quadrant => $teeth)
                        <div class="mb-4">
                            <h4 class="font-medium">{{ $quadrant }}</h4>
                            @foreach($teeth as $tooth => $treatments)
                                <div class="ml-4 mb-2">
                                    <strong>Tooth {{ $tooth }}:</strong>
                                    @foreach($treatments as $treatment)
                                        <div class="ml-4">
                                            - {{ $treatment['service_name'] }} (AFG{{ number_format($treatment['final_price'], 2) }})
                                            @if($treatment['note'])
                                                <br><em>Note: {{ $treatment['note'] }}</em>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            @endif
            
            <div class="mt-6">
                <a href="{{ route('patients.show', $patientModel->id ?? 8) }}" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    Back to Patient Show
                </a>
            </div>
        </div>
    </div>
</div>
@endsection