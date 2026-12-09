@extends('layouts.admin')
@section('content')
    <section class="w-full">

        {{-- HEADER --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <h1 class="truncate text-2xl font-bold tracking-tight text-gray-800 dark:text-white sm:text-3xl">
                    {{ $pickupLocation->name }}
                </h1>
                <p class="mt-1 hidden text-sm text-gray-500 dark:text-gray-400 sm:block">
                    Detail informasi dan kendaraan pada lokasi pengambilan.
                </p>
            </div>
            <a href="{{ route('pickup-location.index') }}"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gray-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-gray-700 dark:bg-white dark:text-gray-800 dark:hover:bg-gray-200 sm:w-auto">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                    stroke="currentColor" class="h-5 w-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m15 18-6-6 6-6" />
                </svg>
                Kembali
            </a>
        </div>

        {{-- LOCATION OVERVIEW --}}
        <div class="mt-8 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-700 sm:p-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                <div
                    class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-gray-500 dark:bg-gray-600 dark:text-gray-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6"
                        stroke="currentColor" class="h-7 w-7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 10.5c0 7.142-7.5 10.5-7.5 10.5s-7.5-3.358-7.5-10.5a7.5 7.5 0 1 1 15 0Z" />
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0">
                            <h2 class="truncate text-lg font-bold text-gray-800 dark:text-white">
                                {{ $pickupLocation->name }}
                            </h2>
                            <p class="mt-1 text-sm leading-6 text-gray-500 dark:text-gray-400">
                                {{ $pickupLocation->address }}
                            </p>
                        </div>
                        <span
                            class="w-fit rounded-full bg-gray-800 px-3 py-1.5 text-xs font-semibold text-white dark:bg-gray-200 dark:text-gray-800">
                            {{ $pickupLocation->status }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- MAIN CONTENT --}}
        <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">

            {{-- LEFT CONTENT --}}
            <div class="space-y-6 lg:col-span-2">

                {{-- STATISTICS --}}
                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-700">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-medium text-gray-400">Kapasitas Maksimum</p>
                                <p class="mt-2 text-2xl font-bold text-gray-800 dark:text-white">
                                    {{ $pickupLocation->max_vehicle }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">kendaraan</p>
                            </div>
                            <div
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-gray-500 dark:bg-gray-600 dark:text-gray-300">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.6" stroke="currentColor" class="h-5 w-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8.25 18.75a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0ZM18.75 18.75a1.5 1.5 0 1 1-3 0 1.5 1.5 0 1 1 3 0ZM3 18.75V9.75l2.25-4.5h13.5L21 9.75v9M3 12h18" />
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-700">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="text-xs font-medium text-gray-400">Kendaraan</p>
                                <p class="mt-2 text-2xl font-bold text-gray-800 dark:text-white">
                                    {{ $pickupLocation->vehicles->count() }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    dari {{ $pickupLocation->max_vehicle }} kapasitas
                                </p>
                            </div>
                            <div
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-gray-500 dark:bg-gray-600 dark:text-gray-300">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.6" stroke="currentColor" class="h-5 w-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8.25 18.75a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0ZM18.75 18.75a1.5 1.5 0 1 1-3 0 1.5 1.5 0 1 1 3 0ZM3 18.75V9.75l2.25-4.5h13.5L21 9.75v9M3 12h18" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- LOCATION INFORMATION --}}
                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-600 dark:bg-gray-700">
                    <div class="border-b border-gray-200 p-5 dark:border-gray-600 sm:p-6">
                        <h2 class="text-base font-semibold text-gray-800 dark:text-white">Informasi Lokasi</h2>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Informasi lengkap lokasi pengambilan.
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-x-6 gap-y-5 p-5 sm:p-6">
                        <div>
                            <p class="text-xs font-medium text-gray-400">Nama Lokasi</p>
                            <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-white">
                                {{ $pickupLocation->name }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-400">Kapasitas</p>
                            <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-white">
                                {{ $pickupLocation->max_vehicle }} kendaraan
                            </p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-400">Latitude</p>
                            <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white">
                                {{ $pickupLocation->latitude }}
                            </p>
                        </div>
                        <div>
                            <p class="text-xs font-medium text-gray-400">Longitude</p>
                            <p class="mt-1 text-sm font-medium text-gray-800 dark:text-white">
                                {{ $pickupLocation->longitude }}
                            </p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-xs font-medium text-gray-400">Alamat</p>
                            <p class="mt-1 text-sm leading-6 text-gray-800 dark:text-gray-200">
                                {{ $pickupLocation->address }}
                            </p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-xs font-medium text-gray-400">Deskripsi</p>
                            <p class="mt-1 text-sm leading-6 text-gray-600 dark:text-gray-300">
                                {{ $pickupLocation->description ?: 'Belum ada deskripsi untuk lokasi ini.' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- VEHICLES --}}
                <div
                    class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-600 dark:bg-gray-700">
                    <div class="border-b border-gray-200 p-5 dark:border-gray-600 sm:p-6">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 class="text-base font-semibold text-gray-800 dark:text-white">Kendaraan</h2>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    Daftar kendaraan yang ditempatkan pada lokasi ini.
                                </p>
                            </div>
                            <span
                                class="w-fit rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-600 dark:bg-gray-600 dark:text-gray-200">
                                {{ $pickupLocation->vehicles->count() }} kendaraan
                            </span>
                        </div>
                    </div>

                    {{-- DESKTOP TABLE --}}
                    <div class="hidden overflow-x-auto lg:block">
                        <table class="w-full text-left text-sm">
                            <thead
                                class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500 dark:border-gray-600 dark:bg-gray-600 dark:text-gray-300">
                                <tr>
                                    <th class="px-5 py-4 font-semibold">Kendaraan</th>
                                    <th class="px-5 py-4 font-semibold">Pemilik</th>
                                    <th class="px-5 py-4 font-semibold">Kategori</th>
                                    <th class="px-5 py-4 font-semibold">Tahun</th>
                                    <th class="px-5 py-4 font-semibold">Status</th>
                                    <th class="px-5 py-4 text-right font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-600">
                                @forelse ($pickupLocation->vehicles as $vehicle)
                                    <tr class="transition hover:bg-gray-50 dark:hover:bg-gray-600/50">
                                        {{-- VEHICLE --}}
                                        <td class="px-5 py-4">
                                            <div class="flex min-w-0 items-center gap-3">
                                                <div
                                                    class="h-11 w-14 shrink-0 overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-600">
                                                    @if ($vehicle->profile)
                                                        <img src="{{ asset('storage/' . $vehicle->profile) }}"
                                                            alt="{{ $vehicle->brand }} {{ $vehicle->model }}"
                                                            class="h-full w-full object-cover">
                                                    @else
                                                        <div
                                                            class="flex h-full w-full items-center justify-center text-gray-400">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.6"
                                                                stroke="currentColor" class="h-5 w-5">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M3.75 13.5h16.5M5.25 13.5l1.5-5.25A2.25 2.25 0 0 1 8.918 6.75h6.164a2.25 2.25 0 0 1 2.168 1.5l1.5 5.25M5.25 13.5v4.5m13.5-4.5v4.5" />
                                                            </svg>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="truncate font-semibold text-gray-800 dark:text-white">
                                                        {{ $vehicle->brand }} {{ $vehicle->model }}
                                                    </p>
                                                    <p class="mt-1 truncate text-xs text-gray-400">
                                                        {{ $vehicle->plate_number }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- OWNER --}}
                                        <td class="px-5 py-4">
                                            <div class="flex min-w-0 items-center gap-2">
                                                <div
                                                    class="h-9 w-9 shrink-0 overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-600">
                                                    @if ($vehicle->owner->profile ?? false)
                                                        <img src="{{ asset('storage/' . $vehicle->owner->profile) }}"
                                                            alt="{{ $vehicle->owner->name }}"
                                                            class="h-full w-full object-cover">
                                                    @else
                                                        <div
                                                            class="flex h-full w-full items-center justify-center text-gray-400">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.8"
                                                                stroke="currentColor" class="h-5 w-5">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0M4.5 20.25a7.5 7.5 0 0 1 15 0" />
                                                            </svg>
                                                        </div>
                                                    @endif
                                                </div>
                                                <p class="truncate font-medium text-gray-700 dark:text-gray-200">
                                                    {{ $vehicle->owner->name ?? '-' }}
                                                </p>
                                            </div>
                                        </td>

                                        {{-- CATEGORY --}}
                                        <td class="px-5 py-4">
                                            <span
                                                class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600 dark:bg-gray-600 dark:text-gray-300">
                                                {{ $vehicle->type->name ?? '-' }}
                                            </span>
                                        </td>

                                        {{-- YEAR --}}
                                        <td class="whitespace-nowrap px-5 py-4 text-gray-600 dark:text-gray-300">
                                            {{ $vehicle->year }}
                                        </td>

                                        {{-- STATUS --}}
                                        <td class="px-5 py-4">
                                            <span
                                                class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600 dark:bg-gray-600 dark:text-gray-300">
                                                {{ $vehicle->status }}
                                            </span>
                                        </td>

                                        {{-- ACTION --}}
                                        <td class="px-5 py-4">
                                            <div class="flex justify-end">
                                                <a href="{{ route('vehicle.show', $vehicle->id) }}"
                                                    class="rounded-lg p-2 text-gray-500 transition hover:bg-gray-100 hover:text-gray-800 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white"
                                                    title="Lihat Detail">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"
                                                        class="h-5 w-5">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M2.25 12s3.5-6 9.75-6 9.75 6 9.75 6-3.5 6-9.75 6-9.75-6-9.75-6Z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                    </svg>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-16 text-center">
                                            <p class="font-semibold text-gray-700 dark:text-gray-200">
                                                Belum ada kendaraan
                                            </p>
                                            <p class="mt-1 text-xs text-gray-400">
                                                Belum ada kendaraan yang ditempatkan pada lokasi ini.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- TABLET AND MOBILE CARDS --}}
                    <div class="space-y-3 p-4 lg:hidden">
                        @forelse ($pickupLocation->vehicles as $vehicle)
                            <article class="rounded-2xl border border-gray-200 p-4 dark:border-gray-600">
                                {{-- VEHICLE --}}
                                <div class="flex min-w-0 items-center gap-3">
                                    <div
                                        class="h-14 w-20 shrink-0 overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-600">
                                        @if ($vehicle->profile)
                                            <img src="{{ asset('storage/' . $vehicle->profile) }}"
                                                alt="{{ $vehicle->brand }} {{ $vehicle->model }}"
                                                class="h-full w-full object-cover">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center text-gray-400">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"
                                                    class="h-6 w-6">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M3.75 13.5h16.5M5.25 13.5l1.5-5.25A2.25 2.25 0 0 1 8.918 6.75h6.164a2.25 2.25 0 0 1 2.168 1.5l1.5 5.25M5.25 13.5v4.5m13.5-4.5v4.5" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate font-semibold text-gray-800 dark:text-white">
                                            {{ $vehicle->brand }} {{ $vehicle->model }}
                                        </p>
                                        <p class="mt-1 truncate text-xs text-gray-400">
                                            {{ $vehicle->plate_number }}
                                        </p>
                                    </div>
                                    <span
                                        class="shrink-0 rounded-full bg-gray-100 px-2.5 py-1 text-[10px] font-semibold text-gray-600 dark:bg-gray-600 dark:text-gray-300">
                                        {{ $vehicle->status }}
                                    </span>
                                </div>

                                {{-- SUMMARY --}}
                                <div
                                    class="mt-4 grid grid-cols-2 gap-3 border-t border-gray-200 pt-3 dark:border-gray-600">
                                    <div class="min-w-0">
                                        <p class="text-xs text-gray-400">Pemilik</p>
                                        <div class="mt-1 flex min-w-0 items-center gap-2">
                                            <div
                                                class="h-7 w-7 shrink-0 overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-600">
                                                @if ($vehicle->owner->profile ?? false)
                                                    <img src="{{ asset('storage/' . $vehicle->owner->profile) }}"
                                                        alt="{{ $vehicle->owner->name }}"
                                                        class="h-full w-full object-cover">
                                                @else
                                                    <div
                                                        class="flex h-full w-full items-center justify-center text-gray-400">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"
                                                            class="h-4 w-4">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0M4.5 20.25a7.5 7.5 0 0 1 15 0" />
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>
                                            <p class="truncate text-sm font-semibold text-gray-700 dark:text-gray-200">
                                                {{ $vehicle->owner->name ?? '-' }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs text-gray-400">Kategori</p>
                                        <p class="mt-1 truncate text-sm font-medium text-gray-700 dark:text-gray-200">
                                            {{ $vehicle->type->name ?? '-' }}
                                        </p>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs text-gray-400">Tahun</p>
                                        <p class="mt-1 text-sm font-medium text-gray-700 dark:text-gray-200">
                                            {{ $vehicle->year }}
                                        </p>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs text-gray-400">Transmisi</p>
                                        <p class="mt-1 truncate text-sm font-medium text-gray-700 dark:text-gray-200">
                                            {{ $vehicle->transmission->name ?? '-' }}
                                        </p>
                                    </div>
                                </div>

                                {{-- ACTION --}}
                                <div class="mt-4 border-t border-gray-200 pt-3 dark:border-gray-600">
                                    <a href="{{ route('vehicle.show', $vehicle->id) }}"
                                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-gray-100 px-3 py-2.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-200 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500">
                                        Lihat Detail
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                                        </svg>
                                    </a>
                                </div>
                            </article>
                        @empty
                            <div class="rounded-2xl border border-gray-200 px-6 py-12 text-center dark:border-gray-600">
                                <div
                                    class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100 text-gray-400 dark:bg-gray-600 dark:text-gray-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.6" stroke="currentColor" class="h-6 w-6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M8.25 18.75a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0ZM18.75 18.75a1.5 1.5 0 1 1-3 0 1.5 1.5 0 1 1 3 0ZM3 18.75V9.75l2.25-4.5h13.5L21 9.75v9M3 12h18" />
                                    </svg>
                                </div>
                                <p class="mt-3 text-sm font-semibold text-gray-700 dark:text-gray-200">
                                    Belum ada kendaraan
                                </p>
                                <p class="mt-1 text-xs text-gray-400">
                                    Belum ada kendaraan yang ditempatkan pada lokasi ini.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- RIGHT SIDEBAR --}}
            <div class="space-y-6">

                {{-- LOCATION STATUS --}}
                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-600 dark:bg-gray-700">
                    <div class="border-b border-gray-200 p-5 dark:border-gray-600">
                        <h2 class="text-base font-semibold text-gray-800 dark:text-white">
                            Status Pickup Location
                        </h2>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            Atur ketersediaan lokasi untuk digunakan.
                        </p>
                    </div>
                    <div class="p-5">
                        <div class="mb-4 flex items-center justify-between gap-4">
                            <span class="text-sm text-gray-500 dark:text-gray-400">Status saat ini</span>
                            <span
                                class="inline-flex items-center gap-1.5 rounded-full bg-gray-800 px-2.5 py-1 text-[10px] font-semibold text-white dark:bg-gray-200 dark:text-gray-800">
                                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                {{ $pickupLocation->status }}
                            </span>
                        </div>

                        @if ($pickupLocation->status === 'Active')
                            <form action="{{ route('pickup-location.status', $pickupLocation->id) }}" method="POST"
                                onsubmit="return confirm('Nonaktifkan lokasi {{ $pickupLocation->name }}?')">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="Inactive">
                                <button type="submit"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-gray-100 px-4 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-200 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 9V5.25a3.75 3.75 0 0 0-7.5 0V9m-3 0h13.5v9.75A2.25 2.25 0 0 1 16.5 21h-9a2.25 2.25 0 0 1-2.25-2.25V9Z" />
                                    </svg>
                                    Nonaktifkan Lokasi
                                </button>
                            </form>
                        @else
                            <form action="{{ route('pickup-location.status', $pickupLocation->id) }}" method="POST"
                                onsubmit="return confirm('Aktifkan lokasi {{ $pickupLocation->name }}?')">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="Active">
                                <button type="submit"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-gray-800 px-4 py-3 text-sm font-semibold text-white transition hover:bg-gray-700 dark:bg-white dark:text-gray-800 dark:hover:bg-gray-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4.5 4.5L19 7" />
                                    </svg>
                                    Aktifkan Lokasi
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                {{-- QUICK ACTION --}}
                @if ($user->role == 'Superadmin' || $user->role == 'Admin')
                    <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-600 dark:bg-gray-700">
                        <div class="border-b border-gray-200 p-5 dark:border-gray-600">
                            <h2 class="text-base font-semibold text-gray-800 dark:text-white">
                                Aksi Pickup Location
                            </h2>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Kelola informasi dan kapasitas lokasi.
                            </p>
                        </div>
                        <div class="space-y-1 p-4">
                            {{-- MANAGE LOCATION --}}
                            <a href="{{ route('pickup-location.manage', $pickupLocation->id) }}"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-gray-700 transition hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-600">
                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-gray-500 dark:bg-gray-600 dark:text-gray-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v12m-6-6h12M4.5 4.5h15v15h-15v-15Z" />
                                    </svg>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block">Kelola Lokasi</span>
                                    <span class="mt-0.5 block text-xs font-normal text-gray-400">
                                        Kapasitas, alamat, dan koordinat.
                                    </span>
                                </span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.8" stroke="currentColor" class="h-4 w-4 text-gray-400">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7" />
                                </svg>
                            </a>

                            {{-- EDIT PROFILE --}}
                            <a href="{{ route('pickup-location.profile', $pickupLocation->id) }}"
                                class="flex w-full items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-gray-700 transition hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-600">
                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-gray-500 dark:bg-gray-600 dark:text-gray-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m16.862 4.487 1.888 1.888M8.25 13.5l8.612-8.613a1.5 1.5 0 0 1 2.121 2.121L10.371 15.62l-3 .75.879-2.871Z" />
                                    </svg>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block">Edit Profil</span>
                                    <span class="mt-0.5 block text-xs font-normal text-gray-400">
                                        Nama, deskripsi, dan hapus lokasi.
                                    </span>
                                </span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.8" stroke="currentColor" class="h-4 w-4 text-gray-400">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m9 5 7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @endif

                {{-- SYSTEM INFORMATION --}}
                <div class="rounded-2xl border border-gray-200 bg-gray-50 p-5 dark:border-gray-600 dark:bg-gray-800">
                    <div class="flex gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                            stroke="currentColor" class="h-5 w-5 shrink-0 text-gray-400">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M11.25 11.25h1.5v4.5h-1.5v-4.5Zm0-3h1.5v1.5h-1.5v-1.5Z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Z" />
                        </svg>
                        <div>
                            <p class="text-xs font-semibold text-gray-600 dark:text-gray-300">
                                Informasi Sistem
                            </p>
                            <p class="mt-1 text-xs leading-5 text-gray-500 dark:text-gray-400">
                                Pickup location yang dinonaktifkan tidak dapat digunakan sebagai lokasi kendaraan yang
                                tersedia untuk disewa.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
