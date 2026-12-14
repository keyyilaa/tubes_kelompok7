<?php

namespace App\Http\Requests\Tiket;

use Illuminate\Foundation\Http\FormRequest;

/** FITUR 1: harga tiket dan kuota harian (admin). */
class PengaturanTiketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'harga_tiket' => ['required', 'integer', 'min:0', 'max:1000000'],
            'kuota_harian' => ['required', 'integer', 'min:1', 'max:100000'],
        ];
    }

    public function attributes(): array
    {
        return ['harga_tiket' => 'harga tiket', 'kuota_harian' => 'kuota harian'];
    }
}
