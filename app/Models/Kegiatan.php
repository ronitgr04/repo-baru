<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'tabel_kegiatan';
    protected $fillable = [
        'mahasiswa_id',
        'hari',
        'tanggal',
        'jam',
        'kegiatan',
        'foto_dokumentasi',
        'level',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Boot method untuk auto-generate level saat creating
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($kegiatan) {
            // Auto generate level jika belum diset
            if (empty($kegiatan->level)) {
                $kegiatan->level = $kegiatan->generateLevel();
            }
        });

        static::updating(function ($kegiatan) {
            // Auto generate level jika level kosong saat update
            if (empty($kegiatan->level)) {
                $kegiatan->level = $kegiatan->generateLevel();
            }
        });
    }

    /**
     * Generate level berdasarkan user yang sedang login
     *
     * @return string
     */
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
        return 'User';
    }

    /**
     * Set level secara manual (override auto generation)
     *
     * @param string|null $userId - optional, jika tidak diset akan menggunakan Auth::user()
     * @return string
     */
    public function setLevelFromUser($userId = null)
    {
        if ($userId) {
            $user = User::find($userId);
        } else {
            $user = Auth::user();
        }

        if ($user) {
            $this->level = ($user->level === 'Admin') ? 'Admin' : 'User';
            return $this->level;
        }

        $this->level = 'User';
        return $this->level;
    }

    /**
     * Static method untuk generate level dari controller
     *
     * @param int|null $userId
     * @return string
     */
    public static function getLevelByUser($userId = null)
    {
        if ($userId) {
            $user = User::find($userId);
        } else {
            $user = Auth::user();
        }

        if ($user && $user->level === 'Admin') {
            return 'Admin';
        }

        return 'User';
    }

    // Relationship dengan Mahasiswa
    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }

    // Accessor untuk format tanggal Indonesia
    public function getFormattedTanggalAttribute()
    {
        return $this->tanggal ? Carbon::parse($this->tanggal)->format('d M Y') : '-';
    }

    // Accessor untuk format hari Indonesia
    public function getFormattedHariAttribute()
    {
        $days = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu'
        ];
        return $days[$this->hari] ?? $this->hari;
    }

    // Accessor untuk URL foto
    public function getFotoUrlAttribute()
    {
        return $this->foto_dokumentasi ? asset('storage/' . $this->foto_dokumentasi) : null;
    }

    // Scope untuk filter berdasarkan mahasiswa
    public function scopeByMahasiswa($query, $mahasiswaId)
    {
        return $query->where('mahasiswa_id', $mahasiswaId);
    }

    // Scope untuk filter berdasarkan level
    public function scopeByLevel($query, $level)
    {
        return $query->where('level', $level);
    }

    // Scope untuk filter berdasarkan level user yang login
    public function scopeByCurrentUserLevel($query)
    {
        if (Auth::check()) {
            $userLevel = (Auth::user()->level === 'Admin') ? 'Admin' : 'User';
            return $query->where('level', $userLevel);
        }
        return $query->where('level', 'User');
    }

    // Scope untuk filter berdasarkan tanggal
    public function scopeByDate($query, $date)
    {
        return $query->whereDate('tanggal', $date);
    }

    // Scope untuk filter berdasarkan bulan
    public function scopeByMonth($query, $month, $year = null)
    {
        $year = $year ?: now()->year;
        return $query->whereMonth('tanggal', $month)->whereYear('tanggal', $year);
    }

    // Scope untuk kegiatan terbaru
    public function scopeLatest($query)
    {
        return $query->orderBy('tanggal', 'desc')->orderBy('jam', 'desc');
    }
}
