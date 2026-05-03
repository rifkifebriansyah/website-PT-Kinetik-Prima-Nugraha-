<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePegawaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_pegawai' => 'required|string|max:255',
            'nip' => 'required|string|max:100|unique:pegawai,nip',
            'jabatan' => 'nullable|string|max:150',
            'departemen' => 'nullable|string|max:150',
        ];
    }
}
