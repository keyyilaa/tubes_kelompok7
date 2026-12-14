<?php

namespace App\Http\Requests\Informasi;

use Illuminate\Foundation\Http\FormRequest;

/** FITUR 2: jam buka, harga, alamat, dan fasilitas (admin). */
class InfoUmumRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jam_buka' => ['required', 'regex:/^\d{2}[.:]\d{2}$/'],
            'jam_tutup' => ['required', 'regex:/^\d{2}[.:]\d{2}$/'],
            'harga_tiket' => ['required', 'integer', 'min:0', 'max:1000000'],
            'alamat' => ['required', 'string', 'max:200'],
            'fasilitas' => ['array'],
            'fasilitas.*' => ['string', 'max:50'],
            'fasilitas_baru' => ['nullable', 'string', 'max:50'],
        ];
    }

    public function attributes(): array
    {
        return ['jam_buka' => 'jam buka', 'jam_tutup' => 'jam tutup', 'harga_tiket' => 'harga tiket'];
    }

    /** Data siap simpan ke tabel settings. */
    public function settings(): array
    {
        $data = $this->validated();
        $facilities = $data['fasilitas'] ?? [];
        if (! empty($data['fasilitas_baru'])) {
            $facilities[] = trim($data['fasilitas_baru']);
        }

        return [
            'jam_buka' => str_replace(':', '.', $data['jam_buka']),
            'jam_tutup' => str_replace(':', '.', $data['jam_tutup']),
            'harga_tiket' => $data['harga_tiket'],
            'alamat' => $data['alamat'],
            'fasilitas' => json_encode(array_values(array_unique($facilities))),
        ];
    }
}
