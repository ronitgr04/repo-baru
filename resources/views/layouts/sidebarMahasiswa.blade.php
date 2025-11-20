<!-- Sidebar untuk Desktop -->
<div class="hidden md:flex w-64 bg-white border-r shadow-sm flex-col">
    <div class="p-6 border-b">
        <h1 class="text-lg font-bold text-blue-600">ABSENSI | KEGIATAN</h1>
    </div>
    <div class="p-4 border-b flex items-center gap-3">
        @if(Auth::user()->mahasiswa && Auth::user()->mahasiswa->foto)
            <!-- Jika mahasiswa memiliki foto -->
            <div class="w-12 h-12 rounded-full overflow-hidden border-2 border-gray-200">
                <img src="{{ Auth::user()->mahasiswa->foto_url }}"
                     alt="Foto {{ Auth::user()->mahasiswa->nama }}"
                     class="w-full h-full object-cover">
            </div>
        @elseif(Auth::user()->mahasiswa)
            <!-- Jika mahasiswa tapi belum ada foto -->
            <div class="w-12 h-12 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm font-semibold">
                {{ strtoupper(substr(Auth::user()->mahasiswa->nama, 0, 2)) }}
            </div>
        @else
            <!-- Default untuk admin atau user tanpa data mahasiswa -->
            <div class="w-12 h-12 bg-gray-200 rounded-full flex items-center justify-center text-gray-600">
                <span class="material-icons">person</span>
            </div>
        @endif

        <div>
            @if(Auth::user()->mahasiswa)
                <p class="font-semibold">{{ Auth::user()->mahasiswa->nama }}</p>
                <p class="text-sm text-gray-500">{{ Auth::user()->mahasiswa->nim }}</p>
            @else
                <p class="font-semibold">{{ Auth::user()->username ?? 'Roni Tumangger' }}</p>
                <p class="text-sm text-gray-500">{{ ucfirst(Auth::user()->level ?? 'Administrator') }}</p>
            @endif
        </div>
    </div>
    <nav class="flex-1 p-4 space-y-2 text-gray-700">
        <a href="/mahasiswa/dashboard"
           class="flex items-center gap-2 p-2 rounded-md transition-colors {{ request()->is('mahasiswa/dashboard') ? 'bg-blue-100 text-blue-600 font-semibold' : 'hover:text-blue-600 hover:bg-gray-50' }}">
            <span class="material-icons">home</span> Beranda
        </a>
        <a href="/mahasiswa/absensi"
           class="flex items-center gap-2 p-2 rounded-md transition-colors {{ request()->is('mahasiswa/absensi*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'hover:text-blue-600 hover:bg-gray-50' }}">
            <span class="material-icons">group</span> Absensi
        </a>
        <a href="/mahasiswa/riwayatabsensi"
           class="flex items-center gap-2 p-2 rounded-md transition-colors {{ request()->is('mahasiswa/riwayatabsensi*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'hover:text-blue-600 hover:bg-gray-50' }}">
            <span class="material-icons">event_note</span> Riwayat Absensi
        </a>
        <a href="/mahasiswa/kegiatan"
           class="flex items-center gap-2 p-2 rounded-md transition-colors {{ request()->is('mahasiswa/kegiatan*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'hover:text-blue-600 hover:bg-gray-50' }}">
            <span class="material-icons">assignment</span> Kegiatan Harian
        </a>
        {{-- <a href="/mahasiswa/tanggal-login"
           class="flex items-center gap-2 p-2 rounded-md transition-colors {{ request()->is('mahasiswa/tanggal-login*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'hover:text-blue-600 hover:bg-gray-50' }}">
            <span class="material-icons">calendar_month</span> Tanggal Login
        </a> --}}
        <a href="/mahasiswa/profil"
           class="flex items-center gap-2 p-2 rounded-md transition-colors {{ request()->is('mahasiswa/profil*') ? 'bg-blue-100 text-blue-600 font-semibold' : 'hover:text-blue-600 hover:bg-gray-50' }}">
            <span class="material-icons">admin_panel_settings</span> Profil
        </a>
        <!-- METODE 1: Menggunakan Form tersembunyi dengan JavaScript -->
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
        <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
            class="flex items-center gap-2 p-2 rounded-md text-red-600 hover:text-red-800 hover:bg-red-50 transition-colors">
            <span class="material-icons">logout</span> Keluar
        </a>
    </nav>
</div>

<!-- Bottom Navigation untuk Mobile -->
<nav class="md:hidden fixed bottom-0 left-0 right-0 bg-white border-t shadow-lg z-50">
    <div class="flex justify-around items-center h-16">
        <a href="/mahasiswa/dashboard"
           class="flex flex-col items-center justify-center flex-1 h-full {{ request()->is('mahasiswa/dashboard') ? 'text-blue-600' : 'text-gray-600' }}">
            <span class="material-icons text-2xl">home</span>
            <span class="text-xs mt-1">Beranda</span>
        </a>
        <a href="/mahasiswa/absensi"
           class="flex flex-col items-center justify-center flex-1 h-full {{ request()->is('mahasiswa/absensi*') ? 'text-blue-600' : 'text-gray-600' }}">
            <span class="material-icons text-2xl">group</span>
            <span class="text-xs mt-1">Absensi</span>
        </a>
        <a href="/mahasiswa/kegiatan"
           class="flex flex-col items-center justify-center flex-1 h-full {{ request()->is('mahasiswa/kegiatan*') ? 'text-blue-600' : 'text-gray-600' }}">
            <span class="material-icons text-2xl">assignment</span>
            <span class="text-xs mt-1">Kegiatan</span>
        </a>
        <a href="/mahasiswa/riwayatabsensi"
           class="flex flex-col items-center justify-center flex-1 h-full {{ request()->is('mahasiswa/riwayatabsensi*') ? 'text-blue-600' : 'text-gray-600' }}">
            <span class="material-icons text-2xl">event_note</span>
            <span class="text-xs mt-1">Riwayat</span>
        </a>
        <a href="/mahasiswa/profil"
           class="flex flex-col items-center justify-center flex-1 h-full {{ request()->is('mahasiswa/profil*') ? 'text-blue-600' : 'text-gray-600' }}">
            <span class="material-icons text-2xl">person</span>
            <span class="text-xs mt-1">Profil</span>
        </a>
    </div>
</nav>
