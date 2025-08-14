
    <!-- Sidebar -->
    {{--
      - Default: Hidden off-screen to the left (fixed position for mobile overlay)
      - `md:` breakpoint: Becomes part of the flex layout (relative position), visible, fixed width
      - `transform`, `transition-transform`: For smooth sliding animation
      - `z-40`: Ensure it's above the main content but below potential modals/dropdowns if needed
    --}}
  <aside id="sidebar" x-cloak x-bind:class="sidebarOpen ? 'translate-x-0 lg:relative' : 'ltr:-translate-x-full rtl:-translate-x-full lg:rtl:translate-x-full lg:absolute'" class="fixed inset-y-0 ltr:left-0 rtl:left-0 lg:rtl:right-0 z-40 w-64 bg-[#1e2a3a] dark:bg-[#161f2b] text-white p-6 flex flex-col gap-6 transform transition-transform duration-500 ease-in-out">
      <div class="flex justify-between items-center md:justify-start"> {{-- Add container for title and close button on mobile --}}
          <h1 class="text-xl font-bold">
            {{ __('dashboard.welcome') }}

          </h1>
          {{-- Close button only visible on mobile when sidebar is open --}}
          <button @click="sidebarOpen = false" class="lg:hidden text-2xl text-gray-300 hover:text-white focus:outline-none">×</button>
        </div>
      @php
          $baseLink = 'flex items-center gap-3 p-3 rounded-lg transition text-white';
          $activeLink = 'bg-[#324055] dark:bg-[#3e4f66]';
          $inactiveLink = 'hover:bg-[#2d3b50] dark:hover:bg-[#253141]';
      @endphp
      <nav class="flex flex-col gap-4 mt-4 md:mt-0"> {{-- Adjust margin top --}}
          <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? $activeLink : $inactiveLink }} {{ $baseLink }}">
              <span class="text-lg">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                  </svg>
                  
                
            </span> {{-- Slightly larger icons --}}
              <span class="text-sm font-medium">{{ __('sidebar.dashboard') }}</span>
          </a>
          @can('patient.view')

          <a href="{{ route('patients.index') }}" class="{{ request()->routeIs('patients.*') ? $activeLink : $inactiveLink }} {{ $baseLink }}">
              <span class="text-lg">

                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                  </svg>
                  

              </span>
              <span class="text-sm font-medium">{{ __('sidebar.patient_management') }}</span>
          </a>
          @endcan
          @can('appointment.view')
          <a href="{{route('Appointment.index')}}" class="{{ request()->routeIs('Appointment.*', 'treatment-plan.*') ? $activeLink : $inactiveLink }} {{ $baseLink }}">
              <span class="text-lg">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                  </svg>
                  
                  
              </span>
              <span class="text-sm font-medium">{{ __('sidebar.appointments') }}</span>
          </a>
          @endcan

          
          @can('service.view')
          <a href="{{route('Services.index')}}" class="{{ request()->routeIs('Services.index') ? $activeLink : $inactiveLink }} {{ $baseLink }}">
               <span class="text-lg">🛠️</span> {{-- Changed icon --}}
              <span class="text-sm font-medium">{{ __('sidebar.services') }}</span>
          </a>
          @endcan
          @can('lab.view')
          <a href="{{ route('Laboratories.index') }}" class="{{ request()->routeIs('Laboratories.*', 'LabOrders.*') ? $activeLink : $inactiveLink }} {{ $baseLink }}">
               <span class="text-lg">🏭</span>
               <span class="text-sm font-medium">{{ __('sidebar.labs') }}</span>
          </a>
          @endcan
          @can('user.view')
          <div class="relative">
            <button id="access-control-trigger" class="{{ request()->routeIs('Users.index','roles.index','permissions.index','role-permissions.index') ? $activeLink : $inactiveLink }} {{ $baseLink }} w-full">
                <span class="text-lg">🛡️</span>
                <span class="text-sm font-medium flex-1 text-left rtl:text-right">{{ __('sidebar.access_control') }}  ▼</span>
                {{-- <span class="text-xs "></span> --}}
            </button>
            <div id="access-control-menu" class="hidden flex flex-col mt-1 ltr:ml-2 rtl:mr-2">
                <a href="{{route('Users.index')}}" class="{{ request()->routeIs('Users.index') ? $activeLink : $inactiveLink }} flex items-center gap-3 p-2 rounded-lg transition text-white">
                    <span class="text-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                        </svg>
                    </span>
                    <span class="text-sm font-medium">{{ __('sidebar.user_management') }}</span>
                </a>
                <a href="{{ route('roles.index') }}" class="{{ request()->routeIs('roles.index') ? $activeLink : $inactiveLink }} flex items-center gap-3 p-2 rounded-lg transition text-white">
                    <span class="text-lg">🔐</span>
                    <span class="text-sm font-medium">{{ __('sidebar.role_management') }}</span>
                </a>
                <a href="{{ route('permissions.index') }}" class="{{ request()->routeIs('permissions.index') ? $activeLink : $inactiveLink }} flex items-center gap-3 p-2 rounded-lg transition text-white">
                    <span class="text-lg">🛡️</span>
                    <span class="text-sm font-medium">{{ __('sidebar.permission_management') }}</span>
                </a>
                <a href="{{ route('role-permissions.index') }}" class="{{ request()->routeIs('role-permissions.index') ? $activeLink : $inactiveLink }} flex items-center gap-3 p-2 rounded-lg transition text-white">
                    <span class="text-lg">✔️</span>
                    <span class="text-sm font-medium">{{ __('sidebar.assign_permissions') }}</span>
                </a>
            </div>
          </div>
          @endcan

            @can('expense.view')
            <a href="{{ route('expense.index') }}" class="{{ request()->routeIs('expense.index') ? $activeLink : $inactiveLink }} {{ $baseLink }}">
                <span class="text-lg">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                  </svg>
                  
              </span>
                <span class="text-sm font-medium">{{ __('sidebar.expense') }}</span>
            </a>
            @endcan

            @can('setting.view')
            <div class="relative">
                <button id="settings-trigger" class="{{ request()->routeIs('settings.index','shamsi-config.index') ? $activeLink : $inactiveLink }} {{ $baseLink }} w-full">
                    <span class="text-lg">⚙️</span>
                    <span class="text-sm font-medium flex-1 text-left rtl:text-right">{{ __('sidebar.settings') }}  ▼</span>
                </button>
                <div id="settings-menu" class="hidden flex flex-col mt-1 ltr:ml-2 rtl:mr-2">
                    <a href="{{ route('settings.index') }}" class="{{ request()->routeIs('settings.index') ? $activeLink : $inactiveLink }} flex items-center gap-3 p-2 rounded-lg transition text-white">
                        <span class="text-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.325.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 0 1 1.37.49l1.296 2.247a1.125 1.125 0 0 1-.26 1.431l-1.003.827c-.293.241-.438.613-.43.992a6.759 6.759 0 0 1 0 .255c-.008.378.137.75.43.991l1.004.827c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 0 1-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 0 1-.22.128c-.331.183-.581.495-.644.869l-.213 1.281c-.09.543-.56.94-1.11.94h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 0 1-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 0 1-1.369-.49l-1.297-2.247a1.125 1.125 0 0 1 .26-1.431l1.004-.827c.292-.24.437-.613.43-.991a6.932 6.932 0 0 1 0-.255c.007-.38-.138-.751-.43-.992l-1.004-.827a1.125 1.125 0 0 1-.26-1.43l1.297-2.247a1.125 1.125 0 0 1 1.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.086.22-.128.332-.183.582-.495.644-.869l.214-1.28Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </span>
                        <span class="text-sm font-medium">{{ __('sidebar.general_settings') }}</span>
                    </a>
                    <a href="{{ route('shamsi-config.index') }}" class="{{ request()->routeIs('shamsi-config.index') ? $activeLink : $inactiveLink }} flex items-center gap-3 p-2 rounded-lg transition text-white">
                        <span class="text-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-3.75 0-3-3m0 0-3 3m3-3v7.5M9 11.25v-1.5m0 1.5c0 .75.75 1.5 1.5 1.5h3c.75 0 1.5-.75 1.5-1.5m-6 0V9a1.5 1.5 0 0 1 1.5-1.5h3c.75 0 1.5.75 1.5 1.5v2.25" />
                            </svg>
                        </span>
                        <span class="text-sm font-medium">{{ __('sidebar.shamsi_calendar_config') }}</span>
                    </a>
                </div>
            </div>
            @endcan
        </nav>
    </aside>

  <!-- Sidebar Overlay (for mobile) -->
  {{--
    - Covers the main content when the sidebar is open on mobile
    - `fixed inset-0`: Covers the whole screen
    - `bg-black bg-opacity-50`: Semi-transparent black background
    - `z-30`: Below the sidebar (z-40) but above the main content
    - Initially hidden (`opacity-0`)
  --}}
  <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity class="fixed inset-0 bg-black bg-opacity-50 z-30 md:hidden"></div>

