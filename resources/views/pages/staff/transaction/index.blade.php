
@extends('layouts.admin')

@section('content')
    <section class="w-full">

        {{-- HEADER --}}

        <section class="mb-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="mt-2 text-2xl font-bold tracking-tight text-gray-800 dark:text-white sm:text-3xl">
                        Kelola Transaksi
                    </h1>
                    <p class="mt-1 hidden text-sm text-gray-500 dark:text-gray-400 sm:block">
                        Pantau jadwal penjemputan dan kelola proses serah terima kendaraan.
                    </p>
                </div>
            </div>
        </section>

        {{-- STATISTICS --}}

        <div class="mt-8 hidden grid-cols-2 gap-3 sm:grid sm:grid-cols-4">
            <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-600 dark:bg-gray-700 sm:p-5">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Transaksi</p>
                <p class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">{{ $transactions->count() }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-600 dark:bg-gray-700 sm:p-5">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Menunggu Pickup</p>
                <p class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">
                    {{ $transactions->where('status', 'Awaiting Pickup')->count() }}
                </p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-600 dark:bg-gray-700 sm:p-5">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Not Coming</p>
                <p class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">
                    {{ $transactions->where('status', 'Not Coming')->count() }}
                </p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-600 dark:bg-gray-700 sm:p-5">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Sudah Diproses</p>
                <p class="mt-1 text-2xl font-bold text-gray-800 dark:text-white">
                    {{ $transactions->whereNotIn('status', ['Awaiting Pickup', 'Not Coming'])->count() }}
                </p>
            </div>
        </div>

        {{-- SEARCH & FILTER --}}

        <form action="{{ request()->url() }}" class="mt-8 mb-4 flex flex-col gap-3 sm:flex-row">
            <div class="relative flex-1">
                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                        stroke="currentColor" class="h-5 w-5 text-gray-400">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m21 21-4.35-4.35m1.35-5.4a6.75 6.75 0 1 1-13.5 0 6.75 6.75 0 0 1 13.5 0Z" />
                    </svg>
                </div>
                <input type="search" name="search" value="{{ request('search') }}"
                    placeholder="Cari customer, kendaraan, atau nomor polisi..."
                    class="w-full rounded-xl border border-gray-200 bg-white py-3.5 pl-12 pr-4 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-gray-800 focus:ring-2 focus:ring-gray-800/10 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-400 dark:focus:border-gray-300 dark:focus:ring-gray-300/10">
            </div>
            <select name="status"
                class="rounded-xl border border-gray-200 bg-white px-4 py-3.5 text-sm text-gray-700 outline-none transition focus:border-gray-800 focus:ring-2 focus:ring-gray-800/10 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:focus:border-gray-300 sm:min-w-48">
                <option value="">Semua Status</option>
                <option value="Awaiting Pickup" @selected(request('status') == 'Awaiting Pickup')>Awaiting Pickup</option>
                <option value="Not Coming" @selected(request('status') == 'Not Coming')>Not Coming</option>
            </select>
            <button type="submit"
                class="rounded-xl bg-gray-800 px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-gray-700 dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white">
                Cari
            </button>
        </form>

        {{-- TRANSACTION LIST --}}

        <section class="mb-8">

            {{-- DESKTOP TABLE --}}

            <div class="hidden overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-600 dark:bg-gray-700 lg:block">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500 dark:border-gray-600 dark:bg-gray-600 dark:text-gray-300">
                            <tr>
                                <th class="px-5 py-4 font-semibold">Kendaraan</th>
                                <th class="px-5 py-4 font-semibold">Customer</th>
                                <th class="px-5 py-4 font-semibold">Jadwal</th>
                                <th class="px-5 py-4 font-semibold">Lokasi</th>
                                <th class="px-5 py-4 font-semibold">Status</th>
                                <th class="px-5 py-4 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-600">
                            @forelse ($transactions as $transaction)
                                <tr class="transition hover:bg-gray-50 dark:hover:bg-gray-600/50">

                                    {{-- VEHICLE --}}

                                    <td class="px-5 py-4">
                                        <div class="flex min-w-0 items-center gap-3">
                                            <div class="h-11 w-14 shrink-0 overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-600">
                                                @if ($transaction->vehicle?->profile)
                                                    <img src="{{ asset('storage/' . $transaction->vehicle->profile) }}"
                                                        alt="{{ $transaction->vehicle->brand }} {{ $transaction->vehicle->model }}"
                                                        class="h-full w-full object-cover">
                                                @else
                                                    <div class="flex h-full w-full items-center justify-center text-gray-400">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                            stroke-width="1.6" stroke="currentColor" class="h-5 w-5">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M3.75 13.5h16.5M5.25 13.5l1.5-5.25A2.25 2.25 0 0 1 8.918 6.75h6.164a2.25 2.25 0 0 1 2.168 1.5l1.5 5.25M5.25 13.5v4.5m13.5-4.5v4.5" />
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <p class="truncate font-semibold text-gray-800 dark:text-white">
                                                    {{ $transaction->vehicle->brand ?? '-' }}
                                                    {{ $transaction->vehicle->model ?? '' }}
                                                </p>
                                                <p class="mt-1 truncate text-xs text-gray-400">
                                                    {{ $transaction->vehicle->plate_number ?? '-' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- CUSTOMER --}}

                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-gray-700 dark:text-gray-200">
                                            {{ $transaction->customer->name ?? '-' }}
                                        </p>
                                        <p class="mt-1 text-xs text-gray-400">
                                            Customer ID: {{ $transaction->customer_id ?? '-' }}
                                        </p>
                                    </td>

                                    {{-- SCHEDULE --}}

                                    <td class="whitespace-nowrap px-5 py-4 text-gray-600 dark:text-gray-300">
                                        <p>
                                            {{ $transaction->start_date ? \Carbon\Carbon::parse($transaction->start_date)->format('d M Y, H:i') : '-' }}
                                        </p>
                                        <p class="mt-1 text-xs text-gray-400">
                                            {{ $transaction->rental_time }} hari
                                        </p>
                                    </td>

                                    {{-- LOCATION --}}

                                    <td class="px-5 py-4">
                                        <p class="max-w-48 truncate font-medium text-gray-700 dark:text-gray-200">
                                            {{ $transaction->location->name ?? '-' }}
                                        </p>
                                        <p class="mt-1 max-w-48 truncate text-xs text-gray-400">
                                            {{ $transaction->location->address ?? '-' }}
                                        </p>
                                    </td>

                                    {{-- STATUS --}}

                                    <td class="px-5 py-4">
                                        @if ($transaction->status == 'Awaiting Pickup')
                                            <span class="inline-flex rounded-full bg-gray-800 px-3 py-1 text-xs font-semibold text-white dark:bg-gray-200 dark:text-gray-800">
                                                Awaiting Pickup
                                            </span>
                                        @elseif ($transaction->status == 'Not Coming')
                                            <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600 dark:bg-gray-600 dark:text-gray-300">
                                                Not Coming
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600 dark:bg-gray-600 dark:text-gray-300">
                                                {{ $transaction->status }}
                                            </span>
                                        @endif
                                    </td>

                                    {{-- ACTION --}}

                                    <td class="px-5 py-4">
                                        <div class="flex justify-end gap-1">
                                            @if ($transaction->status == 'Not Coming' && $transaction->violator_id == null)
                                                <form action="{{ route('transaction.notComing', [$transaction->id, $transaction->mitra_id]) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="rounded-lg px-3 py-2 text-xs font-semibold text-gray-600 transition hover:bg-gray-100 hover:text-gray-800 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white">
                                                        Mitra Tidak Datang
                                                    </button>
                                                </form>
                                                <form action="{{ route('transaction.notComing', [$transaction->id, $transaction->mitra_id]) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="rounded-lg px-3 py-2 text-xs font-semibold text-gray-600 transition hover:bg-gray-100 hover:text-gray-800 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white">
                                                        Customer Tidak Datang
                                                    </button>
                                                </form>
                                            @elseif ($transaction->status == 'Awaiting Pickup')
                                                <a href="{{ route('transaction.staffApproving', $transaction->id) }}"
                                                    class="rounded-lg bg-gray-800 px-3 py-2 text-xs font-semibold text-white transition hover:bg-gray-700 dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white">
                                                    Approve
                                                </a>
                                            @endif
                                            <a href="{{ route('transaction.staffOrdering', $transaction->id) }}"
                                                class="rounded-lg px-3 py-2 text-xs font-semibold text-gray-600 transition hover:bg-gray-100 hover:text-gray-800 dark:text-gray-300 dark:hover:bg-gray-600 dark:hover:text-white">
                                                Detail
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-16 text-center">
                                        <p class="font-semibold text-gray-700 dark:text-gray-200">
                                            Belum ada transaksi
                                        </p>
                                        <p class="mt-1 text-xs text-gray-400">
                                            Transaksi yang perlu ditangani akan ditampilkan di sini.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- TABLET AND MOBILE CARDS --}}

            <div class="space-y-3 lg:hidden">
                @forelse ($transactions as $transaction)
                    <article class="rounded-2xl border border-gray-200 bg-white p-4 dark:border-gray-600 dark:bg-gray-700">

                        {{-- VEHICLE --}}

                        <div class="flex min-w-0 items-center gap-3">
                            <div class="h-14 w-20 shrink-0 overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-600">
                                @if ($transaction->vehicle?->profile)
                                    <img src="{{ asset('storage/' . $transaction->vehicle->profile) }}"
                                        alt="{{ $transaction->vehicle->brand }} {{ $transaction->vehicle->model }}"
                                        class="h-full w-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-gray-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.6" stroke="currentColor" class="h-6 w-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3.75 13.5h16.5M5.25 13.5l1.5-5.25A2.25 2.25 0 0 1 8.918 6.75h6.164a2.25 2.25 0 0 1 2.168 1.5l1.5 5.25M5.25 13.5v4.5m13.5-4.5v4.5" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="truncate font-semibold text-gray-800 dark:text-white">
                                    {{ $transaction->vehicle->brand ?? '-' }}
                                    {{ $transaction->vehicle->model ?? '' }}
                                </p>
                                <p class="mt-1 truncate text-xs text-gray-400">
                                    {{ $transaction->vehicle->plate_number ?? '-' }}
                                </p>
                            </div>
                            @if ($transaction->status == 'Awaiting Pickup')
                                <span class="shrink-0 rounded-full bg-gray-800 px-2.5 py-1 text-[10px] font-semibold text-white dark:bg-gray-200 dark:text-gray-800">
                                    Awaiting Pickup
                                </span>
                            @elseif ($transaction->status == 'Not Coming')
                                <span class="shrink-0 rounded-full bg-gray-100 px-2.5 py-1 text-[10px] font-semibold text-gray-600 dark:bg-gray-600 dark:text-gray-300">
                                    Not Coming
                                </span>
                            @else
                                <span class="shrink-0 rounded-full bg-gray-100 px-2.5 py-1 text-[10px] font-semibold text-gray-600 dark:bg-gray-600 dark:text-gray-300">
                                    {{ $transaction->status }}
                                </span>
                            @endif
                        </div>

                        {{-- SUMMARY --}}

                        <div class="mt-4 grid grid-cols-2 gap-3 border-t border-gray-200 pt-3 dark:border-gray-600">
                            <div class="min-w-0">
                                <p class="text-xs text-gray-400">Customer</p>
                                <p class="mt-1 truncate text-sm font-medium text-gray-700 dark:text-gray-200">
                                    {{ $transaction->customer->name ?? '-' }}
                                </p>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs text-gray-400">Customer ID</p>
                                <p class="mt-1 text-sm font-medium text-gray-700 dark:text-gray-200">
                                    {{ $transaction->customer_id ?? '-' }}
                                </p>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs text-gray-400">Mulai Sewa</p>
                                <p class="mt-1 text-sm font-medium text-gray-700 dark:text-gray-200">
                                    {{ $transaction->start_date ? \Carbon\Carbon::parse($transaction->start_date)->format('d M Y, H:i') : '-' }}
                                </p>
                            </div>
                            <div class="min-w-0">
                                <p class="text-xs text-gray-400">Durasi</p>
                                <p class="mt-1 text-sm font-medium text-gray-700 dark:text-gray-200">
                                    {{ $transaction->rental_time }} hari
                                </p>
                            </div>
                            <div class="col-span-2 min-w-0">
                                <p class="text-xs text-gray-400">Lokasi Penjemputan</p>
                                <p class="mt-1 truncate text-sm font-medium text-gray-700 dark:text-gray-200">
                                    {{ $transaction->location->name ?? '-' }}
                                </p>
                                <p class="mt-1 truncate text-xs text-gray-400">
                                    {{ $transaction->location->address ?? '-' }}
                                </p>
                            </div>
                        </div>

                        {{-- ACTION --}}

                        <div class="mt-4 flex flex-col gap-2 border-t border-gray-200 pt-3 dark:border-gray-600">
                            @if ($transaction->status == 'Not Coming' && $transaction->violator_id == null)
                                <form action="{{ route('transaction.notComing', [$transaction->id, $transaction->mitra_id]) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="w-full rounded-xl border border-gray-200 px-3 py-2.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-500 dark:text-gray-200 dark:hover:bg-gray-600">
                                        Mitra Tidak Datang
                                    </button>
                                </form>
                                <form action="{{ route('transaction.notComing', [$transaction->id, $transaction->customer_id]) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="w-full rounded-xl border border-gray-200 px-3 py-2.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-500 dark:text-gray-200 dark:hover:bg-gray-600">
                                        Customer Tidak Datang
                                    </button>
                                </form>
                            @elseif ($transaction->status == 'Awaiting Pickup')
                                <a href="{{ route('transaction.staffApproving', $transaction->id) }}"
                                    class="w-full rounded-xl bg-gray-800 px-3 py-2.5 text-center text-xs font-semibold text-white transition hover:bg-gray-700 dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white">
                                    Approve
                                </a>
                            @endif
                            <a href="{{ route('transaction.staffOrdering', $transaction->id) }}"
                                class="w-full rounded-xl border border-gray-200 px-3 py-2.5 text-center text-xs font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-500 dark:text-gray-200 dark:hover:bg-gray-600">
                                Detail
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-gray-200 bg-white px-6 py-16 text-center dark:border-gray-600 dark:bg-gray-700">
                        <p class="font-semibold text-gray-700 dark:text-gray-200">
                            Belum ada transaksi
                        </p>
                        <p class="mt-1 text-xs text-gray-400">
                            Transaksi yang perlu ditangani akan ditampilkan di sini.
                        </p>
                    </div>
                @endforelse
            </div>

            {{-- PAGINATION --}}

            @if (method_exists($transactions, 'hasPages') && $transactions->hasPages())
                <div class="mt-6">
                    {{ $transactions->links() }}
                </div>
            @endif
        </section>
    </section>
@endsection
