<?php

namespace App\Http\Middleware;

use Closure;
use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;

class AdminPermission
{
    /* Admin permission middleware */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();

            if (!$user) {
                return response()->json(['error' => 'User not found'], 404);
            }

            // 🔹 **Check if the user is an admin** 🔹
            if ($user->role !== 'admin') {
                return response()->json(['error' => 'Access denied. Admins only.'], 403);
            }

        } catch (TokenExpiredException $e) {
            return response()->json(['error' => 'Your session has expired. Please log in again.'], 401);
        } catch (TokenInvalidException $e) {
            return response()->json(['error' => 'The token provided is invalid.'], 401);
        } catch (JWTException $e) {
            return response()->json(['error' => 'No token was provided.'], 401);
        } catch (Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }

        return $next($request);
    }
}
