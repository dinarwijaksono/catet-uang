<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\TokenResource;
use App\Http\Resources\UserResource;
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
        try {
            $user = $this->userService->findByEmail($request->email);

            if (!$user) {
                Log::warning('login failed, email does not exist.');

                return response()->json([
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
                'data' => new UserResource($user),
                'token' => new TokenResource($token)
            ], 200);
        } catch (\Throwable $th) {
            Log::error('login failed.', [
                'message' => $th->getMessage()
            ]);

            return response()->json([
                'errors' => [
                    'general' => ['Terdapat kesalahan.']
                ]
            ], 400);
        }
    }

    public function findByToken(Request $request)
    {
        $token = $request->header('api-token');
        $user = $this->userService->findByToken($token);

        return response()->json([
            'data' => [
                'name' => $user->name,
                'email' => $user->email,
                'created_at' => $user->created_at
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
