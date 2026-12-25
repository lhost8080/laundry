<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'referral_code' => ['nullable', 'string', 'max:40'],
            'device_name' => ['nullable', 'string'],
        ]);

        $referrer = ! empty($data['referral_code'])
            ? User::where('referral_code', $data['referral_code'])->first()
            : null;

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => 'customer',
            'referral_code' => 'XL-'.strtoupper(Str::random(6)),
            'referred_by' => $referrer?->id,
        ]);

        return $this->tokenResponse($user, $data['device_name'] ?? 'mobile');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'device_name' => ['nullable', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => ['The provided credentials are incorrect.']]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages(['email' => ['This account is deactivated.']]);
        }

        $user->forceFill(['last_login_at' => now()])->save();

        return $this->tokenResponse($user, $data['device_name'] ?? 'mobile');
    }

    public function user(Request $request)
    {
        return response()->json(['data' => $this->userPayload($request->user())]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully.']);
    }

    protected function tokenResponse(User $user, string $device)
    {
        $token = $user->createToken($device)->plainTextToken;

        return response()->json([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => $this->userPayload($user),
        ], 201);
    }

    protected function userPayload(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $user->role,
            'avatar' => media($user->avatar),
            'wallet_balance' => (float) $user->wallet_balance,
            'loyalty_points' => $user->loyalty_points,
            'referral_code' => $user->referral_code,
        ];
    }
}
