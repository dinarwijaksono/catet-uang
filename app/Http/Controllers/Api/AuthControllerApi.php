<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\TokenResource;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Service\ApiTokenService;
use App\Service\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AuthControllerApi extends Controller
{
    protected UserService $userService;
    protected ApiTokenService $apiTokenService;

    public function __construct(
        UserService $userService,
        ApiTokenService $apiTokenService
    ) {
        $this->userService = $userService;
        $this->apiTokenService = $apiTokenService;
    }

    public function register(RegisterRequest $request)
    {
        $user = $this->userService->register($request->name, $request->email, $request->password);

        return response()->json([
            'success' => true,
            'data' => [
                "user" => new UserResource($user)
            ]
        ], 201);
    }

    public function login(LoginRequest $request): ?JsonResponse
    {
        $user = $this->userService->findByEmail($request->email);

        if (!$user) {
            Log::warning('login failed, email does not exist.');

            return response()->json([
                'success' => false,
                'errors' => [
                    'general' => ['Email atau password salah.']
                ]
            ], 400);
        }

        if (!Hash::check($request->password, $user->password)) {
            Log::warning('login failed, password is wrong.', [
                'user_id' => $user->id
            ]);

            return response()->json([
                'success' => false,
                'errors' => [
                    'general' => ['Email atau password salah.']
                ]
            ], 400);
        }

        $token = $this->apiTokenService->create($user->id);

        Log::info('login success', [
            'user_id' => $user->id,
            'token_id' => $token->id
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'user' => new UserResource($user),
                'token' => new TokenResource($token)
            ]
        ], 200);
    }

    public function findByToken(Request $request)
    {
        $token = $request->header('api-token');
        $user = $this->userService->findByToken($token);
        $user = User::find($user->user_id);

        return response()->json([
            'success' => true,
            'data' => [
                'user' => new UserResource($user)
            ]
        ], 200);
    }

    public function logout(Request $request)
    {
        $token = $request->header('api-token');

        $this->userService->logout($token);

        return response()->json([], 204);
    }
}
