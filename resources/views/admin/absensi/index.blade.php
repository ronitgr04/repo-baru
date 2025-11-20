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

    <style>
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .modal.show {
            display: flex;
            opacity: 1;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background-color: white;
            border-radius: 12px;
            padding: 0;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            max-width: 400px;
            width: 90%;
            transform: scale(0.7);
            transition: transform 0.3s ease;
        }

        .modal.show .modal-content {
            transform: scale(1);
        }

        .modal-header {
            padding: 24px 24px 16px 24px;
            text-align: center;
        }

        .modal-body {
            padding: 0 24px 16px 24px;
            text-align: center;
        }

        .modal-footer {
            padding: 16px 24px 24px 24px;
            display: flex;
            gap: 12px;
            justify-content: center;
        }

        .warning-icon {
            width: 48px;
            height: 48px;
            background-color: #fef3c7;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px auto;
        }

        .btn-cancel {
            background-color: #f3f4f6;
            color: #374151;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.2s;
        }

        .btn-cancel:hover {
            background-color: #e5e7eb;
        }

        .btn-delete {
            background-color: #ef4444;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: background-color 0.2s;
        }

        .btn-delete:hover {
            background-color: #dc2626;
        }
    </style>
</head>

<body class="">
    <div class="bg-white m-6 rounded-lg shadow">
        <!-- Header -->

        <div class="p-6">
            <!-- Filter Section -->
            <div class="mb-6">
                <h2 class="text-lg font-semibold mb-4">Data Absensi</h2>

                <form method="GET" action="{{ route('admin.absensi.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Siswa/Mahasiswa :</label>
                        <input type="text"
                            name="nama_mahasiswa"
                            value="{{ request('nama_mahasiswa') }}"
                            placeholder="Cari Siswa/Mahasiswa"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Awal :</label>
                        <input type="date"
                            name="tanggal_awal"
                            value="{{ request('tanggal_awal') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Akhir :</label>
                        <input type="date"
                            name="tanggal_akhir"
                            value="{{ request('tanggal_akhir') }}"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="flex items-end">
                        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md transition duration-200">
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            <!-- Add Button -->
            <div class="mb-4">
                <a href="{{ route('admin.absensi.create') }}" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md inline-flex items-center transition duration-200">
                    <span class="material-icons mr-1 text-sm">add</span>
                    Absensi
                </a>
            </div>

            <!-- Success Message -->
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
            @endif

            <!-- Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-200">
                    <thead class="bg-gray-50">
                        <tr class="text-left">
                            <th class="px-4 py-3 border-b text-sm font-medium text-gray-900">No</th>
                            <th class="px-4 py-3 border-b text-sm font-medium text-gray-900">Nama</th>
                            <th class="px-4 py-3 border-b text-sm font-medium text-gray-900">Sekolah/Universitas</th>
                            <th class="px-4 py-3 border-b text-sm font-medium text-gray-900">Status</th>
                            <th class="px-4 py-3 border-b text-sm font-medium text-gray-900">Waktu</th>
                            <th class="px-4 py-3 border-b text-sm font-medium text-gray-900">Hari</th>
                            <th class="px-4 py-3 border-b text-sm font-medium text-gray-900">Tanggal</th>
                            <th class="px-4 py-3 border-b text-sm font-medium text-gray-900">Dibuat Oleh</th>
                            <th class="px-4 py-3 border-b text-sm font-medium text-gray-900">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($absensi as $index => $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm">{{ $index + 1 }}</td>
                            <td class="px-4 py-3 text-sm">{{ $item->mahasiswa->nama ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-sm">{{ $item->mahasiswa->universitas ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-sm">
                                <span class="px-2 py-1 text-xs rounded-full
                                    {{ $item->status == 'Hadir' ? 'bg-green-100 text-green-800' :
                                       ($item->status == 'Izin' ? 'bg-yellow-100 text-yellow-800' :
                                       ($item->status == 'Sakit' ? 'bg-blue-100 text-blue-800' :
                                       ($item->status == 'Alpha' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800'))) }}">
                                    {{ $item->status ?? 'Belum Absensi' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm">{{ $item->waktu ?? 'Belum' }}</td>
                            <td class="px-4 py-3 text-sm">{{ $item->hari ?? 'Senin' }}</td>
                            <td class="px-4 py-3 text-sm">{{ $item->tanggal ? $item->tanggal->format('d M Y') : '-' }}</td>
                            <td class="px-4 py-3 text-sm">{{ $item->level ? $item->level : '-' }}</td>
                            <td class="px-4 py-3 text-sm">
                                <div class="flex space-x-2">
                                    @if(!$item->status || $item->status == 'Belum Absensi')
                                    <form method="POST" action="{{ route('admin.absensi.mark-attendance', $item) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="Hadir">
                                        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-xs transition duration-200">
                                            Absensi
                                        </button>
                                    </form>
                                    @endif

                                    <a href="{{ route('admin.absensi.show', $item) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs transition duration-200">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.absensi.edit', $item) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded text-xs transition duration-200">
                                        Edit
                                    </a>

                                    <button type="button" onclick="showDeleteModal('{{ $item->id }}', '{{ $item->mahasiswa->nama ?? 'N/A' }}')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs transition duration-200">
                                        Hapus
                                    </button>

                                    <!-- Hidden form for deletion -->
                                    <form id="delete-form-{{ $item->id }}" method="POST" action="{{ route('admin.absensi.destroy', $item) }}" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                Tidak ada data absensi
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="warning-icon">
                    <span class="material-icons" style="color: #f59e0b; font-size: 24px;">warning</span>
                </div>
                <h3 style="font-size: 18px; font-weight: 600; color: #111827; margin: 0;">Konfirmasi Hapus</h3>
            </div>
            <div class="modal-body">
                <p style="color: #6b7280; margin: 0;">Apakah Anda yakin ingin menghapus data absensi untuk <strong id="mahasiswaName"></strong>?</p>
                <p style="color: #ef4444; font-size: 14px; margin: 8px 0 0 0;">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-cancel" onclick="hideDeleteModal()">Batal</button>
                <button type="button" class="btn-delete" onclick="confirmDelete()">Hapus</button>
            </div>
        </div>
    </div>

    <script>
        let deleteItemId = null;

        function showDeleteModal(itemId, mahasiswaName) {
            deleteItemId = itemId;
            document.getElementById('mahasiswaName').textContent = mahasiswaName;
            const modal = document.getElementById('deleteModal');
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        function hideDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('show');
            document.body.style.overflow = 'auto';
            deleteItemId = null;
        }

        function confirmDelete() {
            if (deleteItemId) {
                document.getElementById('delete-form-' + deleteItemId).submit();
            }
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('deleteModal');
            if (event.target === modal) {
                hideDeleteModal();
            }
        }

        // Close modal with Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                hideDeleteModal();
            }
        });
    </script>
</body>

</html>
@endsection
