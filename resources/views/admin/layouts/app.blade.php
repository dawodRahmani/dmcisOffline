<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'en'  ? 'ltr' : 'rtl' }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard UI</title>
    {{-- Add a meta tag for theme color (optional but good practice) --}}
    <meta name="theme-color" media="(prefers-color-scheme: light)" content="#f5f7fa">
    <meta name="theme-color" media="(prefers-color-scheme: dark)" content="#111827"> {{-- Adjust dark color --}}
    @vite('resources/css/app.css', 'resources/js/app.js')
</head>
<body>
    <div id="app">
        <!-- Header Section -->
        @include('admin.layouts.header')

        <!-- Sidebar Section -->
        @include('admin.layouts.sidebar')

        <!-- Main Content Section -->
        <main>
            @yield('content')
        </main>

        <!-- Footer Section -->
        @include('admin.layouts.footer')
    </div>

    <!-- Add your JS files here -->
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>