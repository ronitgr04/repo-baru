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
            <h1 class="text-xl font-semibold">DETAIL DATA ABSENSI</h1>
        </div>

        <div class="p-6">
            <!-- Breadcrumb -->
            <div class="mb-6">
                <nav class="text-sm">
                    <a href="{{ route('admin.absensi.index') }}" class="text-blue-500 hover:text-blue-700">Data Absensi</a>
                    <span class="text-gray-500"> / </span>
                    <span class="text-gray-700">Detail Data</span>
                </nav>
            </div>

            <!-- Detail Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama siswa/Mahasiswa</label>
                        <p class="text-gray-900 bg-gray-50 px-3 py-2 rounded border">
                            {{ $absensi->mahasiswa->nama ?? 'N/A' }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sekolah/Universitas</label>
                        <p class="text-gray-900 bg-gray-50 px-3 py-2 rounded border">
                            {{ $absensi->mahasiswa->universitas ?? 'N/A' }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status Absensi</label>
                        <p class="text-gray-900 bg-gray-50 px-3 py-2 rounded border">
                            <span class="px-2 py-1 text-xs rounded-full
                            {{ $absensi->status == 'Hadir' ? 'bg-green-100 text-green-800' :
                               ($absensi->status == 'Izin' ? 'bg-yellow-100 text-yellow-800' :
                               ($absensi->status == 'Sakit' ? 'bg-blue-100 text-blue-800' :
                               ($absensi->status == 'Alpha' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800'))) }}">
                                {{ $absensi->status ?? 'Belum Absensi' }}
                            </span>
                        </p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Waktu</label>
                        <p class="text-gray-900 bg-gray-50 px-3 py-2 rounded border">
                            {{ $absensi->waktu ?? 'Belum tercatat' }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Hari</label>
                        <p class="text-gray-900 bg-gray-50 px-3 py-2 rounded border">
                            {{ $absensi->hari ?? 'Belum tercatat' }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                        <p class="text-gray-900 bg-gray-50 px-3 py-2 rounded border">
                            {{ $absensi->tanggal ? $absensi->tanggal->format('d F Y') : 'Belum tercatat' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            <div class="mt-6 pt-6 border-t">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Dibuat pada</label>
                        <p class="text-gray-600 text-sm">
                            {{ $absensi->created_at ? $absensi->created_at->format('d F Y H:i') : 'N/A' }}
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Terakhir diupdate</label>
                        <p class="text-gray-600 text-sm">
                            {{ $absensi->updated_at ? $absensi->updated_at->format('d F Y H:i') : 'N/A' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end space-x-4 pt-6 border-t mt-6">
                <a href="{{ route('admin.absensi.index') }}"
                    class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 transition duration-200">
                    Kembali
                </a>

                @if(!$absensi->status || $absensi->status == 'Belum Absensi')
                <form method="POST" action="{{ route('admin.absensi.mark-attendance', $absensi) }}" class="inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="Hadir">
                    <button type="submit"
                        class="px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-md transition duration-200">
                        Tandai Hadir
                    </button>
                </form>
                @endif

                <a href="{{ route('admin.absensi.edit', $absensi) }}"
                    class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-md transition duration-200">
                    Edit Data
                </a>

                <form method="POST" action="{{ route('admin.absensi.destroy', $absensi) }}" class="inline"
                    onsubmit="return confirm('Yakin ingin menghapus data absensi ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-md transition duration-200">
                        Hapus Data
                    </button>
                </form>
            </div>
        </div>
    </div>


</body>

</html>
@endsection
