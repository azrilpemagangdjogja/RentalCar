
@extends('layouts.admin')

@section('content')
    <section class="w-full space-y-6">

        {{-- HEADER --}}

        <section class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-800 dark:text-white sm:text-3xl">
                    Keranjang Saya
                </h1>
                <p class="hidden sm:block mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Kendaraan yang kamu simpan untuk dipertimbangkan sebelum memesan.
                </p>
            </div>
            {{-- <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L22 7H6" />
                    <circle cx="10" cy="20" r="1" />
                    <circle cx="18" cy="20" r="1" />
                </svg>
                <span>{{ $carts->count() }} kendaraan</span>
            </div> --}}
        </section>

        {{-- CART LIST --}}

        <section class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 sm:gap-4">
            @forelse ($carts as $cart)
                <article class="group overflow-hidden rounded-2xl border border-gray-200 bg-white/60 backdrop-blur-md transition hover:border-gray-400 dark:border-gray-600 dark:bg-gray-700/50 dark:hover:border-gray-400">

                    {{-- VEHICLE IMAGE --}}

                    <a href="{{ route('vehicles.show', $cart->vehicle_id) }}" class="relative block aspect-[4/3] overflow-hidden bg-gray-100 dark:bg-gray-600">
                        @if ($cart->vehicle?->profile)
                            <img
                                src="{{ asset('storage/' . $cart->vehicle->profile) }}"
                                alt="{{ $cart->vehicle->brand }} {{ $cart->vehicle->model }}"
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                loading="lazy">
                        @else
                            <div class="flex h-full items-center justify-center text-sm text-gray-400 dark:text-gray-300">
                                Foto tidak tersedia
                            </div>
                        @endif

                        <span class="absolute left-2 top-2 rounded-lg bg-white/70 px-2 py-1 text-xs font-semibold text-gray-700 backdrop-blur-md dark:bg-gray-700/70 dark:text-gray-100">
                            {{ $cart->vehicle?->type?->name ?? 'Kendaraan' }}
                        </span>
                    </a>

                    {{-- VEHICLE INFORMATION --}}

                    <div class="p-3 sm:p-4">
                        @if ($cart->vehicle)
                            <a href="{{ route('vehicles.show', $cart->vehicle_id) }}">
                                <h2 class="truncate text-sm font-bold text-gray-800 dark:text-white sm:text-base">
                                    {{ $cart->vehicle->brand }} {{ $cart->vehicle->model }}
                                </h2>
                            </a>
                            <p class="mt-1 truncate text-xs text-gray-500 dark:text-gray-400 sm:text-sm">
                                {{ $cart->vehicle->pickupLocation?->name ?? 'Lokasi belum tersedia' }}
                            </p>

                            <div class="mt-3 border-t border-gray-100 pt-3 dark:border-gray-600">
                                <p class="text-xs text-gray-500 dark:text-gray-400">Harga sewa</p>
                                <p class="mt-1 text-sm font-bold text-gray-800 dark:text-white sm:text-base">
                                    Rp{{ number_format($cart->vehicle->price_amount, 0, ',', '.') }}
                                    <span class="text-xs font-normal text-gray-500 dark:text-gray-400">/ hari</span>
                                </p>
                            </div>

                            {{-- ACTIONS --}}

                            <div class="mt-4 space-y-2">
                                <a
                                    {{-- href="{{ route('booking.create', $cart->vehicle_id) }}" --}}
                                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-gray-800 px-3 py-2.5 text-xs font-semibold text-white transition hover:bg-gray-700 active:scale-[0.98] dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white sm:text-sm">
                                    Pesan Sekarang
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                                    </svg>
                                </a>

                                <div class="grid grid-cols-2 gap-2">
                                    <a
                                        href="{{ route('vehicles.show', $cart->vehicle_id) }}"
                                        class="flex items-center justify-center rounded-xl border border-gray-200 px-2 py-2 text-xs font-semibold text-gray-600 transition hover:bg-gray-50 dark:border-gray-500 dark:text-gray-200 dark:hover:bg-gray-600">
                                        Detail
                                    </a>
                                    <form action="{{ route('my-cart.delete', $cart->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            onclick="return confirm('Hapus kendaraan ini dari keranjang?')"
                                            class="w-full rounded-xl border border-gray-200 px-2 py-2 text-xs font-semibold text-gray-500 transition hover:bg-gray-100 hover:text-gray-800 dark:border-gray-500 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <h2 class="text-sm font-semibold text-gray-800 dark:text-white">
                                Kendaraan tidak tersedia
                            </h2>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                Kendaraan ini mungkin sudah dihapus.
                            </p>
                        @endif
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-white/60 px-5 py-14 text-center backdrop-blur-md dark:border-gray-600 dark:bg-gray-700/50">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-600 dark:text-gray-300">
                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L22 7H6" />
                            <circle cx="10" cy="20" r="1" />
                            <circle cx="18" cy="20" r="1" />
                        </svg>
                    </div>
                    <h2 class="mt-4 font-semibold text-gray-800 dark:text-white">
                        Keranjang masih kosong
                    </h2>
                    <p class="mx-auto mt-1 max-w-sm text-sm text-gray-500 dark:text-gray-400">
                        Simpan kendaraan yang menarik agar lebih mudah ditemukan ketika kamu ingin memesan.
                    </p>
                    <a
                        href="{{ route('customer.dashboard') }}"
                        class="mt-5 inline-flex items-center justify-center rounded-xl bg-gray-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-gray-700 dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white">
                        Cari Kendaraan
                    </a>
                </div>
            @endforelse
        </section>
    </section>
@endsection
