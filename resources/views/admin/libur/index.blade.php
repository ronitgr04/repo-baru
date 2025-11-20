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
        {{-- Header Section --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Manajemen Hari Libur</h1>
                <p class="text-gray-600">Kelola data hari libur dan cuti bersama</p>
            </div>
            <div class="mt-4 md:mt-0">
                <a href="{{ route('admin.libur.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-sm transition duration-200">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tambah Libur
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

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6" role="alert">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                            clip-rule="evenodd"></path>
                    </svg>
                    {{ session('error') }}
                </div>
            </div>
        @endif

        {{-- Filter Section --}}
        <div class="bg-white rounded-lg shadow-sm border mb-6">
            <div class="p-4">
                <form method="GET" action="{{ route('admin.libur.index') }}"
                    class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    {{-- Search --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cari Libur</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama libur..."
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                    </div>

                    {{-- Jenis Libur --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Libur</label>
                        <select name="jenis_libur"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Jenis</option>
                            @foreach ($jenisLiburOptions as $key => $label)
                                <option value="{{ $key }}" {{ request('jenis_libur') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tahun --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
                        <select name="year"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Tahun</option>
                            @foreach ($years as $year)
                                <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif
                            </option>
                        </select>
                    </div>

                    {{-- Filter Buttons --}}
                    <div class="md:col-span-4 flex flex-wrap gap-2">
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            Filter
                        </button>
                        <a href="{{ route('admin.libur.index') }}"
                            class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-lg transition duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                </path>
                            </svg>
                            Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Cards Grid --}}
        @if ($liburs->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
                @foreach ($liburs as $libur)
                    <div class="bg-white rounded-lg shadow-sm border hover:shadow-md transition-shadow duration-200">
                        {{-- Card Header --}}
                        <div class="p-4 border-b border-gray-100">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="text-lg font-semibold text-gray-800 leading-tight">
                                    {{ $libur->nama_libur }}
                                </h3>
                                <div class="flex items-center space-x-2">
                                    {{-- Status Badge --}}
                                    <span
                                        class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $libur->status_badge_class }}">
                                        {{ $libur->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                            </div>

                            {{-- Jenis Libur Badge --}}
                            <span
                                class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $libur->jenis_libur_badge_class }}">
                                {{ $jenisLiburOptions[$libur->jenis_libur] }}
                            </span>
                        </div>

                        {{-- Card Body --}}
                        <div class="p-4">
                            {{-- Tanggal --}}
                            <div class="flex items-center text-sm text-gray-600 mb-2">
                                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                    </path>
                                </svg>
                                <div>
                                    @if ($libur->tanggal_mulai->format('Y-m-d') === $libur->tanggal_selesai->format('Y-m-d'))
                                        {{ $libur->tanggal_mulai_formatted }}
                                    @else
                                        {{ $libur->tanggal_mulai->format('d/m/Y') }} -
                                        {{ $libur->tanggal_selesai->format('d/m/Y') }}
                                    @endif
                                    <span class="text-blue-600 font-medium">({{ $libur->durasi_hari }} hari)</span>
                                </div>
                            </div>

                            {{-- Keterangan --}}
                            @if ($libur->keterangan)
                                <div class="flex items-start text-sm text-gray-600 mb-3">
                                    <svg class="w-4 h-4 mr-2 mt-0.5 text-gray-400 flex-shrink-0" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <p class="leading-relaxed">{{ $libur->keterangan }}</p>
                                </div>
                            @endif

                            {{-- Status Periode --}}
                            <div class="flex items-center text-xs text-gray-500 mb-4">
                                @if ($libur->isCurrentlyActive())
                                    <span
                                        class="inline-flex items-center px-2 py-1 bg-green-100 text-green-700 rounded-full">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 8 8">
                                            <circle cx="4" cy="4" r="3" />
                                        </svg>
                                        Sedang Berlangsung
                                    </span>
                                @elseif($libur->tanggal_mulai->isFuture())
                                    <span
                                        class="inline-flex items-center px-2 py-1 bg-blue-100 text-blue-700 rounded-full">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Akan Datang
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-2 py-1 bg-gray-100 text-gray-700 rounded-full">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Selesai
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Card Footer --}}
                        <div class="px-4 py-3 bg-gray-50 border-t border-gray-100 flex justify-between items-center">
                            {{-- Timestamps --}}
                            <div class="text-xs text-gray-500">
                                <div>Dibuat: {{ $libur->created_at->format('d/m/Y H:i') }}</div>
                                @if ($libur->created_at != $libur->updated_at)
                                    <div>Diupdate: {{ $libur->updated_at->format('d/m/Y H:i') }}</div>
                                @endif
                            </div>

                            {{-- Action Buttons --}}
                            <div class="flex items-center space-x-1">
                                {{-- View Button --}}
                                <a href="{{ route('admin.libur.show', $libur) }}"
                                    class="inline-flex items-center px-2 py-1 text-xs font-medium text-blue-600 hover:text-blue-800 hover:bg-blue-50 rounded transition duration-200"
                                    title="Lihat Detail">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                </a>

                                {{-- Edit Button --}}
                                <a href="{{ route('admin.libur.edit', $libur) }}"
                                    class="inline-flex items-center px-2 py-1 text-xs font-medium text-yellow-600 hover:text-yellow-800 hover:bg-yellow-50 rounded transition duration-200"
                                    title="Edit">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                        </path>
                                    </svg>
                                </a>

                                {{-- Toggle Status --}}
                                <form method="POST" action="{{ route('admin.libur.toggle-status', $libur) }}"
                                    class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        onclick="return confirm('Yakin ingin mengubah status libur ini?')"
                                        class="inline-flex items-center px-2 py-1 text-xs font-medium {{ $libur->is_active ? 'text-red-600 hover:text-red-800 hover:bg-red-50' : 'text-green-600 hover:text-green-800 hover:bg-green-50' }} rounded transition duration-200"
                                        title="{{ $libur->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        @if ($libur->is_active)
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636">
                                                </path>
                                            </svg>
                                        @else
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        @endif
                                    </button>
                                </form>

                                {{-- Delete Button --}}
                                <form method="POST" action="{{ route('admin.libur.destroy', $libur) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        onclick="return confirm('Yakin ingin menghapus libur {{ $libur->nama_libur }}? Data ini tidak dapat dikembalikan!')"
                                        class="inline-flex items-center px-2 py-1 text-xs font-medium text-red-600 hover:text-red-800 hover:bg-red-50 rounded transition duration-200"
                                        title="Hapus">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="bg-white rounded-lg shadow-sm border p-4">
                {{ $liburs->withQueryString()->links() }}
            </div>
        @else
            {{-- Empty State --}}
            <div class="bg-white rounded-lg shadow-sm border p-8 text-center">
                <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak Ada Data Libur</h3>
                <p class="text-gray-500 mb-4">
                    @if (request()->hasAny(['search', 'jenis_libur', 'year', 'status']))
                        Tidak ditemukan data libur dengan filter yang dipilih.
                    @else
                        Belum ada data hari libur yang tersedia.
                    @endif
                </p>
                @if (request()->hasAny(['search', 'jenis_libur', 'year', 'status']))
                    <a href="{{ route('admin.libur.index') }}"
                        class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-lg transition duration-200">
                        Reset Filter
                    </a>
                @else
                    <a href="{{ route('admin.libur.create') }}"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4">
                            </path>
                        </svg>
                        Tambah Libur Pertama
                    </a>
                @endif
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        // Auto submit form when filter changes
        document.addEventListener('DOMContentLoaded', function() {
            const selects = document.querySelectorAll(
                'select[name="jenis_libur"], select[name="year"], select[name="status"]');
            selects.forEach(select => {
                select.addEventListener('change', function() {
                    // Optional: Auto-submit on change
                    // this.form.submit();
                });
            });

            // Search input with debounce
            const searchInput = document.querySelector('input[name="search"]');
            if (searchInput) {
                let timeout;
                searchInput.addEventListener('input', function() {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => {
                        // Optional: Auto-submit on search
                        // this.form.submit();
                    }, 500);
                });
            }
        });
    </script>
@endpush
