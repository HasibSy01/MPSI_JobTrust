<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Lowongan extends Model
{
    use HasFactory;

    protected $table = 'lowongans';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'perusahaan_id',
        'judul',
        'deskripsi',
        'lokasi_kerja',
        'batas_waktu',
        'status',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'batas_waktu' => 'date',
    ];

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class, 'perusahaan_id');
    }

    public function kriteria(): HasOne
    {
        return $this->hasOne(KriteriaLowongan::class, 'lowongan_id');
    }

    public function verifikasiLowongans(): HasMany
    {
        return $this->hasMany(VerifikasiLowongan::class, 'lowongan_id');
    }

    public function lamarans(): HasMany
    {
        return $this->hasMany(Lamaran::class, 'lowongan_id');
    }

    public function laporanPengaduans(): HasMany
    {
        return $this->hasMany(LaporanPengaduan::class, 'lowongan_id');
    }
}
