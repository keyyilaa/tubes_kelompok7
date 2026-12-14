<?php

namespace App\Http\Requests\Keluhan;

use App\Models\Complaint;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** FITUR 3: balasan dan status keluhan (admin). */
class TanggapanKeluhanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reply' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(array_keys(Complaint::STATUSES))],
        ];
    }
}
