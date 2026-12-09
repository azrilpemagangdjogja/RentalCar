
@extends('layouts.admin')

@section('content')
    <section class="w-full space-y-5">

        {{-- HEADER --}}

        <div class="flex items-center justify-between gap-3">
            <div>
                <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Detail kendaraan</p>
                <h1 class="mt-1 text-xl font-bold text-gray-800 dark:text-white sm:text-2xl">
                    {{ $vehicle->brand }} {{ $vehicle->model }}
                </h1>
            </div>
            <a href="{{ url()->previous() }}"
                class="flex shrink-0 items-center gap-2 rounded-xl border border-gray-200 bg-white px-3.5 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-100 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                </svg>
                Kembali
            </a>
        </div>

        {{-- GALERI KENDARAAN --}}

        <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white p-2 dark:border-gray-600 dark:bg-gray-700">
            <div class="h-52 overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-600 sm:h-72 lg:h-80">
                @if ($vehicle->profile)
                    <img src="{{ asset('storage/' . $vehicle->profile) }}"
                        alt="{{ $vehicle->brand }} {{ $vehicle->model }}"
                        class="h-full w-full object-cover">
                @elseif ($vehicle->vehicleDocument?->front_photo)
                    <img src="{{ asset('storage/' . $vehicle->vehicleDocument->front_photo) }}"
                        alt="{{ $vehicle->brand }} {{ $vehicle->model }}"
                        class="h-full w-full object-cover">
                @else
                    <div class="flex h-full items-center justify-center text-sm text-gray-400 dark:text-gray-300">
                        Foto kendaraan belum tersedia
                    </div>
                @endif
            </div>

            <div class="mt-2 grid grid-cols-4 gap-2">
                @if ($vehicle->vehicleDocument?->front_photo)
                    <div class="aspect-[4/3] overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-600">
                        <img src="{{ asset('storage/' . $vehicle->vehicleDocument->front_photo) }}"
                            alt="Foto depan kendaraan" class="h-full w-full object-cover">
                    </div>
                @endif
                @if ($vehicle->vehicleDocument?->back_photo)
                    <div class="aspect-[4/3] overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-600">
                        <img src="{{ asset('storage/' . $vehicle->vehicleDocument->back_photo) }}"
                            alt="Foto belakang kendaraan" class="h-full w-full object-cover">
                    </div>
                @endif
                @if ($vehicle->vehicleDocument?->left_photo)
                    <div class="aspect-[4/3] overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-600">
                        <img src="{{ asset('storage/' . $vehicle->vehicleDocument->left_photo) }}"
                            alt="Foto sisi kiri kendaraan" class="h-full w-full object-cover">
                    </div>
                @endif
                @if ($vehicle->vehicleDocument?->right_photo)
                    <div class="aspect-[4/3] overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-600">
                        <img src="{{ asset('storage/' . $vehicle->vehicleDocument->right_photo) }}"
                            alt="Foto sisi kanan kendaraan" class="h-full w-full object-cover">
                    </div>
                @endif
            </div>
        </section>

        {{-- DETAIL DAN PEMESANAN --}}

        <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-12">

            {{-- INFORMASI KENDARAAN --}}

            <div class="space-y-5 lg:col-span-8">

                {{-- RINGKASAN KENDARAAN --}}

                {{-- <section class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-700 sm:p-6">
                    <h2 class="mt-4 text-xl font-bold text-gray-800 dark:text-white sm:text-2xl">
                        {{ $vehicle->brand }} {{ $vehicle->model }}
                    </h2>

                    <p class="mt-2 text-sm leading-6 text-gray-500 dark:text-gray-300">
                        {{ $vehicle->description ?: 'Tidak ada deskripsi kendaraan.' }}
                    </p>
                </section> --}}

                {{-- SPESIFIKASI --}}

                <section class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-700 sm:p-6">
                    <h2 class="text-lg font-bold text-gray-800 dark:text-white">Spesifikasi Kendaraan</h2>

                    <div class="mt-4 grid grid-cols-2 gap-x-6 gap-y-4 sm:grid-cols-3">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Warna</p>
                            <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $vehicle->color ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Nomor polisi</p>
                            <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $vehicle->plate_number ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Transmisi</p>
                            <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $vehicle->transmission?->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Bahan bakar</p>
                            <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $vehicle->fuel_type ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Kapasitas mesin</p>
                            <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $vehicle->engine_capacity ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Jumlah kursi</p>
                            <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">{{ $vehicle->seats ?: '-' }} kursi</p>
                        </div>
                    </div>
                </section>

                {{-- LOKASI PICKUP --}}

                @if ($vehicle->pickupLocation)
                    <section class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-600 dark:bg-gray-700">
                        <div class="p-5 sm:p-6">
                            <div class="flex items-start gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-gray-600 dark:bg-gray-600 dark:text-gray-200">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.25 7-11.25a7 7 0 1 0-14 0C5 15.75 12 21 12 21Z" />
                                        <circle cx="12" cy="9.75" r="2.25" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Lokasi pengambilan</p>
                                    <h2 class="mt-1 text-base font-bold text-gray-800 dark:text-white">
                                        {{ $vehicle->pickupLocation->name }}
                                    </h2>
                                    <p class="mt-1 text-sm leading-5 text-gray-500 dark:text-gray-300">
                                        {{ $vehicle->pickupLocation->address ?: 'Alamat belum tersedia.' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="h-44 bg-gray-100 dark:bg-gray-600 sm:h-52">
                            <iframe
                                src="https://www.google.com/maps?q={{ $vehicle->pickupLocation->latitude }},{{ $vehicle->pickupLocation->longitude }}&output=embed"
                                class="h-full w-full border-0" loading="lazy" allowfullscreen>
                            </iframe>
                        </div>
                    </section>
                @endif
            </div>

            {{-- PANEL PEMESANAN --}}

            <aside class="space-y-5 lg:col-span-4">
                <section class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-700 sm:p-6">
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Harga sewa kendaraan</p>
                    <div class="mt-1 flex items-end gap-1">
                        <h2 class="text-2xl font-bold text-gray-800 dark:text-white">
                            Rp{{ number_format($vehicle->price_amount, 0, ',', '.') }}
                        </h2>
                        <span class="pb-1 text-sm text-gray-400">/ hari</span>
                    </div>

                    <div class="mt-5 space-y-3 border-y border-gray-100 py-4 dark:border-gray-600">
                        <div class="flex items-center justify-between gap-3 text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Deposit</span>
                            <span class="font-semibold text-gray-700 dark:text-gray-100">
                                Rp{{ number_format($vehicle->deposit_amount, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between gap-3 text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Tipe kendaraan</span>
                            <span class="font-semibold text-gray-700 dark:text-gray-100">
                                {{ $vehicle->type->name }}
                            </span>
                        </div>
                    </div>

                    <a href="#"
                        class="mt-5 flex w-full items-center justify-center gap-2 rounded-xl bg-gray-800 px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-gray-700 active:scale-[0.98] dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white">
                        Pesan Kendaraan
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </a>
                    <p class="mt-3 text-center text-sm leading-5 text-gray-400 dark:text-gray-500">
                        Periksa kembali detail kendaraan sebelum melanjutkan pemesanan.
                    </p>
                </section>

                {{-- PEMILIK KENDARAAN --}}

                @if ($vehicle->owner && $vehicle->owner_id != $user->id)
                    <section class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-700 sm:p-6">
                        <h2 class="text-lg font-bold text-gray-800 dark:text-white">Pemilik Kendaraan</h2>

                        <div class="mt-4 flex items-center gap-3">
                            <div class="h-12 w-12 shrink-0 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-600">
                                @if ($vehicle->owner->profile)
                                    <img src="{{ asset('storage/' . $vehicle->owner->profile) }}"
                                        alt="{{ $vehicle->owner->name }}" class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full items-center justify-center text-gray-400 dark:text-gray-300">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <p class="truncate text-base font-semibold text-gray-800 dark:text-white">
                                    {{ $vehicle->owner->name }}
                                </p>
                                <p class="mt-1 truncate text-sm text-gray-500 dark:text-gray-400">
                                    {{ $vehicle->owner->email }}
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('profile.show', $vehicle->owner->id) }}"
                            class="mt-4 flex w-full items-center justify-center rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-50 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-600">
                            Lihat Profil Pemilik
                        </a>
                    </section>
                @endif
            </aside>
        </div>

        {{-- REKOMENDASI KENDARAAN --}}

        <section class="border-t border-gray-200 pt-6 dark:border-gray-600">
            <div class="mb-5">
                <h2 class="text-xl font-bold text-gray-800 dark:text-white">Kendaraan Lainnya</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Temukan pilihan kendaraan lainnya untuk perjalananmu.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5 sm:gap-4">
                @forelse ($recommendedVehicles as $item)
                    <a href="{{ route('vehicle.show', $item->id) }}"
                        class="group overflow-hidden rounded-2xl border border-gray-200 bg-white transition hover:border-gray-400 dark:border-gray-600 dark:bg-gray-700 dark:hover:border-gray-400">
                        <div class="relative aspect-[4/3] overflow-hidden bg-gray-100 dark:bg-gray-600">
                            @if ($item->profile)
                                <img src="{{ asset('storage/' . $item->profile) }}"
                                    alt="{{ $item->brand }} {{ $item->model }}"
                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                            @else
                                <div class="flex h-full items-center justify-center text-sm text-gray-400 dark:text-gray-300">
                                    Foto tidak tersedia
                                </div>
                            @endif
                            <span class="absolute left-2 top-2 rounded-lg bg-white/90 px-2 py-1 text-xs font-semibold text-gray-700 backdrop-blur dark:bg-gray-800/90 dark:text-gray-200">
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
                            <div class="mt-3 flex flex-wrap items-baseline justify-between gap-1 border-t border-gray-100 pt-3 dark:border-gray-600">
                                <p class="text-sm font-bold text-gray-800 dark:text-white">
                                    Rp{{ number_format($item->price_amount, 0, ',', '.') }}
                                </p>
                                <span class="text-xs text-gray-400">/ hari</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-white/50 px-5 py-8 text-center dark:border-gray-600 dark:bg-gray-700/30">
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-300">
                            Belum ada rekomendasi kendaraan.
                        </p>
                    </div>
                @endforelse
            </div>
        </section>
    </section>
@endsection
