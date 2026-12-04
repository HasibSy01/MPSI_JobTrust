<?php

namespace App\Http\Requests\Pelamar;

use Illuminate\Foundation\Http\FormRequest;

class StoreLamaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPencariKerja() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'cv_id' => ['nullable', 'integer', 'exists:cvs,id'],
            'surat_pengantar' => ['nullable', 'string', 'max:3000'],
        ];
    }
}
