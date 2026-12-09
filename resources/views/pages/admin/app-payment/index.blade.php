@extends('layouts.admin')

@section('content')
    <section class="w-full">

        {{-- HEADER --}}

        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-gray-800 dark:text-white sm:text-3xl">
                    Pengaturan Pembayaran
                </h1>
                <p class="mt-1 hidden text-sm text-gray-500 dark:text-gray-400 sm:block">
                    Kelola informasi QRIS dan biaya transaksi RentalCar.
                </p>
            </div>
            <a href="{{ route('app-payment.create') }}"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gray-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-gray-700 focus:outline-none focus:ring-4 focus:ring-gray-800/20 dark:bg-white dark:text-gray-800 dark:hover:bg-gray-200 dark:focus:ring-gray-50/20 sm:w-auto">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5h2m-1-1v2m0 14a8 8 0 1 0 0-16 8 8 0 0 0 0 16Z" />
                </svg>
                Edit Pengaturan
            </a>
        </div>

        {{-- SUMMARY --}}

        <div class="mb-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="rounded-2xl bg-white p-5 dark:border dark:border-gray-600 dark:bg-gray-700">
                <div class="mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-gray-600 dark:text-gray-200">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h18v14H3zM3 10h18M7 15h3" />
                    </svg>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Merchant</p>
                <p class="mt-1 truncate font-semibold text-gray-800 dark:text-white">
                    {{ filled($payment?->merchant_name) ? $payment?->merchant_name : 'Belum diatur' }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 dark:border dark:border-gray-600 dark:bg-gray-700">
                <div class="mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-gray-600 dark:text-gray-200">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v8m-4-4h8m5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Biaya Transaksi</p>
                <p class="mt-1 truncate font-semibold text-gray-800 dark:text-white">
                    {{ $payment?->fee_type === 'Percentage' ? number_format($payment?->fee_amount ?? 0, 2, ',', '.') . '%' : 'Rp ' . number_format($payment?->fee_amount ?? 0, 0, ',', '.') }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 dark:border dark:border-gray-600 dark:bg-gray-700">
                <div class="mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-gray-600 dark:text-gray-200">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v18m-7-9h14m-2-6 2 6-2 6" />
                    </svg>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Jenis Biaya</p>
                <p class="mt-1 truncate font-semibold text-gray-800 dark:text-white">
                    {{ $payment?->fee_type === 'Percentage' ? 'Persentase' : ($payment?->fee_type === 'Fixed' ? 'Nominal Tetap' : 'Belum diatur') }}
                </p>
            </div>

            <div class="rounded-2xl bg-white p-5 dark:border dark:border-gray-600 dark:bg-gray-700">
                <div class="mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-gray-600 dark:text-gray-200">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m16-10a4 4 0 1 0 0-8m4 18v-2a4 4 0 0 0-3-3.87M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" />
                    </svg>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400">Penanggung Biaya</p>
                <p class="mt-1 truncate font-semibold text-gray-800 dark:text-white">
                    {{ $payment?->fee_payers ? ucfirst($payment?->fee_payers) : 'Belum diatur' }}
                </p>
            </div>
        </div>

        {{-- PAYMENT SETTINGS --}}

        <div class="rounded-2xl bg-white dark:border dark:border-gray-600 dark:bg-gray-700">
            <div class="border-b border-gray-200 p-5 dark:border-gray-600 sm:p-6">
                <h2 class="font-semibold text-gray-800 dark:text-white">Informasi Pembayaran</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Informasi metode pembayaran dan ketentuan biaya transaksi RentalCar.
                </p>
            </div>

            <div class="divide-y divide-gray-200 dark:divide-gray-600">
                <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:p-6">
                    <div class="sm:w-56">
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-200">Nama Merchant</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500">Nama pemilik QRIS</p>
                    </div>
                    <p class="text-sm text-gray-700 dark:text-gray-300">
                        {{ filled($payment?->merchant_name) ? $payment?->merchant_name : 'Belum diatur' }}
                    </p>
                </div>

                <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:p-6">
                    <div class="sm:w-56">
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-200">Jenis Biaya</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500">Perhitungan biaya transaksi</p>
                    </div>
                    <p class="text-sm text-gray-700 dark:text-gray-300">
                        {{ $payment?->fee_type === 'Percentage' ? 'Persentase' : ($payment?->fee_type === 'Fixed' ? 'Nominal Tetap' : 'Belum diatur') }}
                    </p>
                </div>

                <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:p-6">
                    <div class="sm:w-56">
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-200">Nominal Biaya</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500">Besaran biaya transaksi</p>
                    </div>
                    <p class="text-sm text-gray-700 dark:text-gray-300">
                        @if (filled($payment?->fee_amount))
                            {{ $payment?->fee_type === 'Percentage' ? number_format($payment?->fee_amount, 2, ',', '.') . '%' : 'Rp ' . number_format($payment?->fee_amount, 0, ',', '.') }}
                        @else
                            Belum diatur
                        @endif
                    </p>
                </div>

                <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:p-6">
                    <div class="sm:w-56">
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-200">Penanggung Biaya</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500">Pihak yang membayar biaya transaksi</p>
                    </div>
                    <p class="text-sm text-gray-700 dark:text-gray-300">
                        {{ $payment?->fee_payers ? ucfirst($payment?->fee_payers) : 'Belum diatur' }}
                    </p>
                </div>

                <div class="flex flex-col gap-3 p-5 sm:flex-row sm:items-start sm:p-6">
                    <div class="sm:w-56">
                        <p class="text-sm font-medium text-gray-800 dark:text-gray-200">QRIS</p>
                        <p class="text-xs text-gray-400 dark:text-gray-500">Kode QR untuk pembayaran customer</p>
                    </div>
                    @if (filled($payment?->qris_photo))
                        <div class="w-fit rounded-2xl border border-gray-200 p-3 dark:border-gray-600">
                            <img src="{{ Storage::url($payment?->qris_photo) }}" alt="QRIS RentalCar" class="h-48 w-48 rounded-xl object-contain">
                            <p class="mt-2 text-center text-xs text-gray-500 dark:text-gray-400">
                                {{ $payment?->merchant_name }}
                            </p>
                        </div>
                    @else
                        <span class="text-sm text-gray-400 dark:text-gray-500">QRIS belum tersedia</span>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection