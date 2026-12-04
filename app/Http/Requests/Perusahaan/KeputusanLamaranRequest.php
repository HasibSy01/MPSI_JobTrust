<?php

namespace App\Http\Requests\Perusahaan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KeputusanLamaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPerusahaan() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in(['Wawancara', 'Diterima', 'Ditolak Manual'])],
            'alasan_penolakan' => ['required_if:status,Ditolak Manual', 'nullable', 'string', 'max:2000'],
            'catatan_perusahaan' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'alasan_penolakan.required_if' => 'Alasan penolakan wajib diisi ketika menetapkan status Ditolak Manual.',
        ];
    }
}
