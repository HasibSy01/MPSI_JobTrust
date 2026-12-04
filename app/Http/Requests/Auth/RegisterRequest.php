<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'role' => [
                'required',
                'string',
                Rule::in([User::ROLE_PENCARI_KERJA, User::ROLE_PERUSAHAAN]),
            ],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'password_confirmation' => ['sometimes', 'same:password'],

            // Profil Pencari Kerja
            'nama_lengkap' => ['required_if:role,pencari_kerja', 'nullable', 'string', 'max:255'],
            'no_telp' => ['nullable', 'string', 'max:30'],
            'domisili' => ['nullable', 'string', 'max:255'],
            'pendidikan_terakhir' => [
                'nullable',
                'string',
                Rule::in(['SMA/SMK', 'D3', 'S1', 'S2', 'S3']),
            ],
            'pengalaman_tahun' => ['nullable', 'integer', 'min:0', 'max:60'],
            'daftar_skill' => ['nullable', 'array'],
            'daftar_skill.*' => ['string', 'max:100'],

            // Profil Perusahaan
            'nama_perusahaan' => ['required_if:role,perusahaan', 'nullable', 'string', 'max:255'],
            'bidang_industri' => ['required_if:role,perusahaan', 'nullable', 'string', 'max:255'],
            'alamat' => ['required_if:role,perusahaan', 'nullable', 'string'],
            'email_kontak' => ['nullable', 'string', 'email', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'role.required' => 'Peran akun wajib dipilih.',
            'role.in' => 'Peran akun hanya diperbolehkan untuk Pencari Kerja atau Perusahaan.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password_confirmation.same' => 'Konfirmasi kata sandi tidak cocok.',
            'nama_lengkap.required_if' => 'Nama lengkap wajib diisi untuk Pencari Kerja.',
            'nama_perusahaan.required_if' => 'Nama perusahaan wajib diisi untuk Perusahaan.',
            'bidang_industri.required_if' => 'Bidang industri wajib diisi untuk Perusahaan.',
            'alamat.required_if' => 'Alamat perusahaan wajib diisi untuk Perusahaan.',
        ];
    }
}
