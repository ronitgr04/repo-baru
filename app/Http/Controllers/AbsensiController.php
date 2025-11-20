<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $query = Absensi::with('mahasiswa');

        // Filter berdasarkan nama mahasiswa
        if ($request->filled('nama_mahasiswa')) {
            $query->filterByMahasiswa($request->nama_mahasiswa);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal_awal') && $request->filled('tanggal_akhir')) {
            $query->filterByDateRange($request->tanggal_awal, $request->tanggal_akhir);
        }

        $absensi = $query->orderBy('tanggal', 'desc')->get();
        $mahasiswa = Mahasiswa::all();

        return view('admin.absensi.index', compact('absensi', 'mahasiswa'));
    }

    public function create()
    {
        $mahasiswa = Mahasiswa::all();
        $statusOptions = Absensi::getStatusOptions();

        return view('admin.absensi.create', compact('mahasiswa', 'statusOptions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:tabel_mahasiswa,id',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpha',
            'waktu' => 'nullable|string|max:255',
            'hari' => 'required|string|max:255', // Ubah dari nullable ke required
            // 'tanggal' => 'required|date',
            'tanggal' => 'required|date|before_or_equal:today',
            'keterangan' => 'nullable|string'
        ]);

        // Auto-generate hari jika tidak ada atau kosong
        $data = $request->all();
        if (empty($data['hari'])) {
            $tanggal = Carbon::parse($request->tanggal);
            $data['hari'] = $tanggal->locale('id')->dayName;
        }

        // Auto-generate waktu jika tidak ada
        if (empty($data['waktu'])) {
            $data['waktu'] = now()->format('H:i:s');
        }

        Absensi::create($data);

        return redirect()->route('admin.absensi.index')
                        ->with('success', 'Data absensi berhasil ditambahkan.');
    }

    public function show(Absensi $absensi)
    {
        $absensi->load('mahasiswa');
        return view('admin.absensi.show', compact('absensi'));
    }

    public function edit(Absensi $absensi)
    {
        $mahasiswa = Mahasiswa::all();
        $statusOptions = Absensi::getStatusOptions();

        return view('admin.absensi.edit', compact('absensi', 'mahasiswa', 'statusOptions'));
    }

    public function update(Request $request, Absensi $absensi)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:tabel_mahasiswa,id',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpha',
            'waktu' => 'nullable|string|max:255',
            'hari' => 'required|string|max:255', // Ubah dari nullable ke required
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string'
        ]);

        // Auto-generate hari jika tidak ada atau kosong
        $data = $request->all();
        if (empty($data['hari'])) {
            $tanggal = Carbon::parse($request->tanggal);
            $data['hari'] = $tanggal->locale('id')->dayName;
        }

        $absensi->update($data);

        return redirect()->route('admin.absensi.index')
                        ->with('success', 'Data absensi berhasil diperbarui.');
    }

    public function destroy(Absensi $absensi)
    {
        $absensi->delete();

        return redirect()->route('admin.absensi.index')
                        ->with('success', 'Data absensi berhasil dihapus.');
    }

    // Method untuk menandai absensi
    public function markAttendance(Request $request, Absensi $absensi)
    {
        $request->validate([
            'status' => 'required|in:Hadir,Izin,Sakit,Alpha'
        ]);

        $absensi->update([
            'status' => $request->status,
            'waktu' => now()->format('H:i:s'),
            'hari' => now()->locale('id')->dayName
        ]);

        return redirect()->route('admin.absensi.index')
                        ->with('success', 'Absensi berhasil ditandai.');
    }}
