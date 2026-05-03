<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePegawaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_pegawai' => 'required|string|max:255',
            'nip' => [
                'required',
                'string',
                'max:100',
                Rule::unique('pegawai', 'nip')->ignore($this->route('pegawai')),
            ],
            'jabatan' => 'nullable|string|max:150',
            'departemen' => 'nullable|string|max:150',
        ];
    }
}
