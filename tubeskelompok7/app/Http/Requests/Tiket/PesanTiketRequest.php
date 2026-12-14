<?php

namespace App\Http\Requests\Tiket;

use App\Services\Tiket\PemesananTiket;
use Illuminate\Foundation\Http\FormRequest;

/** FITUR 1: data pemesanan tiket (dipakai website dan API). */
class PesanTiketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'visit_date' => ['required', 'date', 'after_or_equal:today', 'before:'.today()->addDays(PemesananTiket::BOOKING_DAYS)->toDateString()],
            'adult_qty' => ['required', 'integer', 'min:0', 'max:20'],
            'child_qty' => ['required', 'integer', 'min:0', 'max:20'],
            'name' => ['required', 'string', 'max:100'],
            'contact' => ['required', 'string', 'max:100'],
        ];
    }

    public function attributes(): array
    {
        return [
            'visit_date' => 'tanggal kunjungan', 'adult_qty' => 'jumlah dewasa', 'child_qty' => 'jumlah anak',
            'name' => 'nama lengkap', 'contact' => 'email / no. WhatsApp',
        ];
    }
}
