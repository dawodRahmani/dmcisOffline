<!DOCTYPE html>
{{-- Add the dark class dynamically via JS, don't hardcode it here unless testing --}}
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard UI</title>
  {{-- Add a meta tag for theme color (optional but good practice) --}}
  <meta name="theme-color" media="(prefers-color-scheme: light)" content="#f5f7fa">
  <meta name="theme-color" media="(prefers-color-scheme: dark)" content="#111827"> {{-- Adjust dark color --}}
  @vite('resources/css/app.css', 'resources/js/app.js')
</head>
{{-- Body: Add dark background and text color --}}
<body class="bg-[#f5f7fa] dark:bg-gray-900 font-sans text-gray-800 dark:text-gray-200 transition-colors duration-300">

  <div class="min-h-screen flex">

    <!-- Sidebar -->
    {{-- Sidebar: Adjust dark background if needed, text is already white --}}
    <aside id="sidebar" class="w-64 bg-[#1e2a3a] dark:bg-[#161f2b] text-white p-6 flex flex-col gap-6 transition-all duration-300">
      <h1 class="text-xl font-bold mb-4">{{ __('dashboard.welcome') }}</h1>
      {{ app()->getLocale() }}
      <nav class="flex flex-col gap-4">
        {{-- Active Button: Adjust dark background/text if needed --}}
        <button class="bg-[#324055] dark:bg-[#3e4f66] rounded-lg p-3 flex items-center gap-3 text-white">
          <span>🔒</span>
          <span class="text-sm">ورود و و خروجی</span>
        </button>
        {{-- Hover Buttons: Adjust dark hover background if needed --}}
        <button class="flex items-center gap-3 p-3 hover:bg-[#2d3b50] dark:hover:bg-[#253141] rounded-lg transition text-white">
          <span>📄</span>
          <span class="text-sm">ورودی و خروجی حواله</span>
        </button>
        <button class="flex items-center gap-3 p-3 hover:bg-[#2d3b50] dark:hover:bg-[#253141] rounded-lg transition text-white">
          <span>🔄</span>
          <span class="text-sm">تبدیل اسعار</span>
        </button>
        <button class="flex items-center gap-3 p-3 hover:bg-[#2d3b50] dark:hover:bg-[#253141] rounded-lg transition text-white">
          <span>👥</span>
          <span class="text-sm">شریک ها</span>
        </button>
        <button class="flex items-center gap-3 p-3 hover:bg-[#2d3b50] dark:hover:bg-[#253141] rounded-lg transition text-white">
          <span>📊</span>
          <span class="text-sm">مصارف</span>
        </button>
      </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1">

      <!-- Top bar -->
      {{-- Top Bar: Adjust dark background if needed, text is already white --}}
      <div class="bg-[#1e2a3a] dark:bg-[#161f2b] text-white p-6 flex justify-between items-center">
        <button id="toggleSidebar" class="text-2xl focus:outline-none">☰</button>

        <div class="flex gap-4 items-center">
           <!-- Theme Toggle Button -->
          <button id="theme-toggle" type="button" class="text-gray-200 dark:text-gray-400 hover:bg-gray-700 dark:hover:bg-gray-600 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 rounded-lg text-sm p-2.5">
             {{-- SVG Icons for Sun/Moon - Placeholders for now --}}
             <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
             <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
          </button>
          <!-- Language Dropdown -->
          <div class="relative">
            {{-- Language button: Adjust dark background/hover --}}
            <button onclick="toggleDropdown()" class="px-4 py-2 bg-gray-800 dark:bg-gray-700 hover:bg-gray-700 dark:hover:bg-gray-600 rounded-lg text-gray-200 dark:text-gray-300">🌐</button>
            {{-- Language Menu: Adjust dark background, text, hover --}}
            <div id="langMenu" class="absolute right-0 mt-2 w-32 bg-white dark:bg-gray-800 text-black dark:text-gray-200 rounded shadow-lg hidden z-50 ring-1 ring-black ring-opacity-5 dark:ring-gray-700">
              <a href="{{ route('setLocale', 'en') }}" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">English</a>
              <a href="{{ route('setLocale', 'fa') }}" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">فارسی</a>
              <a href="{{ route('setLocale', 'pa') }}" class="block px-4 py-2 hover:bg-gray-100 dark:hover:bg-gray-700">بشتو</a>
            </div>
          </div>
          {{-- Search Icon --}}
          <button class="text-xl text-white dark:text-gray-300">🔍</button>
          {{-- User Avatar Placeholder --}}
          <div class="w-10 h-10 rounded-full bg-gray-500 dark:bg-gray-600 flex items-center justify-center text-white dark:text-gray-300">
            👤
          </div>
        </div>
      </div>

      <!-- Cards -->
      <div class="p-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
          {{-- Card 1: Adjust dark background, text --}}
          <div class="bg-orange-100 dark:bg-orange-900/50 p-6 rounded-xl shadow-sm dark:shadow-md">
            <div class="text-4xl font-bold text-orange-500 dark:text-orange-400 text-center">%</div>
            <div class="mt-4 text-center text-sm text-gray-700 dark:text-gray-400">7 روز</div>
          </div>
          {{-- Card 2: Adjust dark background, text --}}
          <div class="bg-teal-100 dark:bg-teal-900/50 p-6 rounded-xl shadow-sm dark:shadow-md">
            <div class="text-4xl font-bold text-teal-600 dark:text-teal-400 text-center">$</div>
            <div class="mt-4 text-center text-sm text-gray-700 dark:text-gray-400">6 روز</div>
          </div>
          {{-- Card 3: Adjust dark background, text --}}
          <div class="bg-purple-200 dark:bg-purple-900/50 p-6 rounded-xl shadow-sm dark:shadow-md">
            <div class="text-center text-sm text-gray-700 dark:text-gray-300 leading-5">
              مضاربت <br /> نوع پاید ثبت شود <br /> لکفمت
            </div>
            <div class="mt-4 text-center text-sm text-gray-700 dark:text-gray-400">10 روز</div>
          </div>
          {{-- Card 4: Adjust dark background, text --}}
          <div class="bg-blue-200 dark:bg-blue-900/50 p-6 rounded-xl shadow-sm dark:shadow-md">
            <div class="text-4xl font-bold text-blue-700 dark:text-blue-400 text-center">📈</div>
            <div class="mt-4 text-center text-sm text-gray-700 dark:text-gray-400">5 روز</div>
          </div>
        </div>
      </div>

    </main>
  </div>

  {{-- Existing Scripts --}}
  <script>
    function toggleDropdown() {
      document.getElementById('langMenu').classList.toggle('hidden');
    }

    document.getElementById('toggleSidebar').addEventListener('click', function () {
      // Instead of 'hidden', toggle classes that translate it off-screen
      // For simplicity, we'll keep 'hidden' for now, but a translate is smoother
      document.getElementById('sidebar').classList.toggle('hidden');
      // A better way for sidebar toggle with transitions:
      // sidebar.classList.toggle('-translate-x-full'); // Add appropriate classes to the sidebar element itself
    });
  </script>

  {{-- NEW Theme Toggle Script --}}
  <script>
    const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
    const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
    const themeToggleButton = document.getElementById('theme-toggle');
    const htmlElement = document.documentElement; // Get the <html> element

    // Function to apply theme (light or dark)
    const applyTheme = (theme) => {
      if (theme === 'dark') {
        htmlElement.classList.add('dark');
        themeToggleLightIcon.classList.remove('hidden');
        themeToggleDarkIcon.classList.add('hidden');
        localStorage.setItem('color-theme', 'dark');
      } else {
        htmlElement.classList.remove('dark');
        themeToggleDarkIcon.classList.remove('hidden');
        themeToggleLightIcon.classList.add('hidden');
        localStorage.setItem('color-theme', 'light');
      }
    };

    // Function to initialize theme based on preferences
    const initializeTheme = () => {
      const storedTheme = localStorage.getItem('color-theme');
      const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

      // Prioritize stored theme, then system preference
      if (storedTheme === 'dark' || (!storedTheme && systemPrefersDark)) {
        applyTheme('dark');
      } else {
        applyTheme('light'); // Default to light if no preference or stored 'light'
      }
    };

    // Event listener for the toggle button
    themeToggleButton.addEventListener('click', () => {
      const currentTheme = localStorage.getItem('color-theme') === 'dark' || htmlElement.classList.contains('dark') ? 'dark' : 'light';
      applyTheme(currentTheme === 'dark' ? 'light' : 'dark');
    });

    // Initialize the theme when the script loads
    initializeTheme();

    // Optional: Listen for system preference changes (advanced)
    // window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', event => {
    //    // Only change if no theme is explicitly stored by the user
    //    if (!localStorage.getItem('color-theme')) {
    //        applyTheme(event.matches ? 'dark' : 'light');
    //    }
    // });

  </script>

</body>
</html>