<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PerhitunganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_perhitungan' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_perhitungan.required' => 'Nama perhitungan wajib diisi.',
            'nama_perhitungan.max' => 'Nama perhitungan maksimal 255 karakter.',
        ];
    }
}
