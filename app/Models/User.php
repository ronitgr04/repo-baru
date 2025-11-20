<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'tabel_user';
    protected $primaryKey = 'id_user';
    public $incrementing = true;
    protected $keyType = 'int';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'kode_pengguna',
        'username',
        'password',
        'level',
        'total_login',        // TAMBAHAN BARU
        'last_login_at',      // TAMBAHAN BARU
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'last_login_at' => 'datetime',  // TAMBAHAN BARU
        ];
    }

    /**
     * Relationship with Mahasiswa model
     * PERBAIKAN: Gunakan primary key yang benar
     */
    public function mahasiswa()
    {
        return $this->hasOne(Mahasiswa::class, 'user_id', 'id_user');
    }

    /**
     * Relationship with InformasiAdmin model - TAMBAHAN BARU
     */
    public function informasiAdmin()
    {
        return $this->hasOne(InformasiAdmin::class, 'user_id', 'id_user');
    }

    /**
     * Get the name of the unique identifier for the user.
     *
     * @return string
     */
    public function getAuthIdentifierName()
    {
        return 'id_user';
    }

    /**
     * Get the unique identifier for the user.
     *
     * @return mixed
     */
    public function getAuthIdentifier()
    {
        return $this->getAttribute('id_user');
    }

    /**
     * Get the password for the user.
     *
     * @return string
     */
    public function getAuthPassword()
    {
        return $this->password;
    }

    /**
     * Override getKey method untuk mendukung custom primary key
     */
    public function getKey()
    {
        return $this->getAttribute($this->getKeyName());
    }

    /**
     * Accessor untuk id (untuk kompatibilitas dengan Auth::user()->id)
     */
    public function getIdAttribute()
    {
        return $this->id_user;
    }

    /**
     * Accessor untuk name (untuk kompatibilitas)
     */
    public function getNameAttribute()
    {
        return $this->informasiAdmin && $this->informasiAdmin->nama_lengkap
            ? $this->informasiAdmin->nama_lengkap
            : $this->username;
    }

    /**
     * Accessor untuk email (jika tidak ada field email, gunakan dari informasi admin)
     */
    public function getEmailAttribute()
    {
        if ($this->informasiAdmin && $this->informasiAdmin->email) {
            return $this->informasiAdmin->email;
        }
        return $this->username . '@system.local'; // atau sesuaikan dengan kebutuhan
    }




    /**
     * Check if user is admin
     */
    public function isAdmin()
    {
        return $this->level === 'Admin';
    }

    /**
     * Check if user is user level
     */
    public function isUser()
    {
        return $this->level === 'User';
    }

    /**
     * Check if user is mahasiswa
     */
    public function isMahasiswa()
    {
        return $this->level === 'User' && $this->mahasiswa()->exists();
    }

    /**
     * Get display name for admin - TAMBAHAN BARU
     */
    public function getDisplayNameAttribute()
    {
        if ($this->isAdmin() && $this->informasiAdmin) {
            return $this->informasiAdmin->nama_lengkap ?? $this->username;
        }

        if ($this->mahasiswa) {
            return $this->mahasiswa->nama_mahasiswa ?? $this->username;
        }

        return $this->username;
    }

    /**
     * Get profile photo URL - TAMBAHAN BARU
     */
    public function getProfilePhotoUrlAttribute()
    {
        if ($this->isAdmin() && $this->informasiAdmin && $this->informasiAdmin->foto_profil) {
            return $this->informasiAdmin->foto_profil_url;
        }

        // Default avatar
        return asset('images/default-avatar.png');
    }

    // ===== TAMBAHAN BARU UNTUK LOGIN COUNTER =====

    /**
     * Increment total login counter
     */
    public function incrementLoginCount()
    {
        // Gunakan DB transaction untuk memastikan atomicity
        \DB::transaction(function () {
            // Update dengan raw query untuk memastikan increment
            \DB::table('tabel_user')
                ->where('id_user', $this->id_user)
                ->update([
                    'total_login' => \DB::raw('COALESCE(total_login, 0) + 1'),
                    'last_login_at' => now(),
                    'updated_at' => now()
                ]);

            // Refresh model instance
            $this->refresh();
        });
    }

    /**
     * Get formatted total login
     */
    public function getFormattedTotalLoginAttribute()
    {
        $totalLogin = $this->total_login ?? 0;
        return number_format($totalLogin) . ' kali';
    }

    /**
     * Get formatted last login
     */
    public function getFormattedLastLoginAttribute()
    {
        if (!$this->last_login_at) {
            return 'Belum pernah login';
        }

        return $this->last_login_at->diffForHumans() . ' (' . $this->last_login_at->format('d/m/Y H:i') . ')';
    }

    /**
     * Scope untuk user dengan login terbanyak
     */
    public function scopeMostActive($query, $limit = 10)
    {
        return $query->orderBy('total_login', 'desc')->limit($limit);
    }

    /**
     * Scope untuk user yang belum pernah login
     */
    public function scopeNeverLoggedIn($query)
    {
        return $query->where(function ($q) {
            $q->where('total_login', 0)
                ->orWhereNull('total_login');
        });
    }

    /**
     * Scope untuk user dengan login terakhir
     */
    public function scopeRecentLogins($query, $limit = 20)
    {
        return $query->whereNotNull('last_login_at')
            ->orderBy('last_login_at', 'desc')
            ->limit($limit);
    }

    /**
     * Reset login counter untuk user ini
     */
    public function resetLoginCount()
    {
        $this->update([
            'total_login' => 0,
            'last_login_at' => null
        ]);
    }

    /**
     * Get login statistics untuk user ini
     */
    public function getLoginStats()
    {
        return [
            'total_login' => $this->total_login ?? 0,
            'last_login_at' => $this->last_login_at,
            'formatted_total_login' => $this->formatted_total_login,
            'formatted_last_login' => $this->formatted_last_login,
            'never_logged_in' => ($this->total_login ?? 0) === 0,
            'is_active_user' => ($this->total_login ?? 0) > 5,
        ];
    }
}
