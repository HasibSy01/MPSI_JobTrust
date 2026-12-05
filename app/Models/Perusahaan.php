<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Perusahaan extends Model
{
    use HasFactory;

    public const TIPE_PERUSAHAAN = 'perusahaan';

    public const TIPE_UMKM = 'umkm';

    protected $table = 'perusahaans';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'tipe_usaha',
        'nama_perusahaan',
        'nama_pic',
        'jabatan_pic',
        'bidang_industri',
        'skala_perusahaan',
        'deskripsi_perusahaan',
        'website_url',
        'media_sosial',
        'alamat',
        'provinsi',
        'kabupaten_kota',
        'google_maps_url',
        'bentuk_badan_usaha',
        'nib',
        'npwp',
        'pakta_integritas_disetujui',
        'email_kontak',
        'no_whatsapp',
        'logo_path',
        'status_verifikasi',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'pakta_integritas_disetujui' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function dokumenPerusahaans(): HasMany
    {
        return $this->hasMany(DokumenPerusahaan::class, 'perusahaan_id');
    }

    public function lowongans(): HasMany
    {
        return $this->hasMany(Lowongan::class, 'perusahaan_id');
    }

    public function isUmkm(): bool
    {
        return $this->tipe_usaha === self::TIPE_UMKM;
    }

    public function tipeLabel(): string
    {
        return $this->isUmkm() ? 'UMKM / Usaha Perorangan' : 'Perusahaan / Instansi';
    }

    public function logoUrl(): ?string
    {
        if (empty($this->logo_path)) {
            return null;
        }

        return route('public.perusahaan.logo', $this);
    }
}
