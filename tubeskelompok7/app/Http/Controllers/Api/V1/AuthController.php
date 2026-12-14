<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Requests\Api\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /** Pengunjung membuat akun sendiri; role selalu customer. */
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = User::create($request->safe()->only(['name', 'email', 'password']) + ['role' => 'customer']);

        return $this->tokenResponse($user, $request->string('device_name')->toString(), 'Akun pengunjung berhasil dibuat.', 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->string('email'))->first();

        if (! $user || ! Hash::check($request->string('password'), $user->password)) {
            return response()->json(['message' => 'Email atau password tidak valid.'], 422);
        }

        return $this->tokenResponse($user, $request->string('device_name')->toString(), 'Login API berhasil.');
    }

    public function me(Request $request): UserResource
    {
        return new UserResource($request->user());
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Token aktif telah dicabut.']);
    }

    private function tokenResponse(User $user, string $device, string $message, int $status = 200): JsonResponse
    {
        // Token admin mendapat ability "admin", token pengunjung "customer".
        $token = $user->createToken($device, [$user->isAdmin() ? 'admin' : 'customer'])->plainTextToken;

        return response()->json([
            'message' => $message,
            'token_type' => 'Bearer',
            'access_token' => $token,
            'user' => new UserResource($user),
        ], $status);
    }
}
