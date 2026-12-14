<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\Tiket\PesanTiketRequest;

/** FITUR 1: pemesanan lewat API. Nama dan kontak boleh dikosongkan; diisi dari akun yang login. */
class PesanTiketApiRequest extends PesanTiketRequest
{
    protected function prepareForValidation(): void
    {
        $this->mergeIfMissing([
            'name' => $this->user()?->name,
            'contact' => $this->user()?->email,
            'child_qty' => 0,
        ]);
    }
}
