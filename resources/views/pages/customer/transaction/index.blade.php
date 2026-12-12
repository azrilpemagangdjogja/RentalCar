@extends('layouts.admin')

@section('content')
    <div class="">

        {{-- HEADER --}}

        <section class="mb-6">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-800 dark:text-white sm:text-3xl">
                    Pesanan Saya
                </h1>
                <p class="mt-1 hidden text-sm text-gray-500 dark:text-gray-400 sm:block">
                    Lihat pesanan yang sedang berlangsung atau riwayat pesanan anda.
                </p>
            </div>
        </section>

        {{-- TRANSACTION GRID --}}

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($transactions as $transaction)
                <article
                    class="overflow-hidden rounded-2xl border border-gray-200 bg-white/60 p-4 backdrop-blur-md dark:border-gray-600 dark:bg-gray-700/50">

                    {{-- STATUS --}}

                    <div class="flex items-center justify-end">
                        @if ($transaction->status === 'Pending')
                            <span
                                class="rounded-full bg-gray-100 px-3 py-1 text-[11px] font-semibold text-gray-600 dark:bg-gray-600 dark:text-gray-100">
                                Menunggu Persetujuan
                            </span>
                        @elseif ($transaction->status === 'Unpaid')
                            <span
                                class="rounded-full bg-gray-100 px-3 py-1 text-[11px] font-semibold text-gray-700 dark:bg-gray-600 dark:text-gray-100">
                                Belum Dibayar
                            </span>
                        @elseif ($transaction->status === 'In Progress')
                            <span
                                class="rounded-full bg-gray-800 px-3 py-1 text-[11px] font-semibold text-white dark:bg-gray-100 dark:text-gray-800">
                                Sedang disewa
                            </span>
                        @elseif ($transaction->status === 'Waiting')
                            <span
                                class="rounded-full bg-gray-100 px-3 py-1 text-[11px] font-semibold text-gray-500 dark:bg-gray-600 dark:text-gray-300">
                                Diperiksa Admin
                            </span>
                        @elseif ($transaction->status === 'Rejected')
                            <span
                                class="rounded-full bg-gray-100 px-3 py-1 text-[11px] font-semibold text-gray-500 dark:bg-gray-600 dark:text-gray-300">
                                Ditolak
                            </span>
                        @elseif ($transaction->status === 'Awaiting Pickup')
                            <span
                                class="rounded-full bg-gray-100 px-3 py-1 text-[11px] font-semibold text-gray-500 dark:bg-gray-600 dark:text-gray-300">
                                Belum Diambil
                            </span>
                        @elseif ($transaction->status === 'Awaiting Return')
                            <span
                                class="rounded-full bg-gray-100 px-3 py-1 text-[11px] font-semibold text-gray-500 dark:bg-gray-600 dark:text-gray-300">
                                Belum dikembalikan
                            </span>
                        @elseif ($transaction->status === 'Expired')
                            <span
                                class="rounded-full bg-gray-100 px-3 py-1 text-[11px] font-semibold text-gray-500 dark:bg-gray-600 dark:text-gray-300">
                                Waktu Habis
                            </span>
                        @elseif ($transaction->status === 'Upcoming')
                            <span
                                class="rounded-full bg-gray-100 px-3 py-1 text-[11px] font-semibold text-gray-500 dark:bg-gray-600 dark:text-gray-300">
                                Tunggu waktu ambil
                            </span>
                        @elseif ($transaction->status === 'Not Coming')
                            <span
                                class="rounded-full bg-gray-100 px-3 py-1 text-[11px] font-semibold text-gray-500 dark:bg-gray-600 dark:text-gray-300">
                                @if ($transaction->violator_id !== null)
                                    @if ($transaction->violator_id !== $transaction->mitra_id)
                                        Kamu tidak Datang
                                    @else
                                        Mitra Tidak Datang
                                    @endif
                                @else
                                    Ada Masalah
                                @endif
                            </span>
                        @elseif ($transaction->status === 'Cancelled')
                            <span
                                class="rounded-full bg-gray-100 px-3 py-1 text-[11px] font-semibold text-gray-500 dark:bg-gray-600 dark:text-gray-300">
                                Dibatalkan
                            </span>
                        @endif
                    </div>

                    {{-- VEHICLE IDENTITY --}}

                    <div class="mt-0 flex items-center gap-3">
                        <div class="h-20 w-24 shrink-0 overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-600">
                            <img src="{{ $transaction->vehicle->profile ? asset('storage/' . $transaction->vehicle->profile) : asset('images/default-vehicle.png') }}"
                                alt="{{ $transaction->vehicle->brand }} {{ $transaction->vehicle->model }}"
                                class="h-full w-full object-cover">
                        </div>
                        <div class="min-w-0">
                            <h2 class="text-base font-bold text-gray-800 dark:text-gray-50">
                                {{ $transaction->vehicle->brand }} {{ $transaction->vehicle->model }}
                            </h2>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                {{ $transaction->vehicle->description ?? '-' }}
                            </p>
                        </div>
                    </div>

                    {{-- RENTAL INFORMATION --}}

                    <div class="mt-4 flex justify-between gap-2 rounded-xl">

                        {{-- START DATE --}}

                        <div class="flex items-start gap-3">
                            <div
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-gray-500 dark:bg-gray-700 dark:text-gray-300">
                                <x-icon.icon-calendar class="h-4 w-4" />
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] text-gray-400">
                                    Mulai menyewa
                                </p>
                                <p class="mt-0.5 text-sm font-semibold text-gray-700 dark:text-gray-200">
                                    {{ \Carbon\Carbon::parse($transaction->start_date)->translatedFormat('d M Y, H:i') }}
                                </p>
                            </div>
                        </div>

                        {{-- PICKUP LOCATION --}}

                        <div class="flex items-start gap-3">
                            <div
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-gray-500 dark:bg-gray-700 dark:text-gray-300">
                                <x-icon.icon-location class="h-4 w-4" />
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] text-gray-400">
                                    Lokasi pengambilan
                                </p>
                                <p class="mt-0.5 text-sm font-semibold text-gray-700 dark:text-gray-200">
                                    {{ $transaction->location->name ?? '-' }}
                                </p>
                                <p class="mt-0.5 line-clamp-2 text-xs leading-relaxed text-gray-500 dark:text-gray-400">
                                    {{ $transaction->location->address ?? 'Alamat belum tersedia' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- PRICE AND ACTION --}}

                    <div
                        class="mt-4 flex items-center justify-between gap-3 border-t border-gray-200 pt-3 dark:border-gray-600">
                        <div>
                            <p class="text-[11px] text-gray-400">
                                Total pembayaran
                            </p>
                            <p class="mt-0.5 text-base font-bold text-gray-800 dark:text-gray-50">
                                Rp{{ number_format($transaction->total_price, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="flex gap-2">
                            <a href="{{ route('transaction.userOrdering', $transaction->id) }}"
                                class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-gray-200 px-3 py-2.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-500 dark:text-gray-200 dark:hover:bg-gray-600">
                                Lihat Detail
                                <x-icon.icon-eye class="h-3.5 w-3.5" />
                            </a>

                            @if ($transaction->status == 'Unpaid')
                                <a href="{{ route('transaction.detailPayment', $transaction->id) }}"
                                    class="flex items-center justify-center gap-1.5 rounded-xl bg-gray-800 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-gray-700 active:scale-[0.98] dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white">
                                    Bayar Sekarang
                                    <x-icon.icon-shopping-bag />
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- REJECTION REASON --}}

                    @if ($transaction->status === 'Rejected' && $transaction->rejected_reason)
                        <div class="mt-3 border-t border-gray-200 pt-3 dark:border-gray-600">
                            <p class="text-xs font-semibold text-gray-600 dark:text-gray-300">
                                Alasan penolakan
                            </p>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                {{ $transaction->rejected_reason }}
                            </p>
                        </div>
                    @endif
                </article>
            @empty
                <div
                    class="col-span-full rounded-2xl border border-dashed border-gray-300 bg-white/60 px-5 py-12 text-center backdrop-blur-md dark:border-gray-600 dark:bg-gray-700/50">
                    <div
                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-gray-100 text-gray-500 dark:bg-gray-600 dark:text-gray-200">
                        <x-icon.icon-shopping-bag class="h-6 w-6" />
                    </div>
                    <h2 class="mt-3 text-base font-bold text-gray-800 dark:text-gray-50">
                        Belum Ada Pesanan
                    </h2>
                    <p class="mx-auto mt-1 max-w-sm text-sm text-gray-500 dark:text-gray-400">
                        Pesanan kendaraan yang Anda buat akan muncul di halaman ini.
                    </p>
                    <a href="{{ route('customer.dashboard') }}"
                        class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                        Cari Kendaraan
                        <x-icon.icon-chevron-right class="h-4 w-4" />
                    </a>
                </div>
            @endforelse
        </div>
    </div>
@endsection
