<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifikasiPerusahaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status_verifikasi' => ['required', 'string', Rule::in(['Terverifikasi', 'Ditolak'])],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
