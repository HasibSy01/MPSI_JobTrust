<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerifikasiLowongan extends Model
{
    use HasFactory;

    protected $table = 'verifikasi_lowongans';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'lowongan_id',
        'admin_id',
        'metode',
        'hasil',
        'catatan',
        'waktu',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'waktu' => 'datetime',
    ];

    public function lowongan(): BelongsTo
    {
        return $this->belongsTo(Lowongan::class, 'lowongan_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
