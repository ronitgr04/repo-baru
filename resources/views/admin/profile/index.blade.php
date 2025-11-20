<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <title>Administrator</title>
    @vite('resources/css/app.css')
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
</head>

<body class="">
    <div className="">

        @extends('layouts.content')

        @section('content')
        <div class="bg-white m-6 rounded-lg shadow">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-800 p-6 rounded-t-lg">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="w-20 h-20 rounded-full overflow-hidden bg-white/20 flex items-center justify-center">
                            @if($informasiAdmin->foto_profil)
                            <img src="{{ $informasiAdmin->foto_profil_url }}" alt="Foto Profil" class="w-full h-full object-cover">
                            @else
                            <span class="material-icons text-4xl text-white">account_circle</span>
                            @endif
                        </div>
                        <div class="text-white">
                            <h1 class="text-2xl font-bold">{{ $informasiAdmin->nama_lengkap ?? $user->username }}</h1>
                            <p class="text-blue-100">{{ $informasiAdmin->jabatan ?? 'Administrator PKL' }}</p>
                            <p class="text-blue-200 text-sm">{{ $user->username }}</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.profile.edit') }}" class="bg-white text-blue-600 px-4 py-2 rounded-lg hover:bg-blue-50 transition-colors flex items-center space-x-2">
                        <span class="material-icons text-sm">edit</span>
                        <span>Edit Profil</span>
                    </a>
                </div>
            </div>

            <!-- Content -->
            <div class="p-6">
                @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Informasi Personal -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800 flex items-center">
                            <span class="material-icons mr-2">person</span>
                            Informasi Personal
                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Nama Lengkap:</span>
                                <span class="font-medium">{{ $informasiAdmin->nama_lengkap ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Username:</span>
                                <span class="font-medium">{{ $user->username }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Email:</span>
                                <span class="font-medium">{{ $informasiAdmin->email ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">No. Telepon:</span>
                                <span class="font-medium">{{ $informasiAdmin->no_telepon ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Jenis Kelamin:</span>
                                <span class="font-medium">{{ $informasiAdmin->jenis_kelamin ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Tanggal Lahir:</span>
                                <span class="font-medium">
                                    @if($informasiAdmin->tanggal_lahir)
                                    {{ $informasiAdmin->tanggal_lahir->format('d F Y') }}
                                    <span class="text-gray-500">({{ $informasiAdmin->umur }} tahun)</span>
                                    @else
                                    -
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Kontak -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800 flex items-center">
                            <span class="material-icons mr-2">contact_phone</span>
                            Informasi Kontak & Alamat
                        </h3>
                        <div class="space-y-3">
                            <div>
                                <span class="text-gray-600 block">Alamat:</span>
                                <p class="font-medium mt-1">{{ $informasiAdmin->alamat ?? '-' }}</p>
                            </div>
                            <div>
                                <span class="text-gray-600 block">Bio:</span>
                                <p class="font-medium mt-1">{{ $informasiAdmin->bio ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Akun -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800 flex items-center">
                            <span class="material-icons mr-2">security</span>
                            Informasi Akun
                        </h3>
                        <div class="space-y-3">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Level:</span>
                                <span class="font-medium">{{ $user->level }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Kode Pengguna:</span>
                                <span class="font-medium">{{ $user->kode_pengguna ?? '-' }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Bergabung:</span>
                                <span class="font-medium">{{ $user->created_at->format('d F Y') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Terakhir Update:</span>
                                <span class="font-medium">{{ $informasiAdmin->updated_at ? $informasiAdmin->updated_at->format('d F Y H:i') : '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Statistik Login - FIXED -->
                    <div class="bg-gray-50 rounded-lg p-4">
                        <h3 class="text-lg font-semibold mb-4 text-gray-800 flex items-center">
                            <span class="material-icons mr-2">analytics</span>
                            Statistik Login
                        </h3>
                        <div class="space-y-3">
                            <!-- PERBAIKAN: Gunakan $loginStats dari controller -->
                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Login:</span>
                                <span class="font-medium text-blue-600 font-semibold">{{ $loginStats['formatted_total_login'] }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Login Terakhir:</span>
                                <span class="font-medium text-sm">
                                    @if($loginStats['last_login_at'])
                                        <span class="block">{{ $loginStats['last_login_at']->format('d/m/Y H:i') }}</span>
                                        <span class="text-gray-500 text-xs">{{ $loginStats['last_login_at']->diffForHumans() }}</span>
                                    @else
                                        <span class="text-gray-500">Belum pernah login</span>
                                    @endif
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Status:</span>
                                <span class="inline-flex items-center px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">
                                    <span class="w-2 h-2 bg-green-500 rounded-full mr-1"></span>
                                    Aktif
                                </span>
                            </div>
                            <!-- TAMBAHAN: Info login count numerik -->
                            <div class="flex justify-between">
                                <span class="text-gray-600">Angka Login:</span>
                                <span class="font-mono text-2xl font-bold text-gray-800">{{ number_format($loginStats['total_login']) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAMBAHAN: Quick Stats Cards -->
                <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg p-4 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-blue-100">Total Login</p>
                                <p class="text-2xl font-bold">{{ number_format($loginStats['total_login']) }}</p>
                            </div>
                            <span class="material-icons text-3xl text-blue-200">login</span>
                        </div>
                    </div>

                    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg p-4 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-green-100">Status Akun</p>
                                <p class="text-xl font-bold">Admin</p>
                            </div>
                            <span class="material-icons text-3xl text-green-200">verified_user</span>
                        </div>
                    </div>

                    <div class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-lg p-4 text-white">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-purple-100">Aktif Sejak</p>
                                <p class="text-lg font-bold">{{ $user->created_at->format('M Y') }}</p>
                            </div>
                            <span class="material-icons text-3xl text-purple-200">schedule</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endsection
    </div>
</body>

</html>
