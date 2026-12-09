@extends('layouts.admin')

@section('content')
    <section class="w-full">

        {{-- HEADER --}}

        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-gray-800 dark:text-white sm:text-3xl">Pengaturan Breadcrumb</h1>
                <p class="mt-1 hidden text-sm text-gray-500 dark:text-gray-400 sm:block">Kelola nama dan deskripsi breadcrumb yang digunakan pada halaman aplikasi.</p>
            </div>
            @if ($breadcrumb)
                <a href="{{ route('breadcrumb.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gray-800 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-gray-700 dark:bg-gray-600 dark:hover:bg-gray-500">
                    Edit Pengaturan
                </a>
            @else
                <a href="{{ route('breadcrumb.create') }}" class="inline-flex items-center justify-center gap-2 rounded-xl bg-gray-800 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-gray-700 dark:bg-gray-600 dark:hover:bg-gray-500">
                    Buat Pengaturan
                </a>
            @endif
        </div>

        @if ($breadcrumb)

            {{-- SUMMARY --}}

            <div class="mb-6 grid grid-cols-2 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl bg-white p-5 dark:border dark:border-gray-600 dark:bg-gray-700">
                    <div class="mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-gray-600 dark:text-gray-200">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
                        </svg>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Breadcrumb</p>
                    <p class="mt-1 text-xl font-semibold text-gray-800 dark:text-white">6</p>
                </div>
                <div class="rounded-2xl bg-white p-5 dark:border dark:border-gray-600 dark:bg-gray-700">
                    <div class="mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-gray-600 dark:text-gray-200">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75v10.5m-5.25-5.25h10.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Halaman Mitra</p>
                    <p class="mt-1 text-xl font-semibold text-gray-800 dark:text-white">5</p>
                </div>
                <div class="col-span-2 rounded-2xl bg-white p-5 dark:border dark:border-gray-600 dark:bg-gray-700 sm:col-span-1">
                    <div class="mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-gray-100 text-gray-700 dark:bg-gray-600 dark:text-gray-200">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 6.75h15m-15 5.25h15m-15 5.25h15" />
                        </svg>
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Halaman Pengguna</p>
                    <p class="mt-1 text-xl font-semibold text-gray-800 dark:text-white">1</p>
                </div>
            </div>

            {{-- BREADCRUMB SETTINGS --}}

            <div class="overflow-hidden rounded-2xl bg-white dark:border dark:border-gray-600 dark:bg-gray-700">
                <div class="border-b border-gray-200 p-5 dark:border-gray-600 sm:p-6">
                    <h2 class="font-semibold text-gray-800 dark:text-white">Informasi Breadcrumb</h2>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Ringkasan seluruh nama dan deskripsi breadcrumb yang digunakan dalam aplikasi.</p>
                </div>
                <div class="divide-y divide-gray-200 dark:divide-gray-600">

                    {{-- USER PAGES --}}

                    <div class="bg-gray-50/70 px-5 py-3 dark:bg-gray-600/30">
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-300">Halaman Pengguna</p>
                    </div>
                    <div class="flex flex-col gap-1 p-5 sm:flex-row sm:items-center sm:p-6">
                        <div class="sm:w-56">
                            <p class="text-sm font-medium text-gray-800 dark:text-white">Riwayat Pengguna</p>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-700 dark:text-gray-200">{{ $breadcrumb->user_history }}</p>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $breadcrumb->user_history_description }}</p>
                        </div>
                    </div>

                    {{-- MITRA PAGES --}}

                    <div class="bg-gray-50/70 px-5 py-3 dark:bg-gray-600/30">
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-300">Halaman Mitra</p>
                    </div>
                    <div class="flex flex-col gap-1 p-5 sm:flex-row sm:items-center sm:p-6">
                        <div class="sm:w-56">
                            <p class="text-sm font-medium text-gray-800 dark:text-white">Lokasi Penjemputan</p>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-700 dark:text-gray-200">{{ $breadcrumb->mitra_pickup_location }}</p>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $breadcrumb->mitra_pickup_location_description }}</p>
                        </div>
                    </div>
                    <div class="flex flex-col gap-1 p-5 sm:flex-row sm:items-center sm:p-6">
                        <div class="sm:w-56">
                            <p class="text-sm font-medium text-gray-800 dark:text-white">Daftar Kendaraan</p>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-700 dark:text-gray-200">{{ $breadcrumb->mitra_vehicle_index }}</p>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $breadcrumb->mitra_vehicle_index_description }}</p>
                        </div>
                    </div>
                    <div class="flex flex-col gap-1 p-5 sm:flex-row sm:items-center sm:p-6">
                        <div class="sm:w-56">
                            <p class="text-sm font-medium text-gray-800 dark:text-white">Tambah Kendaraan</p>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-700 dark:text-gray-200">{{ $breadcrumb->mitra_vehicle_create }}</p>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $breadcrumb->mitra_vehicle_create_description }}</p>
                        </div>
                    </div>
                    <div class="flex flex-col gap-1 p-5 sm:flex-row sm:items-center sm:p-6">
                        <div class="sm:w-56">
                            <p class="text-sm font-medium text-gray-800 dark:text-white">Detail Kendaraan</p>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-700 dark:text-gray-200">{{ $breadcrumb->mitra_vehicle_show }}</p>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $breadcrumb->mitra_vehicle_show_description }}</p>
                        </div>
                    </div>
                    <div class="flex flex-col gap-1 p-5 sm:flex-row sm:items-center sm:p-6">
                        <div class="sm:w-56">
                            <p class="text-sm font-medium text-gray-800 dark:text-white">Edit Kendaraan</p>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-700 dark:text-gray-200">{{ $breadcrumb->mitra_vehicle_edit }}</p>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $breadcrumb->mitra_vehicle_edit_description }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @else

            {{-- EMPTY STATE --}}

            <div class="rounded-2xl bg-white px-5 py-12 text-center dark:border dark:border-gray-600 dark:bg-gray-700 sm:px-8">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-600 dark:bg-gray-600 dark:text-gray-200">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-7 w-7">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h7.5M8.25 10.5h7.5m-7.5 3.75h4.5M6.75 3.75h10.5A2.25 2.25 0 0 1 19.5 6v12a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 18V6a2.25 2.25 0 0 1 2.25-2.25Z" />
                    </svg>
                </div>
                <h2 class="text-lg font-semibold text-gray-800 dark:text-white">Pengaturan Belum Tersedia</h2>
                <p class="mx-auto mt-2 max-w-md text-sm text-gray-500 dark:text-gray-400">Belum ada data breadcrumb yang tersimpan. Silakan buat pengaturan terlebih dahulu agar nama dan deskripsi breadcrumb dapat digunakan pada halaman aplikasi.</p>
                <a href="{{ route('breadcrumb.create') }}" class="mt-6 inline-flex items-center justify-center gap-2 rounded-xl bg-gray-800 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-gray-700 dark:bg-gray-600 dark:hover:bg-gray-500">
                    Buat Pengaturan
                </a>
            </div>
        @endif
    </section>
@endsection