<?php

declare(strict_types=1);

namespace App\Services\Auth;

use App\Exceptions\InvalidCredentialsException;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Authentication workflow. Controllers stay thin and delegate every
 * password check, token mint, and last-login update to this class.
 */
final class AuthService
{
    /**
     * Verify credentials, update last_login_at, and mint a Sanctum token.
     *
     * @return array{user:User, token:string, permissions:array<int,string>}
     */
    public function login(string $email, string $password): array
    {
        $user = User::query()
            ->with('role.permissions')
            ->where('email', $email)
            ->first();

        if ($user === null || ! Hash::check($password, $user->password) || ! $user->is_active) {
            throw InvalidCredentialsException::default();
        }

        $user->forceFill(['last_login_at' => now()])->save();

        $token = $user->createToken('web', ['*'])->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
            'permissions' => $user->permissionKeys(),
        ];
    }

    /**
     * Revoke the current request's Sanctum token.
     */
    public function logout(User $user): void
    {
        $current = $user->currentAccessToken();
        if ($current !== null && method_exists($current, 'delete')) {
            $current->delete();
        }
    }

    /**
     * @return array{user:User, permissions:array<int,string>}
     */
    public function currentSession(User $user): array
    {
        $user->loadMissing('role.permissions');

        return [
            'user' => $user,
            'permissions' => $user->permissionKeys(),
        ];
    }
}
