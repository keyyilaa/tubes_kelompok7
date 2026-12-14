<?php

namespace App\Http\Requests\Informasi;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** FITUR 2: pengumuman (admin). */
class PengumumanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:120'],
            'detail' => ['nullable', 'string', 'max:160'],
            'starts_at' => ['required', 'date'],
            'status' => ['required', Rule::in(['aktif', 'draf'])],
        ];
    }

    public function attributes(): array
    {
        return ['title' => 'judul', 'starts_at' => 'tanggal & jam'];
    }
}
