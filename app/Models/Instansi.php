<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Services\LocationService;

class Instansi extends Model
{
    use HasFactory;

    protected $table = 'tabel_setting_absensi';

    protected $fillable = [
        'nama_instansi',
        'nama_ketua',
        'nama_pembina',
        'alamat',
        'no_telp',
        'logo',
        'website',
        'jam_mulai_absensi',
        'jam_akhir_absensi',
        'latitude',
        'longitude',
        'radius_absensi',
        'enable_location_check',
        'enable_weekend_holiday', // TAMBAHAN FIELD BARU
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'radius_absensi' => 'integer',
        'enable_location_check' => 'boolean',
        'enable_weekend_holiday' => 'boolean', // TAMBAHAN CAST BARU
    ];

    /**
     * Get the logo URL
     */
    public function getLogoUrlAttribute()
    {
        if ($this->logo) {
            return asset('storage/logos/' . $this->logo);
        }
        return asset('images/default-logo.png');
    }

    /**
     * Get the first instansi record (since there should only be one)
     */
    public static function getInstansi()
    {
        return self::first() ?? new self([
            'jam_mulai_absensi' => '08:00',
            'jam_akhir_absensi' => '17:00',
            'radius_absensi' => 1000,
            'enable_location_check' => true,
            'enable_weekend_holiday' => true, // TAMBAHAN DEFAULT VALUE
        ]);
    }

    /**
     * Check if current time is within attendance hours
     */
    public function isWithinAttendanceHours($time = null)
    {
        if ($time === null) {
            $currentTime = Carbon::now('Asia/Jakarta')->format('H:i');
        } else {
            $currentTime = $time;
        }

        // Pastikan format waktu yang konsisten
        $startTime = $this->jam_mulai_absensi;
        $endTime = $this->jam_akhir_absensi;

        // Jika jam_mulai_absensi dalam format datetime, ekstrak hanya jam:menit
        if (strlen($startTime) > 5) {
            $startTime = Carbon::parse($startTime)->format('H:i');
        }
        if (strlen($endTime) > 5) {
            $endTime = Carbon::parse($endTime)->format('H:i');
        }

        return $currentTime >= $startTime && $currentTime <= $endTime;
    }

    /**
     * FUNGSI BARU: Check if weekend holiday is enabled
     */
    public function isWeekendHolidayEnabled()
    {
        return $this->enable_weekend_holiday;
    }

    /**
     * FUNGSI BARU: Check if given date is weekend (Saturday or Sunday)
     */
    public function isWeekend($date = null)
    {
        if ($date === null) {
            $date = Carbon::now('Asia/Jakarta');
        } elseif (is_string($date)) {
            $date = Carbon::parse($date, 'Asia/Jakarta');
        }

        // Carbon: 0=Sunday, 1=Monday, ..., 6=Saturday
        $dayOfWeek = $date->dayOfWeek;
        return $dayOfWeek === Carbon::SATURDAY || $dayOfWeek === Carbon::SUNDAY;
    }

    /**
     * FUNGSI BARU: Check if attendance is allowed on given date (considering weekend holiday setting)
     */
    public function isAttendanceAllowed($date = null)
    {
        if ($date === null) {
            $date = Carbon::now('Asia/Jakarta');
        } elseif (is_string($date)) {
            $date = Carbon::parse($date, 'Asia/Jakarta');
        }

        // Jika weekend holiday diaktifkan dan hari ini adalah weekend, maka tidak diizinkan
        if ($this->isWeekendHolidayEnabled() && $this->isWeekend($date)) {
            return [
                'allowed' => false,
                'reason' => 'weekend_holiday',
                'message' => 'Absensi tidak dapat dilakukan pada hari ' . $this->getWeekendDayName($date) . ' (Libur akhir pekan)'
            ];
        }

        return [
            'allowed' => true,
            'reason' => null,
            'message' => 'Absensi diizinkan'
        ];
    }

    /**
     * FUNGSI BARU: Get weekend day name in Indonesian
     */
    public function getWeekendDayName($date)
    {
        if (is_string($date)) {
            $date = Carbon::parse($date, 'Asia/Jakarta');
        }

        $dayOfWeek = $date->dayOfWeek;
        
        if ($dayOfWeek === Carbon::SATURDAY) {
            return 'Sabtu';
        } elseif ($dayOfWeek === Carbon::SUNDAY) {
            return 'Minggu';
        }
        
        return $date->locale('id')->dayName;
    }

