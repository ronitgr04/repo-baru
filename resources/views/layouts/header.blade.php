    @php
        try {
            $instansi = \App\Models\Instansi::first();
        } catch (\Exception $e) {
            $instansi = null;
        }
    @endphp

    <header class="bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-lg">
        <div class="px-4 py-3 flex items-center gap-4">

            {{-- Logo instansi (jika ada) --}}
            @if($instansi && $instansi->logo)
                <div class="flex-shrink-0">
                    <div class="h-12 w-12 rounded-xl bg-white/90 p-1 shadow ring-1 ring-white/40">
                        <img src="{{ asset('storage/logos/' . $instansi->logo) }}"
                            alt="Logo {{ $instansi->nama_instansi }}"
                            class="h-full w-full object-contain">
                    </div>
                </div>
            @endif

            {{-- Judul & subjudul --}}
            <div class="flex-1">
                <h1 class="text-lg font-semibold tracking-wide">
                    {{ $instansi ? $instansi->nama_instansi : 'DISKOMINFO SIDIKALANG' }}
                </h1>
                <p class="text-white/80 text-sm">Sistem Informasi Absensi & Kegiatan</p>
            </div>

            {{-- Divider tipis (opsional) --}}
            <div class="hidden md:block h-8 w-px bg-white/30"></div>

            {{-- Info user di kanan (jika login) --}}
            @auth
                <div class="flex items-center gap-2 text-sm">
                    <span class="material-icons text-white/90 text-xl">account_circle</span>
                    <div class="text-right leading-tight">
                        <div class="font-medium">{{ auth()->user()->username }}</div>
                        <div class="text-xs text-white/80">{{ ucfirst(auth()->user()->level) }}</div>
                    </div>
                </div>
            @endauth
        </div>
    </header>
