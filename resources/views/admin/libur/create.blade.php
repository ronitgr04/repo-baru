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

        {{-- Quick Actions --}}
        <div class="mb-6 bg-white rounded-lg shadow-sm border p-6">
            <h3 class="text-lg font-medium text-gray-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                LIBUR
            </h3>
            <p class="text-sm text-gray-600 mb-4">Hari Libur Absensi</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <button type="button" onclick="fillTemplate('Hari Raya Idul Fitri', 'nasional', 'Libur nasional dalam rangka perayaan Hari Raya Idul Fitri')"
                    class="p-4 text-left border border-gray-200 rounded-lg hover:bg-blue-50 hover:border-blue-300 transition duration-200 group">
                    <div class="flex items-center mb-2">
                        <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                            <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                            </svg>
                        </div>
                        <div class="text-sm font-medium text-gray-800 group-hover:text-blue-700">Idul Fitri</div>
                    </div>
                    <div class="text-xs text-gray-500">Libur Nasional</div>
                </button>

                <button type="button" onclick="fillTemplate('Hari Raya Idul Adha', 'nasional', 'Libur nasional dalam rangka perayaan Hari Raya Idul Adha')"
                    class="p-4 text-left border border-gray-200 rounded-lg hover:bg-blue-50 hover:border-blue-300 transition duration-200 group">
                    <div class="flex items-center mb-2">
                        <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                            <svg class="w-4 h-4 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                            </svg>
                        </div>
                        <div class="text-sm font-medium text-gray-800 group-hover:text-blue-700">Idul Adha</div>
                    </div>
                    <div class="text-xs text-gray-500">Libur Nasional</div>
                </button>

                <button type="button" onclick="fillTemplate('Cuti Bersama', 'cuti_bersama', 'Cuti bersama berdasarkan keputusan pemerintah')"
                    class="p-4 text-left border border-gray-200 rounded-lg hover:bg-blue-50 hover:border-blue-300 transition duration-200 group">
                    <div class="flex items-center mb-2">
                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                        <div class="text-sm font-medium text-gray-800 group-hover:text-blue-700">Cuti Bersama</div>
                    </div>
                    <div class="text-xs text-gray-500">Cuti Bersama</div>
                </button>

                <button type="button" onclick="fillTemplate('Libur Semester', 'institusi', 'Libur semester berdasarkan kalender akademik')"
                    class="p-4 text-left border border-gray-200 rounded-lg hover:bg-blue-50 hover:border-blue-300 transition duration-200 group">
                    <div class="flex items-center mb-2">
                        <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center mr-3">
                            <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <div class="text-sm font-medium text-gray-800 group-hover:text-blue-700">Libur Instansi</div>
                    </div>
                    <div class="text-xs text-gray-500">Libur Kantor</div>
                </button>
            </div>
        </div>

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

        // Template quick fill function - DIPERBAIKI
        function fillTemplate(nama, jenis, keterangan = '') {
            // Clear form first
            clearForm();

            // Fill form fields
            const namaLiburField = document.getElementById('nama_libur');
            const jenisLiburField = document.getElementById('jenis_libur');
            const keteranganField = document.getElementById('keterangan');

            if (namaLiburField) {
                namaLiburField.value = nama;
                // Add visual feedback
                namaLiburField.classList.add('ring-2', 'ring-blue-300');
                setTimeout(() => {
                    namaLiburField.classList.remove('ring-2', 'ring-blue-300');
                }, 1000);
            }

            if (jenisLiburField) {
                jenisLiburField.value = jenis;
                // Add visual feedback
                jenisLiburField.classList.add('ring-2', 'ring-blue-300');
                setTimeout(() => {
                    jenisLiburField.classList.remove('ring-2', 'ring-blue-300');
                }, 1000);
            }

            if (keteranganField && keterangan) {
                keteranganField.value = keterangan;
            }

            // Show success notification
            showNotification('Template berhasil diterapkan!', 'success');

            // Focus on tanggal mulai
            const tanggalMulaiField = document.getElementById('tanggal_mulai');
            if (tanggalMulaiField) {
                tanggalMulaiField.focus();
                tanggalMulaiField.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        // Clear form function
        function clearForm() {
            document.getElementById('nama_libur').value = '';
            document.getElementById('jenis_libur').value = '';
            document.getElementById('keterangan').value = '';
            document.getElementById('tanggal_mulai').value = '';
            document.getElementById('tanggal_selesai').value = '';

            // Hide durasi preview
            document.getElementById('durasi-preview').classList.add('hidden');

            // Reset status to aktif
            document.querySelector('input[name="is_active"][value="1"]').checked = true;
        }

        // Show notification function
        function showNotification(message, type = 'info') {
            // Remove existing notifications
            const existingNotifications = document.querySelectorAll('.template-notification');
            existingNotifications.forEach(notification => notification.remove());

            // Create notification element
            const notification = document.createElement('div');
            notification.className = `template-notification fixed top-4 right-4 z-50 px-4 py-3 rounded-lg shadow-lg transition-all duration-300 transform translate-x-full`;

            // Set color based on type
            if (type === 'success') {
                notification.className += ' bg-green-100 border border-green-400 text-green-700';
                notification.innerHTML = `
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        ${message}
                    </div>
                `;
            } else {
                notification.className += ' bg-blue-100 border border-blue-400 text-blue-700';
                notification.innerHTML = `
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        ${message}
                    </div>
                `;
            }

            // Add to body
            document.body.appendChild(notification);

            // Animate in
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);

            // Auto remove after 3 seconds
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }

        // Form validation before submit
        document.querySelector('form').addEventListener('submit', function(e) {
            const tanggalMulai = document.getElementById('tanggal_mulai').value;
            const tanggalSelesai = document.getElementById('tanggal_selesai').value;
            const namaLibur = document.getElementById('nama_libur').value.trim();
            const jenisLibur = document.getElementById('jenis_libur').value;

            // Validate required fields
            if (!namaLibur) {
                e.preventDefault();
                showNotification('Nama hari libur harus diisi!', 'error');
                document.getElementById('nama_libur').focus();
                return false;
            }

            if (!jenisLibur) {
                e.preventDefault();
                showNotification('Jenis libur harus dipilih!', 'error');
                document.getElementById('jenis_libur').focus();
                return false;
            }

            if (!tanggalMulai) {
                e.preventDefault();
                showNotification('Tanggal mulai harus diisi!', 'error');
                document.getElementById('tanggal_mulai').focus();
                return false;
            }

            if (!tanggalSelesai) {
                e.preventDefault();
                showNotification('Tanggal selesai harus diisi!', 'error');
                document.getElementById('tanggal_selesai').focus();
                return false;
            }

            // Validate date range
            if (tanggalMulai && tanggalSelesai) {
                if (new Date(tanggalSelesai) < new Date(tanggalMulai)) {
                    e.preventDefault();
                    showNotification('Tanggal selesai tidak boleh lebih awal dari tanggal mulai!', 'error');
                    document.getElementById('tanggal_selesai').focus();
                    return false;
                }
            }

            // Show loading state
            const submitBtn = document.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <svg class="animate-spin w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" class="opacity-25"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Menyimpan...
            `;

            // Reset button after a delay if form doesn't submit
            setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = originalText;
            }, 5000);
        });

        // Add clear form button functionality
        function addClearButton() {
            const formActions = document.querySelector('.mt-8.pt-4');
            if (formActions && !document.getElementById('clear-form-btn')) {
                const clearBtn = document.createElement('button');
                clearBtn.type = 'button';
                clearBtn.id = 'clear-form-btn';
                clearBtn.className = 'w-full sm:w-auto inline-flex justify-center items-center px-4 py-2 bg-red-500 hover:bg-red-600 text-white font-medium rounded-lg transition duration-200';
                clearBtn.innerHTML = `
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Bersihkan Form
                `;

                clearBtn.addEventListener('click', function() {
                    if (confirm('Apakah Anda yakin ingin membersihkan semua data form?')) {
                        clearForm();
                        showNotification('Form berhasil dibersihkan!', 'success');
                    }
                });

                // Insert before the cancel button
                const cancelBtn = formActions.querySelector('a[href*="admin.libur.index"]');
                if (cancelBtn) {
                    formActions.insertBefore(clearBtn, cancelBtn);
                }
            }
        }

        // Initialize clear button
        document.addEventListener('DOMContentLoaded', function() {
            addClearButton();
        });

        // Enhance template buttons with keyboard support
        document.addEventListener('DOMContentLoaded', function() {
            const templateButtons = document.querySelectorAll('button[onclick*="fillTemplate"]');
            templateButtons.forEach((button, index) => {
                button.setAttribute('tabindex', '0');
                button.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        button.click();
                    }
                });
            });
        });
    </script>
@endpush
