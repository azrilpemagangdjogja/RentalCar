@extends('layouts.admin')

@section('content')
    <div class="">

        {{-- HEADER --}}

        <section class="mb-6">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-800 dark:text-white sm:text-3xl">
                    Pesanan Masuk
                </h1>
                <p class="mt-1 hidden text-sm text-gray-500 dark:text-gray-400 sm:block">
                    Kelola pesanan pelanggan dan berikan persetujuan penyewaan kendaraan.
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
                                Menunggu tanggal sewa
                            </span>
                        @elseif ($transaction->status === 'Rejected')
                            <span
                                class="rounded-full bg-gray-100 px-3 py-1 text-[11px] font-semibold text-gray-500 dark:bg-gray-600 dark:text-gray-300">
                                Ditolak
                            </span>
                        @elseif ($transaction->status === 'Awaiting Pickup')
                            <span
                                class="rounded-full bg-gray-100 px-3 py-1 text-[11px] font-semibold text-gray-500 dark:bg-gray-600 dark:text-gray-300">
                                @if ($transaction->vehicle->placement_type == "HandoverOnly")
                                    Belum Diantar
                                @else
                                    Belum Diambil
                                @endif
                            </span>
                        @elseif ($transaction->status === 'Awaiting Return')
                            <span
                                class="rounded-full bg-gray-100 px-3 py-1 text-[11px] font-semibold text-gray-500 dark:bg-gray-600 dark:text-gray-300">
                                Belum dikembalikan
                            </span>
                        @elseif ($transaction->status === 'Expired')
                            <span
                                class="rounded-full bg-gray-100 px-3 py-1 text-[11px] font-semibold text-gray-500 dark:bg-gray-600 dark:text-gray-300">
                                Terlambat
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
                            <p class="mt-1 line-clamp-2 text-xs text-gray-500 dark:text-gray-400">
                                {{ $transaction->vehicle->description ?? '-' }}
                            </p>
                        </div>
                    </div>

                    {{-- CUSTOMER INFORMATION --}}

                    <div class="mt-4 flex items-center gap-3">
                        <div
                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-gray-500 dark:bg-gray-700 dark:text-gray-300">
                            @if ($transaction->customer->profile)
                                <img src="{{ asset('storage/' . $transaction->customer->profile) }}"
                                    alt="{{ $transaction->customer->profile }}">
                            @else
                                <x-icon.icon-users class="h-4 w-4" />
                            @endif
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] text-gray-400">
                                Nama pelanggan
                            </p>
                            <p class="mt-0.5 truncate text-sm font-semibold text-gray-700 dark:text-gray-200">
                                {{ $transaction->customer->name ?? '-' }}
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

                        <div class="flex shrink-0 items-center gap-2">
                            <a href="{{ route('transaction.mitraOrdering', $transaction->id) }}"
                                class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-gray-200 px-3 py-2.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-500 dark:text-gray-200 dark:hover:bg-gray-600">
                                Detail
                            </a>

                            @if ($transaction->status === 'Pending')
                                <form action="{{ route('transaction.mitraApproval', $transaction->id) }}" method="POST" onclick="return confirm('test')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-gray-800 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-gray-700 dark:bg-gray-100 dark:text-gray-800 dark:hover:bg-gray-200">
                                        Setujui
                                    </button>
                                </form>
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
                        Pesanan pelanggan yang masuk akan muncul di halaman ini.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
