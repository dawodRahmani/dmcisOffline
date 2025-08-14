
    // --- Elements ---
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebar-overlay');
    const toggleSidebarBtn = document.getElementById('toggleSidebar');
    const closeSidebarBtn = document.getElementById('closeSidebar');
    const themeToggleBtn = document.getElementById('theme-toggle');
    const refreshBtn = document.getElementById('refresh-btn');
    const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
    const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
    const userMenuTrigger = document.getElementById('user-menu-trigger');
    const userMenuDropdown = document.getElementById('user-menu-dropdown');
    const langMenuTriggers = document.querySelectorAll('[onclick^="toggleDropdown(\'langMenu"]'); // Get all potential triggers
const langMenu = document.getElementById('langMenu');
const accessControlTrigger = document.getElementById('access-control-trigger');
const accessControlMenu = document.getElementById('access-control-menu');
const settingsTrigger = document.getElementById('settings-trigger');
const settingsMenu = document.getElementById('settings-menu');
const notifMenu = document.getElementById('notifMenu');
const htmlElement = document.documentElement;

    // --- Sidebar Logic ---
    const isRTL = htmlElement.getAttribute('dir') === 'rtl';

    function openSidebar() {
        if (sidebar && sidebarOverlay) {
            sidebar.classList.remove(isRTL ? 'translate-x-full' : '-translate-x-full');
            sidebarOverlay.classList.remove('opacity-0');
            sidebarOverlay.classList.add('opacity-50'); // Make overlay visible
        }
    }

    function closeSidebar() {
        if (sidebar && sidebarOverlay) {
            sidebar.classList.add(isRTL ? 'translate-x-full' : '-translate-x-full');
            sidebarOverlay.classList.remove('opacity-50');
            sidebarOverlay.classList.add('opacity-0'); // Hide overlay
        }
    }

    if (toggleSidebarBtn) {
        toggleSidebarBtn.addEventListener('click', openSidebar);
    }
    if (closeSidebarBtn) {
        closeSidebarBtn.addEventListener('click', closeSidebar);
    }
    if (sidebarOverlay) {
        // Close sidebar when clicking on the overlay
        sidebarOverlay.addEventListener('click', closeSidebar);
    }

    // --- Dropdown Logic ---
    // Generic dropdown toggle function
    function toggleDropdown(menuId) {
        const menu = document.getElementById(menuId);
        if (menu) {
            const isHidden = menu.classList.contains('hidden');
            // Close all other open dropdowns first (optional, good practice)
            closeAllDropdowns(menuId);
            // Toggle the target dropdown
            menu.classList.toggle('hidden', !isHidden);
            // Update aria-expanded on the trigger (assuming trigger has related aria-controls or ID logic)
             const trigger = document.querySelector(`[onclick="toggleDropdown('${menuId}')]`) || document.getElementById(`${menuId}-trigger`); // Find trigger
             if (trigger) {
                 trigger.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
             }
        }
    }

    // Close all dropdowns except the one specified (if any)
    function closeAllDropdowns(excludeMenuId = null) {
        const dropdowns = [langMenu, userMenuDropdown, accessControlMenu, settingsMenu, notifMenu]; // Add any other dropdowns here
        dropdowns.forEach(menu => {
            if (menu && menu.id !== excludeMenuId && !menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
                 // Reset aria-expanded on corresponding trigger
                 const triggerId = menu.getAttribute('aria-labelledby') || `${menu.id}-trigger`; // Find related trigger ID
                 const trigger = document.getElementById(triggerId) || document.querySelector(`[onclick="toggleDropdown('${menu.id}')]`);
                 if (trigger) {
                     trigger.setAttribute('aria-expanded', 'false');
                 }
            }
        });
    }

    // Click outside listener to close dropdowns
    document.addEventListener('click', (event) => {
        // Close language dropdown if click is outside
        if (langMenu && !langMenu.classList.contains('hidden') && !langMenu.contains(event.target) && !event.target.closest('[onclick^="toggleDropdown(\'langMenu"]')) {
             toggleDropdown('langMenu'); // Use toggle to handle aria
        }
        // Close user dropdown if click is outside
        if (userMenuDropdown && !userMenuDropdown.classList.contains('hidden') && !userMenuDropdown.contains(event.target) && !userMenuTrigger.contains(event.target)) {
             toggleDropdown('user-menu-dropdown'); // Use toggle to handle aria
        }
        // Close access control dropdown if click is outside
        if (accessControlMenu && !accessControlMenu.classList.contains('hidden') && !accessControlMenu.contains(event.target) && !(accessControlTrigger && accessControlTrigger.contains(event.target))) {
             toggleDropdown('access-control-menu');
        }
        // Close settings dropdown if click is outside
        if (settingsMenu && !settingsMenu.classList.contains('hidden') && !settingsMenu.contains(event.target) && !(settingsTrigger && settingsTrigger.contains(event.target))) {
             toggleDropdown('settings-menu');
        }
        // Close notification dropdown if click is outside
        if (notifMenu && !notifMenu.classList.contains('hidden') && !notifMenu.contains(event.target) && !event.target.closest('[onclick^="toggleDropdown(\'notifMenu\'"]')) {
             toggleDropdown('notifMenu');
        }
    });

     // Add event listener for the user menu trigger specifically
    if (userMenuTrigger) {
         userMenuTrigger.addEventListener('click', (event) => {
             event.stopPropagation(); // Prevent the document click listener from closing it immediately
             toggleDropdown('user-menu-dropdown');
         });
     }
    if (accessControlTrigger) {
         accessControlTrigger.addEventListener('click', (event) => {
             event.stopPropagation();
             toggleDropdown('access-control-menu');
         });
     }
    if (settingsTrigger) {
         settingsTrigger.addEventListener('click', (event) => {
             event.stopPropagation();
             toggleDropdown('settings-menu');
         });
     }

      // Escape key listener to close dropdowns
     document.addEventListener('keydown', (event) => {
         if (event.key === 'Escape') {
             closeAllDropdowns();
         }
     });


    // --- Theme Toggle Logic ---
    const applyTheme = (theme) => {
        if (theme === 'dark') {
            htmlElement.classList.add('dark');
            if (themeToggleLightIcon) themeToggleLightIcon.classList.remove('hidden');
            if (themeToggleDarkIcon) themeToggleDarkIcon.classList.add('hidden');
            localStorage.setItem('color-theme', 'dark');
        } else {
            htmlElement.classList.remove('dark');
            if (themeToggleDarkIcon) themeToggleDarkIcon.classList.remove('hidden');
            if (themeToggleLightIcon) themeToggleLightIcon.classList.add('hidden');
            localStorage.setItem('color-theme', 'light');
        }
    };

    const initializeTheme = () => {
        const storedTheme = localStorage.getItem('color-theme');
        const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        if (storedTheme === 'dark' || (!storedTheme && systemPrefersDark)) {
            applyTheme('dark');
        } else {
            applyTheme('light');
        }
    };

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            const currentThemeIsDark = htmlElement.classList.contains('dark');
            applyTheme(currentThemeIsDark ? 'light' : 'dark');
        });
    }
    if (refreshBtn) {
        refreshBtn.addEventListener('click', () => {
            window.location.reload();
        });
    }

    // Initialize theme on load
    initializeTheme();


