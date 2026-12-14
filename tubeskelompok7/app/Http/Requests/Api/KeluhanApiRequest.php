<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\Keluhan\KeluhanRequest;

/** FITUR 3: keluhan lewat API. Nama boleh dikosongkan; diisi dari akun yang login. */
class KeluhanApiRequest extends KeluhanRequest
{
    protected function prepareForValidation(): void
    {
        $this->mergeIfMissing(['name' => $this->user()?->name]);
    }
}
