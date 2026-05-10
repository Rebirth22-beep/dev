<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Exceptions\BusinessException;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Services\Auth\AuthService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

final class AuthController extends Controller
{
    public function __construct(private readonly AuthService $auth)
    {
    }

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $result = $this->auth->login(
                email: $request->string('email')->toString(),
                password: $request->string('password')->toString(),
            );
        } catch (BusinessException $e) {
            return ApiResponse::error($e->getMessage(), $e->errors(), $e->statusCode());
        }

        return ApiResponse::success(
            data: [
                'user' => new UserResource($result['user']),
                'permissions' => $result['permissions'],
                'token' => $result['token'],
            ],
            message: 'Signed in.',
        );
    }

    public function me(Request $request): JsonResponse
    {
        $session = $this->auth->currentSession($request->user());

        return ApiResponse::success(
            data: [
                'user' => new UserResource($session['user']),
                'permissions' => $session['permissions'],
            ],
            message: 'Current session.',
        );
    }

    public function logout(Request $request): JsonResponse
    {
        $this->auth->logout($request->user());

        return ApiResponse::success(message: 'Signed out.');
    }
}
