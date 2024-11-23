<?php

namespace App\Http\Middleware;

use App\Exceptions\ExpiredTokenException;
use App\Exceptions\InvalidTokenException;
use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyJwtToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->header('Authorization');

        if(!$token) {
            return response()->json(['error' => 'Le token d\'autorisation est requis.'], 401);
        }

        try {
            $decoded = JwtService::verify($token);
        } catch (ExpiredTokenException $e) {
            return response()->json(['error' => $e->getMessage()], 401);
        } catch (InvalidTokenException $e) {
            return response()->json(['error' => $e->getMessage()], 401);
        }

        return $next($request);
    }
}
