@extends('layouts.admin')

@section('content')
    
    {{-- HEADER --}}
    <section class="mb-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                {{-- <div class="mb-2 hidden md:flex items-center gap-2 text-sm text-gray-400 dark:text-gray-400"> <a
                        href="{{ route('join-pickup-location.show', $pickupLocations->id) }}"
                        class="transition hover:text-gray-700 dark:hover:text-gray-200">
                        Lokasi Pengambilan </a> <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="1.8" stroke="currentColor" class="h-4 w-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9 18 6-6-6-6" />
                    </svg> <span class="truncate">{{ $pickupLocations->name }}</span> </div> --}}
                <h1 class="text-2xl font-bold tracking-tight text-gray-800 dark:text-white sm:text-3xl">
                    Kendaraan Anda </h1>
                <p class="mt-1 max-w-2xl text-sm text-gray-500 dark:text-gray-400">
                    Kelola kendaraan milik Anda yang dititipkan di <span
                        class="font-medium text-gray-700 dark:text-gray-200">{{ $pickupLocations->name }}</span>. </p>
            </div>
            <a href="{{ url()->previous() }}"
                class="hidden md:inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gray-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-gray-700 dark:bg-white dark:text-gray-800 dark:hover:bg-gray-200 sm:w-auto">
                {{-- <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                    stroke="currentColor" class="h-5 w-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg> --}}
                Kembali
            </a>
        </div>
    </section>


    {{-- PICKUP LOCATION INFO --}}

    <section class="mb-8 overflow-hidden rounded-2xl border border-gray-100 bg-white/60 dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md">
        <div class="flex flex-col sm:flex-row">
            <div class="h-36 w-full shrink-0 p-2 sm:h-36 sm:w-56">
                <iframe
                    src="https://www.google.com/maps?q={{ $pickupLocations->latitude }},{{ $pickupLocations->longitude }}&output=embed"
                    class="h-full w-full rounded-xl border border-gray-200 dark:border-gray-500" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <div class="min-w-0 flex-1 p-4 pl-4 sm:p-6">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-lg font-bold text-gray-800 dark:text-white">
                                {{ $pickupLocations->name }}
                            </h2>

                            <span
                                class="rounded-full bg-gray-800 px-3 py-1 text-[10px] font-semibold text-white dark:bg-white dark:text-gray-800">
                                {{ $pickupLocations->status }}
                            </span>
                        </div>

                        <p class="mt-2 text-sm leading-6 text-gray-500 dark:text-gray-400">
                            {{ $pickupLocations->address }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

    </section>


    {{-- VEHICLE TABLES --}}

    <section>
        <div class="grid grid-cols-1 gap-6">
            {{-- MY VEHICLES --}}
            <div class="min-w-0">
                <div class="mb-4 flex items-end justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <div
                                class="flex h-9 w-9 items-center justify-center rounded-xl bg-gray-100 text-gray-600 dark:bg-gray-600 dark:text-gray-300">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M5.25 17.25h13.5m-12-7.5h10.5l2.25 7.5H4.5l2.25-7.5Zm2.25 0V7.5h6v2.25M8.25 17.25a1.5 1.5 0 1 1-3 0m10.5 0a1.5 1.5 0 1 1-3 0" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="font-bold text-gray-800 dark:text-white">
                                    Kendaraan Milik Anda
                                </h2>
                                <p class="text-xs text-gray-400 dark:text-gray-400">
                                    Kendaraan yang kamu titipkan di lokasi {{ $pickupLocations->name }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <span class="shrink-0 text-xs font-medium text-gray-400 dark:text-gray-400">
                        {{ $vehicles->count() }} kendaraan
                    </span>
                </div>


                {{-- DESKTOP TABLE --}}
                <div
                    class="hidden overflow-hidden rounded-2xl border border-gray-100 bg-white/60 dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md lg:block">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[900px] text-left text-sm">
                            <thead
                                class="border-b border-gray-200 bg-white/60 text-xs uppercase text-gray-500 dark:border-gray-600 dark:bg-gray-600 dark:text-gray-300">
                                <tr>
                                    <th class="px-5 py-4 font-semibold">Kendaraan</th>
                                    <th class="w-[220px] px-5 py-4 font-semibold">Pemilik</th>
                                    <th class="w-[150px] px-5 py-4 font-semibold">Dititipkan</th>
                                    <th class="w-[110px] px-5 py-4 font-semibold">Status</th>
                                    <th class="w-[100px] px-5 py-4 text-right font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-600">
                                @forelse($vehicles as $item)
                                    <tr class="transition hover:bg-gray-100/70 dark:hover:bg-gray-600/50">
                                        {{-- VEHICLE --}}
                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="h-12 w-16 shrink-0 overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-600">
                                                    @if ($item->profile)
                                                        <img src="{{ asset('storage/' . $item->profile) }}"
                                                            alt="{{ $item->brand }} {{ $item->model }}"
                                                            class="h-full w-full object-cover">
                                                    @else
                                                        <div
                                                            class="flex h-full w-full items-center justify-center text-gray-500 dark:text-gray-300">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"
                                                                class="h-6 w-6">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M3.75 13.5h16.5M5.25 13.5l1.5-5.25A2.25 2.25 0 0 1 8.918 6.75h6.164a2.25 2.25 0 0 1 2.168 1.5l1.5 5.25M5.25 13.5v4.5m13.5-4.5v4.5" />
                                                            </svg>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="truncate font-semibold text-gray-800 dark:text-white">
                                                        {{ $item->brand }} {{ $item->model }}
                                                    </p>
                                                    <p class="mt-1 text-xs text-gray-400 dark:text-gray-400">
                                                        {{ $item->type->name }} · {{ $item->year }} ·
                                                        {{ $item->color }}
                                                    </p>
                                                    <p class="mt-1 text-xs font-medium text-gray-500 dark:text-gray-300">
                                                        {{ $item->plate_number }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- OWNER --}}
                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-2.5">
                                                <div
                                                    class="h-9 w-9 shrink-0 overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-600">
                                                    @if ($item->owner?->profile)
                                                        <img src="{{ asset('storage/' . $item->owner->profile) }}"
                                                            alt="{{ $item->owner->name }}"
                                                            class="h-full w-full object-cover">
                                                    @else
                                                        <div
                                                            class="flex h-full w-full items-center justify-center text-gray-500 dark:text-gray-300">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"
                                                                class="h-5 w-5">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0M4.5 20.25a7.5 7.5 0 0 1 15 0" />
                                                            </svg>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="truncate font-semibold text-gray-700 dark:text-gray-200">
                                                        {{ $item->owner?->name ?? '-' }}
                                                    </p>
                                                    <p class="mt-0.5 truncate text-xs text-gray-400 dark:text-gray-400">
                                                        {{ $item->owner?->email ?? '-' }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- DATE --}}
                                        <td class="px-5 py-4">
                                            <p class="text-gray-600 dark:text-gray-300">
                                                {{ $item->created_at->format('d M Y') }}
                                            </p>
                                        </td>

                                        {{-- STATUS --}}
                                        <td class="px-5 py-4">
                                            @if ($item->status == 'Active')
                                                <span
                                                    class="inline-flex rounded-full bg-gray-800 px-3 py-1 text-xs font-semibold text-white dark:bg-gray-200 dark:text-gray-800">
                                                    Aktif
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-500 dark:bg-gray-600 dark:text-gray-400">
                                                    {{ $item->status }}
                                                </span>
                                            @endif
                                        </td>

                                        {{-- ACTION --}}
                                        <td class="px-5 py-4">
                                            <form
                                                action="{{ route('join-pickup-location.unveh', [$pickupLocation, $item->id]) }} }}"
                                                method="POST" class="flex justify-end"
                                                onsubmit="return confirm('Ajukan penarikan kendaraan {{ $item->brand }} {{ $item->model }} dari {{ $pickupLocations->name }}?')">
                                                @csrf
                                                <button type="submit"
                                                    class="inline-flex items-center justify-center rounded-lg bg-gray-100 px-4 py-2.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-200 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500">
                                                    Lihat
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-16 text-center">
                                            <div class="flex flex-col items-center justify-center">
                                                <div
                                                    class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-600 dark:text-gray-300">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"
                                                        class="h-7 w-7">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M12 6v6l4 2.25M21 12a9 9 0 1 1-18 0Z" />
                                                    </svg>
                                                </div>
                                                <p class="mt-4 font-semibold text-gray-700 dark:text-gray-200">
                                                    Belum ada kendaraan
                                                </p>
                                                <p class="mt-1 text-xs text-gray-400 dark:text-gray-400">
                                                    Belum ada kendaraan yang dititipkan di lokasi ini.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- MOBILE CARD --}}
                <div class="space-y-3 lg:hidden">
                    @forelse($vehicles as $item)
                        <div class="rounded-2xl border border-gray-100 bg-white/60 p-4 dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md">
                            {{-- VEHICLE HEADER --}}
                            <div class="flex gap-4">
                                <div class="h-16 w-20 shrink-0 overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-600">
                                    @if ($item->profile)
                                        <img src="{{ asset('storage/' . $item->profile) }}"
                                            alt="{{ $item->brand }} {{ $item->model }}"
                                            class="h-full w-full object-cover">
                                    @else
                                        <div
                                            class="flex h-full w-full items-center justify-center text-gray-500 dark:text-gray-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke-width="1.6" stroke="currentColor" class="h-7 w-7">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M3.75 13.5h16.5M5.25 13.5l1.5-5.25A2.25 2.25 0 0 1 8.918 6.75h6.164a2.25 2.25 0 0 1 2.168 1.5l1.5 5.25M5.25 13.5v4.5m13.5-4.5v4.5" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <h3 class="truncate font-semibold text-gray-800 dark:text-white">
                                                {{ $item->brand }} {{ $item->model }}
                                            </h3>
                                            <p class="mt-1 text-xs text-gray-400 dark:text-gray-400">
                                                {{ $item->type->name }} · {{ $item->year }} · {{ $item->color }}
                                            </p>
                                            <p class="mt-1 text-xs font-medium text-gray-500 dark:text-gray-300">
                                                {{ $item->plate_number }}
                                            </p>
                                        </div>
                                        @if ($item->status == 'Active')
                                            <span
                                                class="shrink-0 rounded-full bg-gray-800 px-2.5 py-1 text-[10px] font-semibold text-white dark:bg-gray-200 dark:text-gray-800">
                                                Aktif
                                            </span>
                                        @else
                                            <span
                                                class="shrink-0 rounded-full bg-gray-100 px-2.5 py-1 text-[10px] font-semibold text-gray-500 dark:bg-gray-600 dark:text-gray-400">
                                                {{ $item->status }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- OWNER --}}
                            <div class="mt-4 grid grid-cols-2 gap-3 text-xs">
                                <div>
                                    <p class="text-gray-400 dark:text-gray-500">Pemilik</p>
                                    <div class="mt-1 flex items-center gap-2">
                                        <div
                                            class="h-7 w-7 shrink-0 overflow-hidden rounded-full border border-gray-800 bg-gray-100 dark:bg-gray-600">
                                            @if ($item->owner?->profile)
                                                <img src="{{ asset('storage/' . $item->owner->profile) }}"
                                                    alt="{{ $item->owner->name }}" class="h-full w-full object-cover">
                                            @else
                                                <div class="flex h-full w-full items-center justify-center text-gray-400">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"
                                                        class="h-4 w-4">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0M4.5 20.25a7.5 7.5 0 0 1 15 0" />
                                                    </svg>
                                                </div>
                                            @endif
                                        </div>
                                        <p class="truncate font-semibold text-gray-700 dark:text-gray-200">
                                            {{ $item->owner?->name ?? '-' }}
                                        </p>
                                    </div>
                                </div>

                                {{-- DATE --}}
                                <div>
                                    <p class="text-gray-400 dark:text-gray-500">Dititipkan</p>
                                    <p class="mt-1 truncate font-semibold text-gray-700 dark:text-gray-200">
                                        {{ $item->created_at->format('d M Y') }}
                                    </p>
                                </div>
                            </div>

                            {{-- ACTION --}}
                            @if ($item->approvalJoin->where('status', 'Pending')->doesntExist())
                                <form action="{{ route('join-pickup-location.unveh', [$pickupLocation, $item->id]) }}"
                                    method="POST" class="mt-4 border-t border-gray-200 pt-3 dark:border-gray-600">
                                    @csrf
                                    @method('POST')
                                    <button type="submit" {{-- href="{{ route('vehicle.show', $item->id) }}" --}}
                                        class="flex w-full items-center justify-center rounded-lg bg-gray-100 py-2.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-200 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500">
                                        Ajukan Penarikan
                                    </button>
                                </form>
                            @else
                                <div class="mt-4 border-t border-gray-200 pt-3 dark:border-gray-600">
                                    <a href="{{ route('vehicle.show', $item->id) }}"
                                        class="flex w-full items-center justify-center rounded-lg bg-gray-100 py-2.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-200 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500">
                                        Lihat Kendaraan
                                    </a>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div
                            class="rounded-2xl border border-gray-100 bg-white/60 px-6 py-16 text-center dark:border-gray-600 dark:bg-gray-700/50 backdrop-blur-md">
                            <div class="flex flex-col items-center">
                                <div
                                    class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-600 dark:text-gray-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.8" stroke="currentColor" class="h-7 w-7">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 6v6l4 2.25M21 12a9 9 0 1 1-18 0Z" />
                                    </svg>
                                </div>
                                <p class="mt-4 font-semibold text-gray-700 dark:text-gray-200">
                                    Belum ada kendaraan
                                </p>
                                <p class="mt-1 text-xs text-gray-400 dark:text-gray-400">
                                    Belum ada kendaraan yang dititipkan di lokasi ini.
                                </p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>


    </section>
@endsection
