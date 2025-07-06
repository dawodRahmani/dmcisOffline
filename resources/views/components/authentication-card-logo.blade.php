@php
    $setting = \App\Models\Setting::first();
    $clinicName = $setting->clinic_name ?? config('app.name', 'Laravel');
@endphp
<a href="/">
    @if($setting && $setting->logo_path)
        <img src="{{ Storage::url($setting->logo_path) }}" alt="{{ $clinicName }}" class="h-16">
    @else
        <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight text-white drop-shadow">{{ $clinicName }}</h1>
    @endif
</a>