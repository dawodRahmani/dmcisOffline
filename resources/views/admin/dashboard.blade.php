

@extends('admin.layouts.app')
@section('content')
 
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
                {{-- Card 1 --}}
                <div class="bg-orange-100 dark:bg-orange-900/50 p-4 sm:p-6 rounded-xl shadow-sm dark:shadow-md flex flex-col justify-between min-h-[120px]"> {{-- Ensure min height --}}
                    <div class="text-4xl font-bold text-orange-500 dark:text-orange-400 text-center">%</div>
                    <div class="mt-2 text-center text-sm text-gray-700 dark:text-gray-400">7 روز</div>
                </div>
                {{-- Card 2 --}}
                <div class="bg-teal-100 dark:bg-teal-900/50 p-4 sm:p-6 rounded-xl shadow-sm dark:shadow-md flex flex-col justify-between min-h-[120px]">
                    <div class="text-4xl font-bold text-teal-600 dark:text-teal-400 text-center">$</div>
                    <div class="mt-2 text-center text-sm text-gray-700 dark:text-gray-400">6 روز</div>
                </div>
                {{-- Card 3 --}}
                <div class="bg-purple-200 dark:bg-purple-900/50 p-4 sm:p-6 rounded-xl shadow-sm dark:shadow-md flex flex-col justify-between min-h-[120px]">
                    <div class="text-center text-sm text-gray-700 dark:text-gray-300 leading-relaxed"> {{-- Increased line height --}}
                        مضاربت <br /> نوع پاید ثبت شود <br /> لکفمت
                    </div>
                    <div class="mt-2 text-center text-sm text-gray-700 dark:text-gray-400">10 روز</div>
                </div>
                {{-- Card 4 --}}
                <div class="bg-blue-200 dark:bg-blue-900/50 p-4 sm:p-6 rounded-xl shadow-sm dark:shadow-md flex flex-col justify-between min-h-[120px]">
                    <div class="text-4xl font-bold text-blue-700 dark:text-blue-400 text-center">📈</div>
                    <div class="mt-2 text-center text-sm text-gray-700 dark:text-gray-400">5 روز</div>
                </div>
            </div>

            {{-- Add more content here to test scrolling with sticky header --}}
            <div class="mt-8 bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
                <h2 class="text-xl font-semibold mb-4">More Content Section</h2>
                <p class="mb-4">This is additional content to demonstrate scrolling behavior with the sticky header and responsive layout.</p>
                <p class="mb-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                 <div class="h-96"></div> {{-- Spacer to force scroll --}}
                 <p>End of content.</p>
            </div>

@endsection