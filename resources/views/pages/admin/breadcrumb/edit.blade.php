@extends('layouts.admin')

@section('content')
    <section class="w-full">

        {{-- HEADER --}}

        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-gray-800 dark:text-white sm:text-3xl">
                    {{ $breadcrumb ? 'Edit Breadcrumb' : 'Buat Breadcrumb' }}
                </h1>
                <p class="mt-1 hidden text-sm text-gray-500 dark:text-gray-400 sm:block">
                    Atur nama dan deskripsi breadcrumb pada halaman aplikasi RentalCar.
                </p>
            </div>
            <a href="{{ route('breadcrumb.index') }}"
                class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-4 focus:ring-gray-200/50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600 sm:w-auto">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m15 19-7-7 7-7" />
                </svg>
                Kembali
            </a>
        </div>

        {{-- FORM --}}

        <form action="{{ $breadcrumb ? route('breadcrumb.update', $breadcrumb->id) : route('breadcrumb.store') }}"
            method="POST">
            @csrf
            @if ($breadcrumb)
                @method('PUT')
            @endif
            <div class="rounded-2xl bg-white dark:border dark:border-gray-600 dark:bg-gray-700">

                {{-- USER PAGES --}}

                <div class="border-b border-gray-200 p-5 dark:border-gray-600 sm:p-6">
                    <h2 class="font-semibold text-gray-800 dark:text-white">User Pages</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Pengaturan breadcrumb untuk halaman pengguna.
                    </p>
                </div>
                <div class="space-y-6 p-5 sm:p-6">
                    <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-200">
                        Riwayat
                    </h3>
                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="user_history"
                                class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                Nama Breadcrumb
                            </label>
                            <input type="text" id="user_history" name="user_history"
                                value="{{ old('user_history', $breadcrumb?->user_history) }}"
                                placeholder="Contoh: Riwayat Transaksi"
                                class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-gray-400 focus:ring-4 focus:ring-gray-200/40 dark:border-gray-600 dark:bg-gray-600 dark:text-white dark:placeholder-gray-400 dark:focus:border-gray-400 dark:focus:ring-gray-500/30">
                            @error('user_history')
                                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="user_history_description"
                                class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                Deskripsi Breadcrumb
                            </label>
                            <input type="text" id="user_history_description" name="user_history_description"
                                value="{{ old('user_history_description', $breadcrumb?->user_history_description) }}"
                                placeholder="Deskripsi singkat halaman"
                                class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-gray-400 focus:ring-4 focus:ring-gray-200/40 dark:border-gray-600 dark:bg-gray-600 dark:text-white dark:placeholder-gray-400 dark:focus:border-gray-400 dark:focus:ring-gray-500/30">
                            @error('user_history_description')
                                <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- MITRA PAGES --}}

                <div class="border-y border-gray-200 p-5 dark:border-gray-600 sm:p-6">
                    <h2 class="font-semibold text-gray-800 dark:text-white">Mitra Pages</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        Pengaturan breadcrumb untuk halaman pengelolaan mitra dan kendaraan.
                    </p>
                </div>
                <div class="space-y-8 p-5 sm:p-6">

                    {{-- PICKUP LOCATION --}}

                    <div>
                        <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-200">
                            Pickup Location
                        </h3>
                        <div class="grid gap-6 sm:grid-cols-2">
                            <div>
                                <label for="mitra_pickup_location"
                                    class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                    Nama Breadcrumb
                                </label>
                                <input type="text" id="mitra_pickup_location" name="mitra_pickup_location"
                                    value="{{ old('mitra_pickup_location', $breadcrumb?->mitra_pickup_location) }}"
                                    placeholder="Contoh: Lokasi Penjemputan"
                                    class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-gray-400 focus:ring-4 focus:ring-gray-200/40 dark:border-gray-600 dark:bg-gray-600 dark:text-white dark:placeholder-gray-400 dark:focus:border-gray-400 dark:focus:ring-gray-500/30">
                                @error('mitra_pickup_location')
                                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="mitra_pickup_location_description"
                                    class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                    Deskripsi Breadcrumb
                                </label>
                                <input type="text" id="mitra_pickup_location_description"
                                    name="mitra_pickup_location_description"
                                    value="{{ old('mitra_pickup_location_description', $breadcrumb?->mitra_pickup_location_description) }}"
                                    placeholder="Deskripsi singkat halaman"
                                    class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-gray-400 focus:ring-4 focus:ring-gray-200/40 dark:border-gray-600 dark:bg-gray-600 dark:text-white dark:placeholder-gray-400 dark:focus:border-gray-400 dark:focus:ring-gray-500/30">
                                @error('mitra_pickup_location_description')
                                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- VEHICLE INDEX --}}

                    <div>
                        <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-200">
                            Vehicle Index
                        </h3>
                        <div class="grid gap-6 sm:grid-cols-2">
                            <div>
                                <label for="mitra_vehicle_index"
                                    class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                    Nama Breadcrumb
                                </label>
                                <input type="text" id="mitra_vehicle_index" name="mitra_vehicle_index"
                                    value="{{ old('mitra_vehicle_index', $breadcrumb?->mitra_vehicle_index) }}"
                                    placeholder="Contoh: Daftar Kendaraan"
                                    class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-gray-400 focus:ring-4 focus:ring-gray-200/40 dark:border-gray-600 dark:bg-gray-600 dark:text-white dark:placeholder-gray-400 dark:focus:border-gray-400 dark:focus:ring-gray-500/30">
                                @error('mitra_vehicle_index')
                                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="mitra_vehicle_index_description"
                                    class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                    Deskripsi Breadcrumb
                                </label>
                                <input type="text" id="mitra_vehicle_index_description"
                                    name="mitra_vehicle_index_description"
                                    value="{{ old('mitra_vehicle_index_description', $breadcrumb?->mitra_vehicle_index_description) }}"
                                    placeholder="Deskripsi singkat halaman"
                                    class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-gray-400 focus:ring-4 focus:ring-gray-200/40 dark:border-gray-600 dark:bg-gray-600 dark:text-white dark:placeholder-gray-400 dark:focus:border-gray-400 dark:focus:ring-gray-500/30">
                                @error('mitra_vehicle_index_description')
                                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- VEHICLE CREATE --}}

                    <div>
                        <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-200">
                            Vehicle Create
                        </h3>
                        <div class="grid gap-6 sm:grid-cols-2">
                            <div>
                                <label for="mitra_vehicle_create"
                                    class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                    Nama Breadcrumb
                                </label>
                                <input type="text" id="mitra_vehicle_create" name="mitra_vehicle_create"
                                    value="{{ old('mitra_vehicle_create', $breadcrumb?->mitra_vehicle_create) }}"
                                    placeholder="Contoh: Tambah Kendaraan"
                                    class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-gray-400 focus:ring-4 focus:ring-gray-200/40 dark:border-gray-600 dark:bg-gray-600 dark:text-white dark:placeholder-gray-400 dark:focus:border-gray-400 dark:focus:ring-gray-500/30">
                                @error('mitra_vehicle_create')
                                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="mitra_vehicle_create_description"
                                    class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                    Deskripsi Breadcrumb
                                </label>
                                <input type="text" id="mitra_vehicle_create_description"
                                    name="mitra_vehicle_create_description"
                                    value="{{ old('mitra_vehicle_create_description', $breadcrumb?->mitra_vehicle_create_description) }}"
                                    placeholder="Deskripsi singkat halaman"
                                    class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-gray-400 focus:ring-4 focus:ring-gray-200/40 dark:border-gray-600 dark:bg-gray-600 dark:text-white dark:placeholder-gray-400 dark:focus:border-gray-400 dark:focus:ring-gray-500/30">
                                @error('mitra_vehicle_create_description')
                                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- VEHICLE SHOW --}}

                    <div>
                        <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-200">
                            Vehicle Show
                        </h3>
                        <div class="grid gap-6 sm:grid-cols-2">
                            <div>
                                <label for="mitra_vehicle_show"
                                    class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                    Nama Breadcrumb
                                </label>
                                <input type="text" id="mitra_vehicle_show" name="mitra_vehicle_show"
                                    value="{{ old('mitra_vehicle_show', $breadcrumb?->mitra_vehicle_show) }}"
                                    placeholder="Contoh: Detail Kendaraan"
                                    class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-gray-400 focus:ring-4 focus:ring-gray-200/40 dark:border-gray-600 dark:bg-gray-600 dark:text-white dark:placeholder-gray-400 dark:focus:border-gray-400 dark:focus:ring-gray-500/30">
                                @error('mitra_vehicle_show')
                                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="mitra_vehicle_show_description"
                                    class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                    Deskripsi Breadcrumb
                                </label>
                                <input type="text" id="mitra_vehicle_show_description"
                                    name="mitra_vehicle_show_description"
                                    value="{{ old('mitra_vehicle_show_description', $breadcrumb?->mitra_vehicle_show_description) }}"
                                    placeholder="Deskripsi singkat halaman"
                                    class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-gray-400 focus:ring-4 focus:ring-gray-200/40 dark:border-gray-600 dark:bg-gray-600 dark:text-white dark:placeholder-gray-400 dark:focus:border-gray-400 dark:focus:ring-gray-500/30">
                                @error('mitra_vehicle_show_description')
                                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- VEHICLE EDIT --}}

                    <div>
                        <h3 class="mb-4 text-sm font-semibold text-gray-700 dark:text-gray-200">
                            Vehicle Edit
                        </h3>
                        <div class="grid gap-6 sm:grid-cols-2">
                            <div>
                                <label for="mitra_vehicle_edit"
                                    class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                    Nama Breadcrumb
                                </label>
                                <input type="text" id="mitra_vehicle_edit" name="mitra_vehicle_edit"
                                    value="{{ old('mitra_vehicle_edit', $breadcrumb?->mitra_vehicle_edit) }}"
                                    placeholder="Contoh: Edit Kendaraan"
                                    class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-gray-400 focus:ring-4 focus:ring-gray-200/40 dark:border-gray-600 dark:bg-gray-600 dark:text-white dark:placeholder-gray-400 dark:focus:border-gray-400 dark:focus:ring-gray-500/30">
                                @error('mitra_vehicle_edit')
                                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="mitra_vehicle_edit_description"
                                    class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                                    Deskripsi Breadcrumb
                                </label>
                                <input type="text" id="mitra_vehicle_edit_description"
                                    name="mitra_vehicle_edit_description"
                                    value="{{ old('mitra_vehicle_edit_description', $breadcrumb?->mitra_vehicle_edit_description) }}"
                                    placeholder="Deskripsi singkat halaman"
                                    class="block w-full rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-gray-400 focus:ring-4 focus:ring-gray-200/40 dark:border-gray-600 dark:bg-gray-600 dark:text-white dark:placeholder-gray-400 dark:focus:border-gray-400 dark:focus:ring-gray-500/30">
                                @error('mitra_vehicle_edit_description')
                                    <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ACTION --}}

            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('breadcrumb.index') }}"
                    class="inline-flex w-full items-center justify-center rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600 sm:w-auto">
                    Batal
                </a>
                <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-gray-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-gray-700 focus:outline-none focus:ring-4 focus:ring-gray-800/20 dark:bg-white dark:text-gray-800 dark:hover:bg-gray-200 dark:focus:ring-gray-50/20 sm:w-auto">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ $breadcrumb ? 'Simpan Perubahan' : 'Buat Breadcrumb' }}
                </button>
            </div>
        </form>
    </section>
@endsection
