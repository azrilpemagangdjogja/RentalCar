@extends('layouts.admin')

@section('content')

    <div class="w-full space-y-4">

        <form action="{{ route('search.customer') }}" method="GET" class=" sm:hidden">
            <div class="relative">
                <div
                    class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-gray-500 dark:text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-4.35-4.35m1.35-5.4a6.75 6.75 0 1 1-13.5 0 6.75 6.75 0 0 1 13.5 0Z" />
                    </svg>
                </div>
                <input type="search" name="search" value="{{ request('search') }}"
                    placeholder="Cari merek, model, atau tipe kendaraan..."
                    class="w-full rounded-2xl border border-gray-100 bg-white py-4 pl-6 sm:pl-12 pr-28 text-sm text-gray-800 outline-none transition placeholder:text-gray-500 focus:border-gray-500 focus:ring-2 focus:ring-gray-800/10 dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md dark:text-white dark:placeholder:text-gray-400 dark:focus:border-gray-300 dark:focus:ring-white/10">
                <button type="submit"
                    class="absolute right-2 top-2 rounded-xl bg-gray-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-gray-700 dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white">Cari</button>
            </div>
        </form>
        <div class="grid grid-cols-1 sm:grid-cols-4">

            {{-- Banner Utama --}}

            <div class="relative h-32 w-full overflow-hidden rounded-2xl sm:col-span-2 sm:h-64 sm:mt-2">
                <img src="{{ asset('images/mitra-default.png') }}" alt="Banner"
                    class="absolute inset-0 h-full w-full object-cover dark:hidden">
                <img src="{{ asset('images/dark.png') }}" alt="Banner"
                    class="absolute inset-0 h-full w-full object-cover hidden dark:block">
                <div class="absolute inset-0 bg-gradient-to-t from-gray-800/80 via-transparent to-transparent"></div>
                <div
                    class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-4 p-4 sm:p-6">
                    <div class="min-w-0 text-white">
                        <h2 class="sm:truncate text-base font-semibold sm:text-2xl">Temukan Kendaraanmu</h2>
                        <p class="mt-1 hidden sm:block sm:whitespace-normal text-xs text-gray-200 sm:text-sm">Pilih kendaraan yang sesuai untuk
                            perjalananmu, nikmati kemudahan penyewaan kendaraan di RentalCar.</p>
                    </div>
                    <a href="{{ route('search.customer') }}"
                        class="shrink-0 rounded-xl bg-white px-3 py-2 text-xs font-semibold text-gray-800 transition hover:bg-gray-100 sm:px-4 sm:py-2.5 sm:text-sm">
                        Kunjungi
                    </a>
                </div>
            </div>

            {{-- Menu Promosi --}}

            <div class="hidden sm:grid sm:col-span-2 sm:ml-4 sm:mt-2 sm:grid-cols-2 sm:gap-3">

                {{-- Promosi 1: Transaksi Mudah --}}

                <div class="relative min-h-0 overflow-hidden rounded-2xl bg-gray-700 bg-cover bg-center p-4"
                    style="background-image: url('{{ asset('images/login-background.png') }}');">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-800/80 via-transparent to-transparent">{{--  --}}</div>
                    <div class="relative z-10 flex h-full flex-col justify-end text-white">
                        <h3 class="text-sm font-semibold">Transaksi Mudah</h3>
                        <p class="mt-1 text-xs text-gray-200">Kelola proses penyewaan kendaraan dengan praktis.</p>
                    </div>
                </div>

                {{-- Promosi 2: Pilihan Kendaraan --}}

                <div class="relative min-h-0 overflow-hidden rounded-2xl bg-gray-700 bg-cover bg-center p-4"
                    style="background-image: url('{{ asset('images/register-background.png') }}');">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-800/80 via-transparent to-transparent">{{--  --}}</div>
                    <div class="relative z-10 flex h-full flex-col justify-end text-white">
                        <h3 class="text-sm font-semibold">Pilihan Kendaraan</h3>
                        <p class="mt-1 text-xs text-gray-200">Temukan kendaraan sesuai kebutuhan perjalananmu.</p>
                    </div>
                </div>

                {{-- Promosi 3: Lokasi Pickup --}}

                <div class="relative min-h-0 overflow-hidden rounded-2xl bg-gray-700 bg-cover bg-center p-4"
                    style="background-image: url('{{ asset('images/dark.png') }}');">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-800/80 via-transparent to-transparent">{{--  --}}</div>
                    <div class="relative z-10 flex h-full flex-col justify-end text-white">
                        <h3 class="text-sm font-semibold">Lokasi Pickup</h3>
                        <p class="mt-1 text-xs text-gray-200">Serah terima kendaraan di lokasi yang ditentukan.</p>
                    </div>
                </div>

                {{-- Promosi 4: Pembayaran Aman --}}

                <div class="relative min-h-0 overflow-hidden rounded-2xl bg-gray-700 bg-cover bg-center p-4"
                    style="background-image: url('{{ asset('images/mitra-default.png') }}');">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-800/80 via-transparent to-transparent">{{--  --}}</div>
                    <div class="relative z-10 flex h-full flex-col justify-end text-white">
                        <h3 class="text-sm font-semibold">Pembayaran Aman</h3>
                        <p class="mt-1 text-xs text-gray-200">Pembayaran melalui sistem RentalCar.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- QUICK NAVIGATION --}}

        <div class="grid grid-cols-4 gap-2 sm:grid-cols-4 sm:gap-3">
            <a href="{{ route('transaction.index') }}"
                class="flex flex-col h-14 items-center justify-center sm:flex-row sm:justify-start gap-1 sm:gap-3 rounded-xl border border-gray-50 dark:border-gray-600 bg-white/50 px-3 transition hover:border-gray-200 dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md dark:hover:bg-gray-600 sm:h-16 sm:px-4">
                <svg class="h-5 w-5 shrink-0 text-gray-600 dark:text-gray-200" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8 7h12M8 12h12M8 17h12M4 7h.01M4 12h.01M4 17h.01" />
                </svg>
                <span class="text-xs sm:text-sm font-semibold text-gray-700 dark:text-gray-100">Transaksi</span>
            </a>
            <a href="{{ route('user-history.index') }}"
                class="flex flex-col h-14 items-center justify-center sm:flex-row sm:justify-start gap-1 sm:gap-3 rounded-xl border border-gray-50 dark:border-gray-600 bg-white/50 px-3 transition hover:border-gray-200 dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md dark:hover:bg-gray-600 sm:h-16 sm:px-4">
                <svg class="h-5 w-5 shrink-0 text-gray-600 dark:text-gray-200" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 8v4l3 2m6-2a9 9 0 1 1-2.64-6.36M21 3v6h-6" />
                </svg>
                <span class="text-xs sm:text-sm font-semibold text-gray-700 dark:text-gray-100">Riwayat</span>
            </a>
            <a href="#"
                class="flex flex-col h-14 items-center justify-center sm:flex-row sm:justify-start gap-1 sm:gap-3 rounded-xl border border-gray-50 dark:border-gray-600 bg-white/50 px-3 transition hover:border-gray-200 dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md dark:hover:bg-gray-600 sm:h-16 sm:px-4">
                <svg class="h-5 w-5 shrink-0 text-gray-600 dark:text-gray-200" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 14l2 2 4-4m5-1a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z" />
                </svg>
                <span class="text-xs sm:text-sm font-semibold text-gray-700 dark:text-gray-100">Refund</span>
            </a>
            <a href="#"
                class="flex flex-col h-14 items-center justify-center sm:flex-row sm:justify-start gap-1 sm:gap-3 rounded-xl border border-gray-50 dark:border-gray-600 bg-white/50 px-3 transition hover:border-gray-200 dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md dark:hover:bg-gray-600 sm:h-16 sm:px-4">
                <svg class="h-5 w-5 shrink-0 text-gray-600 dark:text-gray-200" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8 10h8m-8 4h5m-9 6 2.5-3H18a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v11Z" />
                </svg>
                <span class="text-xs sm:text-sm font-semibold text-gray-700 dark:text-gray-100">Bantuan</span>
            </a>
        </div>

        {{-- RECOMMENDATIONS --}}

        <section>
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-gray-800 dark:text-gray-50 sm:text-lg">Rekomendasi Kendaraan</h2>
                    <p class="hidden sm:block mt-1 text-xs text-gray-500 dark:text-gray-400">Pilihan kendaraan yang mungkin
                        cocok untukmu
                    </p>
                </div>
                <a href="{{ route('vehicles.index') }}"
                    class="text-xs font-semibold text-gray-600 hover:text-gray-800 dark:text-gray-300 dark:hover:text-white">Lihat
                    semua</a>
            </div>
            @if ($recommendedVehicles->isNotEmpty())
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-4 xl:grid-cols-5">
                    @foreach ($recommendedVehicles as $vehicle)
                        <a href="{{ route('vehicles.show', $vehicle) }}"
                            class="group overflow-hidden rounded-2xl border border-gray-50 bg-white/60 transition hover:border-gray-200 dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md dark:hover:border-gray-400">

                            {{-- VEHICLE IMAGE --}}

                            <div class="aspect-[4/3] overflow-hidden bg-gray-100 dark:bg-gray-600">
                                @if ($vehicle->profile)
                                    <img src="{{ Storage::url($vehicle->profile) }}"
                                        alt="{{ $vehicle->brand }} {{ $vehicle->model }}"
                                        class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                @else
                                    <div class="flex h-full items-center justify-center text-xs text-gray-400">Tidak ada
                                        gambar</div>
                                @endif
                            </div>

                            {{-- VEHICLE INFORMATION --}}

                            <div class="p-3 sm:p-4">
                                <h3 class="truncate text-sm font-semibold text-gray-800 dark:text-gray-50">
                                    {{ $vehicle->brand }} {{ $vehicle->model }}</h3>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $vehicle->seats }} Kursi</p>
                                <p class="mt-3 text-sm font-bold text-gray-800 dark:text-gray-50">
                                    Rp{{ number_format($vehicle->price_amount, 0, ',', '.') }} <span
                                        class="text-[10px] font-normal text-gray-400">/hari</span></p>
                                <p class="mt-1 truncate text-xs text-gray-500 dark:text-gray-400">
                                    {{ $vehicle->pickupLocation?->name ?? 'Lokasi tidak tersedia' }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div
                    class="rounded-2xl border border-gray-50 bg-white/60 px-4 py-10 text-center dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada rekomendasi kendaraan.</p>
                </div>
            @endif
        </section>

        {{-- AREAS --}}

        <section>
            <div class="mb-4">
                <h2 class="text-sm font-bold text-gray-800 dark:text-gray-50 sm:text-lg">Jelajahi Daerah</h2>
                <p class="hidden sm:block mt-1 text-xs text-gray-500 dark:text-gray-400">Temukan kendaraan berdasarkan
                    lokasi</p>
            </div>
            @if ($areas->isNotEmpty())
                <div class="flex gap-3 overflow-x-auto pb-2">
                    @foreach ($areas as $area)
                        <a href="{{ route('vehicles.index', ['area' => $area->name]) }}"
                            class="shrink-0 rounded-xl border border-gray-50 bg-white/60 px-5 py-3 text-sm font-medium text-gray-700 transition hover:border-gray-400 dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md dark:text-gray-200 dark:hover:border-gray-400">
                            {{ $area->name }}
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada daerah yang tersedia.</p>
            @endif
        </section>

        {{-- OTHER VEHICLES --}}

        <section>
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-gray-800 dark:text-gray-50 sm:text-lg">Kendaraan Lainnya</h2>
                    <p class="hidden sm:block mt-1 text-xs text-gray-500 dark:text-gray-400">Pilihan kendaraan lainnya
                        untuk perjalananmu
                    </p>
                </div>
                <a href="{{ route('vehicles.index') }}"
                    class="text-xs font-semibold text-gray-600 hover:text-gray-800 dark:text-gray-300 dark:hover:text-white">Lihat
                    semua</a>
            </div>
            @if ($otherVehicles->isNotEmpty())
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-4 xl:grid-cols-5">
                    @foreach ($otherVehicles as $vehicle)
                        <a href="{{ route('vehicles.show', $vehicle) }}"
                            class="group overflow-hidden rounded-2xl border border-gray-50 bg-white/60 transition hover:border-gray-200 dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md dark:hover:border-gray-400">

                            {{-- VEHICLE IMAGE --}}

                            <div class="aspect-[4/3] overflow-hidden bg-gray-100 dark:bg-gray-600">
                                @if ($vehicle->profile)
                                    <img src="{{ Storage::url($vehicle->profile) }}"
                                        alt="{{ $vehicle->brand }} {{ $vehicle->model }}"
                                        class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                @else
                                    <div class="flex h-full items-center justify-center text-xs text-gray-400">Tidak ada
                                        gambar</div>
                                @endif
                            </div>

                            {{-- VEHICLE INFORMATION --}}

                            <div class="p-3 sm:p-4">
                                <h3 class="truncate text-sm font-semibold text-gray-800 dark:text-gray-50">
                                    {{ $vehicle->brand }} {{ $vehicle->model }}</h3>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $vehicle->seats }} Kursi</p>
                                <p class="mt-3 text-sm font-bold text-gray-800 dark:text-gray-50">
                                    Rp{{ number_format($vehicle->price_amount, 0, ',', '.') }} <span
                                        class="text-[10px] font-normal text-gray-400">/hari</span></p>
                                <p class="mt-1 truncate text-xs text-gray-500 dark:text-gray-400">
                                    {{ $vehicle->pickupLocation?->name ?? 'Lokasi tidak tersedia' }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div
                    class="rounded-2xl border border-gray-50 bg-white/60 px-4 py-10 text-center dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada kendaraan lainnya.</p>
                </div>
            @endif
        </section>

        {{-- ALL VEHICLES --}}

        <section>
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-gray-800 dark:text-gray-50 sm:text-lg">Semua Kendaraan</h2>
                    <p class="hidden sm:block mt-1 text-xs text-gray-500 dark:text-gray-400">Jelajahi seluruh kendaraan
                        yang tersedia</p>
                </div>
                <a href="{{ route('vehicles.index') }}"
                    class="text-xs font-semibold text-gray-600 hover:text-gray-800 dark:text-gray-300 dark:hover:text-white">Lihat
                    semua</a>
            </div>
            @if ($vehicles->isNotEmpty())
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-4 xl:grid-cols-5">
                    @foreach ($vehicles as $vehicle)
                        <a href="{{ route('vehicles.show', $vehicle) }}"
                            class="group overflow-hidden rounded-2xl border border-gray-50 bg-white/60 transition hover:border-gray-200 dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md dark:hover:border-gray-400">

                            {{-- VEHICLE IMAGE --}}

                            <div class="aspect-[4/3] overflow-hidden bg-gray-100 dark:bg-gray-600">
                                @if ($vehicle->profile)
                                    <img src="{{ Storage::url($vehicle->profile) }}"
                                        alt="{{ $vehicle->brand }} {{ $vehicle->model }}"
                                        class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                @else
                                    <div class="flex h-full items-center justify-center text-xs text-gray-400">Tidak ada
                                        gambar</div>
                                @endif
                            </div>

                            {{-- VEHICLE INFORMATION --}}

                            <div class="p-3 sm:p-4">
                                <h3 class="truncate text-sm font-semibold text-gray-800 dark:text-gray-50">
                                    {{ $vehicle->brand }} {{ $vehicle->model }}</h3>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $vehicle->seats }} Kursi</p>
                                <p class="mt-3 text-sm font-bold text-gray-800 dark:text-gray-50">
                                    Rp{{ number_format($vehicle->price_amount, 0, ',', '.') }} <span
                                        class="text-[10px] font-normal text-gray-400">/hari</span></p>
                                <p class="mt-1 truncate text-xs text-gray-500 dark:text-gray-400">
                                    {{ $vehicle->pickupLocation?->name ?? 'Lokasi tidak tersedia' }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div
                    class="rounded-2xl border border-gray-50 bg-white/60 px-4 py-10 text-center dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada kendaraan yang tersedia.</p>
                </div>
            @endif
        </section>
    </div>
@endsection
