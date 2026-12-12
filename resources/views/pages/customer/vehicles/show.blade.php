@extends('layouts.admin')

@section('content')
    <section class="w-full space-y-5">

        {{-- HEADER --}}

        <section class="mb-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-gray-800 dark:text-white sm:text-3xl">
                        {{ $vehicle->brand }} {{ $vehicle->model }}
                    </h1>
                    <p class="mt-1 hidden text-sm text-gray-500 dark:text-gray-400 sm:block">
                        {{ $vehicle->description ?: 'Tidak ada deskripsi kendaraan.' }}
                    </p>
                </div>

                <a href="{{ route('customer.dashboard') }}"
                    class="flex w-full items-center justify-center rounded-xl bg-gray-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-gray-700 active:scale-[0.98] dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white sm:w-auto">
                    Kembali
                </a>
            </div>
        </section>


        {{-- DETAIL KENDARAAN --}}


        <div class="grid grid-cols-1 items-stretch gap-4 lg:grid-cols-3">

            {{-- IDENTITAS KENDARAAN --}}

            <section
                class="mb-6 flex h-full flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white/60 dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md">
                <div class="grid grid-cols-2 gap-2 p-2">
                    <div
                        class="col-span-2 row-span-2 h-64 overflow-hidden rounded-2xl border border-gray-100 bg-gray-100 dark:border-gray-600 dark:bg-gray-700/50">
                        @if ($vehicle->profile)
                            <img src="{{ asset('storage/' . $vehicle->profile) }}"
                                alt="{{ $vehicle->brand }} {{ $vehicle->model }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center text-xs text-gray-400 dark:text-gray-500">
                                Tidak tersedia
                            </div>
                        @endif
                    </div>

                    <div
                        class="h-32 overflow-hidden rounded-2xl border border-gray-100 bg-gray-100 dark:border-gray-600 dark:bg-gray-700/50">
                        @if ($vehicle->vehicleDocument?->back_photo)
                            <img src="{{ asset('storage/' . $vehicle->vehicleDocument->back_photo) }}"
                                alt="Bagian belakang kendaraan" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center text-xs text-gray-400 dark:text-gray-500">
                                Tidak tersedia
                            </div>
                        @endif
                    </div>

                    <div
                        class="h-32 overflow-hidden rounded-2xl border border-gray-100 bg-gray-100 dark:border-gray-600 dark:bg-gray-700/50">
                        @if ($vehicle->vehicleDocument?->left_photo)
                            <img src="{{ asset('storage/' . $vehicle->vehicleDocument->left_photo) }}"
                                alt="Sisi kiri kendaraan" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center text-xs text-gray-400 dark:text-gray-500">
                                Tidak tersedia
                            </div>
                        @endif
                    </div>

                    <div
                        class="h-32 overflow-hidden rounded-2xl border border-gray-100 bg-gray-100 dark:border-gray-600 dark:bg-gray-700/50">
                        @if ($vehicle->vehicleDocument?->right_photo)
                            <img src="{{ asset('storage/' . $vehicle->vehicleDocument->right_photo) }}"
                                alt="Sisi kanan kendaraan" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center text-xs text-gray-400 dark:text-gray-500">
                                Tidak tersedia
                            </div>
                        @endif
                    </div>

                    <div
                        class="h-32 overflow-hidden rounded-2xl border border-gray-100 bg-gray-100 dark:border-gray-600 dark:bg-gray-700/50">
                        @if ($vehicle->vehicleDocument?->front_photo)
                            <img src="{{ asset('storage/' . $vehicle->vehicleDocument->front_photo) }}"
                                alt="Bagian depan kendaraan" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center text-xs text-gray-400 dark:text-gray-500">
                                Tidak tersedia
                            </div>
                        @endif
                    </div>
                </div>

                <div class="flex-1 px-5 pb-5 pt-2">
                    {{-- <div class="flex flex-wrap items-center gap-2">
                        <span
                            class="rounded-lg bg-gray-100 px-3 py-1.5 text-sm font-medium text-gray-600 dark:bg-gray-600 dark:text-gray-200">
                            {{ $vehicle->type->name }}
                        </span>
                        <span
                            class="rounded-lg bg-gray-100 px-3 py-1.5 text-sm font-medium text-gray-600 dark:bg-gray-600 dark:text-gray-200">
                            {{ $vehicle->year }}
                        </span>
                    </div> --}}

                    <h2 class="mt-3 text-xl font-bold text-gray-800 dark:text-white">
                        {{ $vehicle->brand }} {{ $vehicle->model }}
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-gray-500 dark:text-gray-300">
                        {{ $vehicle->description ?: 'Tidak ada deskripsi kendaraan.' }}
                    </p>
                </div>
            </section>

            {{-- LOKASI DAN PEMILIK --}}

            <div class="flex h-full flex-col gap-4">

                {{-- PROFIL PEMILIK --}}

                @if ($vehicle->owner && $vehicle->owner_id != $user->id)
                    <section
                        class="rounded-2xl border border-gray-200 bg-white/60 p-5 dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md">
                        <h2 class="text-base font-bold text-gray-800 dark:text-white">
                            Pemilik Kendaraan
                        </h2>

                        <div class="mt-4 flex items-center gap-3">
                            <div class="h-12 w-12 shrink-0 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-600">
                                @if ($vehicle->owner->profile)
                                    <img src="{{ asset('storage/' . $vehicle->owner->profile) }}"
                                        alt="{{ $vehicle->owner->name }}" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full items-center justify-center text-gray-400 dark:text-gray-300">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                            stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-base font-semibold text-gray-800 dark:text-white">
                                    {{ $vehicle->owner->name }}
                                </p>
                                <p class="truncate text-sm text-gray-500 dark:text-gray-400">
                                    {{ $vehicle->owner->email }}
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('profile.show', $vehicle->owner->id) }}"
                            class="mt-4 flex w-full items-center justify-center rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-50 dark:border-gray-500 dark:text-gray-200 dark:hover:bg-gray-600">
                            Lihat Profil Pemilik
                        </a>
                    </section>
                @endif

                {{-- LOKASI PENGAMBILAN --}}

                @if ($vehicle->pickupLocation)
                    <section
                        class="flex flex-1 flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white/60 dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md">
                        <div class="p-5">
                            <h2 class="text-base font-bold text-gray-800 dark:text-white">
                                Lokasi Pengambilan
                            </h2>
                            <p class="mt-2 text-sm font-semibold text-gray-700 dark:text-gray-200">
                                {{ $vehicle->pickupLocation->name }}
                            </p>
                            <p class="mt-1 text-sm leading-5 text-gray-500 dark:text-gray-300">
                                {{ $vehicle->pickupLocation->address ?: 'Alamat belum tersedia.' }}
                            </p>
                        </div>

                        <div class="h-40 flex-1 bg-gray-100 dark:bg-gray-600">
                            <iframe
                                src="https://www.google.com/maps?q={{ $vehicle->pickupLocation->latitude }},{{ $vehicle->pickupLocation->longitude }}&output=embed"
                                class="h-full w-full border-0" loading="lazy" allowfullscreen>
                            </iframe>
                        </div>
                    </section>
                @endif
            </div>

            {{-- SPESIFIKASI DAN PEMBAYARAN --}}

            <div class="flex h-full flex-col gap-4">

                {{-- SPESIFIKASI --}}

                <section
                    class="flex-1 rounded-2xl border border-gray-200 bg-white/60 p-5 dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md">
                    <h2 class="text-base font-bold text-gray-800 dark:text-white">
                        Spesifikasi Kendaraan
                    </h2>

                    <div class="mt-4 grid grid-cols-2 gap-x-4 gap-y-4">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Brand</p>
                            <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $vehicle->brand }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Model</p>
                            <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $vehicle->model }}
                            </p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Warna</p>
                            <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                                {{ $vehicle->color ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Nomor polisi</p>
                            <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                                {{ $vehicle->plate_number ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Transmisi</p>
                            <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                                {{ $vehicle->transmission?->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Bahan bakar</p>
                            <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                                {{ $vehicle->fuel_type ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Kapasitas mesin</p>
                            <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                                {{ $vehicle->engine_capacity ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Jumlah kursi</p>
                            <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                                {{ $vehicle->seats ?: '-' }} kursi</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Tahun</p>
                            <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $vehicle->year }}</p>
                        </div>
                    </div>
                </section>

                {{-- RINCIAN BIAYA --}}

                <section
                    class="rounded-2xl border border-gray-200 bg-white/60 p-5 dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md">
                    <h2 class="text-base font-bold text-gray-800 dark:text-white">
                        Rincian
                    </h2>

                    <div class="mt-4 space-y-3 border-b border-gray-200 pb-4 dark:border-gray-600">
                        <div class="flex items-center justify-between gap-3 text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Harga sewa / hari</span>
                            <span class="font-semibold text-gray-800 dark:text-gray-100">
                                Rp{{ number_format($vehicle->price_amount, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-3 text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Lama Rental</span>
                            <span class="font-semibold text-gray-800 dark:text-gray-100">
                                @foreach ($availableTime as $item)
                                    {{ $item->day }},
                                @endforeach
                                hari
                            </span>
                        </div>
                    </div>

                    {{-- <div class="mt-4 flex items-center justify-between gap-3">
                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">
                            Total awal
                        </span>
                        <span class="text-lg font-bold text-gray-800 dark:text-white">
                            Rp{{ number_format($vehicle->price_amount, 0, ',', '.') }}
                        </span>
                    </div> --}}

                    @if (!$cartCheck && !$transactionCheck)
                        <div class="grid gap-2 grid-cols-4 mt-5">

                            <form action="{{ route('my-cart.add', $vehicle->id) }}" method="POST">
                                @csrf
                                @method('POST')
                                <button type="submit"
                                    class="col-span-1 flex w-full items-center justify-center gap-2 rounded-xl bg-gray-800 px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-gray-700 active:scale-[0.98] dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white">
                                    <x-icon.icon-shopping-cart />
                                </button>
                            </form>

                            <a href="{{ route('transaction.ordering', $vehicle->id) }}"
                                class="col-span-3 flex w-full items-center justify-center gap-2 rounded-xl bg-gray-800 px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-gray-700 active:scale-[0.98] dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white">
                                Pesan Sekarang
                                <x-icon.icon-shopping-bag />
                            </a>
                        </div>
                    @elseif ($cartCheck && !$transactionCheck)
                        <div class="grid gap-2 grid-cols-4 mt-5">
                            <a href="{{ route('transaction.ordering', $vehicle->id) }}"
                                class="col-span-4 flex w-full items-center justify-center gap-2 rounded-xl bg-gray-800 px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-gray-700 active:scale-[0.98] dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white">
                                Pesan Sekarang
                                <x-icon.icon-shopping-bag />
                            </a>
                        </div>
                    @else
                        <div class="grid gap-2 grid-cols-4 mt-5">
                            <a href="{{ route('transaction.ordering', $vehicle->id) }}"
                                class="col-span-4 flex w-full items-center justify-center gap-2 rounded-xl bg-gray-800 px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-gray-700 active:scale-[0.98] dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white">
                                Lihat Pesanan
                                <x-icon.icon-chevron-right />
                            </a>
                        </div>
                    @endif

                </section>
            </div>
        </div>

        {{-- REKOMENDASI KENDARAAN --}}

        <section class=" border-gray-200 pt-2 dark:border-gray-600">
            <div class="mb-5">
                <h2 class="text-xl font-bold text-gray-800 dark:text-white">Kendaraan Lainnya</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Temukan pilihan kendaraan lainnya untuk perjalananmu.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5 sm:gap-4">
                @forelse ($recommendedVehicles as $item)
                    <a href="{{ route('vehicle.show', $item->id) }}"
                        class="group overflow-hidden rounded-2xl border border-gray-200 bg-white/60 transition hover:border-gray-400 dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md dark:hover:border-gray-400">
                        <div class="relative aspect-[4/3] overflow-hidden bg-gray-100 dark:bg-gray-600">
                            @if ($item->profile)
                                <img src="{{ asset('storage/' . $item->profile) }}"
                                    alt="{{ $item->brand }} {{ $item->model }}"
                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                            @else
                                <div
                                    class="flex h-full items-center justify-center text-sm text-gray-400 dark:text-gray-300">
                                    Foto tidak tersedia
                                </div>
                            @endif
                            <span
                                class="absolute left-2 top-2 rounded-lg bg-white/60 px-2 py-1 text-xs font-semibold text-gray-700 backdrop-blur dark:bg-gray-700/50 dark:text-gray-200">
                                {{ $item->type?->name ?? 'Kendaraan' }}
                            </span>
                        </div>
                        <div class="p-3 sm:p-4">
                            <h3 class="truncate text-sm font-bold text-gray-800 dark:text-white">
                                {{ $item->brand }} {{ $item->model }}
                            </h3>
                            <p class="mt-1 truncate text-sm text-gray-500 dark:text-gray-400">
                                {{ $item->pickupLocation?->name ?? 'Lokasi belum tersedia' }}
                            </p>
                            <div
                                class="mt-3 flex flex-wrap items-baseline justify-between gap-1 border-t border-gray-100 pt-3 dark:border-gray-600">
                                <p class="text-sm font-bold text-gray-800 dark:text-white">
                                    Rp{{ number_format($item->price_amount, 0, ',', '.') }}
                                </p>
                                <span class="text-xs text-gray-400">/ hari</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div
                        class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-white/60 px-5 py-8 text-center dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-300">
                            Belum ada rekomendasi kendaraan.
                        </p>
                    </div>
                @endforelse
            </div>
        </section>
    </section>
@endsection
