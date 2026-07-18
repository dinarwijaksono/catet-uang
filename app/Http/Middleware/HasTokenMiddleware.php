<?php

namespace App\Http\Middleware;

use App\Service\ApiTokenService;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class HasTokenMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (is_null($request->header('api-token'))) {
            Log::warning('token tidak valid', [
                'token' => $request->header('api-token')
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Token tidak valid.'
            ], 401);
        }

        $apiTokenService = App::make(ApiTokenService::class);

        $userToken = $apiTokenService->getByToken($request->header('api-token'));

        if (!$userToken) {
            Log::warning('token tidak valid', [
                'token' => $request->header('api-token')
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Token tidak valid.'
            ], 401);
        }

        if (Carbon::parse($userToken->expired_at)->diffInSeconds(now()) > 0) {
            Log::warning('token sudah expired.', [
                'token' => $request->header('api-token')
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Token sudah expired.'
            ], 419);
        }

        return $next($request);
    }
}
