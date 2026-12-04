<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PencariKerja extends Model
{
    use HasFactory;

    protected $table = 'pencari_kerjas';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'no_telp',
        'domisili',
        'pendidikan_terakhir',
        'pengalaman_tahun',
        'daftar_skill',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'pengalaman_tahun' => 'integer',
        'daftar_skill' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function cvs(): HasMany
    {
        return $this->hasMany(Cv::class, 'pencari_kerja_id');
    }

    public function cvAktif(): HasOne
    {
        return $this->hasOne(Cv::class, 'pencari_kerja_id')
            ->where('is_aktif', true)
            ->latestOfMany('tgl_unggah');
    }

    public function lamarans(): HasMany
    {
        return $this->hasMany(Lamaran::class, 'pencari_kerja_id');
    }

    public function laporanPengaduans(): HasMany
    {
        return $this->hasMany(LaporanPengaduan::class, 'pencari_kerja_id');
    }
}
