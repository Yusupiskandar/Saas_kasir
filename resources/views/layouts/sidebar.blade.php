<aside
  :class="sidebarToggle ? 'translate-x-0 lg:w-[90px]' : '-translate-x-full lg:translate-x-0'"
  class="sidebar fixed left-0 top-0 z-9999 flex h-screen w-[290px] flex-col overflow-y-hidden border-r border-gray-200 bg-white px-5 dark:border-gray-800 dark:bg-black lg:static transition-all duration-300"
>
  <!-- SIDEBAR HEADER -->
  <div
    :class="sidebarToggle ? 'lg:justify-center' : 'justify-between'"
    class="flex items-center gap-2 pt-8 sidebar-header pb-7"
  >
    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
      <span class="logo flex items-center gap-2" :class="sidebarToggle ? 'lg:hidden' : ''">
        <svg class="w-8 h-8 text-brand-500 fill-current" viewBox="0 0 24 24">
          <path d="M19 6H5c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm0 12H5V8h14v10zm-6-8h4v2h-4zm0 3h4v2h-4z"/>
        </svg>
        <span class="text-xl font-bold tracking-tight text-gray-900 dark:text-white">Kasir</span>
      </span>

      <svg :class="sidebarToggle ? 'lg:block' : 'hidden'" class="logo-icon w-8 h-8 text-brand-500 fill-current hidden" viewBox="0 0 24 24">
        <path d="M19 6H5c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2zm0 12H5V8h14v10zm-6-8h4v2h-4zm0 3h4v2h-4z"/>
      </svg>
    </a>
  </div>
  <!-- SIDEBAR HEADER -->

  <div class="flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar">
    <!-- Sidebar Menu -->
    <nav x-data="{ selected: '{{ Auth::user()->role === 'superadmin' ? (request()->routeIs('superadmin.dashboard') ? 'Dashboard' : (request()->routeIs('superadmin.shops*') ? 'Shops' : (request()->routeIs('superadmin.users*') ? 'Users' : ''))) : (request()->routeIs('dashboard') ? 'Dashboard' : (request()->routeIs('pos.*') ? 'POS' : (request()->routeIs('products.*') ? 'Products' : (request()->routeIs('categories.*') ? 'Categories' : (request()->routeIs('reports.*') ? 'Reports' : (request()->routeIs('settings.*') ? 'Settings' : '')))))) }}' }">
      <!-- Menu Group -->
      <div>
        <h3 class="mb-4 text-xs uppercase leading-[20px] text-gray-400">
          <span class="menu-group-title" :class="sidebarToggle ? 'lg:hidden' : ''">
            {{ Auth::user()->role === 'superadmin' ? 'SUPERADMIN PANEL' : 'MENU' }}
          </span>
        </h3>

        <ul class="flex flex-col gap-2 mb-6">
          @if(Auth::user()->role === 'superadmin')
            <!-- Menu Item Superadmin Dashboard -->
            <li>
              <a
                href="{{ route('superadmin.dashboard') }}"
                @click="if(window.innerWidth < 1024) sidebarToggle = false"
                class="menu-item group {{ request()->routeIs('superadmin.dashboard') ? 'menu-item-active' : 'menu-item-inactive' }}"
              >
                <svg
                  class="w-5 h-5 {{ request()->routeIs('superadmin.dashboard') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"
                  viewBox="0 0 24 24"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zM7 10h2v7H7zm4-3h2v10h-2zm4 6h2v4h-2z" fill="currentColor"/>
                </svg>
                <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Dashboard Global</span>
              </a>
            </li>

            <!-- Menu Item Superadmin Shops -->
            <li>
              <a
                href="{{ route('superadmin.shops') }}"
                @click="if(window.innerWidth < 1024) sidebarToggle = false"
                class="menu-item group {{ request()->routeIs('superadmin.shops*') ? 'menu-item-active' : 'menu-item-inactive' }}"
              >
                <svg
                  class="w-5 h-5 {{ request()->routeIs('superadmin.shops*') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                  <polyline points="9 22 9 12 15 12 15 22"></polyline>
                </svg>
                <span class="menu-item-text font-bold" :class="sidebarToggle ? 'lg:hidden' : ''">Kelola Toko</span>
              </a>
            </li>

            <!-- Menu Item Superadmin Users -->
            <li>
              <a
                href="{{ route('superadmin.users') }}"
                @click="if(window.innerWidth < 1024) sidebarToggle = false"
                class="menu-item group {{ request()->routeIs('superadmin.users*') ? 'menu-item-active' : 'menu-item-inactive' }}"
              >
                <svg
                  class="w-5 h-5 {{ request()->routeIs('superadmin.users*') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                  <circle cx="9" cy="7" r="4"></circle>
                  <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                  <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
                <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Kelola Pengguna</span>
              </a>
            </li>
          @else
            <!-- Menu Item Dashboard -->
            <li>
              <a
                href="{{ route('dashboard') }}"
                @click="if(window.innerWidth < 1024) sidebarToggle = false"
                class="menu-item group {{ request()->routeIs('dashboard') ? 'menu-item-active' : 'menu-item-inactive' }}"
              >
                <svg
                  class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"
                  viewBox="0 0 24 24"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zM7 10h2v7H7zm4-3h2v10h-2zm4 6h2v4h-2z" fill="currentColor"/>
                </svg>
                <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Dashboard</span>
              </a>
            </li>

            <!-- Menu Item POS -->
            <li>
              <a
                href="{{ route('pos.index') }}"
                @click="if(window.innerWidth < 1024) sidebarToggle = false"
                class="menu-item group {{ request()->routeIs('pos.*') ? 'menu-item-active' : 'menu-item-inactive' }}"
              >
                <svg
                  class="w-5 h-5 {{ request()->routeIs('pos.*') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"
                  viewBox="0 0 24 24"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path d="M17 18c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2zM7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zm0-3l1.1-2h7.45c.75 0 1.41-.41 1.75-1.03L21.7 4H5.21l-.94-2H1v2h2l3.6 7.59-1.35 2.44C4.52 15.37 5.48 17 7 17h12v-2H7z" fill="currentColor"/>
                </svg>
                <span class="menu-item-text font-bold" :class="sidebarToggle ? 'lg:hidden' : ''">POS (Kasir)</span>
              </a>
            </li>

            <!-- Menu Item Products -->
            <li>
              <a
                href="{{ route('products.index') }}"
                @click="if(window.innerWidth < 1024) sidebarToggle = false"
                class="menu-item group {{ request()->routeIs('products.*') ? 'menu-item-active' : 'menu-item-inactive' }}"
              >
                <svg
                  class="w-5 h-5 {{ request()->routeIs('products.*') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"
                  viewBox="0 0 24 24"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Produk</span>
              </a>
            </li>

            <!-- Menu Item Categories -->
            <li>
              <a
                href="{{ route('categories.index') }}"
                @click="if(window.innerWidth < 1024) sidebarToggle = false"
                class="menu-item group {{ request()->routeIs('categories.*') ? 'menu-item-active' : 'menu-item-inactive' }}"
              >
                <svg
                  class="w-5 h-5 {{ request()->routeIs('categories.*') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"
                  viewBox="0 0 24 24"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zM7 7h10v2H7zm0 4h10v2H7zm0 4h7v2H7z" fill="currentColor"/>
                </svg>
                <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Kategori</span>
              </a>
            </li>

            <!-- Menu Item Reports -->
            <li>
              <a
                href="{{ route('reports.index') }}"
                @click="if(window.innerWidth < 1024) sidebarToggle = false"
                class="menu-item group {{ request()->routeIs('reports.*') ? 'menu-item-active' : 'menu-item-inactive' }}"
              >
                <svg
                  class="w-5 h-5 {{ request()->routeIs('reports.*') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"
                  viewBox="0 0 24 24"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg"
                >
                  <path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V5h14v14zM7 7h10v2H7zm0 4h10v2H7zm0 4h7v2H7z" fill="currentColor"/>
                  <circle cx="9" cy="9" r="4" fill="currentColor" opacity="0.15"/>
                </svg>
                <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Laporan Transaksi</span>
              </a>
            </li>

            @if(Auth::user()->role === 'admin')
            <!-- Menu Item Settings -->
            <li>
              <a
                href="{{ route('settings.edit') }}"
                @click="if(window.innerWidth < 1024) sidebarToggle = false"
                class="menu-item group {{ request()->routeIs('settings.*') ? 'menu-item-active' : 'menu-item-inactive' }}"
              >
                <svg
                  class="w-5 h-5 {{ request()->routeIs('settings.*') ? 'menu-item-icon-active' : 'menu-item-icon-inactive' }}"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <circle cx="12" cy="12" r="3"></circle>
                  <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                </svg>
                <span class="menu-item-text" :class="sidebarToggle ? 'lg:hidden' : ''">Pengaturan Toko</span>
              </a>
            </li>
            @endif
          @endif
        </ul>
      </div>
    </nav>
  </div>
</aside>
