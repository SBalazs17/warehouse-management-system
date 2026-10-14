<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Log the user in and return an API token.
     */
    public function login(LoginRequest $request)
    {
        $data = $request->validated();

        $this->checkRateLimit($request);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($this->throttleKey($request), 300);

            ActivityLog::create([
                'user_id' => $user?->id,
                'action' => 'login_failed',
                'description' => 'Failed login attempt for ' . $data['email'] . ' from ' . $request->ip(),
            ]);

            throw ValidationException::withMessages([
                'email' => ['A megadott adatokkal nem sikerult a bejelentkezes.'],
            ]);
        }

        RateLimiter::clear($this->throttleKey($request));

        $token = $user->createToken('api-token')->plainTextToken;

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'login',
            'description' => $user->email . ' logged in',
        ]);

        return response()->json([
            'token' => $token,
            'user' => new UserResource($user),
        ]);
    }

    /**
     * Return the currently authenticated user.
     */
    public function me(Request $request)
    {
        return new UserResource($request->user());
    }

    /**
     * Log the user out and delete the current token.
     */
    public function logout(Request $request)
    {
        $user = $request->user();

        $user->currentAccessToken()->delete();

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'logout',
            'description' => $user->email . ' logged out',
        ]);

        return response()->json(['message' => 'Sikeres kijelentkezes.']);
    }

    /**
     * Stop after too many failed login attempts.
     */
    protected function checkRateLimit(Request $request): void
    {
        if (RateLimiter::tooManyAttempts($this->throttleKey($request), 5)) {
            $seconds = RateLimiter::availableIn($this->throttleKey($request));

            ActivityLog::create([
                'user_id' => null,
                'action' => 'login_blocked',
                'description' => 'Too many login attempts for ' . $request->input('email') . ' from ' . $request->ip(),
            ]);

            response()->json([
                'message' => 'Tul sok probalkozas. Kerlek probald ujra ' . $seconds . ' masodperc mulva.',
                'retry_after' => $seconds,
            ], 429)->throwResponse();
        }
    }

    /**
     * The throttle key is based on the email and the IP address.
     */
    protected function throttleKey(Request $request): string
    {
        return strtolower($request->input('email')) . '|' . $request->ip();
    }
}