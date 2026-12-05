<?php

namespace App\Http\Requests\Perusahaan;

use App\Services\PrivateFileService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLegalitasRequest extends FormRequest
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
            'jenis_dokumen' => ['required', 'string', Rule::in(PrivateFileService::ALLOWED_JENIS_DOKUMEN)],
            'file' => [
                'required',
                'file',
                'mimetypes:application/pdf,image/jpeg,image/png',
                'max:5120',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'file.mimetypes' => 'Format dokumen legalitas hanya mendukung PDF, JPG, atau PNG.',
            'file.max' => 'Ukuran dokumen legalitas maksimal 5 MB.',
        ];
    }
}
