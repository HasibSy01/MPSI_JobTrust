<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KriteriaLowongan extends Model
{
    use HasFactory;

    protected $table = 'kriteria_lowongans';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'lowongan_id',
        'min_pendidikan',
        'min_pengalaman_tahun',
        'skill_wajib',
        'batas_skor_minimal',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'min_pengalaman_tahun' => 'integer',
        'skill_wajib' => 'array',
        'batas_skor_minimal' => 'float',
    ];

    public function lowongan(): BelongsTo
    {
        return $this->belongsTo(Lowongan::class, 'lowongan_id');
    }
}
