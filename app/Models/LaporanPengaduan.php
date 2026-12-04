<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanPengaduan extends Model
{
    use HasFactory;

    protected $table = 'laporan_pengaduans';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'lowongan_id',
        'pencari_kerja_id',
        'alasan',
        'status',
        'catatan_admin',
        'ditangani_oleh',
        'tanggal',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'tanggal' => 'datetime',
    ];

    public function lowongan(): BelongsTo
    {
        return $this->belongsTo(Lowongan::class, 'lowongan_id');
    }

    public function pencariKerja(): BelongsTo
    {
        return $this->belongsTo(PencariKerja::class, 'pencari_kerja_id');
    }

    public function penangan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditangani_oleh');
    }
}
