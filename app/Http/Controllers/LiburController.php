<?php

namespace App\Http\Controllers;

use App\Models\Libur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class LiburController extends Controller
{

    public function index(Request $request)
    {
        $query = Libur::query();


        if ($request->filled('jenis_libur')) {
            $query->filterByJenis($request->jenis_libur);
        }


        if ($request->filled('year')) {
            $query->filterByYear($request->year);
        }


        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }


        if ($request->filled('search')) {
            $query->where('nama_libur', 'like', '%' . $request->search . '%');
        }

        $liburs = $query->orderBy('tanggal_mulai', 'desc')->paginate(10);


        $jenisLiburOptions = Libur::getJenisLiburOptions();
        $years = range(date('Y') - 5, date('Y') + 5);

        return view('admin.libur.index', compact('liburs', 'jenisLiburOptions', 'years'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jenisLiburOptions = Libur::getJenisLiburOptions();
        return view('admin.libur.create', compact('jenisLiburOptions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_libur' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jenis_libur' => 'required|in:nasional,cuti_bersama,institusi,khusus',
            'keterangan' => 'nullable|string',
            'is_active' => 'boolean'
        ], [
            'nama_libur.required' => 'Nama libur wajib diisi',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai',
            'jenis_libur.required' => 'Jenis libur wajib dipilih',
            'jenis_libur.in' => 'Jenis libur tidak valid'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        // Cek overlap dengan libur yang sudah ada
        $hasOverlap = Libur::where('is_active', true)
            ->where(function ($query) use ($request) {
                $query->whereBetween('tanggal_mulai', [$request->tanggal_mulai, $request->tanggal_selesai])
                      ->orWhereBetween('tanggal_selesai', [$request->tanggal_mulai, $request->tanggal_selesai])
                      ->orWhere(function ($subQuery) use ($request) {
                          $subQuery->where('tanggal_mulai', '<=', $request->tanggal_mulai)
                                   ->where('tanggal_selesai', '>=', $request->tanggal_selesai);
                      });
            })
            ->exists();

        if ($hasOverlap) {
            return redirect()->back()
                           ->with('error', 'Tanggal libur bertabrakan dengan libur yang sudah ada')
                           ->withInput();
        }

        try {
            Libur::create($request->all());

            return redirect()->route('admin.libur.index')
                           ->with('success', 'Data libur berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Libur $libur)
    {
        return view('admin.libur.show', compact('libur'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Libur $libur)
    {
        $jenisLiburOptions = Libur::getJenisLiburOptions();
        return view('admin.libur.edit', compact('libur', 'jenisLiburOptions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Libur $libur)
    {
        $validator = Validator::make($request->all(), [
            'nama_libur' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'jenis_libur' => 'required|in:nasional,cuti_bersama,institusi,khusus',
            'keterangan' => 'nullable|string',
            'is_active' => 'boolean'
        ], [
            'nama_libur.required' => 'Nama libur wajib diisi',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai',
            'jenis_libur.required' => 'Jenis libur wajib dipilih',
            'jenis_libur.in' => 'Jenis libur tidak valid'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        // Cek overlap dengan libur yang sudah ada (kecuali dirinya sendiri)
        $hasOverlap = $libur->hasOverlap($request->tanggal_mulai, $request->tanggal_selesai, $libur->id);

        if ($hasOverlap) {
            return redirect()->back()
                           ->with('error', 'Tanggal libur bertabrakan dengan libur yang sudah ada')
                           ->withInput();
        }

        try {
            $libur->update($request->all());

            return redirect()->route('admin.libur.index')
                           ->with('success', 'Data libur berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage())
                           ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Libur $libur)
    {
        try {
            $libur->delete();

            return redirect()->route('admin.libur.index')
                           ->with('success', 'Data libur berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage());
        }
    }

    /**
     * Toggle status aktif libur
     */
    public function toggleStatus(Libur $libur)
    {
        try {
            $libur->update(['is_active' => !$libur->is_active]);

            $status = $libur->is_active ? 'diaktifkan' : 'dinonaktifkan';

            return redirect()->back()
                           ->with('success', "Libur berhasil {$status}");
        } catch (\Exception $e) {
            return redirect()->back()
                           ->with('error', 'Terjadi kesalahan saat mengubah status: ' . $e->getMessage());
        }
    }

    /**
     * API endpoint untuk cek hari libur
     */
    public function checkLibur(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tanggal' => 'required|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Format tanggal tidak valid'
            ], 400);
        }

        $tanggal = $request->tanggal;
        $libur = Libur::getLiburByTanggal($tanggal);

        if ($libur) {
            return response()->json([
                'status' => 'success',
                'is_libur' => true,
                'data' => [
                    'nama_libur' => $libur->nama_libur,
                    'jenis_libur' => $libur->jenis_libur,
                    'tanggal_mulai' => $libur->tanggal_mulai->format('Y-m-d'),
                    'tanggal_selesai' => $libur->tanggal_selesai->format('Y-m-d'),
                    'keterangan' => $libur->keterangan
                ]
            ]);
        }

        return response()->json([
            'status' => 'success',
            'is_libur' => false,
            'message' => 'Tanggal tersebut bukan hari libur'
        ]);
    }

    /**
     * Get libur untuk calendar/dashboard
     */
    public function getLiburCalendar(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $month = $request->get('month');

        $query = Libur::active()->filterByYear($year);

        if ($month) {
            $query->whereMonth('tanggal_mulai', $month)
                  ->orWhereMonth('tanggal_selesai', $month);
        }

        $liburs = $query->get()->map(function ($libur) {
            return [
                'id' => $libur->id,
                'title' => $libur->nama_libur,
                'start' => $libur->tanggal_mulai->format('Y-m-d'),
                'end' => $libur->tanggal_selesai->format('Y-m-d'),
                'jenis' => $libur->jenis_libur,
                'className' => 'libur-' . $libur->jenis_libur
            ];
        });

        return response()->json($liburs);
    }
}
