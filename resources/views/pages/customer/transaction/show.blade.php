@extends('layouts.admin')

@section('content')
    <section class="w-full space-y-6">

        {{-- HEADER --}}

        <section class="mb-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-gray-800 dark:text-white sm:text-3xl">
                        Detail Pesanan
                    </h1>
                    <p class="mt-1 hidden text-sm text-gray-500 dark:text-gray-400 sm:block">
                        Informasi dan perkembangan transaksi penyewaan kendaraan.
                    </p>
                </div>
                <a href="{{ url()->previous() }}"
                    class="flex w-full items-center justify-center rounded-xl bg-gray-700 px-5 py-3 text-sm font-semibold text-white transition hover:bg-gray-600 active:scale-[0.98] dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white sm:w-auto">
                    Kembali
                </a>
            </div>
        </section>

        {{-- TRANSACTION STATUS --}}

        <section
            class="rounded-2xl border border-gray-200 bg-white/60 p-5 backdrop-blur-md dark:border-gray-600 dark:bg-gray-700/50">
            <div class="flex items-start gap-3">
                <div
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-gray-600 dark:text-gray-100">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 8v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <p class="font-bold text-gray-800 dark:text-white">
                        @if ($transaction->status === 'Pending')
                            Menunggu Persetujuan Mitra
                        @elseif ($transaction->status === 'Waiting')
                            Menunggu Persetujuan Admin
                        @elseif ($transaction->status === 'Unpaid')
                            Belum Dibayar
                        @elseif ($transaction->status === 'Upcoming')
                            Menunggu Waktu Pengambilan
                        @elseif ($transaction->status === 'Awaiting Pickup')
                            Menunggu Pengambilan Kendaraan
                        @elseif ($transaction->status === 'Awaiting Return')
                            Menunggu Pengembalian Kendaraan
                        @elseif ($transaction->status === 'Not Returned')
                            Terlambat Mengembalikan Kendaraan
                        @elseif ($transaction->status === 'Not Coming')
                            Ketidakhadiran
                        @elseif ($transaction->status === 'Completed')
                            Selesai
                        @elseif ($transaction->status === 'Cancelled')
                            Dibatalkan
                        @else
                            {{ $transaction->status }}
                        @endif
                    </p>

                    @if ($transaction->status === 'Pending')
                        <p class="mt-1 text-sm leading-6 text-gray-500 dark:text-gray-300">
                            Pesanan kamu sedang menunggu persetujuan dari mitra. Silakan tunggu hingga mitra memberikan
                            keputusan.
                        </p>
                    @elseif ($transaction->status === 'Waiting')
                        <p class="mt-1 text-sm leading-6 text-gray-500 dark:text-gray-300">
                            Pesanan kamu sedang menunggu persetujuan admin. Silakan tunggu proses pemeriksaan selesai.
                        </p>
                    @elseif ($transaction->status === 'Unpaid')
                        <p class="mt-1 text-sm leading-6 text-gray-500 dark:text-gray-300">
                            Pesanan belum dibayar. Segera selesaikan pembayaran agar pesanan dapat diproses.
                        </p>
                    @elseif ($transaction->status === 'Upcoming')
                        <p class="mt-1 text-sm leading-6 text-gray-500 dark:text-gray-300">
                            Tunggu waktu pengambilan yang telah ditentukan. Kami akan mengingatkanmu satu jam sebelum
                            waktunya.
                        </p>
                    @elseif ($transaction->status === 'Awaiting Pickup')
                        <p class="mt-1 text-sm leading-6 text-gray-500 dark:text-gray-300">
                            Waktunya mengambil kendaraan. Silakan berangkat sekarang ke lokasi pengambilan yang tertera di
                            bawah.
                        </p>
                    @elseif ($transaction->status === 'Awaiting Return')
                        <p class="mt-1 text-sm leading-6 text-gray-500 dark:text-gray-300">
                            Waktu pengembalian kendaraan telah tiba. Kamu sudah bisa mengembalikan kendaraan ke lokasi
                            pengambilan.
                        </p>
                    @elseif ($transaction->status === 'Not Returned')
                        <p class="mt-1 text-sm leading-6 text-gray-500 dark:text-gray-300">
                            Kendaraan belum dikembalikan. Segera kembalikan kendaraan ke lokasi pengambilan.
                        </p>
                    @elseif ($transaction->status === 'Not Coming')
                        @if ($transaction->violator_id == $transaction->customer_id)
                            <p class="mt-1 text-sm leading-6 text-gray-500 dark:text-gray-300">
                                Kamu tercatat tidak hadir pada waktu pengambilan kendaraan.
                            </p>
                        @elseif ($transaction->violator_id == $transaction->mitra_id)
                            <p class="mt-1 text-sm leading-6 text-gray-500 dark:text-gray-300">
                                Mitra tercatat tidak hadir pada waktu pengambilan kendaraan. Refund akan segera dilakukan
                            </p>
                        @else
                            <p class="mt-1 text-sm leading-6 text-gray-500 dark:text-gray-300">
                                Terdapat catatan ketidakhadiran pada transaksi ini.
                            </p>
                        @endif
                    @elseif ($transaction->status === 'Completed')
                        <p class="mt-1 text-sm leading-6 text-gray-500 dark:text-gray-300">
                            Penyewaan telah selesai. Terima kasih telah menggunakan layanan RentalCar.
                        </p>
                    @elseif ($transaction->status === 'Cancelled')
                        <p class="mt-1 text-sm leading-6 text-gray-500 dark:text-gray-300">
                            Pesanan ini telah dibatalkan.
                        </p>
                    @endif
                </div>
            </div>

            @if ($transaction->status === 'Not Coming' && $transaction->violator_id && $violator)
                <div class="mt-4 border-t border-gray-200 pt-4 dark:border-gray-600">
                    <p class="mb-3 text-sm font-semibold text-gray-700 dark:text-gray-200">
                        Pengguna yang Tidak Hadir
                    </p>
                    <div class="flex items-center gap-3">
                        <div class="h-11 w-11 shrink-0 overflow-hidden rounded-full bg-gray-100 dark:bg-gray-600">
                            @if ($violator->profile)
                                <img src="{{ asset('storage/' . $violator->profile) }}" alt="{{ $violator->name }}"
                                    class="h-full w-full object-cover">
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
                            <p class="truncate text-sm font-semibold text-gray-800 dark:text-white">
                                {{ $violator->name }}
                            </p>
                            <p class="truncate text-sm text-gray-500 dark:text-gray-400">
                                {{ $violator->email }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        </section>

        {{-- PRIORITY PICKUP LOCATION --}}

        @if (in_array($transaction->status, ['Awaiting Pickup', 'Awaiting Return', 'Not Returned']))
            <section
                class="overflow-hidden rounded-2xl border border-gray-200 bg-white/60 backdrop-blur-md dark:border-gray-600 dark:bg-gray-700/50">
                <div class="p-5">
                    <div class="flex items-center gap-2">
                        <svg class="h-5 w-5 text-gray-700 dark:text-gray-200" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 21s7-5.25 7-11a7 7 0 1 0-14 0c0 5.75 7 11 7 11Z" />
                            <circle cx="12" cy="10" r="2.5" />
                        </svg>
                        <h2 class="font-bold text-gray-800 dark:text-white">
                            Lokasi Pengambilan dan Pengembalian
                        </h2>
                    </div>
                    <p class="mt-3 font-semibold text-gray-700 dark:text-gray-200">
                        {{ $vehicle->pickupLocation?->name ?? 'Lokasi belum tersedia' }}
                    </p>
                    <p class="mt-1 text-sm leading-5 text-gray-500 dark:text-gray-300">
                        {{ $vehicle->pickupLocation?->address ?? 'Alamat belum tersedia.' }}
                    </p>
                </div>

                @if ($vehicle->pickupLocation)
                    <div class="h-52 bg-gray-100 dark:bg-gray-600">
                        <iframe
                            src="https://www.google.com/maps?q={{ $vehicle->pickupLocation->latitude }},{{ $vehicle->pickupLocation->longitude }}&output=embed"
                            class="h-full w-full border-0" loading="lazy" allowfullscreen>
                        </iframe>
                    </div>
                @endif
            </section>
        @endif

        {{-- ORDER CONTENT --}}

        <div class="grid grid-cols-1 items-start gap-4 lg:grid-cols-3">

            {{-- VEHICLE INFORMATION --}}

            <div class="space-y-4 lg:col-span-2">

                {{-- VEHICLE PROFILE --}}

                <section
                    class="overflow-hidden rounded-2xl border border-gray-200 bg-white/60 backdrop-blur-md dark:border-gray-600 dark:bg-gray-700/50">
                    <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-[200px_1fr] sm:p-5">
                        <div class="aspect-[4/3] overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-600">
                            @if ($vehicle->profile)
                                <img src="{{ asset('storage/' . $vehicle->profile) }}"
                                    alt="{{ $vehicle->brand }} {{ $vehicle->model }}" class="h-full w-full object-cover">
                            @else
                                <div
                                    class="flex h-full items-center justify-center text-sm text-gray-400 dark:text-gray-300">
                                    Foto tidak tersedia
                                </div>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <h2 class="mt-2 text-xl font-bold text-gray-800 dark:text-white">
                                {{ $vehicle->brand }} {{ $vehicle->model }}
                            </h2>
                            <p class="mt-3 text-sm leading-6 text-gray-500 dark:text-gray-300">
                                {{ $vehicle->description ?: 'Tidak ada deskripsi kendaraan.' }}
                            </p>
                            <div
                                class="mt-4 flex items-center justify-between gap-3 border-t border-gray-100 pt-3 dark:border-gray-600">
                                <span class="text-sm text-gray-500 dark:text-gray-400">
                                    Harga sewa
                                </span>
                                <span class="font-bold text-gray-800 dark:text-white">
                                    Rp{{ number_format($transaction->rental_price, 0, ',', '.') }}
                                    <span class="text-xs font-normal text-gray-500 dark:text-gray-400">/ hari</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- VEHICLE SPECIFICATIONS --}}

                <section
                    class="rounded-2xl border border-gray-200 bg-white/60 p-5 backdrop-blur-md dark:border-gray-600 dark:bg-gray-700/50">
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
                                {{ $vehicle->type?->name ?? '-' }}
                            </p>
                        </div>
                    </div>
                </section>

                {{-- PICKUP LOCATION --}}

                @if (!in_array($transaction->status, ['Awaiting Pickup', 'Awaiting Return', 'Not Returned']))
                    <section
                        class="overflow-hidden rounded-2xl border border-gray-200 bg-white/60 backdrop-blur-md dark:border-gray-600 dark:bg-gray-700/50">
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
                @endif
            </div>

            {{-- RENTAL INFORMATION AND PRICE --}}

            <div class="space-y-4">

                {{-- RENTAL SCHEDULE --}}

                <section
                    class="rounded-2xl border border-gray-200 bg-white/60 p-5 backdrop-blur-md dark:border-gray-600 dark:bg-gray-700/50">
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

                <section
                    class="rounded-2xl border border-gray-200 bg-white/60 p-5 backdrop-blur-md dark:border-gray-600 dark:bg-gray-700/50">
                    <h2 class="font-bold text-gray-800 dark:text-white">
                        Rincian Pembayaran
                    </h2>
                    <div class="mt-4 space-y-3">
                        <div class="flex items-start justify-between gap-3 text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Harga sewa / hari</span>
                            <span class="text-right font-semibold text-gray-800 dark:text-gray-100">
                                Rp{{ number_format($transaction->rental_price, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="flex items-start justify-between gap-3 text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Lama rental</span>
                            <span class="text-right font-semibold text-gray-800 dark:text-gray-100">
                                {{ $transaction->rental_time }} Hari
                            </span>
                        </div>
                        <div class="flex items-start justify-between gap-3 text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Pembayar fee</span>
                            <span class="text-right font-semibold text-gray-800 dark:text-gray-100">
                                {{ $transaction->fee_payer }}
                            </span>
                        </div>
                        <div class="flex items-start justify-between gap-3 text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Biaya platform</span>
                            <span class="text-right font-semibold text-gray-800 dark:text-gray-100">
                                @if ($transaction->fee_type === 'Fixed')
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
                                Total Pembayaran
                            </span>
                            <span class="text-xl font-bold text-gray-800 dark:text-white">
                                Rp{{ number_format($transaction->total_price, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </section>

                {{-- TRANSACTION PHOTOS --}}

                @if ($transaction->payment_photo || $transaction->coming_photo)
                    <section
                        class="rounded-2xl border border-gray-200 bg-white/60 p-5 backdrop-blur-md dark:border-gray-600 dark:bg-gray-700/50">
                        <h2 class="font-bold text-gray-800 dark:text-white">
                            Bukti Transaksi
                        </h2>
                        @if ($transaction->payment_photo)
                            <div class="mt-4">
                                <p class="mb-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                                    Bukti Pembayaran
                                </p>
                                <a href="{{ asset('storage/' . $transaction->payment_photo) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $transaction->payment_photo) }}"
                                        alt="Bukti Pembayaran"
                                        class="max-h-72 w-full rounded-xl border border-gray-200 object-contain dark:border-gray-500">
                                </a>
                            </div>
                        @endif
                        @if ($transaction->coming_photo)
                            <div class="mt-4">
                                <p class="mb-2 text-sm font-medium text-gray-700 dark:text-gray-200">
                                    Bukti Kedatangan
                                </p>
                                <a href="{{ asset('storage/' . $transaction->coming_photo) }}" target="_blank">
                                    <img src="{{ asset('storage/' . $transaction->coming_photo) }}"
                                        alt="Bukti Kedatangan"
                                        class="max-h-72 w-full rounded-xl border border-gray-200 object-contain dark:border-gray-500">
                                </a>
                            </div>
                        @endif
                    </section>
                @endif

                {{-- PAYMENT ACTION --}}

                @if ($transaction->status === 'Unpaid')
                    <a href="{{ route('transaction.detailPayment', $transaction->id) }}"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-gray-800 px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-gray-700 active:scale-[0.98] dark:bg-gray-200 dark:text-gray-800 dark:hover:bg-white">
                        Bayar Sekarang
                        <x-icon.icon-shopping-bag />
                    </a>
                @endif
            </div>
        </div>
    </section>
@endsection
