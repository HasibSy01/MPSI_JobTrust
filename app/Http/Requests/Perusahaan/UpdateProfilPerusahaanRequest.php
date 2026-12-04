<?php

namespace App\Http\Requests\Perusahaan;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfilPerusahaanRequest extends FormRequest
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
            'nama_perusahaan' => ['required', 'string', 'max:255'],
            'bidang_industri' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:1000'],
            'email_kontak' => ['required', 'string', 'email', 'max:255'],
        ];
    }
}
