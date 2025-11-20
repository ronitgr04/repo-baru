<div class="w-64 bg-white/90 backdrop-blur rounded-r-2xl border-r shadow-lg flex flex-col">
    <div class="p-6 border-b flex flex-col items-center bg-gradient-to-r from-blue-600 to-indigo-600 rounded-tr-2xl">
        {{-- Logo Aplikasi --}}
        <img src="{{ asset('images/logo1.png') }}" alt="Logo Aplikasi" class="h-16 mb-3 drop-shadow-md">

        {{-- Judul --}}
        <h1 class="text-lg font-bold text-white text-center tracking-wide">ABSENSI | KEGIATAN</h1>
        <p class="text-xs text-white/80 mt-1">Sistem Informasi Absensi & Kegiatan</p>
    </div>

    <div class="p-4 border-b flex items-center gap-3">
        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white text-xl shadow">
            <span class="material-icons">person</span>
        </div>
        <div>
            <p class="font-semibold">{{ Auth::user()->username ?? 'Roni Tumangger' }}</p>
            <p class="text-sm text-gray-500">{{ ucfirst(Auth::user()->level ?? 'Administrator') }}</p>
        </div>
    </div>

    <nav class="flex-1 p-4 space-y-2 text-gray-700">
        <a href="/dashboard"
           class="group flex items-center gap-2 p-2 rounded-md transition-all {{ request()->is('dashboard') ? 'bg-blue-100 text-blue-600 font-semibold ring-1 ring-blue-200' : 'hover:text-blue-600 hover:bg-gray-50' }}">
            <span class="material-icons transition-transform group-hover:translate-x-1">home</span>
            <span>Beranda</span>
        </a>

        <a href="/admin/mahasiswa"
           class="group flex items-center gap-2 p-2 rounded-md transition-all {{ request()->is('admin/mahasiswa*') ? 'bg-blue-100 text-blue-600 font-semibold ring-1 ring-blue-200' : 'hover:text-blue-600 hover:bg-gray-50' }}">
            <span class="material-icons transition-transform group-hover:translate-x-1">group</span>
            <span>Data Siswa/Mahasiswa</span>
        </a>

        <a href="/admin/absensi"
           class="group flex items-center gap-2 p-2 rounded-md transition-all {{ request()->is('admin/absensi*') ? 'bg-blue-100 text-blue-600 font-semibold ring-1 ring-blue-200' : 'hover:text-blue-600 hover:bg-gray-50' }}">
            <span class="material-icons transition-transform group-hover:translate-x-1">event_note</span>
            <span>Data Absensi</span>
        </a>

        <a href="/admin/kegiatan"
           class="group flex items-center gap-2 p-2 rounded-md transition-all {{ request()->is('admin/kegiatan*') ? 'bg-blue-100 text-blue-600 font-semibold ring-1 ring-blue-200' : 'hover:text-blue-600 hover:bg-gray-50' }}">
            <span class="material-icons transition-transform group-hover:translate-x-1">assignment</span>
            <span>Data Kegiatan</span>
            
        </a>
                <a href="/admin/libur"
           class="flex items-center gap-2 p-2 rounded-md transition-colors {{ request()->is('admin/libur*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'hover:text-blue-600 hover:bg-gray-50' }}">
            <span class="material-icons">calendar_month</span> Kalender Libur
        </a>

        {{-- <a href="/admin/administrator"
           class="group flex items-center gap-2 p-2 rounded-md transition-all {{ request()->is('admin/administrator*') ? 'bg-blue-100 text-blue-600 font-semibold ring-1 ring-blue-200' : 'hover:text-blue-600 hover:bg-gray-50' }}">
            <span class="material-icons transition-transform group-hover:translate-x-1">admin_panel_settings</span>
            <span>Administrator</span>
        </a> --}}
        <a href="/admin/profile"
           class="flex items-center gap-2 p-2 rounded-md transition-colors {{ request()->is('admin/profile*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'hover:text-blue-600 hover:bg-gray-50' }}">
            <span class="material-icons">admin_panel_settings</span> Info Akun
        </a>

        <a href="/admin/instansi"
           class="group flex items-center gap-2 p-2 rounded-md transition-all {{ request()->is('admin/instansi*') ? 'bg-blue-100 text-blue-600 font-semibold ring-1 ring-blue-200' : 'hover:text-blue-600 hover:bg-gray-50' }}">
            <span class="material-icons transition-transform group-hover:translate-x-1">settings</span>
            <span>Pengaturan</span>
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
        <a href="#"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="group flex items-center gap-2 p-2 rounded-md text-red-600 hover:text-red-700 hover:bg-red-50 transition-all">
            <span class="material-icons transition-transform group-hover:-translate-x-0.5">logout</span>
            <span>Keluar</span>
        </a>
    </nav>
</div>
