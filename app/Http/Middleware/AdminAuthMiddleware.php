<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Models\Admin;

class AdminAuthMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuário não encontrado'
                ], 404);
            }

            // Verifica se o usuário é um Admin
            if (!($user instanceof Admin)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Acesso restrito a administradores'
                ], 403);
            }

            // Verifica se o admin está ativo
            if (!$user->active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Conta de administrador inativa'
                ], 403);
            }

            // Verifica roles se fornecidas
            if (!empty($roles) && !in_array($user->role, $roles)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Você não tem permissão para acessar este recurso (nível insuficiente)'
                ], 403);
            }

            // Adiciona o usuário autenticado ao request
            $request->merge(['auth_user' => $user]);
            
            return $next($request);
            
        } catch (\Tymon\JWTAuth\Exceptions\TokenExpiredException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Token expirado',
                'error' => 'token_expired'
            ], 401);
            
        } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Token inválido',
                'error' => 'token_invalid'
            ], 401);
            
        } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Token não fornecido',
                'error' => 'token_not_found'
            ], 401);
        }
    }
}
