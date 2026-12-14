<?php

namespace App\Http\Requests\Keluhan;

use App\Models\Complaint;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** FITUR 3: keluhan dari pengunjung (dipakai website dan API). */
class KeluhanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category' => ['required', Rule::in(Complaint::CATEGORIES)],
            'name' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ];
    }

    public function attributes(): array
    {
        return ['category' => 'kategori', 'name' => 'nama', 'location' => 'lokasi', 'description' => 'deskripsi keluhan', 'photo' => 'foto'];
    }

    /** Data siap simpan; foto (bila ada) disimpan ke storage publik. */
    public function complaintData(): array
    {
        $data = $this->safe()->except('photo');
        if ($this->hasFile('photo')) {
            $data['photo_path'] = $this->file('photo')->store('complaints', 'public');
        }

        return $data;
    }
}
