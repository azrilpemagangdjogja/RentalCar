<nav
    class="sticky top-0 z-50 flex w-full md:px-6 px-4 py-3 mb-4 md:mb-0 items-center justify-between gap-4 text-gray-800 
    md:backdrop-blur-lg 
    md:bg-slate-100/60 md:dark:bg-gray-800/10 
    bg-white dark:bg-gray-700 
    dark:text-gray-50">
    {{-- BRAND MOBILE --}}

    <a href="{{ route('customer.dashboard') }}" class="flex shrink-0 items-center gap-3 sm:hidden">
        <div
            class="flex h-9 w-9 items-center justify-center rounded-lg bg-gray-800 text-white dark:bg-gray-50 dark:text-gray-800">
            <x-icon.icon-car />
        </div>
        <span
            class="text-lg font-bold tracking-tight">{{ $app_identity?->app_name ? $app_identity->app_name : 'RentalCar' }}</span>
    </a>

    {{-- SEARCH --}}

    <form action="{{ route('search.customer') }}" method="GET"
        class="hidden sm:flex min-w-0 flex-1 items-center gap-3 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 dark:border-gray-600 dark:bg-gray-700">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
            stroke="currentColor" class="h-5 w-5 shrink-0 text-gray-400">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="m21 21-4.34-4.34m0 0A7.5 7.5 0 1 0 6.05 6.05a7.5 7.5 0 0 0 10.61 10.61Z" />
        </svg>
        <input type="search" name="search" placeholder="Cari kendaraan yang kamu inginkan..."
            class="w-full border-none bg-transparent p-0 text-sm text-gray-800 outline-none placeholder:text-gray-400 focus:ring-0 dark:text-white">
    </form>

    {{-- RIGHT MENU --}}

    <div class="flex shrink-0 items-center gap-2 sm:gap-3">

        {{-- CART --}}

        <a href="{{ route('my-cart.index') }}"
            class="flex h-10 w-10 items-center justify-center rounded-lg text-gray-500 transition hover:bg-gray-200 hover:text-gray-800 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                stroke="currentColor" class="h-5 w-5">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M2.25 3h1.386c.51 0 .955.343 1.086.836L5.25 6.75m0 0h14.25l-1.5 9H7.125L5.25 6.75Zm2.25 12.75a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Zm10.5 0a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3Z" />
            </svg>
        </a>

        {{-- TRANSACTION BAG --}}

        {{-- <a href="{{ route('transaction.index') }}"
            class="flex h-10 w-10 items-center justify-center rounded-lg text-gray-500 transition hover:bg-gray-200 hover:text-gray-800 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white">
            <x-icon.icon-shopping-bag />
        </a> --}}

        {{-- NOTIFICATION --}}

        <a href="{{ route('message.index') }}"
            class="relative flex h-10 w-10 items-center justify-center rounded-lg text-gray-500 transition hover:bg-gray-200 hover:text-gray-800 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                stroke="currentColor" class="h-5 w-5">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9a6 6 0 1 0-12 0v.75a8.967 8.967 0 0 1-2.31 6.022c1.69.62 3.506 1.066 5.454 1.31m5.713 0a24.255 24.255 0 0 1-5.713 0m5.713 0a3 3 0 1 1-5.713 0" />
            </svg>
            @if ($message->count() > 0)
                <span
                    class="absolute right-1 top-1 flex min-h-3 min-w-3 items-center justify-center rounded-full bg-gray-800 px-1 text-[9px] font-semibold leading-none text-gray-50 dark:bg-white dark:text-gray-800">
                    {{ $message->count() }}
                </span>
            @endif
        </a>

        {{-- PROFILE --}}

        <a href="{{ route('profile.show', auth()->id()) }}"
            class="hidden md:flex items-center gap-3 rounded-xl px-2 py-1.5 transition hover:bg-gray-200 dark:hover:bg-gray-600">
            <div
                class="flex h-9 w-9 items-center justify-center overflow-hidden rounded-full border border-gray-800 bg-gray-800 dark:border-white dark:bg-gray-200">
                <img src="{{ auth()->user()->profile ? asset('storage/' . auth()->user()->profile) : asset('images/default-profile.png') }}"
                    alt="Profile" class="h-full w-full object-cover">
            </div>
            <div class="hidden text-left sm:block">
                <p class="text-sm font-semibold text-gray-800 dark:text-white">{{ auth()->user()->name }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-300">{{ auth()->user()->email }}</p>
            </div>
        </a>
    </div>
</nav>

{{-- ANDROID BOTTOM NAVBAR --}}

@if (auth()->user()->mitra_status == 'Verified')
    <nav
        class="fixed bottom-0 left-0 z-50 flex w-full items-center justify-around border-t border-gray-200 bg-white px-2 py-2 dark:border-gray-600 dark:bg-gray-700 md:hidden">

        <a href="{{ route('mitra.dashboard') }}"
            class="{{ request()->routeIs('mitra.*') ? 'text-gray-800 dark:text-white' : 'text-gray-400 dark:text-gray-300' }} flex flex-1 flex-col items-center gap-1 py-1">

            <x-icon.icon-dashboard />
            <span class="text-[10px] font-medium">Dashboard</span>

        </a>

        <a href="{{ route('vehicle.index') }}"
            class="{{ request()->routeIs('vehicle.*') ? 'text-gray-800 dark:text-white' : 'text-gray-400 dark:text-gray-300' }} flex flex-1 flex-col items-center gap-1 py-1">

            <x-icon.icon-car />
            <span class="text-[10px] font-medium">Kendaraan</span>

        </a>

        <a href="{{ route('user-history.index') }}"
            class="{{ request()->routeIs('user-history.*') ? 'text-gray-800 dark:text-white' : 'text-gray-400 dark:text-gray-300' }} flex flex-1 flex-col items-center gap-1 py-1">

            <x-icon.icon-history />
            <span class="text-[10px] font-medium">Riwayat</span>

        </a>

        <a href="{{ route('profile.show', auth()->id()) }}"
            class="{{ request()->routeIs('profile.*') ? 'text-gray-800 dark:text-white' : 'text-gray-400 dark:text-gray-300' }} flex flex-1 flex-col items-center gap-1 py-1">

            <div class="h-6 w-6 overflow-hidden rounded-full">
                <img src="{{ auth()->user()->profile ? asset('storage/' . auth()->user()->profile) : 'images/default-profile.png' }}"
                    alt="" class="h-full w-full object-cover">
            </div>

            <span class="text-[10px] font-medium">Profil</span>

        </a>

    </nav>
@else
    <nav
        class="fixed bottom-0 left-0 z-50 flex w-full items-center justify-around border-t border-gray-200 bg-white px-2 py-2 dark:border-gray-600 dark:bg-gray-700 md:hidden">

        <a href="{{ route('customer.dashboard') }}"
            class="{{ request()->routeIs('customer.*') ? 'text-gray-800 dark:text-white' : 'text-gray-400 dark:text-gray-300' }} flex flex-1 flex-col items-center gap-1 py-1">

            <x-icon.icon-dashboard />
            <span class="text-[10px] font-medium">Dashboard</span>

        </a>

        <a href="{{ route('transaction.index') }}"
            class="{{ request()->routeIs('transaction.*') ? 'text-gray-800 dark:text-white' : 'text-gray-400 dark:text-gray-300' }} flex flex-1 flex-col items-center gap-1 py-1">

            <x-icon.icon-car />
            <span class="text-[10px] font-medium">Kendaraan</span>

        </a>

        <a href="{{ route('user-history.index') }}"
            class="{{ request()->routeIs('user-history.*') ? 'text-gray-800 dark:text-white' : 'text-gray-400 dark:text-gray-300' }} flex flex-1 flex-col items-center gap-1 py-1">

            <x-icon.icon-history />
            <span class="text-[10px] font-medium">Riwayat</span>

        </a>

        <a href="{{ route('profile.show', auth()->id()) }}"
            class="{{ request()->routeIs('profile.*') ? 'text-gray-800 dark:text-white' : 'text-gray-400 dark:text-gray-300' }} flex flex-1 flex-col items-center gap-1 py-1">

            <div class="h-6 w-6 overflow-hidden rounded-full">
                <img src="{{ auth()->user()->profile ? asset('storage/' . auth()->user()->profile) : 'images/default-profile.png' }}"
                    alt="" class="h-full w-full object-cover">
            </div>

            <span class="text-[10px] font-medium">Profil</span>

        </a>

    </nav>
@endif
