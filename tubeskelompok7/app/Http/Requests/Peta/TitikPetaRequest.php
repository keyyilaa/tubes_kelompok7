<?php

namespace App\Http\Requests\Peta;

use App\Models\MapPoint;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** FITUR 4: titik lokasi di peta (admin). */
class TitikPetaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'label' => ['nullable', 'string', 'max:30'],
            'category' => ['required', Rule::in(array_keys(MapPoint::CATEGORIES))],
            'icon' => ['required', Rule::in(array_keys(MapPoint::ICONS))],
            'note' => ['nullable', 'string', 'max:80'],
            'x' => ['required', 'numeric', 'between:0,100'],
            'y' => ['required', 'numeric', 'between:0,100'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nama lokasi', 'x' => 'posisi', 'y' => 'posisi'];
    }
}
