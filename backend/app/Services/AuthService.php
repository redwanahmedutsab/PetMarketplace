<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthService
{
    /**
     * Register a new user and return a JWT token.
     */
    public function register(array $data): array
    {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'], // cast hashes automatically
            'role'     => 'user',
        ]);

        $token = JWTAuth::fromUser($user);

        return [
            'user'  => $user,
            'token' => $token,
        ];
    }

    /**
     * Attempt login and return a JWT token.
     *
     * @throws \Exception
     */
    public function login(string $email, string $password): array
    {
        $credentials = ['email' => $email, 'password' => $password];

        if (!$token = auth('api')->attempt($credentials)) {
            throw new \Exception('Invalid credentials.', 401);
        }

        $user = auth('api')->user();

        if (!$user->is_active) {
            auth('api')->logout();
            throw new \Exception('Your account has been suspended. Please contact support.', 403);
        }

        return [
            'user'  => $user,
            'token' => $token,
        ];
    }

    /**
     * Logout the currently authenticated user.
     */
    public function logout(): void
    {
        auth('api')->logout(true); // true = blacklist current token
    }

    /**
     * Refresh the JWT token.
     */
    public function refresh(): array
    {
        $token = auth('api')->refresh();
        $user  = auth('api')->user();

        return [
            'user'  => $user,
            'token' => $token,
        ];
    }

    /**
     * Send password reset email.
     */
    public function sendPasswordResetLink(string $email): void
    {
        $token = Str::random(64);

        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token'      => Hash::make($token),
                'created_at' => now(),
            ]
        );

        // Send email with plain token
        Mail::to($email)->send(new \App\Mail\PasswordResetMail($token, $email));
    }

    /**
     * Reset the user password after token verification.
     *
     * @throws \Exception
     */
    public function resetPassword(string $email, string $token, string $password): void
    {
        $record = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (!$record) {
            throw new \Exception('Invalid or expired reset token.', 400);
        }

        // Token expires after 60 minutes
        if (now()->diffInMinutes($record->created_at) > 60) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            throw new \Exception('Password reset token has expired.', 400);
        }

        if (!Hash::check($token, $record->token)) {
            throw new \Exception('Invalid or expired reset token.', 400);
        }

        User::where('email', $email)->update([
            'password' => Hash::make($password),
        ]);

        DB::table('password_reset_tokens')->where('email', $email)->delete();
    }

    /**
     * Build the standard token response array.
     */
    public function tokenResponse(string $token): array
    {
        return [
            'access_token' => $token,
            'token_type'   => 'bearer',
            'expires_in'   => auth('api')->factory()->getTTL() * 60,
        ];
    }
}
