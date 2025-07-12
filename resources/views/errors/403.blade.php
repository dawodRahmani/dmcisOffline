@extends('admin.layouts.app')

@section('content')
    <div class="max-w-lg mx-auto py-16 text-center">
        <h1 class="text-4xl font-bold text-red-600 mb-4">{{ __('ui.access_denied') }}</h1>
        <p class="text-lg text-gray-700 dark:text-gray-300 mb-6">
            {{ __('ui.no_dashboard_access') }}
        </p>
        <a href="{{ url()->previous() }}" class="text-indigo-600 hover:underline">
            {{ __('lab.back') }}
        </a>
    </div>
@endsection
