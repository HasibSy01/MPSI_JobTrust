<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cv extends Model
{
    use HasFactory;

    protected $table = 'cvs';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'pencari_kerja_id',
        'nama_file',
        'file_path',
        'mime_type',
        'ukuran_byte',
        'ringkasan_teks',
        'is_aktif',
        'tgl_unggah',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'ukuran_byte' => 'integer',
        'is_aktif' => 'boolean',
        'tgl_unggah' => 'datetime',
    ];

    public function pencariKerja(): BelongsTo
    {
        return $this->belongsTo(PencariKerja::class, 'pencari_kerja_id');
    }

    public function lamarans(): HasMany
    {
        return $this->hasMany(Lamaran::class, 'cv_id');
    }
}
