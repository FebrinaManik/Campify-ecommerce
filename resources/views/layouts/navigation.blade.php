<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between h-16">
      <div class="flex">
        {{-- Logo --}}
        <div class="shrink-0 flex items-center">
          @php
              $homeUrl = auth()->check()
                  ? (auth()->user()->store ? route('seller.dashboard') : route('dashboard'))
                  : route('login'); // guest -> login
          @endphp
          <a href="{{ $homeUrl }}">
            <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
          </a>
        </div>

        {{-- Navigation Links --}}
        <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
          @auth
              @if(auth()->user()->store)
                  {{-- PENJUAL --}}
                  <x-nav-link :href="route('seller.dashboard')" :active="request()->routeIs('seller.dashboard')">
                      {{ __('Dashboard Penjual') }}
                  </x-nav-link>
                  <x-nav-link :href="route('seller.products.index')" :active="request()->routeIs('seller.products.*')">
                      {{ __('Produk Saya') }}
                  </x-nav-link>
                  <x-nav-link :href="route('seller.orders.index')" :active="request()->routeIs('seller.orders.*')">
                      {{ __('Pesanan Masuk') }}
                  </x-nav-link>
                  <x-nav-link :href="route('seller.store.edit')" :active="request()->routeIs('seller.store.*')">
                      {{ __('Profil Toko') }}
                  </x-nav-link>
              @else
                  {{-- PEMBELI --}}
                  <x-nav-link :href="route('shop.index')" :active="request()->routeIs('shop.*')">
                      {{ __('Shop') }}
                  </x-nav-link>
                  <x-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.*')">
                      {{ __('Cart') }}
                  </x-nav-link>
                  <x-nav-link :href="route('orders.index.buyer')" :active="request()->routeIs('orders.*.buyer')">
                      {{ __('Orders') }}
                  </x-nav-link>
                  <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                      {{ __('Dashboard') }}
                  </x-nav-link>
              @endif
          @else
              {{-- TAMU --}}
              <x-nav-link :href="route('shop.index')" :active="request()->routeIs('shop.*')">
                  {{ __('Shop') }}
              </x-nav-link>
          @endauth
        </div>
      </div>

      {{-- Right side: auth controls --}}
      <div class="hidden sm:flex sm:items-center sm:ms-6">
        @auth
          <x-dropdown align="right" width="48">
            <x-slot name="trigger">
              <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition">
                <div>{{ auth()->user()->name }}</div>
                <div class="ms-1">
                  <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                  </svg>
                </div>
              </button>
            </x-slot>

            <x-slot name="content">
              <x-dropdown-link :href="route('profile.edit')">
                {{ __('Profile') }}
              </x-dropdown-link>

              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-dropdown-link :href="route('logout')"
                                 onclick="event.preventDefault(); this.closest('form').submit();">
                  {{ __('Log Out') }}
                </x-dropdown-link>
              </form>
            </x-slot>
          </x-dropdown>
        @else
          <div class="flex items-center gap-3">
            <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900">Log in</a>
            <a href="{{ route('register') }}" class="inline-flex items-center px-3 py-2 rounded-md bg-indigo-600 text-white text-sm hover:bg-indigo-700">Register</a>
          </div>
        @endauth
      </div>
    </div>
  </div>
</nav>
