<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KriteriaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $kriteriaId = $this->route('kriteria')?->id;

        return [
            'kode_kriteria' => [
                'required',
                'string',
                'max:10',
                Rule::unique('kriterias', 'kode_kriteria')->ignore($kriteriaId),
            ],
            'nama_kriteria' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'bobot' => ['nullable', 'numeric', 'min:0', 'max:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_kriteria.required' => 'Kode kriteria wajib diisi.',
            'kode_kriteria.unique' => 'Kode kriteria sudah digunakan.',
            'kode_kriteria.max' => 'Kode kriteria maksimal 10 karakter.',
            'nama_kriteria.required' => 'Nama kriteria wajib diisi.',
            'nama_kriteria.max' => 'Nama kriteria maksimal 255 karakter.',
            'bobot.numeric' => 'Bobot harus berupa angka.',
            'bobot.min' => 'Bobot minimal 0.',
            'bobot.max' => 'Bobot maksimal 1.',
        ];
    }
}
