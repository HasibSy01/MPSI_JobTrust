<?php

namespace App\Http\Requests\Perusahaan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLowonganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPerusahaan() ?? false;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('skill_wajib'))) {
            $skills = array_values(array_filter(
                array_map('trim', explode(',', $this->input('skill_wajib'))),
                fn (string $s): bool => $s !== '',
            ));
            $this->merge(['skill_wajib' => $skills]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'lokasi_kerja' => ['required', 'string', 'max:255'],
            'batas_waktu' => ['required', 'date'],
            'min_pendidikan' => ['required', 'string', Rule::in(['SMA/SMK', 'D3', 'S1', 'S2', 'S3'])],
            'min_pengalaman_tahun' => ['required', 'integer', 'min:0', 'max:60'],
            'skill_wajib' => ['required', 'array', 'min:1'],
            'skill_wajib.*' => ['required', 'string', 'max:100'],
            'batas_skor_minimal' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'simpan_draft' => ['nullable', 'boolean'],
        ];
    }
}
