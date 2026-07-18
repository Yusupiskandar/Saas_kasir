<header class="sticky top-0 z-999 flex w-full border-b border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900 transition-colors duration-200">
  <div class="flex grow items-center justify-between px-4 py-4 md:px-6">
    
    <!-- Left Section: Toggle & Shop info -->
    <div class="flex items-center gap-4">
      <!-- Hamburger Toggle BTN -->
      <button
        class="flex h-10 w-10 items-center justify-center rounded-lg border border-gray-200 text-gray-500 dark:border-gray-800 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 transition"
        @click.stop="sidebarToggle = !sidebarToggle"
      >
        <svg
          class="fill-current"
          width="18"
          height="12"
          viewBox="0 0 18 12"
          fill="none"
          xmlns="http://www.w3.org/2000/svg"
        >
          <path
            fill-rule="evenodd"
            clip-rule="evenodd"
            d="M0 1C0 0.447715 0.447715 0 1 0H17C17.5523 0 18 0.447715 18 1C18 1.55228 17.5523 2 17 2H1C0.447715 2 0 1.55228 0 1ZM0 6C0 5.44772 0.447715 5 1 5H17C17.5523 5 18 5.44772 18 6C18 6.55228 17.5523 7 17 7H1C0.447715 7 0 6.55228 0 6ZM1 10C0.447715 10 0 10.4477 0 11C0 11.5523 0.447715 12 1 12H17C17.5523 12 18 11.5523 18 11C18 10.4477 17.5523 10 17 10H1Z"
          />
        </svg>
      </button>

      <!-- Shop Info Badge -->
      @if(Auth::user()->shop)
        <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-brand-50 dark:bg-brand-500/10 border border-brand-100 dark:border-brand-500/25">
          <svg class="w-4 h-4 text-brand-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 01.75-.75h3a.75.75 0 01.75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349m-16.5 11.65V9.35m0 0a3.001 3.001 0 003.75-.615A2.993 2.993 0 009.75 9.75c.896 0 1.7-.393 2.25-1.015a2.993 2.993 0 003.75.614m-16.5 0a3.004 3.004 0 01-.621-4.72L4.318 3.44A1.5 1.5 0 015.378 3h13.243a1.5 1.5 0 011.06.44l1.19 1.189a3 3 0 01-.621 4.72M6.75 18h3.5a.75.75 0 00.75-.75V13.5a.75.75 0 00-.75-.75h-3a.75.75 0 00-.75.75v3.75c0 .414.336.75.75.75z"/>
          </svg>
          <span class="text-sm font-semibold text-brand-700 dark:text-brand-400">{{ Auth::user()->shop->name }}</span>
        </div>
      @endif
    </div>

    <!-- Right Section: Dark Mode, User Actions -->
    <div class="flex items-center gap-3">
      
      <!-- Dark Mode Toggler -->
      <button
        class="flex h-10 w-10 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-500 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-800 transition"
        @click.prevent="darkMode = !darkMode"
      >
        <!-- Moon Icon (Dark Mode inactive) -->
        <svg x-show="!darkMode" class="w-5 h-5 fill-current" viewBox="0 0 20 20">
          <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"/>
        </svg>
        <!-- Sun Icon (Dark Mode active) -->
        <svg x-show="darkMode" class="w-5 h-5 fill-current" viewBox="0 0 20 20" style="display: none;">
          <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464-6.464a1 1 0 111.414 1.414L14.14 5.757a1 1 0 11-1.414-1.414l.79-1.413zm2.18 4.284a1 1 0 110 2h-1a1 1 0 110-2h1zM11 16a1 1 0 11-2 0v-1a1 1 0 112 0v1zm-4.707-1.707a1 1 0 10-1.414 1.414l1.414.79a1 1 0 101.414-1.414l-1.414-.79zm-2.18-4.284a1 1 0 110-2h1a1 1 0 110 2h-1zM10 18a1 1 0 01-1-1v-1a1 1 0 112 0v1a1 1 0 01-1 1z" clip-rule="evenodd"/>
        </svg>
      </button>

      <!-- User Dropdown Menu -->
      <div
        class="relative"
        x-data="{ dropdownOpen: false }"
        @click.outside="dropdownOpen = false"
      >
        <button
          class="flex items-center gap-2.5 text-left text-gray-700 dark:text-gray-300 focus:outline-none"
          @click.prevent="dropdownOpen = !dropdownOpen"
        >
          <!-- Initials Avatar -->
          <div class="h-10 w-10 flex items-center justify-center rounded-full bg-brand-500 text-white font-bold uppercase text-sm shadow-theme-xs">
            {{ substr(Auth::user()->name, 0, 2) }}
          </div>

          <div class="hidden sm:block">
            <span class="block text-sm font-semibold text-gray-900 dark:text-white leading-tight">
              {{ Auth::user()->name }}
            </span>
            <span class="block text-[11px] text-gray-500 dark:text-gray-400 capitalize">
              Role: {{ Auth::user()->role }}
            </span>
          </div>

          <svg
            :class="dropdownOpen && 'rotate-180'"
            class="stroke-gray-500 dark:stroke-gray-400 transition-transform duration-200"
            width="16"
            height="16"
            viewBox="0 0 18 20"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <path
              d="M4.3125 8.65625L9 13.3437L13.6875 8.65625"
              stroke=""
              stroke-width="1.5"
              stroke-linecap="round"
              stroke-linejoin="round"
            />
          </svg>
        </button>

        <!-- Dropdown Start -->
        <div
          x-show="dropdownOpen"
          x-transition
          class="shadow-theme-lg absolute right-0 mt-3 flex w-[220px] flex-col rounded-xl border border-gray-100 bg-white p-2 dark:border-gray-800 dark:bg-gray-950"
          style="display: none;"
        >
          <div class="px-3 py-2 border-b border-gray-100 dark:border-gray-800 mb-1">
            <span class="block text-xs font-medium text-gray-400 uppercase">Toko Anda</span>
            <span class="block text-sm font-bold text-gray-800 dark:text-white">{{ Auth::user()->shop ? Auth::user()->shop->name : '-' }}</span>
          </div>

          <!-- Edit Profile -->
          <a
            href="{{ route('profile.edit') }}"
            class="group text-sm flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-900 transition"
          >
            <svg class="w-4.5 h-4.5 text-gray-400 group-hover:text-gray-600 dark:group-hover:text-gray-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
            </svg>
            Profil
          </a>

          <!-- Logout Action -->
          <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <button
              type="submit"
              class="w-full group text-sm flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-error-600 hover:bg-error-50 dark:hover:bg-error-500/10 transition text-left"
            >
              <svg class="w-4.5 h-4.5 text-error-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
              </svg>
              Keluar
            </button>
          </form>
        </div>
        <!-- Dropdown End -->

      </div>

    </div>
  </div>
</header>
