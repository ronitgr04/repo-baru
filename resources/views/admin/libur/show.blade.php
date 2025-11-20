@extends('layouts.content')

@section('content')
    <!DOCTYPE html>
    <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

        <title>Laravel</title>

        @vite('resources/css/app.css')
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    </head>
    <div class="container mx-auto px-4 py-6">
        {{-- Breadcrumb --}}
        <nav class="flex mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('admin.dashboard') }}"
                        class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                        <svg class="w-3 h-3 mr-2.5" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z" />
                        </svg>
                        Dashboard
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-3 h-3 text-gray-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"></path>
                        </svg>
                        <a href="{{ route('admin.libur.index') }}"
                            class="text-sm font-medium text-gray-700 hover:text-blue-600">Libur</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-3 h-3 text-gray-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"></path>
                        </svg>
                        <span class="text-sm font-medium text-gray-500">Detail</span>
                    </div>
                </li>
            </ol>
        </nav>

        {{-- Header --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
            <div class="mb-4 md:mb-0">
                <div class="flex items-center mb-2">
                    <h1 class="text-3xl font-bold text-gray-800 mr-3">{{ $libur->nama_libur }}</h1>
                    <span
                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $libur->status_badge_class }}">
                        {{ $libur->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </div>
                <div class="flex items-center text-gray-600">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                        </path>
                    </svg>
                    @if ($libur->tanggal_mulai->format('Y-m-d') === $libur->tanggal_selesai->format('Y-m-d'))
                        {{ $libur->tanggal_mulai_formatted }}
                    @else
                        {{ $libur->tanggal_mulai->format('d/m/Y') }} - {{ $libur->tanggal_selesai->format('d/m/Y') }}
                    @endif
                    <span class="ml-2 text-blue-600 font-medium">({{ $libur->durasi_hari }} hari)</span>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.libur.edit', $libur) }}"
                    class="inline-flex items-center px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-medium rounded-lg transition duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                        </path>
                    </svg>
                    Edit
                </a>

                <form method="POST" action="{{ route('admin.libur.toggle-status', $libur) }}" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" onclick="return confirm('Yakin ingin mengubah status libur ini?')"
                        class="inline-flex items-center px-4 py-2 {{ $libur->is_active ? 'bg-red-500 hover:bg-red-600' : 'bg-green-500 hover:bg-green-600' }} text-white font-medium rounded-lg transition duration-200">
                        @if ($libur->is_active)
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636">
                                </path>
                            </svg>
                            Nonaktifkan
                        @else
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg>
                            Aktifkan
                        @endif
                    </button>
                </form>

                <a href="{{ route('admin.libur.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-lg transition duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        {{-- Alerts --}}
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6" role="alert">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd"></path>
                    </svg>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        {{-- Status Current --}}
        @if ($libur->isCurrentlyActive())
            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-green-400 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <div>
                        <h3 class="text-sm font-medium text-green-800">Libur Sedang Berlangsung</h3>
                        <p class="text-sm text-green-700 mt-1">Hari libur ini sedang aktif dan memengaruhi sistem absensi.
                        </p>
                    </div>
                </div>
            </div>
        @elseif($libur->tanggal_mulai->isFuture())
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-blue-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <h3 class="text-sm font-medium text-blue-800">Libur Akan Datang</h3>
                        <p class="text-sm text-blue-700 mt-1">
                            Hari libur akan dimulai dalam {{ $libur->tanggal_mulai->diffInDays(now()) }} hari lagi.
                        </p>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-6">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <div>
                        <h3 class="text-sm font-medium text-gray-700">Libur Telah Selesai</h3>
                        <p class="text-sm text-gray-600 mt-1">
                            Hari libur berakhir {{ $libur->tanggal_selesai->diffForHumans() }}.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Main Content --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Detail Information --}}
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-sm border">
                    <div class="p-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Detail Informasi</h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Left Column --}}
                            <div class="space-y-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Nama Libur</dt>
                                    <dd class="mt-1 text-sm text-gray-900 font-medium">{{ $libur->nama_libur }}</dd>
                                </div>

                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Periode</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                </path>
                                            </svg>
                                            <div>
                                                <div class="font-medium">Mulai: {{ $libur->tanggal_mulai_formatted }}
                                                </div>
                                                <div class="text-gray-600">Selesai:
                                                    {{ $libur->tanggal_selesai_formatted }}</div>
                                            </div>
                                        </div>
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Durasi</dt>
                                    <dd class="mt-1 text-sm text-gray-900">
                                        <span
                                            class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $libur->durasi_hari }} hari
                                        </span>
                                    </dd>
                                </div>
                            </div>

                            {{-- Right Column --}}
                            <div class="space-y-4">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Jenis Libur</dt>
                                    <dd class="mt-1">
                                        <span
                                            class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $libur->jenis_libur_badge_class }}">
                                            {{ $jenisLiburOptions[$libur->jenis_libur] ?? $libur->jenis_libur }}
                                        </span>
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                                    <dd class="mt-1">
                                        <span
                                            class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $libur->status_badge_class }}">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 8 8">
                                                <circle cx="4" cy="4" r="3" />
                                            </svg>
                                            {{ $libur->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Level Pengelola</dt>
                                    <dd class="mt-1 text-sm text-gray-900">{{ $libur->level }}</dd>
                                </div>
                            </div>
                        </div>

                        {{-- Keterangan --}}
                        @if ($libur->keterangan)
                            <div class="mt-6 pt-4 border-t border-gray-200">
                                <dt class="text-sm font-medium text-gray-500 mb-2">Keterangan</dt>
                                <dd class="text-sm text-gray-900 bg-gray-50 p-3 rounded-md">
                                    {{ $libur->keterangan }}
                                </dd>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Timeline/Calendar View --}}
                <div class="mt-6 bg-white rounded-lg shadow-sm border">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Timeline Libur</h3>

                        <div class="relative">
                            <div class="absolute left-4 top-0 bottom-0 w-0.5 bg-gray-200"></div>

                            {{-- Start Date --}}
                            <div class="relative flex items-start pb-6">
                                <div class="flex-shrink-0">
                                    <div class="flex items-center justify-center w-8 h-8 bg-green-500 rounded-full">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">Mulai Libur</div>
                                    <div class="text-sm text-gray-500">{{ $libur->tanggal_mulai_formatted }}</div>
                                    <div class="text-xs text-gray-400">{{ $libur->tanggal_mulai->format('H:i') }}</div>
                                </div>
                            </div>

                            {{-- End Date --}}
                            <div class="relative flex items-start">
                                <div class="flex-shrink-0">
                                    <div class="flex items-center justify-center w-8 h-8 bg-red-500 rounded-full">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">Selesai Libur</div>
                                    <div class="text-sm text-gray-500">{{ $libur->tanggal_selesai_formatted }}</div>
                                    <div class="text-xs text-gray-400">23:59</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-6">
                {{-- Quick Stats --}}
                <div class="bg-white rounded-lg shadow-sm border">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Statistik</h3>

                        <div class="space-y-4">
                            <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                                <div>
                                    <div class="text-sm font-medium text-blue-900">Durasi</div>
                                    <div class="text-lg font-bold text-blue-600">{{ $libur->durasi_hari }}</div>
                                    <div class="text-xs text-blue-700">hari</div>
                                </div>
                                <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>

                            @if ($libur->tanggal_mulai->isFuture())
                                <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                                    <div>
                                        <div class="text-sm font-medium text-yellow-900">Dimulai dalam</div>
                                        <div class="text-lg font-bold text-yellow-600">
                                            {{ $libur->tanggal_mulai->diffInDays(now()) }}</div>
                                        <div class="text-xs text-yellow-700">hari lagi</div>
                                    </div>
                                    <svg class="w-8 h-8 text-yellow-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            @elseif($libur->tanggal_selesai->isPast())
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">Berakhir</div>
                                        <div class="text-lg font-bold text-gray-600">
                                            {{ $libur->tanggal_selesai->diffInDays(now()) }}</div>
                                        <div class="text-xs text-gray-700">hari lalu</div>
                                    </div>
                                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- System Information --}}
                <div class="bg-white rounded-lg shadow-sm border">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Sistem</h3>

                        <div class="space-y-3">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500">ID Libur</span>
                                <span class="font-mono text-gray-900">#{{ $libur->id }}</span>
                            </div>

                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500">Dibuat</span>
                                <span class="text-gray-900">{{ $libur->created_at->format('d/m/Y H:i') }}</span>
                            </div>

                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-500">Diperbarui</span>
                                <span class="text-gray-900">{{ $libur->updated_at->format('d/m/Y H:i') }}</span>
                            </div>

                            @if ($libur->created_at != $libur->updated_at)
                                <div class="flex justify-between items-center text-sm">
                                    <span class="text-gray-500">Terakhir diubah</span>
                                    <span class="text-gray-900">{{ $libur->updated_at->diffForHumans() }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div class="bg-white rounded-lg shadow-sm border">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Aksi Cepat</h3>

                        <div class="space-y-2">
                            <a href="{{ route('admin.libur.edit', $libur) }}"
                                class="w-full inline-flex items-center justify-center px-3 py-2 border border-yellow-300 text-sm font-medium rounded-md text-yellow-700 bg-yellow-50 hover:bg-yellow-100 transition duration-200">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                    </path>
                                </svg>
                                Edit Libur
                            </a>

                            <a href="{{ route('admin.libur.create') }}"
                                class="w-full inline-flex items-center justify-center px-3 py-2 border border-blue-300 text-sm font-medium rounded-md text-blue-700 bg-blue-50 hover:bg-blue-100 transition duration-200">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4"></path>
                                </svg>
                                Tambah Libur Baru
                            </a>

                            <button onclick="window.print()"
                                class="w-full inline-flex items-center justify-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 transition duration-200">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                                    </path>
                                </svg>
                                Cetak Detail
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Danger Zone --}}
                <div class="bg-white rounded-lg shadow-sm border border-red-200">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-red-800 mb-4">Zona Bahaya</h3>

                        <div class="space-y-3">
                            <p class="text-sm text-red-600">
                                Tindakan di bawah ini tidak dapat dibatalkan dan akan memengaruhi sistem absensi.
                            </p>

                            <form method="POST" action="{{ route('admin.libur.destroy', $libur) }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    onclick="return confirm('PERINGATAN!\n\nYakin ingin menghapus hari libur {{ $libur->nama_libur }}?\n\nData yang dihapus tidak dapat dikembalikan dan akan memengaruhi sistem absensi.')"
                                    class="w-full inline-flex items-center justify-center px-3 py-2 border border-red-300 text-sm font-medium rounded-md text-red-700 bg-red-50 hover:bg-red-100 transition duration-200">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                        </path>
                                    </svg>
                                    Hapus Libur
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            .print-only {
                display: block !important;
            }

            body {
                background: white !important;
            }

            .container {
                max-width: none !important;
                margin: 0 !important;
                padding: 20px !important;
            }

            .shadow-sm,
            .shadow,
            .shadow-md {
                box-shadow: none !important;
                border: 1px solid #e5e7eb !important;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add print functionality
            window.addEventListener('beforeprint', function() {
                document.title = 'Detail Libur - {{ $libur->nama_libur }}';
            });

            // Keyboard shortcuts
            document.addEventListener('keydown', function(e) {
                // Ctrl+E for Edit
                if ((e.ctrlKey || e.metaKey) && e.key === 'e') {
                    e.preventDefault();
                    window.location.href = '{{ route('admin.libur.edit', $libur) }}';
                }

                // Ctrl+P for Print
                if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                    e.preventDefault();
                    window.print();
                }

                // Escape for Back
                if (e.key === 'Escape') {
                    window.location.href = '{{ route('admin.libur.index') }}';
                }
            });
        });
    </script>
@endpush
