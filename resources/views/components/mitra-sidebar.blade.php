<div class="min-h-screen md:flex">

    {{-- DESKTOP SIDEBAR --}}

    <aside
        class="hidden 
        {{-- rounded-r-lg --}}
        overflow-y-auto scrollbar-none
        md:w-48 lg:w-52 shrink-0 flex-col justify-between border-r border-gray-200 bg-white/40 text-gray-800 dark:border-gray-600 dark:bg-gray-700/60 backdrop-blur-md dark:text-gray-50 md:flex">

        {{-- SIDEBAR HEADER --}}

        <section>
            <div class="flex gap-4 h-16 shrink-0 items-center border-b border-gray-200 px-6 dark:border-gray-600">
                <div
                    class="flex h-9 w-9 items-center justify-center rounded-lg bg-gray-800 text-white dark:bg-gray-50 dark:text-gray-800">
                    <x-icon.icon-car />
                </div>
                <span class="text-xl font-bold tracking-tight">
                    RentalCar
                </span>
            </div>

            {{-- SIDEBAR MENU --}}

            <nav class="flex-1 overflow-y-auto scrollbar-thin px-4 py-5">

                {{-- DASHBOARD --}}

                {{-- <div class="mb-6">

                    <p class="mb-2 px-2 text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-300">
                        Dashboard
                    </p>

                    

                </div> --}}

                {{-- OPERASIONAL --}}

                <div class=" flex flex-col gap-2">

                    {{-- <p
                        class="mb-2 px-2 text-xs font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-300">
                        Operasional
                    </p> --}}

                    <a href="{{ route('mitra.dashboard') }}"
                        class="{{ request()->routeIs('mitra.*')
                            ? 'flex items-center gap-3 rounded-lg bg-gray-800 px-3 py-2.5 text-sm font-medium text-white transition duration-200 hover:bg-gray-700 dark:bg-gray-600 dark:hover:bg-gray-500'
                            : 'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition duration-200 hover:bg-gray-200 dark:hover:bg-gray-600' }}">

                        <x-icon.icon-dashboard />

                        <span>Dashboard</span>

                    </a>

                    <a href="{{ route('vehicle.index') }}"
                        class="{{ request()->routeIs('vehicle.*')
                            ? 'flex items-center gap-3 rounded-lg bg-gray-800 px-3 py-2.5 text-sm font-medium text-white transition duration-200 hover:bg-gray-700 dark:bg-gray-600 dark:hover:bg-gray-500'
                            : 'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition duration-200 hover:bg-gray-200 dark:hover:bg-gray-600' }}">

                        <x-icon.icon-car />

                        <span>Kendaraan</span>

                    </a>

                    <a href="{{ route('transaction.index') }}"
                        class="{{ request()->routeIs('transaction.*')
                            ? 'flex items-center gap-3 rounded-lg bg-gray-800 px-3 py-2.5 text-sm font-medium text-white transition duration-200 hover:bg-gray-700 dark:bg-gray-600 dark:hover:bg-gray-500'
                            : 'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition duration-200 hover:bg-gray-200 dark:hover:bg-gray-600' }}">

                        <x-icon.icon-shopping-bag />

                        <span>Transaksi</span>

                    </a>

                    <a href="#"
                        class="mt-1 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition duration-200 hover:bg-gray-200 dark:hover:bg-gray-600">

                        <x-icon.icon-search />

                        <span>Jelajahi</span>

                    </a>

                    <a href="{{ route('user-history.index') }}"
                        class="{{ request()->routeIs('user-history.*')
                            ? 'mt-1 flex items-center gap-3 rounded-lg bg-gray-800 px-3 py-2.5 text-sm font-medium text-white transition duration-200 hover:bg-gray-700 dark:bg-gray-600 dark:hover:bg-gray-500'
                            : 'mt-1 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition duration-200 hover:bg-gray-200 dark:hover:bg-gray-600' }}">

                        <x-icon.icon-history />

                        <span>Riwayat</span>

                    </a>

                    <a href="{{ route('join-pickup-location.index') }}"
                        class="{{ request()->routeIs('join-pickup-location.*')
                            ? 'mt-1 flex items-center gap-3 rounded-lg bg-gray-800 px-3 py-2.5 text-sm font-medium text-white transition duration-200 hover:bg-gray-700 dark:bg-gray-600 dark:hover:bg-gray-500'
                            : 'mt-1 flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition duration-200 hover:bg-gray-200 dark:hover:bg-gray-600' }}">

                        <x-icon.icon-location />

                        <span>Lokasi</span>

                    </a>

                </div>

                {{-- SIDEBAR ADS --}}

                <div
                    class="mt-12 relative mx-1 h-48 overflow-hidden rounded-xl border border-gray-200 dark:border-gray-600">
                    <img src="{{ asset('images/ads.png') }}" alt="Banner"
                        class="absolute inset-0 h-full w-full object-cover">
                    <div class="absolute inset-0 
                    {{-- bg-gradient-to-t from-gray-800/60 via-gray-800/40 to-gray-800/10 --}}
                    ">
                    </div>
                    <div
                        class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-4 p-4">
                        <div class="min-w-0 text-white">
                            {{-- <h2 class="truncate text-base font-semibold sm:text-2xl">Temukan Kendaraanmu</h2>
                            <p class="mt-1 truncate text-xs text-gray-200 sm:text-sm">Pilih kendaraan yang sesuai untuk
                                perjalananmu.</p> --}}
                        </div>
                        <a
                            class="shrink-0 rounded-xl bg-white px-2 py-2 text-xs font-semibold text-gray-800 transition hover:bg-gray-100">
                            Kunjungi
                        </a>
                    </d>
                </div>

            </nav>
        </section>

        {{-- SIDEBAR FOOTER --}}

        <section class="border-t border-gray-200 px-4 py-4 dark:border-gray-600">
            <div class="flex flex-col gap-1">
                <a href="#"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-200 dark:text-gray-100 dark:hover:bg-gray-600">
                    <x-icon.icon-settings />
                    <span>Pengaturan</span>
                </a>
                <a href="#"
                    class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-200 dark:text-gray-100 dark:hover:bg-gray-600">
                    <x-icon.icon-help />
                    <span>Pusat Bantuan</span>
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-200 dark:text-gray-100 dark:hover:bg-gray-600">
                        <x-icon.icon-logout />
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </section>

    </aside>
</div>
