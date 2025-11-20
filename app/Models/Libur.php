<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class Libur extends Model
{
    use HasFactory;

    protected $table = 'tabel_libur';

    protected $fillable = [
        'nama_libur',
        'tanggal_mulai',
        'tanggal_selesai',
        'jenis_libur',
        'keterangan',
        'is_active',
        'level'
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($libur) {
            // Auto generate level jika belum diset
            if (empty($libur->level)) {
                $libur->level = $libur->generateLevel();
            }
        });

        static::updating(function ($libur) {
            // Auto generate level jika level kosong saat update
            if (empty($libur->level)) {
                $libur->level = $libur->generateLevel();
            }
        });
    }

    public function generateLevel()
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Jika user level adalah Admin, return 'Admin'
            if ($user->level === 'Admin') {
                return 'Admin';
            }

            // Jika user level adalah User atau apapun selain Admin, return 'User'
            return 'User';
        }

        // Default jika tidak ada user yang login
        return 'Admin';
    }

    // Jenis libur options
    public static function getJenisLiburOptions()
    {
        return [
            'nasional' => 'Hari Libur Nasional',
            'cuti_bersama' => 'Cuti Bersama',
            'institusi' => 'Libur Institusi',
            'khusus' => 'Libur Khusus'
        ];
    }

    // Accessor untuk format tanggal Indonesia
    public function getTanggalMulaiFormattedAttribute()
    {
        return Carbon::parse($this->tanggal_mulai)->locale('id')->isoFormat('dddd, D MMMM Y');
    }

    public function getTanggalSelesaiFormattedAttribute()
    {
        return Carbon::parse($this->tanggal_selesai)->locale('id')->isoFormat('dddd, D MMMM Y');
    }

    // Accessor untuk durasi libur
    public function getDurasiHariAttribute()
    {
        return $this->tanggal_mulai->diffInDays($this->tanggal_selesai) + 1;
    }

    // Accessor untuk status badge class
    public function getJenisLiburBadgeClassAttribute()
    {
        switch ($this->jenis_libur) {
            case 'nasional':
                return 'bg-red-100 text-red-800';
            case 'cuti_bersama':
                return 'bg-blue-100 text-blue-800';
            case 'institusi':
                return 'bg-green-100 text-green-800';
            case 'khusus':
                return 'bg-purple-100 text-purple-800';
            default:
                return 'bg-gray-100 text-gray-800';
        }
    }

    // Accessor untuk status aktif badge
    public function getStatusBadgeClassAttribute()
    {
        return $this->is_active
            ? 'bg-green-100 text-green-800'
            : 'bg-red-100 text-red-800';
    }

    // Cek apakah tanggal tertentu adalah hari libur
    public static function isLibur($tanggal)
    {
        $date = Carbon::parse($tanggal)->format('Y-m-d');

        return static::where('is_active', true)
            ->where('tanggal_mulai', '<=', $date)
            ->where('tanggal_selesai', '>=', $date)
            ->exists();
    }

    // Get data libur untuk tanggal tertentu
    public static function getLiburByTanggal($tanggal)
    {
        $date = Carbon::parse($tanggal)->format('Y-m-d');

        return static::where('is_active', true)
            ->where('tanggal_mulai', '<=', $date)
            ->where('tanggal_selesai', '>=', $date)
            ->first();
    }

    // Get semua hari libur dalam rentang tanggal
    public static function getLiburInRange($startDate, $endDate)
    {
        return static::where('is_active', true)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('tanggal_mulai', [$startDate, $endDate])
                    ->orWhereBetween('tanggal_selesai', [$startDate, $endDate])
                    ->orWhere(function ($q) use ($startDate, $endDate) {
                        $q->where('tanggal_mulai', '<=', $startDate)
                          ->where('tanggal_selesai', '>=', $endDate);
                    });
            })
            ->get();
    }

    // Cek apakah libur ini sedang berlangsung
    public function isCurrentlyActive()
    {
        $today = now('Asia/Jakarta')->format('Y-m-d');

        return $this->is_active &&
               $this->tanggal_mulai->format('Y-m-d') <= $today &&
               $this->tanggal_selesai->format('Y-m-d') >= $today;
    }

    // Scope untuk libur aktif
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Scope untuk filter berdasarkan jenis libur
    public function scopeFilterByJenis($query, $jenis)
    {
        if ($jenis) {
            return $query->where('jenis_libur', $jenis);
        }
        return $query;
    }

    // Scope untuk filter berdasarkan tahun
    public function scopeFilterByYear($query, $year)
    {
        if ($year) {
            return $query->whereYear('tanggal_mulai', $year)
                        ->orWhereYear('tanggal_selesai', $year);
        }
        return $query;
    }

    // Scope untuk libur yang sedang berlangsung
    public function scopeCurrent($query)
    {
        $today = now('Asia/Jakarta')->format('Y-m-d');

        return $query->where('is_active', true)
                    ->where('tanggal_mulai', '<=', $today)
                    ->where('tanggal_selesai', '>=', $today);
    }

    // Scope untuk libur yang akan datang
    public function scopeUpcoming($query)
    {
        $today = now('Asia/Jakarta')->format('Y-m-d');

        return $query->where('is_active', true)
                    ->where('tanggal_mulai', '>', $today);
    }

    // Method untuk validasi overlap tanggal
    public function hasOverlap($tanggalMulai, $tanggalSelesai, $excludeId = null)
    {
        $query = static::where('is_active', true)
            ->where(function ($q) use ($tanggalMulai, $tanggalSelesai) {
                $q->whereBetween('tanggal_mulai', [$tanggalMulai, $tanggalSelesai])
                  ->orWhereBetween('tanggal_selesai', [$tanggalMulai, $tanggalSelesai])
                  ->orWhere(function ($subQ) use ($tanggalMulai, $tanggalSelesai) {
                      $subQ->where('tanggal_mulai', '<=', $tanggalMulai)
                           ->where('tanggal_selesai', '>=', $tanggalSelesai);
                  });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }
}
