<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only(['email', 'password']);
        
        $validator = Validator::make($credentials, [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Use JWT guard for token generation
            if (!$token = auth('jwt_admin')->attempt($credentials)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Credenciais inválidas'
                ], 401);
            }

            $admin = auth('jwt_admin')->user();
            
            if (!$admin->active) {
                return response()->json([
                    'success' => false,
                    'message' => 'Usuário inativo'
                ], 401);
            }

            // Establish session for Blade/Web routes using session guard
            auth('admin')->login($admin);

            Log::criarLog(
                'login',
                "Admin {$admin->name} fez login no sistema",
                'admins',
                $admin->id,
                null,
                null,
                $admin->id
            );

            return response()->json([
                'success' => true,
                'message' => 'Login realizado com sucesso',
                'data' => [
                    'token' => $token,
                    'token_type' => 'bearer',
                    'expires_in' => JWTAuth::factory()->getTTL() * 60,
                    'admin' => [
                        'id' => $admin->id,
                        'name' => $admin->name,
                        'email' => $admin->email,
                        'role' => $admin->role,
                        'permissions' => $admin->permissions,
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao realizar login',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function empresaLogin(Request $request)
    {
        $credentials = $request->only(['cnpj', 'password']);
        
        $validator = Validator::make($credentials, [
            'cnpj' => 'required|string',
            'password' => 'required|string|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422);
        }

        // Clean CNPJ
        $credentials['cnpj'] = preg_replace('/\D/', '', $credentials['cnpj']);

        try {
            // Use JWT guard for token generation
            if (!$token = auth('jwt_empresa')->attempt($credentials)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Credenciais inválidas'
                ], 401);
            }

            $empresa = auth('jwt_empresa')->user();
            
            if ($empresa->status !== 'ativa') {
                return response()->json([
                    'success' => false,
                    'message' => 'Empresa inativa ou suspensa'
                ], 401);
            }

            // Establish session for Blade/Web routes using session guard
            auth('empresa')->login($empresa);

            Log::criarLog(
                'login',
                "Empresa {$empresa->razao_social} fez login no sistema",
                'empresas',
                $empresa->id,
                null,
                null,
                null,
                $empresa->id
            );

            return response()->json([
                'success' => true,
                'message' => 'Login realizado com sucesso',
                'data' => [
                    'token' => $token,
                    'token_type' => 'bearer',
                    'expires_in' => JWTAuth::factory()->getTTL() * 60,
                    'empresa' => [
                        'id' => $empresa->id,
                        'razao_social' => $empresa->razao_social,
                        'nome_fantasia' => $empresa->nome_fantasia,
                        'cnpj' => $empresa->cnpj,
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao realizar login',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function logout()
    {
        try {
            $admin = auth()->user();
            
            Log::criarLog(
                'logout',
                "Admin {$admin->name} fez logout do sistema",
                'admins',
                $admin->id,
                null,
                null,
                $admin->id
            );

            JWTAuth::invalidate(JWTAuth::getToken());

            return response()->json([
                'success' => true,
                'message' => 'Logout realizado com sucesso'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao realizar logout',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function refresh()
    {
        try {
            $token = JWTAuth::refresh(JWTAuth::getToken());
            $admin = auth()->user();

            return response()->json([
                'success' => true,
                'message' => 'Token atualizado com sucesso',
                'data' => [
                    'token' => $token,
                    'token_type' => 'bearer',
                    'expires_in' => JWTAuth::factory()->getTTL() * 60,
                    'admin' => [
                        'id' => $admin->id,
                        'name' => $admin->name,
                        'email' => $admin->email,
                        'role' => $admin->role,
                        'permissions' => $admin->permissions,
                    ]
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar token',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function me()
    {
        try {
            $admin = auth()->user();

            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $admin->id,
                    'name' => $admin->name,
                    'email' => $admin->email,
                    'cpf' => $admin->cpf,
                    'role' => $admin->role,
                    'permissions' => $admin->permissions,
                    'active' => $admin->active,
                    'created_at' => $admin->created_at,
                    'updated_at' => $admin->updated_at,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao obter dados do usuário',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
