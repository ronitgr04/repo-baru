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
    <div className="">
 @extends('layouts.content')

@section('content')
<div class="relative min-h-screen bg-cover bg-center flex items-center justify-center"
     style="background-image: url('{{ asset('images/walpaper.jpg') }}');">

    {{-- Layer Blur pada background --}}
    <div class="absolute inset-0 bg-black/30 backdrop-blur-sm"></div>

    {{-- Card Transparan dengan efek blur --}}
    <div class="relative bg-white/30 backdrop-blur-md rounded-xl shadow-lg p-10 max-w-3xl text-center border border-white/40">

        {{-- Teks Sambutan --}}
        <h2 class="text-2xl font-semibold mb-2 text-gray-900 drop-shadow">
            Selamat Datang, {{ auth()->user()->username }}.
        </h2>
        <p class="text-gray-800 drop-shadow">
            Selamat Datang di Aplikasi Absensi dan Kegiatan Harian Mahasiswa berbasis Web.
        </p><br>

        {{-- Logo --}}
       {{-- <div class="flex justify-center items-center gap-30 mt-1">
            <img src="{{ asset('images/logo1.png') }}" alt="Logo Universitas" class="h-20 drop-shadow-lg">
            <img src="{{ asset('images/logo3.png') }}" alt="Logo Mitra" class="h-20 drop-shadow-lg">
            <img src="{{ asset('images/logo2.png') }}" alt="Logo Kominfo" class="h-20 drop-shadow-lg">
        </div> --}}
    </div>
</div>
@endsection





    </div>
</body>

</html>
