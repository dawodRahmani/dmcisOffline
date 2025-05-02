<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'en'  ? 'ltr' : 'rtl' }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Responsive Dashboard UI</title>
    <meta name="theme-color" media="(prefers-color-scheme: light)" content="#f5f7fa">
    <meta name="theme-color" media="(prefers-color-scheme: dark)" content="#111827">
    @vite('resources/css/app.css', 'resources/js/app.js')
    {{-- Add some basic styles for the overlay --}}
    @livewireStyles
    <style>
        /* Simple overlay style */
        #sidebar-overlay {
            transition: opacity 0.3s ease-in-out;
        }
        #sidebar-overlay.opacity-0 {
            pointer-events: none; /* Allow clicks through when hidden */
        }
        #sidebar-overlay.opacity-50 {
             pointer-events: auto; /* Block clicks when visible */
        }
    </style>
</head>
<body class="bg-[#f5f7fa] dark:bg-gray-900 font-sans text-gray-800 dark:text-gray-200 transition-colors duration-300 overflow-x-hidden"> {{-- Prevent horizontal scroll --}}

<div class="flex min-h-screen">

  <!-- Sidebar Section -->
  @include('admin.layouts.sidebar')
   
      <!-- Main Content -->
      <main class="flex-1 flex flex-col">

        <!-- Header Section -->
        @include('admin.layouts.header')

        
        <!-- Content Body -->
        <div class="p-4 sm:p-6 lg:p-8 flex-1"> {{-- Responsive padding --}}
            {{-- Cards Grid --}}
            {{--
              - Default: 1 column
              - `sm:` breakpoint: 2 columns
              - `lg:` breakpoint: 4 columns (adjusted from md to lg for better spacing)
              - Responsive gap
            --}}
        @yield('content')

    </div>

      </main>
        <!-- Footer Section -->
        {{-- @include('admin.layouts.footer') --}}
    </div>

    <!-- Add your JS files here -->
    
    <script src="{{ asset('js/app.js') }}"></script>

    {{-- @stack('scripts') --}}
    @livewireScripts
</body>
</html>