    /**
     * Get formatted attendance hours
     */
    public function getFormattedAttendanceHours()
    {
        $startTime = $this->jam_mulai_absensi;
        $endTime = $this->jam_akhir_absensi;

        // Jika dalam format datetime, ekstrak hanya jam:menit
        if (strlen($startTime) > 5) {
            $startTime = Carbon::parse($startTime)->format('H:i');
        }
        if (strlen($endTime) > 5) {
            $endTime = Carbon::parse($endTime)->format('H:i');
        }

        return $startTime . ' - ' . $endTime;
    }

    /**
     * Get jam mulai absensi dalam format H:i
     */
    public function getJamMulaiFormattedAttribute()
    {
        if (strlen($this->jam_mulai_absensi) > 5) {
            return Carbon::parse($this->jam_mulai_absensi)->format('H:i');
        }
        return $this->jam_mulai_absensi;
    }

    /**
     * Get jam akhir absensi dalam format H:i
     */
    public function getJamAkhirFormattedAttribute()
    {
        if (strlen($this->jam_akhir_absensi) > 5) {
            return Carbon::parse($this->jam_akhir_absensi)->format('H:i');
        }
        return $this->jam_akhir_absensi;
    }

    /**
     * Cek apakah lokasi kantor sudah di-set
     */
    public function hasLocation()
    {
        return !is_null($this->latitude) && !is_null($this->longitude);
    }

    /**
     * Cek apakah pengecekan lokasi aktif
     */
    public function isLocationCheckEnabled()
    {
        return $this->enable_location_check && $this->hasLocation();
    }

    /**
     * Cek apakah user berada dalam radius yang diizinkan
     */
    public function isUserWithinRadius($userLat, $userLon)
    {
        if (!$this->isLocationCheckEnabled()) {
            return [
                'is_within_radius' => true,
                'distance' => 0,
                'message' => 'Pengecekan lokasi tidak aktif'
            ];
        }

        if (!LocationService::isValidCoordinate($userLat, $userLon)) {
            return [
                'is_within_radius' => false,
                'distance' => null,
                'message' => 'Koordinat tidak valid'
            ];
        }

        return LocationService::isWithinRadius(
            $userLat,
            $userLon,
            $this->latitude,
            $this->longitude,
            $this->radius_absensi
        );
    }

    /**
     * Get formatted radius for display
     */
    public function getFormattedRadiusAttribute()
    {
        return LocationService::formatDistance($this->radius_absensi);
    }

    /**
     * Get Google Maps URL untuk lokasi kantor
     */
    public function getGoogleMapsUrlAttribute()
    {
        if ($this->hasLocation()) {
            return LocationService::getGoogleMapsUrl($this->latitude, $this->longitude);
        }
        return null;
    }

    /**
     * Get alamat dari koordinat (jika alamat kosong)
     */
    public function getLocationAddressAttribute()
    {
        if ($this->alamat) {
            return $this->alamat;
        }

        if ($this->hasLocation()) {
            return LocationService::getAddressFromCoordinates($this->latitude, $this->longitude);
        }

        return 'Alamat belum diset';
    }

    /**
     * Validasi setting lokasi - DIPERBAHARUI DENGAN WEEKEND HOLIDAY
     */
    public function validateLocationSettings()
    {
        $errors = [];

        if ($this->enable_location_check) {
            if (!$this->hasLocation()) {
                $errors[] = 'Koordinat kantor belum diset';
            }

            if ($this->radius_absensi <= 0) {
                $errors[] = 'Radius absensi harus lebih dari 0';
            }

            if ($this->radius_absensi > 10000) {
                $errors[] = 'Radius absensi maksimal 10 km';
            }
        }

        return $errors;
    }

    /**
     * FUNGSI BARU: Get weekend holiday status information
     */
    public function getWeekendHolidayInfo()
    {
        return [
            'enabled' => $this->enable_weekend_holiday,
            'status_text' => $this->enable_weekend_holiday ? 'Aktif' : 'Tidak Aktif',
            'description' => $this->enable_weekend_holiday 
                ? 'Sabtu dan Minggu adalah hari libur, absensi tidak diizinkan'
                : 'Sabtu dan Minggu adalah hari kerja normal'
        ];
    }
}