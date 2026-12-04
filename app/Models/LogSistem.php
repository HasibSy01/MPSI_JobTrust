<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogSistem extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    protected $table = 'log_sistems';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'aktor_modul',
        'aksi',
        'aktivitas_hasil',
        'target',
        'entitas',
        'entitas_id',
        'status_badge',
        'durasi_ms',
        'metadata',
        'created_at',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'entitas_id' => 'integer',
        'durasi_ms' => 'integer',
        'metadata' => 'array',
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
