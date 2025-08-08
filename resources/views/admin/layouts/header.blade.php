       <!-- Header -->
        {{--
          - `sticky top-0 z-20`: Makes the header stick to the top when scrolling
          - Added padding-left on medium screens to account for sidebar width
          - `md:pl-64` might need adjustment if sidebar width changes
        --}}
        <header class="bg-[#1e2a3a] dark:bg-[#161f2b] text-white p-4 shadow-md flex flex-wrap justify-between items-center gap-2 sm:gap-4 sticky top-0 z-20">
          {{-- Sidebar toggle --}}
          <button @click="sidebarOpen = !sidebarOpen" class="text-2xl focus:outline-none">☰</button>

            <div class="flex gap-2 sm:gap-3 md:gap-4 items-center flex-wrap">
                <!-- Refresh Button -->
                <button id="refresh-btn" type="button" class="text-gray-300 dark:text-gray-400 hover:bg-gray-700 dark:hover:bg-gray-600 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 rounded-lg text-sm sm:text-base p-2 sm:p-3">
                    ⟳
                </button>
              <!-- Theme Toggle Button -->
              <button id="theme-toggle" type="button" class="text-gray-300 dark:text-gray-400 hover:bg-gray-700 dark:hover:bg-gray-600 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 rounded-lg text-sm p-2 sm:p-2.5">
                  <svg id="theme-toggle-dark-icon" class="hidden w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                  <svg id="theme-toggle-light-icon" class="hidden w-4 h-4 sm:w-5 sm:h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
              </button>

              <!-- Language Dropdown -->
              <div class="relative">
                  <button onclick="toggleDropdown('langMenu')" class="px-2 py-2 sm:px-3 bg-gray-800 dark:bg-gray-700 hover:bg-gray-700 dark:hover:bg-gray-600 rounded-lg text-gray-200 dark:text-gray-300 text-sm sm:text-lg focus:outline-none">🌐</button>
                  {{-- Use higher z-index for dropdowns --}}
                  <div id="langMenu" class="absolute ltr:right-0 rtl:left-0 mt-2 w-32 bg-white dark:bg-gray-800 text-black dark:text-gray-200 rounded shadow-lg hidden z-50 ring-1 ring-black ring-opacity-5 dark:ring-gray-700">
                      <a href="{{ route('setLocale', 'en') }}" class="block ltr:text-left rtl:text-right px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">English</a>
                      <a href="{{ route('setLocale', 'fa') }}" class="block ltr:text-left rtl:text-right px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">فارسی</a>
                      <a href="{{ route('setLocale', 'pa') }}" class="block ltr:text-left rtl:text-right px-4 py-2 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">بشتو</a>
                  </div>
              </div>

              <!-- Notifications Dropdown -->
              <div class="relative">
                  <button onclick="toggleDropdown('notifMenu')" class="relative px-2 py-2 sm:px-3 bg-gray-800 dark:bg-gray-700 hover:bg-gray-700 dark:hover:bg-gray-600 rounded-lg text-gray-200 dark:text-gray-300 text-sm sm:text-lg focus:outline-none">
                      🔔
                      @php($count = auth()->user()->unreadNotifications()->count())
                      @if($count)
                          <span class="absolute -top-1 ltr:-right-1 rtl:-left-1 bg-red-600 text-white rounded-full text-xs w-4 h-4 sm:w-5 sm:h-5 flex items-center justify-center">{{ $count }}</span>
                      @endif
                  </button>
                  <div id="notifMenu" class="absolute ltr:right-0 rtl:left-0 mt-2 w-72 sm:w-80 bg-white dark:bg-gray-800 text-black dark:text-gray-200 rounded shadow-lg hidden z-50 ring-1 ring-black ring-opacity-5 dark:ring-gray-700">
                      <div class="px-4 py-2 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                          <div class="flex justify-between items-center">
                              <h3 class="font-semibold text-sm">{{ __('Notifications') }}</h3>
                              @if(auth()->user()->unreadNotifications()->count() > 0)
                                  <button onclick="markAllAsRead()" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-xs">
                                      {{ __('Mark all read') }}
                                  </button>
                              @endif
                          </div>
                      </div>
                      <div class="max-h-96 overflow-y-auto">
                          @forelse(auth()->user()->unreadNotifications()->latest()->take(10)->get() as $notification)
                              <div class="px-4 py-3 text-sm border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                  <div class="flex justify-between items-start">
                                      <div class="flex-1">
                                          <p class="text-gray-900 dark:text-gray-100 font-medium">{{ $notification->data['message'] ?? '' }}</p>
                                          @if(isset($notification->data['date']) && isset($notification->data['time']))
                                              <p class="text-gray-500 dark:text-gray-400 text-xs mt-1">
                                                  📅 {{ \App\Services\ShamsiDateConverter::formatForDisplay($notification->data['date']) }} at {{ \Carbon\Carbon::parse($notification->data['time'])->format('g:i A') }}
                                              </p>
                                          @endif
                                          <p class="text-gray-400 dark:text-gray-500 text-xs mt-1">
                                              {{ $notification->created_at->diffForHumans() }}
                                          </p>
                                      </div>
                                      <button onclick="markAsRead('{{ $notification->id }}')" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 ml-2">
                                          ×
                                      </button>
                                  </div>
                              </div>
                          @empty
                              <div class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                  <div class="text-2xl mb-2">🔔</div>
                                  <p>{{ __('No new notifications') }}</p>
                              </div>
                          @endforelse
                      </div>
                      <div class="px-4 py-2 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600 text-center">
                          <a href="{{ route('notifications.index') }}" class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 text-xs">
                              {{ __('View all notifications') }}
                              @if(auth()->user()->unreadNotifications()->count() > 10)
                                  ({{ auth()->user()->unreadNotifications()->count() - 10 }} more)
                              @endif
                          </a>
                      </div>
                  </div>
              </div>

              <!-- User Menu Dropdown -->
              <div class="relative">
                <!-- Trigger Button -->
                <button type="button" id="user-menu-trigger" class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-gray-500 dark:bg-gray-600 flex items-center justify-center text-white dark:text-gray-300 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-800 dark:focus:ring-offset-gray-900 focus:ring-indigo-500 text-sm sm:text-base" aria-expanded="false" aria-haspopup="true">
                    <span class="sr-only">Open user menu</span>
                    👤
                </button>
            
                <!-- Dropdown Menu -->
                <div id="user-menu-dropdown" 
                     class="hidden origin-top-right absolute ltr:right-0 rtl:left-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white dark:bg-gray-800 ring-1 ring-black ring-opacity-5 dark:ring-gray-700 focus:outline-none z-50"
                     role="menu"
                     aria-orientation="vertical"
                     aria-labelledby="user-menu-trigger"
                     tabindex="-1">
                     
                    <a href="{{ route('profile') }}" class="block ltr:text-left rtl:text-right px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700" role="menuitem" tabindex="-1">
                        Account settings
                    </a>
                    <form method="POST" action="{{ route('logout') }}" role="none">
                        @csrf
                        <button type="submit" class="block w-full ltr:text-left rtl:text-right px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700" role="menuitem" tabindex="-1">
                            Sign out
                        </button>
                    </form>
                </div>
            </div>
          </div>
      </header>

      <!-- Notification JavaScript -->
      <script>
          function markAsRead(notificationId) {
              fetch(`/notifications/${notificationId}/read`, {
                  method: 'POST',
                  headers: {
                      'Content-Type': 'application/json',
                      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                  }
              })
              .then(response => response.json())
              .then(data => {
                  if (data.success) {
                      // Refresh the page to update notification count
                      window.location.reload();
                  }
              })
              .catch(error => console.error('Error:', error));
          }

          function markAllAsRead() {
              fetch('/notifications/mark-all-read', {
                  method: 'POST',
                  headers: {
                      'Content-Type': 'application/json',
                      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                  }
              })
              .then(response => response.json())
              .then(data => {
                  if (data.success) {
                      // Refresh the page to update notification count
                      window.location.reload();
                  }
              })
              .catch(error => console.error('Error:', error));
          }
      </script>
