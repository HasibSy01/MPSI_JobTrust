<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumenPerusahaan extends Model
{
    use HasFactory;

    protected $table = 'dokumen_perusahaans';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'perusahaan_id',
        'jenis_dokumen',
        'nama_file',
        'file_path',
        'mime_type',
        'ukuran_byte',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'ukuran_byte' => 'integer',
    ];

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class, 'perusahaan_id');
    }
}
