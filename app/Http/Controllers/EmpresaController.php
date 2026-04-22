<?php

namespace App\Http\Controllers;

use App\Models\Empresa;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmpresaController extends Controller
{
    public function index()
    {
        try {
            $empresas = Empresa::withCount('funcionarios')->get();
            
            return response()->json([
                'success' => true,
                'data' => $empresas
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar empresas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(\App\Http\Requests\EmpresaRequest $request)
    {
        try {
            $empresa = Empresa::create($request->validated());

            Log::criarLog(
                'create',
                "Empresa {$empresa->razao_social} criada",
                'empresas',
                $empresa->id,
                null,
                $empresa->toArray(),
                $request->auth_user->id
            );

            return response()->json([
                'success' => true,
                'message' => 'Empresa criada com sucesso',
                'data' => $empresa
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar empresa',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(string $id)
    {
        try {
            $empresa = Empresa::withCount(['funcionarios', 'documentos'])->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => $empresa
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Empresa não encontrada',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function update(\App\Http\Requests\EmpresaRequest $request, Empresa $empresa)
    {
        try {
            $dadosAntigos = $empresa->toArray();
            $data = $request->validated();

            if (!empty($data['password'])) {
                $data['password'] = \Illuminate\Support\Facades\Hash::make($data['password']);
            } else {
                unset($data['password']);
            }
            
            $empresa->update($data);

            $adminId = auth('jwt_admin')->id() ?? auth('admin')->id() ?? ($request->auth_user ? $request->auth_user->id : null);

            Log::criarLog(
                'update',
                "Empresa {$empresa->razao_social} atualizada",
                'empresas',
                $empresa->id,
                $dadosAntigos,
                $empresa->toArray(),
                $adminId
            );

            return response()->json([
                'success' => true,
                'message' => 'Empresa atualizada com sucesso',
                'data' => $empresa
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Erro ao atualizar empresa: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar empresa: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(string $id)
    {
        try {
            $empresa = Empresa::findOrFail($id);
            $nomeEmpresa = $empresa->razao_social;
            
            $empresa->delete();

            Log::criarLog(
                'delete',
                "Empresa {$nomeEmpresa} excluída",
                'empresas',
                $id,
                $empresa->toArray(),
                null,
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Empresa excluída com sucesso'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao excluir empresa',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function funcionarios(string $id)
    {
        try {
            $empresa = Empresa::findOrFail($id);
            $funcionarios = $empresa->funcionarios()->with('empresa')->get();

            return response()->json([
                'success' => true,
                'data' => $funcionarios
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar funcionários',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function documentos(string $id)
    {
        try {
            $empresa = Empresa::findOrFail($id);
            $documentos = $empresa->documentos()->with('funcionario')->get();

            return response()->json([
                'success' => true,
                'data' => $documentos
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar documentos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function publicInfo(string $cnpj)
    {
        try {
            $empresa = Empresa::where('cnpj', $cnpj)
                ->select('razao_social', 'nome_fantasia', 'cnpj', 'status')
                ->first();

            if (!$empresa) {
                return response()->json([
                    'success' => false,
                    'message' => 'Empresa não encontrada'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $empresa
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar informações',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
