@extends('layouts.admin')

@section('content')
    <section class="w-full space-y-6">

        {{-- HEADER --}}

        <section class="mb-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-gray-800 dark:text-white sm:text-3xl">
                        Persetujuan Pesanan
                    </h1>
                    <p class="mt-1 hidden text-sm text-gray-500 dark:text-gray-400 sm:block">
                        Periksa detail penyewaan sebelum memberikan persetujuan.
                    </p>
                </div>

                <a href="{{ url()->previous() }}"
                    class="flex w-full items-center justify-center rounded-xl bg-gray-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-gray-600 active:scale-[0.98] dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white sm:w-auto">
                    Kembali
                </a>
            </div>
        </section>


        {{-- FORM --}}

        <form action="{{ route('transaction.staffApproval', $transaction->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            <section class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-700 sm:p-6">
                <div class="flex items-start gap-3 border-b border-gray-100 pb-5 dark:border-gray-600">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-gray-600 dark:text-gray-200">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8"
                            stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 7.5 12 3m0 0L7.5 7.5M12 3v13.5" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-gray-800 dark:text-white">
                            Bukti Serah Terima
                        </h2>
                        <p class="mt-1 text-sm leading-5 text-gray-500 dark:text-gray-400">
                            Unggah foto kedua pihak bersama kendaraan sebagai bukti bahwa proses serah terima telah
                            dilakukan.
                        </p>
                    </div>
                </div>

                <div class="mt-5">
                    <label for="coming_photo" class="block text-sm font-semibold text-gray-700 dark:text-gray-200">
                        Foto Serah Terima
                    </label>
                    <div
                        class="mt-2 ">
                        <input type="file" name="coming_photo" id="coming_photo" accept="image/*" required
                            class="block w-full cursor-pointer rounded-xl border border-gray-200 bg-white text-sm text-gray-600 file:mr-3 file:cursor-pointer file:border-0 file:bg-gray-100 file:px-4 file:py-3 file:text-xs file:font-semibold file:text-gray-700 hover:file:bg-gray-200 dark:border-gray-500 dark:bg-gray-600 dark:text-gray-200 dark:file:bg-gray-500 dark:file:text-white">
                        <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
                            Gunakan foto yang jelas dan memperlihatkan kedua pihak serta kendaraan.
                        </p>
                    </div>

                    @error('coming_photo')
                        <p class="mt-2 text-xs font-medium text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mt-5 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <a href="{{ url()->previous() }}"
                        class="inline-flex w-full items-center justify-center rounded-xl border border-gray-300 px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-500 dark:text-gray-200 dark:hover:bg-gray-600 sm:w-auto">
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gray-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-gray-700 active:scale-[0.98] dark:bg-gray-100 dark:text-gray-800 dark:hover:bg-gray-200 sm:w-auto">
                        Kirim Bukti
                        <x-icon.icon-chevron-right class="h-4 w-4" />
                    </button>
                </div>
            </section>
        </form>


        {{-- ORDER CONTENT --}}

        <div class="grid grid-cols-1 items-start gap-4 lg:grid-cols-3">

            {{-- TRANSACTION INFORMATION --}}

            <div class="space-y-4 lg:col-span-2">

                <div class="space-y-4">

                    {{-- VEHICLE PROFILE --}}

                    <section
                        class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-600 dark:bg-gray-700">
                        <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-[200px_1fr] sm:p-5">
                            <div class="aspect-[4/3] overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-600">
                                @if ($vehicle->profile)
                                    <img src="{{ asset('storage/' . $vehicle->profile) }}"
                                        alt="{{ $vehicle->brand }} {{ $vehicle->model }}"
                                        class="h-full w-full object-cover">
                                @else
                                    <div
                                        class="flex h-full items-center justify-center text-sm text-gray-400 dark:text-gray-300">
                                        Foto tidak tersedia
                                    </div>
                                @endif
                            </div>

                            <div class="min-w-0">
                                {{-- <span
                                class="inline-flex rounded-lg bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600 dark:bg-gray-600 dark:text-gray-200">
                                {{ $vehicle->type?->name ?? 'Kendaraan' }}
                            </span> --}}

                                <h2 class="mt-2 text-xl font-bold text-gray-800 dark:text-white">
                                    {{ $vehicle->brand }} {{ $vehicle->model }}
                                </h2>

                                {{-- <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    {{ $vehicle->year }} · {{ $vehicle->color }}
                                </p> --}}

                                <p class="mt-3 text-sm leading-6 text-gray-500 dark:text-gray-300">
                                    {{ $vehicle->description ?: 'Tidak ada deskripsi kendaraan.' }}
                                </p>

                                <div
                                    class="mt-4 flex items-center justify-between gap-3 border-t border-gray-100 pt-3 dark:border-gray-600">
                                    <span class="text-sm text-gray-500 dark:text-gray-400">
                                        Harga sewa
                                    </span>
                                    <span class="font-bold text-gray-800 dark:text-white">
                                        Rp{{ number_format($vehicle->price_amount, 0, ',', '.') }}
                                        <span class="text-xs font-normal text-gray-500 dark:text-gray-400">/ hari</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- VEHICLE SPECIFICATIONS --}}

                    <section class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-700">
                        <h2 class="font-bold text-gray-800 dark:text-white">
                            Spesifikasi Kendaraan
                        </h2>

                        <div class="mt-4 grid grid-cols-2 gap-x-4 gap-y-4 sm:grid-cols-3">
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Brand</p>
                                <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                                    {{ $vehicle->brand }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Model</p>
                                <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                                    {{ $vehicle->model }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Tahun</p>
                                <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                                    {{ $vehicle->year }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Warna</p>
                                <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                                    {{ $vehicle->color ?: '-' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Transmisi</p>
                                <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                                    {{ $vehicle->transmission?->name ?? '-' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Bahan bakar</p>
                                <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                                    {{ $vehicle->fuel_type ?: '-' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Kapasitas mesin</p>
                                <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                                    {{ $vehicle->engine_capacity ?: '-' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Jumlah kursi</p>
                                <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                                    {{ $vehicle->seats ?: '-' }} kursi
                                </p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Jenis</p>
                                <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                                    {{ $vehicle->type->name ?: '-' }}
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- PICKUP LOCATION --}}

                    <section
                        class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-600 dark:bg-gray-700">
                        <div class="p-5">
                            <h2 class="font-bold text-gray-800 dark:text-white">
                                Lokasi Pengambilan
                            </h2>
                            <p class="mt-2 font-semibold text-gray-700 dark:text-gray-200">
                                {{ $vehicle->pickupLocation?->name ?? 'Lokasi belum tersedia' }}
                            </p>
                            <p class="mt-1 text-sm leading-5 text-gray-500 dark:text-gray-300">
                                {{ $vehicle->pickupLocation?->address ?? 'Alamat belum tersedia.' }}
                            </p>
                        </div>

                        @if ($vehicle->pickupLocation)
                            <div class="h-44 bg-gray-100 dark:bg-gray-600">
                                <iframe
                                    src="https://www.google.com/maps?q={{ $vehicle->pickupLocation->latitude }},{{ $vehicle->pickupLocation->longitude }}&output=embed"
                                    class="h-full w-full border-0" loading="lazy" allowfullscreen>
                                </iframe>
                            </div>
                        @endif
                    </section>
                </div>
            </div>

            {{-- RENTAL INFORMATION AND PRICE --}}

            <div class="space-y-4">

                {{-- CUSTOMER INFORMATION --}}

                <section class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-700">
                    <h2 class="text-base font-bold text-gray-800 dark:text-white">
                        Customer
                    </h2>

                    <div class="mt-4 flex items-center gap-3">
                        <div class="h-12 w-12 shrink-0 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-600">
                            @if ($transaction->customer->profile)
                                <img src="{{ asset('storage/' . $transaction->customer->profile) }}"
                                    alt="{{ $transaction->customer->name }}" class="h-full w-full object-cover">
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
                                {{ $transaction->customer->name }}
                            </p>
                            <p class="truncate text-sm text-gray-500 dark:text-gray-400">
                                {{ $transaction->customer->email }}
                            </p>
                        </div>
                    </div>

                    <a href="{{ route('profile.show', $transaction->customer->id) }}"
                        class="mt-4 flex w-full items-center justify-center rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-50 dark:border-gray-500 dark:text-gray-200 dark:hover:bg-gray-600">
                        Lihat Profil Pemilik
                    </a>
                </section>

                {{-- RENTAL SCHEDULE --}}

                <section class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-700">
                    <h2 class="font-bold text-gray-800 dark:text-white">
                        Jadwal Penyewaan
                    </h2>

                    <div class="mt-4 space-y-4">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Mulai menyewa
                            </p>
                            <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                                {{ \Carbon\Carbon::parse($transaction->start_date)->translatedFormat('d M Y, H:i') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Mulai mengembalikan
                            </p>
                            <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                                {{ \Carbon\Carbon::parse($transaction->end_date)->translatedFormat('d M Y, H:i') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Lama penyewaan
                            </p>
                            <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                                {{ $transaction->rental_time }} Hari
                            </p>
                        </div>
                    </div>
                </section>

                {{-- PAYMENT SUMMARY --}}

                <section class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-700">
                    <h2 class="font-bold text-gray-800 dark:text-white">
                        Rincian Pembayaran
                    </h2>

                    <div class="mt-4 space-y-3">
                        <div class="flex items-start justify-between gap-3 text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Harga sewa</span>
                            <span class="text-right font-semibold text-gray-800 dark:text-gray-100">
                                Rp{{ number_format($transaction->rental_price, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex items-start justify-between gap-3 text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Lama rental</span>
                            <span class="text-right font-semibold text-gray-800 dark:text-gray-100">
                                {{ $transaction->rental_time }} x
                                Rp{{ number_format($transaction->rental_price, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex items-start justify-between gap-3 text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Pembayar fee</span>
                            <span class="text-right font-semibold text-gray-800 dark:text-gray-100">
                                {{ $transaction->fee_payer }}
                            </span>
                        </div>

                        <div class="flex items-start justify-between gap-3 text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Total harga</span>
                            <span class="text-right font-semibold text-gray-800 dark:text-gray-100">
                                Rp{{ number_format($transaction->total_price, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="flex items-start justify-between gap-3 text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Fee platform</span>
                            <span class="text-right font-semibold text-gray-800 dark:text-gray-100">
                                @if ($transaction->fee_type == 'Fixed')
                                    Rp{{ number_format($transaction->fee_amount, 0, ',', '.') }}
                                @else
                                    {{ $transaction->fee_amount }}%
                                @endif
                            </span>
                        </div>

                        @if ($transaction->fee_type !== 'Fixed')
                            <div class="flex items-start justify-between gap-3 text-sm">
                                <span class="text-gray-500 dark:text-gray-400">Total fee</span>
                                <span class="text-right font-semibold text-gray-800 dark:text-gray-100">
                                    Rp{{ number_format($transaction->fee_income, 0, ',', '.') }}
                                </span>
                            </div>
                        @endif
                    </div>

                    <div class="mt-4 border-t border-gray-200 pt-4 dark:border-gray-600">
                        <div class="flex items-center justify-between gap-3">
                            <span class="font-semibold text-gray-700 dark:text-gray-200">
                                Pendapatan Bersih
                            </span>
                            <span class="text-xl font-bold text-gray-800 dark:text-white">
                                Rp{{ number_format($transaction->mitra_income, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </section>

                {{-- APPROVAL ACTIONS --}}

                @if ($transaction->status === 'Pending')
                    <section class="rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-600 dark:bg-gray-700">
                        {{-- <h2 class="font-bold text-gray-800 dark:text-white">
                            Keputusan Pesanan
                        </h2>
                        <p class="mt-1 text-sm leading-5 text-gray-500 dark:text-gray-400">
                            Pastikan jadwal dan detail penyewaan sudah sesuai sebelum menyetujui pesanan.
                        </p> --}}

                        <form action="{{ route('transaction.mitraApproval', $transaction->id) }}" method="POST"
                            class="mt-4">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-gray-800 px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-gray-700 active:scale-[0.98] dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white">
                                Setujui Pesanan
                            </button>
                        </form>

                        <button type="button" disabled
                            class="mt-2 flex w-full cursor-not-allowed items-center justify-center rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-400 dark:border-gray-500 dark:text-gray-400">
                            Tolak Pesanan
                        </button>
                    </section>
                @endif
            </div>
        </div>
    </section>
@endsection
