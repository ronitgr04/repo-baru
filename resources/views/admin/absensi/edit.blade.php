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


<body class="">


    <div class="bg-white m-6 rounded-lg shadow">
        <!-- Header -->
        <div class="bg-blue-500 text-white px-6 py-4 rounded-t-lg">
            <h1 class="text-xl font-semibold">EDIT DATA ABSENSI</h1>
        </div>

        <div class="p-6">
            <!-- Breadcrumb -->
            <div class="mb-6">
                <nav class="text-sm">
                    <a href="{{ route('admin.absensi.index') }}" class="text-blue-500 hover:text-blue-700">Data Absensi</a>
                    <span class="text-gray-500"> / </span>
                    <span class="text-gray-700">Edit Data</span>
                </nav>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('admin.absensi.update', $absensi) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Mahasiswa Selection -->
                <div>
                    <label for="mahasiswa_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Siswa/Mahasiswa <span class="text-red-500">*</span>
                    </label>
                    <select name="mahasiswa_id" id="mahasiswa_id"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('mahasiswa_id') border-red-500 @enderror">
                        <option value="">Pilih Siswa/Mahasiswa</option>
                        @foreach($mahasiswa as $mhs)
                        <option value="{{ $mhs->id }}"
                            {{ (old('mahasiswa_id', $absensi->mahasiswa_id) == $mhs->id) ? 'selected' : '' }}>
                            {{ $mhs->nama }} - {{ $mhs->universitas }}
                        </option>
                        @endforeach
                    </select>
                    @error('mahasiswa_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                        Status Absensi <span class="text-red-500">*</span>
                    </label>
                    <select name="status" id="status"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('status') border-red-500 @enderror">
                        <option value="">Pilih Status</option>
                        @foreach($statusOptions as $key => $value)
                        <option value="{{ $key }}"
                            {{ (old('status', $absensi->status) == $key) ? 'selected' : '' }}>
                            {{ $value }}
                        </option>
                        @endforeach
                    </select>
                    @error('status')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Waktu -->
                <div>
                    <label for="waktu" class="block text-sm font-medium text-gray-700 mb-2">
                        Waktu
                    </label>
                    <input type="text" name="waktu" id="waktu"
                        value="{{ old('waktu', $absensi->waktu) }}"
                        placeholder="Contoh: 08:00"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('waktu') border-red-500 @enderror">
                    @error('waktu')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Hari -->
                <div>
                    <label for="hari" class="block text-sm font-medium text-gray-700 mb-2">
                        Hari
                    </label>
                    <select name="hari" id="hari"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('hari') border-red-500 @enderror">
                        <option value="">Pilih Hari</option>
                        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $day)
                        <option value="{{ $day }}"
                            {{ (old('hari', $absensi->hari) == $day) ? 'selected' : '' }}>
                            {{ $day }}
                        </option>
                        @endforeach
                    </select>
                    @error('hari')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tanggal -->
                <div>
                    <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="tanggal" id="tanggal"
                        value="{{ old('tanggal', $absensi->tanggal ? $absensi->tanggal->format('Y-m-d') : '') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tanggal') border-red-500 @enderror">
                    @error('tanggal')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end space-x-4 pt-6 border-t">
                    <a href="{{ route('admin.absensi.index') }}"
                        class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition duration-200">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-md transition duration-200">
                        Update Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto set hari berdasarkan tanggal yang dipilih
            const tanggalInput = document.getElementById('tanggal');
            const hariSelect = document.getElementById('hari');

            tanggalInput.addEventListener('change', function() {
                const selectedDate = new Date(this.value);
                const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                const dayName = days[selectedDate.getDay()];

                // Set selected option
                for (let option of hariSelect.options) {
                    if (option.value === dayName) {
                        option.selected = true;
                        break;
                    }
                }
            });
        });
    </script>



</body>

</html>
@endsection
