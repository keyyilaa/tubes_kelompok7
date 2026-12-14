<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /** Akun admin untuk tes (kata sandi: "password"). */
    protected function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }
}
