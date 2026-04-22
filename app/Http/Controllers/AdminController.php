<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Empresa;
use App\Models\Funcionario;
use App\Models\Documento;
use App\Models\Chamado;
use App\Models\Alerta;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function index()
    {
        try {
            $admins = Admin::withCount(['logs'])->get();
            
            return response()->json([
                'success' => true,
                'data' => $admins
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar administradores',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(\App\Http\Requests\AdminRequest $request)
    {
        try {
            $validated = $request->validated();
            
            $admin = Admin::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'cpf' => $validated['cpf'],
                'role' => $validated['role'],
                'permissions' => $validated['permissions'] ?? null,
                'active' => $request->boolean('active', true),
            ]);

            Log::criarLog(
                'create',
                "Admin {$admin->name} criado",
                'admins',
                $admin->id,
                null,
                $admin->toArray(),
                $request->auth_user->id
            );

            return response()->json([
                'success' => true,
                'message' => 'Administrador criado com sucesso',
                'data' => $admin
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar administrador',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(string $id)
    {
        try {
            $admin = Admin::withCount('logs')->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => $admin
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Administrador não encontrado',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function update(\App\Http\Requests\AdminRequest $request, string $id)
    {
        try {
            $admin = Admin::findOrFail($id);
            $dadosAntigos = $admin->toArray();
            
            $validated = $request->validated();
            $updateData = array_filter($validated, function($key) {
                return $key !== 'password';
            }, ARRAY_FILTER_USE_KEY);
            
            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($request->password);
            }
            
            $admin->update($updateData);

            Log::criarLog(
                'update',
                "Admin {$admin->name} atualizado",
                'admins',
                $admin->id,
                $dadosAntigos,
                $admin->toArray(),
                $request->auth_user->id
            );

            return response()->json([
                'success' => true,
                'message' => 'Administrador atualizado com sucesso',
                'data' => $admin
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar administrador',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(string $id)
    {
        try {
            $admin = Admin::findOrFail($id);
            $nomeAdmin = $admin->name;
            
            $admin->delete();

            Log::criarLog(
                'delete',
                "Admin {$nomeAdmin} excluído",
                'admins',
                $id,
                $admin->toArray(),
                null,
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Administrador excluído com sucesso'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao excluir administrador',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function dashboard()
    {
        try {
            $stats = [
                'total_empresas' => Empresa::count(),
                'empresas_ativas' => Empresa::where('status', 'ativa')->count(),
                'total_funcionarios' => Funcionario::count(),
                'funcionarios_ativos' => Funcionario::where('status', 'ativo')->count(),
                'total_documentos' => Documento::count(),
                'documentos_vencendo' => Documento::vencendo(30)->count(),
                'documentos_vencidos' => Documento::vencido()->count(),
                'chamados_abertos' => Chamado::aberto()->count(),
                'alertas_pendentes' => Alerta::pendente()->count(),
                'alertas_urgentes' => Alerta::urgente()->count(),
            ];

            $empresas_recentes = Empresa::latest()->take(5)->get();
            $chamados_recentes = Chamado::with(['empresa', 'funcionario'])->latest()->take(5)->get();
            $alertas_urgentes = Alerta::with(['funcionario', 'empresa', 'documento'])
                ->urgente()
                ->pendente()
                ->latest()
                ->take(5)
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'stats' => $stats,
                    'empresas_recentes' => $empresas_recentes,
                    'chamados_recentes' => $chamados_recentes,
                    'alertas_urgentes' => $alertas_urgentes,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar dashboard',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function logs()
    {
        try {
            $logs = Log::with(['admin', 'empresa'])
                ->latest()
                ->paginate(50);

            return response()->json([
                'success' => true,
                'data' => $logs
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar logs',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
