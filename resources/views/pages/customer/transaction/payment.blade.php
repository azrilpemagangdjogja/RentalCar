@extends('layouts.admin')

@section('content')
    <div class="">

        {{-- HEADER --}}

        <section class="mb-6">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-800 dark:text-white sm:text-3xl">
                    Pembayaran
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Scan QRIS berikut untuk menyelesaikan pembayaran pesanan Anda.
                </p>
            </div>
        </section>

        {{-- PAYMENT --}}

        <section
            class="mb-4 grid grid-cols-1 gap-6 rounded-2xl border border-gray-200 bg-white/60 p-5 backdrop-blur-md dark:border-gray-600 dark:bg-gray-700/50 md:grid-cols-2 md:gap-10 md:p-8">

            {{-- QRIS PAYMENT --}}

            <div class="flex flex-col">
                <div class="text-center">
                    <h2 class="text-base font-bold text-gray-800 dark:text-gray-50">
                        Pembayaran QRIS
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        {{ $payment->merchant_name }}
                    </p>
                </div>

                <div
                    class="mx-auto mt-5 w-full max-w-xs overflow-hidden rounded-xl border border-gray-200 bg-white p-3 dark:border-gray-500">
                    <img src="{{ $payment->qris_photo ? asset('storage/' . $payment->qris_photo) : asset('images/default-vehicle.png') }}"
                        alt="QRIS {{ $payment->merchant_name }}" class="h-auto w-full object-contain">
                </div>

                <a href="{{ asset('storage/' . $payment->qris_photo) }}" download
                    class="mx-auto mt-3 inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-500 dark:text-gray-200 dark:hover:bg-gray-600">
                    <x-icon.icon-image-download class="h-4 w-4" />
                    Download QRIS
                </a>

                <div class="mt-5 rounded-xl px-4 py-3 text-center">
                    <p class="text-xs text-gray-500 dark:text-gray-300">
                        Total yang harus dibayar
                    </p>
                    <p class="mt-1 text-2xl font-bold tracking-tight text-gray-800 dark:text-white">
                        Rp{{ number_format($transaction->total_price, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            {{-- PAYMENT INSTRUCTIONS --}}

            <div class="flex flex-col justify-center">
                <div>
                    <h2 class="text-base font-bold text-gray-800 dark:text-gray-50">
                        Langkah Pembayaran
                    </h2>
                </div>

                <div class="mt-5 space-y-5">

                    {{-- STEP 1 --}}

                    <div class="flex items-start gap-3">
                        <div
                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-gray-800 text-xs font-bold text-white dark:bg-gray-100 dark:text-gray-800">
                            1
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800 dark:text-gray-100">
                                Scan atau Download QRIS
                            </p>
                            {{-- <p class="mt-1 text-xs leading-relaxed text-gray-500 dark:text-gray-400">
                                Scan QRIS menggunakan aplikasi mobile banking atau dompet digital dari perangkat lain.
                                Jika menggunakan perangkat yang sama, download gambar QRIS terlebih dahulu, lalu gunakan
                                fitur scan dari galeri jika aplikasi pembayaran Anda mendukungnya.
                            </p> --}}
                        </div>
                    </div>

                    {{-- STEP 2 --}}

                    <div class="flex items-start gap-3">
                        <div
                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-gray-800 text-xs font-bold text-white dark:bg-gray-100 dark:text-gray-800">
                            2
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800 dark:text-gray-100">
                                Masukkan Nominal Pembayaran Rp{{ number_format($transaction->total_price, 0, ',', '.') }}
                            </p>
                            {{-- <p class="mt-1 text-xs leading-relaxed text-gray-500 dark:text-gray-400">
                                Masukkan nominal pembayaran sesuai total pesanan berikut:
                            </p> --}}
                            {{-- <p
                                class="mt-2 inline-block rounded-lg bg-gray-100 px-3 py-2 text-sm font-bold text-gray-800 dark:bg-gray-600 dark:text-white">
                                Rp{{ number_format($transaction->total_price, 0, ',', '.') }}
                            </p> --}}
                        </div>
                    </div>

                    {{-- STEP 3 --}}

                    <div class="flex items-start gap-3">
                        <div
                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-gray-800 text-xs font-bold text-white dark:bg-gray-100 dark:text-gray-800">
                            3
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800 dark:text-gray-100">
                                Upload Bukti Pembayaran
                            </p>
                            {{-- <p class="mt-1 text-xs leading-relaxed text-gray-500 dark:text-gray-400">
                                Setelah pembayaran berhasil, simpan bukti transaksi dan unggah melalui formulir di bawah.
                            </p> --}}
                        </div>
                    </div>

                    {{-- STEP 4 --}}

                    <div class="flex items-start gap-3">
                        <div
                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-gray-800 text-xs font-bold text-white dark:bg-gray-100 dark:text-gray-800">
                            4
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800 dark:text-gray-100">
                                Tunggu Verifikasi Admin
                            </p>
                            {{-- <p class="mt-1 text-xs leading-relaxed text-gray-500 dark:text-gray-400">
                                Bukti pembayaran akan diperiksa oleh admin. Pesanan Anda akan diproses setelah pembayaran
                                berhasil diverifikasi.
                            </p> --}}
                        </div>
                    </div>
                </div>

                {{-- PAYMENT PROOF FORM --}}

                <form action="{{ route('transaction.checkout', $transaction->id) }}" method="POST"
                    enctype="multipart/form-data" class="mt-6 border-t border-gray-200 pt-5 dark:border-gray-600">
                    @csrf
                    @method('PATCH')

                    <label for="payment_photo" class="mb-2 block text-sm font-semibold text-gray-700 dark:text-gray-200">
                        Bukti Pembayaran
                    </label>
                    <input type="file" name="payment_photo" id="payment_photo" accept="image/*" required
                        class="block w-full cursor-pointer rounded-xl border border-gray-200 bg-white text-sm text-gray-600 file:mr-3 file:cursor-pointer file:border-0 file:bg-gray-100 file:px-4 file:py-3 file:text-xs file:font-semibold file:text-gray-700 hover:file:bg-gray-200 dark:border-gray-500 dark:bg-gray-600 dark:text-gray-200 dark:file:bg-gray-500 dark:file:text-white">

                    @error('payment_photo')
                        <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                    @enderror

                    <button type="submit"
                        class="mt-4 flex w-full items-center justify-center gap-2 rounded-xl bg-gray-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-gray-700 active:scale-[0.98] dark:bg-gray-100 dark:text-gray-800 dark:hover:bg-gray-200">
                        Kirim Bukti Pembayaran
                        <x-icon.icon-chevron-right class="h-4 w-4" />
                    </button>
                </form>
            </div>
        </section>

        {{-- PURCHASE DETAILS --}}

        <section
            class="rounded-2xl border border-gray-200 bg-white/60 p-5 backdrop-blur-md dark:border-gray-600 dark:bg-gray-700/50">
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


        <div class="space-y-4 mt-4 lg:col-span-2">

            {{-- VEHICLE PROFILE --}}

            <section
                class="overflow-hidden rounded-2xl border border-gray-200 bg-white/60 backdrop-blur-md dark:border-gray-600 dark:bg-gray-700/50">
                <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-[200px_1fr] sm:p-5">
                    <div class="aspect-[4/3] overflow-hidden rounded-xl bg-gray-100 dark:bg-gray-600">
                        @if ($transaction->vehicle->profile)
                            <img src="{{ asset('storage/' . $transaction->vehicle->profile) }}"
                                alt="{{ $transaction->vehicle->brand }} {{ $transaction->vehicle->model }}"
                                class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center text-sm text-gray-400 dark:text-gray-300">
                                Foto tidak tersedia
                            </div>
                        @endif
                    </div>

                    <div class="min-w-0">
                        {{-- <span
                                class="inline-flex rounded-lg bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600 dark:bg-gray-600 dark:text-gray-200">
                                {{ $transaction->vehicle->type?->name ?? 'Kendaraan' }}
                            </span> --}}

                        <h2 class="mt-2 text-xl font-bold text-gray-800 dark:text-white">
                            {{ $transaction->vehicle->brand }} {{ $transaction->vehicle->model }}
                        </h2>

                        {{-- <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    {{ $transaction->vehicle->year }} · {{ $transaction->vehicle->color }}
                                </p> --}}

                        <p class="mt-3 text-sm leading-6 text-gray-500 dark:text-gray-300">
                            {{ $transaction->vehicle->description ?: 'Tidak ada deskripsi kendaraan.' }}
                        </p>

                        {{-- <div
                            class="mt-4 flex items-center justify-between gap-3 border-t border-gray-100 pt-3 dark:border-gray-600">
                            <span class="text-sm text-gray-500 dark:text-gray-400">
                                Harga sewa
                            </span>
                            <span class="font-bold text-gray-800 dark:text-white">
                                Rp{{ number_format($transaction->vehicle->price_amount, 0, ',', '.') }}
                                <span class="text-xs font-normal text-gray-500 dark:text-gray-400">/ hari</span>
                            </span>
                        </div> --}}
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
                            {{ $transaction->vehicle->brand }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Model</p>
                        <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                            {{ $transaction->vehicle->model }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Tahun</p>
                        <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                            {{ $transaction->vehicle->year }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Warna</p>
                        <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                            {{ $transaction->vehicle->color ?: '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Transmisi</p>
                        <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                            {{ $transaction->vehicle->transmission?->name ?? '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Bahan bakar</p>
                        <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                            {{ $transaction->vehicle->fuel_type ?: '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Kapasitas mesin</p>
                        <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                            {{ $transaction->vehicle->engine_capacity ?: '-' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Jumlah kursi</p>
                        <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                            {{ $transaction->vehicle->seats ?: '-' }} kursi
                        </p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Jenis</p>
                        <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                            {{ $transaction->vehicle->type->name ?: '-' }}
                        </p>
                    </div>
                </div>
            </section>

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
                            Lama penyewaan
                        </p>
                        <p class="mt-1 text-sm font-semibold text-gray-800 dark:text-gray-100">
                            {{ $transaction->rental_time }} Hari
                        </p>
                    </div>
                </div>
            </section>
        </div>
    </div>
@endsection
