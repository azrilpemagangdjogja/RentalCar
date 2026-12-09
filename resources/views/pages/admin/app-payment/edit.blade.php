@extends('layouts.admin')

@section('content')
    <section class="w-full">

        {{-- HEADER --}}

        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-gray-800 dark:text-white sm:text-3xl">
                    Edit Pengaturan Pembayaran
                </h1>
                <p class="mt-1 hidden text-sm text-gray-500 dark:text-gray-400 sm:block">
                    Atur informasi QRIS dan biaya transaksi RentalCar.
                </p>
            </div>
            <a href="{{ route('app-payment.index') }}"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-gray-200/50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600 sm:w-auto">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 19-7-7 7-7" />
                </svg>
                Kembali
            </a>
        </div>

        {{-- FORM --}}

        <form action="{{ route('app-payment.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('POST')

            {{-- PAYMENT INFORMATION --}}

            <div class="rounded-2xl bg-white dark:border dark:border-gray-600 dark:bg-gray-700">
                <div class="border-b border-gray-200 p-5 dark:border-gray-600 sm:p-6">
                    <h2 class="font-semibold text-gray-800 dark:text-white">Informasi Pembayaran</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Informasi merchant dan ketentuan biaya transaksi.
                    </p>
                </div>

                <div class="space-y-6 p-5 sm:p-6">
                    <div>
                        <label for="merchant_name"
                            class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                            Nama Merchant
                        </label>
                        <input type="text" id="merchant_name" name="merchant_name"
                            value="{{ old('merchant_name', $payment?->merchant_name) }}"
                            placeholder="Contoh: RentalCar"
                            class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-gray-400 focus:ring-4 focus:ring-gray-200/40 dark:border-gray-600 dark:bg-gray-600 dark:text-white dark:placeholder-gray-400 dark:focus:border-gray-400 dark:focus:ring-gray-500/30">
                        @error('merchant_name')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="fee_type"
                                class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                Jenis Biaya
                            </label>
                            <select id="fee_type" name="fee_type"
                                class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-gray-400 focus:ring-4 focus:ring-gray-200/40 dark:border-gray-600 dark:bg-gray-600 dark:text-white dark:focus:border-gray-400 dark:focus:ring-gray-500/30">
                                <option value="">Pilih jenis biaya</option>
                                <option value="Percentage"
                                    {{ old('fee_type', $payment?->fee_type) == 'Percentage' ? 'selected' : '' }}>
                                    Persentase (%)
                                </option>
                                <option value="Fixed"
                                    {{ old('fee_type', $payment?->fee_type) == 'Fixed' ? 'selected' : '' }}>
                                    Nominal Tetap (Rp)
                                </option>
                            </select>
                            @error('fee_type')
                                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="fee_amount"
                                class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                Besaran Biaya
                            </label>
                            <input type="number" id="fee_amount" name="fee_amount"
                                value="{{ old('fee_amount', $payment?->fee_amount) }}"
                                min="0" step="0.01" placeholder="Masukkan besaran biaya"
                                class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-gray-400 focus:ring-4 focus:ring-gray-200/40 dark:border-gray-600 dark:bg-gray-600 dark:text-white dark:placeholder-gray-400 dark:focus:border-gray-400 dark:focus:ring-gray-500/30">
                            @error('fee_amount')
                                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="fee_payers"
                            class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                            Penanggung Biaya
                        </label>
                        <select id="fee_payers" name="fee_payers"
                            class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-gray-400 focus:ring-4 focus:ring-gray-200/40 dark:border-gray-600 dark:bg-gray-600 dark:text-white dark:focus:border-gray-400 dark:focus:ring-gray-500/30">
                            <option value="">Pilih penanggung biaya</option>
                            <option value="Customer"
                                {{ old('fee_payers', $payment?->fee_payers) == 'Customer' ? 'selected' : '' }}>
                                Customer
                            </option>
                            <option value="Mitra"
                                {{ old('fee_payers', $payment?->fee_payers) == 'Mitra' ? 'selected' : '' }}>
                                Mitra
                            </option>
                            <option value="App"
                                {{ old('fee_payers', $payment?->fee_payers) == 'App' ? 'selected' : '' }}>
                                RentalCar
                            </option>
                        </select>
                        @error('fee_payers')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- QRIS IMAGE --}}

            <div class="mt-6 rounded-2xl bg-white dark:border dark:border-gray-600 dark:bg-gray-700">
                <div class="border-b border-gray-200 p-5 dark:border-gray-600 sm:p-6">
                    <h2 class="font-semibold text-gray-800 dark:text-white">QRIS Pembayaran</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Unggah gambar QRIS yang akan digunakan Customer untuk melakukan pembayaran.
                    </p>
                </div>

                <div class="p-5 sm:p-6">
                    <label for="qris_photo"
                        class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                        Gambar QRIS
                    </label>

                    @if (filled($payment?->qris_photo))
                        <div class="mb-4 w-fit rounded-2xl border border-gray-200 p-3 dark:border-gray-600">
                            <img src="{{ Storage::url($payment->qris_photo) }}"
                                alt="QRIS saat ini"
                                class="h-48 w-48 rounded-xl object-contain">
                            <p class="mt-2 text-center text-xs text-gray-400 dark:text-gray-500">
                                QRIS saat ini
                            </p>
                        </div>
                    @endif

                    <input type="file" id="qris_photo" name="qris_photo" accept="image/*"
                        class="block w-full cursor-pointer rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-700 file:mr-4 file:border-0 file:bg-gray-100 file:px-4 file:py-3 file:font-medium file:text-gray-700 dark:border-gray-600 dark:bg-gray-600 dark:text-gray-200 dark:file:bg-gray-500 dark:file:text-gray-100">

                    <p class="mt-1.5 text-xs text-gray-400 dark:text-gray-500">
                        JPG, PNG, WEBP. Maksimal 2 MB. Kosongkan jika tidak ingin mengganti QRIS.
                    </p>

                    @error('qris_photo')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- ACTION --}}

            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('app-payment.index') }}"
                    class="inline-flex w-full items-center justify-center rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600 sm:w-auto">
                    Batal
                </a>
                <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gray-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-gray-700 focus:outline-none focus:ring-4 focus:ring-gray-800/20 dark:bg-white dark:text-gray-800 dark:hover:bg-gray-200 dark:focus:ring-gray-50/20 sm:w-auto">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </section>
@endsection