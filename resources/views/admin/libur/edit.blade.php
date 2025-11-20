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
                        <span class="text-sm font-medium text-gray-500">Tambah</span>
                    </div>
                </li>
            </ol>
        </nav>

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">Tambah Hari Libur</h1>
                <p class="text-gray-600">Tambahkan data hari libur atau cuti bersama baru</p>
            </div>
            <a href="{{ route('admin.libur.index') }}"
                class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-lg transition duration-200">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                    </path>
                </svg>
                Kembali
            </a>
        </div>

        {{-- Alerts --}}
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

        {{-- Form Card --}}
        <div class="bg-white rounded-lg shadow-sm border">
            <form method="POST" action="{{ route('admin.libur.store') }}" class="p-6">
                @csrf

                {{-- Form Header --}}
                <div class="mb-6 pb-4 border-b border-gray-200">
                    <h2 class="text-lg font-semibold text-gray-800">Informasi Hari Libur</h2>
                    <p class="text-sm text-gray-600 mt-1">Lengkapi form di bawah untuk menambah data hari libur</p>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {{-- Left Column --}}
                    <div class="space-y-6">
                        {{-- Nama Libur --}}
                        <div>
                            <label for="nama_libur" class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Hari Libur <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="nama_libur" id="nama_libur" value="{{ old('nama_libur') }}"
                                placeholder="Contoh: Hari Raya Idul Fitri"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 @error('nama_libur') border-red-500 @enderror">
                            @error('nama_libur')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tanggal Mulai --}}
                        <div>
                            <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700 mb-2">
                                Tanggal Mulai <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 @error('tanggal_mulai') border-red-500 @enderror">
                            @error('tanggal_mulai')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tanggal Selesai --}}
                        <div>
                            <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700 mb-2">
                                Tanggal Selesai <span class="text-red-500">*</span>
                            </label>
                            <input type="date" name="tanggal_selesai" id="tanggal_selesai"
                                value="{{ old('tanggal_selesai') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 @error('tanggal_selesai') border-red-500 @enderror">
                            @error('tanggal_selesai')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500">Untuk libur 1 hari, isi dengan tanggal yang sama</p>
                        </div>

                        {{-- Durasi Preview --}}
                        <div id="durasi-preview" class="hidden">
                            <div class="bg-blue-50 border border-blue-200 rounded-md p-3">
                                <div class="flex items-center">
                                    <svg class="w-4 h-4 text-blue-400 mr-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span class="text-sm font-medium text-blue-800">Durasi: <span
                                            id="durasi-text"></span></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Right Column --}}
                    <div class="space-y-6">
                        {{-- Jenis Libur --}}
                        <div>
                            <label for="jenis_libur" class="block text-sm font-medium text-gray-700 mb-2">
                                Jenis Libur <span class="text-red-500">*</span>
                            </label>
                            <select name="jenis_libur" id="jenis_libur"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 @error('jenis_libur') border-red-500 @enderror">
                                <option value="">Pilih Jenis Libur</option>
                                @foreach ($jenisLiburOptions as $key => $label)
                                    <option value="{{ $key }}"
                                        {{ old('jenis_libur') == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            @error('jenis_libur')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <div class="flex items-center space-x-4">
                                <label class="inline-flex items-center">
                                    <input type="radio" name="is_active" value="1"
                                        {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                                        class="form-radio h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700">Aktif</span>
                                </label>
                                <label class="inline-flex items-center">
                                    <input type="radio" name="is_active" value="0"
                                        {{ old('is_active') == '0' ? 'checked' : '' }}
                                        class="form-radio h-4 w-4 text-blue-600 border-gray-300 focus:ring-blue-500">
                                    <span class="ml-2 text-sm text-gray-700">Nonaktif</span>
                                </label>
                            </div>
                            <p class="mt-1 text-sm text-gray-500">Libur nonaktif tidak akan memengaruhi sistem absensi</p>
                        </div>

                        {{-- Keterangan --}}
                        <div>
                            <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">
                                Keterangan
                            </label>
                            <textarea name="keterangan" id="keterangan" rows="4" placeholder="Tambahkan keterangan atau catatan khusus..."
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500 @error('keterangan') border-red-500 @enderror">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Warning Box --}}
                <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-yellow-800">Perhatian</h3>
                            <div class="mt-2 text-sm text-yellow-700">
                                <ul class="list-disc pl-5 space-y-1">
                                    <li>Pastikan tanggal libur tidak bertabrakan dengan libur yang sudah ada</li>
                                    <li>Libur aktif akan memengaruhi sistem absensi mahasiswa</li>
                                    <li>Data yang sudah disimpan dapat diubah kapan saja</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Form Actions --}}
                <div
                    class="mt-8 pt-4 border-t border-gray-200 flex flex-col sm:flex-row justify-end space-y-2 sm:space-y-0 sm:space-x-3">
                    <a href="{{ route('admin.libur.index') }}"
                        class="w-full sm:w-auto inline-flex justify-center items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-lg transition duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Batal
                    </a>
                    <button type="submit"
                        class="w-full sm:w-auto inline-flex justify-center items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                        Simpan Libur
                    </button>
                </div>
            </form>
        </div>

        {{-- Quick Actions --}}
        <div class="mt-6 bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-medium text-gray-800 mb-4">Template Cepat</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <button type="button" onclick="fillTemplate('Hari Raya Idul Fitri', 'nasional')"
                    class="p-3 text-left border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-200">
                    <div class="text-sm font-medium text-gray-800">Idul Fitri</div>
                    <div class="text-xs text-gray-500">Libur Nasional</div>
                </button>
                <button type="button" onclick="fillTemplate('Hari Raya Idul Adha', 'nasional')"
                    class="p-3 text-left border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-200">
                    <div class="text-sm font-medium text-gray-800">Idul Adha</div>
                    <div class="text-xs text-gray-500">Libur Nasional</div>
                </button>
                <button type="button" onclick="fillTemplate('Cuti Bersama', 'cuti_bersama')"
                    class="p-3 text-left border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-200">
                    <div class="text-sm font-medium text-gray-800">Cuti Bersama</div>
                    <div class="text-xs text-gray-500">Cuti Bersama</div>
                </button>
                <button type="button" onclick="fillTemplate('Libur Semester', 'institusi')"
                    class="p-3 text-left border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-200">
                    <div class="text-sm font-medium text-gray-800">Libur Semester</div>
                    <div class="text-xs text-gray-500">Libur Institusi</div>
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tanggalMulai = document.getElementById('tanggal_mulai');
            const tanggalSelesai = document.getElementById('tanggal_selesai');
            const durasiPreview = document.getElementById('durasi-preview');
            const durasiText = document.getElementById('durasi-text');

            // Auto-fill tanggal selesai when tanggal mulai changes
            tanggalMulai.addEventListener('change', function() {
                if (this.value && !tanggalSelesai.value) {
                    tanggalSelesai.value = this.value;
                }
                updateDurasi();
            });

            tanggalSelesai.addEventListener('change', updateDurasi);

            function updateDurasi() {
                if (tanggalMulai.value && tanggalSelesai.value) {
                    const start = new Date(tanggalMulai.value);
                    const end = new Date(tanggalSelesai.value);

                    if (end >= start) {
                        const diffTime = Math.abs(end - start);
                        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

                        durasiText.textContent = diffDays + ' hari';
                        durasiPreview.classList.remove('hidden');
                    } else {
                        durasiPreview.classList.add('hidden');
                    }
                } else {
                    durasiPreview.classList.add('hidden');
                }
            }

            // Validate tanggal selesai >= tanggal mulai
            tanggalSelesai.addEventListener('change', function() {
                if (tanggalMulai.value && this.value) {
                    if (new Date(this.value) < new Date(tanggalMulai.value)) {
                        alert('Tanggal selesai tidak boleh lebih awal dari tanggal mulai');
                        this.value = tanggalMulai.value;
                        updateDurasi();
                    }
                }
            });

            // Set minimum date to today (optional)
            const today = new Date().toISOString().split('T')[0];
            // tanggalMulai.setAttribute('min', today);
            // tanggalSelesai.setAttribute('min', today);
        });

        // Template quick fill function
        function fillTemplate(nama, jenis) {
            document.getElementById('nama_libur').value = nama;
            document.getElementById('jenis_libur').value = jenis;

            // Focus on tanggal mulai
            document.getElementById('tanggal_mulai').focus();
        }

        // Form validation before submit
        document.querySelector('form').addEventListener('submit', function(e) {
            const tanggalMulai = document.getElementById('tanggal_mulai').value;
            const tanggalSelesai = document.getElementById('tanggal_selesai').value;

            if (tanggalMulai && tanggalSelesai) {
                if (new Date(tanggalSelesai) < new Date(tanggalMulai)) {
                    e.preventDefault();
                    alert('Tanggal selesai tidak boleh lebih awal dari tanggal mulai');
                    return false;
                }
            }
        });
    </script>
@endpush
