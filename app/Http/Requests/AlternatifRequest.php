<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AlternatifRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $alternatifId = $this->route('alternatif')?->id;

        return [
            'kode_alternatif' => [
                'required',
                'string',
                'max:10',
                Rule::unique('alternatifs', 'kode_alternatif')->ignore($alternatifId),
            ],
            'nama_alternatif' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_alternatif.required' => 'Kode alternatif wajib diisi.',
            'kode_alternatif.unique' => 'Kode alternatif sudah digunakan.',
            'kode_alternatif.max' => 'Kode alternatif maksimal 10 karakter.',
            'nama_alternatif.required' => 'Nama alternatif wajib diisi.',
            'nama_alternatif.max' => 'Nama alternatif maksimal 255 karakter.',
        ];
    }
}
