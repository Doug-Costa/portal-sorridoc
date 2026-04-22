<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use App\Models\Documento;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FuncionarioController extends Controller
{
    public function index()
    {
        try {
            $query = Funcionario::with(['empresa']);
            
            if (request()->has('empresa_id')) {
                $query->where('empresa_id', request('empresa_id'));
            }
            
            if (request()->has('search')) {
                $search = request('search');
                $query->where(function($q) use ($search) {
                    $q->where('nome', 'like', "%{$search}%")
                      ->orWhere('cpf', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }
            
            $funcionarios = $query->latest()->paginate(20);
            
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

    public function store(\App\Http\Requests\FuncionarioRequest $request)
    {
        try {
            $data = $request->validated();
            if (!empty($data['password'])) {
                $data['password'] = \Illuminate\Support\Facades\Hash::make($data['password']);
            }
            $funcionario = Funcionario::create($data);

            Log::criarLog(
                'create',
                "Funcionário {$funcionario->nome} criado",
                'funcionarios',
                $funcionario->id,
                null,
                $funcionario->toArray(),
                $request->auth_user->id
            );

            return response()->json([
                'success' => true,
                'message' => 'Funcionário criado com sucesso',
                'data' => $funcionario
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar funcionário',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(string $id)
    {
        try {
            $funcionario = Funcionario::with(['empresa', 'documentos'])->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => $funcionario
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Funcionário não encontrado',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function update(\App\Http\Requests\FuncionarioRequest $request, string $id)
    {
        try {
            $funcionario = Funcionario::findOrFail($id);
            $dadosAntigos = $funcionario->toArray();
            $data = $request->validated();

            if (!empty($data['password'])) {
                $data['password'] = \Illuminate\Support\Facades\Hash::make($data['password']);
            } else {
                unset($data['password']);
            }
            
            $funcionario->update($data);

            Log::criarLog(
                'update',
                "Funcionário {$funcionario->nome} atualizado",
                'funcionarios',
                $funcionario->id,
                $dadosAntigos,
                $funcionario->toArray(),
                $request->auth_user->id
            );

            return response()->json([
                'success' => true,
                'message' => 'Funcionário atualizado com sucesso',
                'data' => $funcionario
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar funcionário',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(string $id)
    {
        try {
            $funcionario = Funcionario::findOrFail($id);
            $nomeFuncionario = $funcionario->nome;
            
            $funcionario->delete();

            Log::criarLog(
                'delete',
                "Funcionário {$nomeFuncionario} excluído",
                'funcionarios',
                $id,
                $funcionario->toArray(),
                null,
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Funcionário excluído com sucesso'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao excluir funcionário',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function documentos(string $id)
    {
        try {
            $funcionario = Funcionario::findOrFail($id);
            $documentos = $funcionario->documentos()->latest()->get();

            return response()->json([
                'success' => true,
                'data' => $documentos
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar documentos do funcionário',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function historico(string $id)
    {
        try {
            $funcionario = Funcionario::findOrFail($id);
            $logs = Log::where('table_name', 'funcionarios')
                ->where('record_id', $id)
                ->with('admin')
                ->latest()
                ->get();

            return response()->json([
                'success' => true,
                'data' => $logs
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao carregar histórico',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function moverEmpresa(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'nova_empresa_id' => 'required|exists:empresas,id',
            'motivo' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $funcionario = Funcionario::findOrFail($id);
            $empresaAntiga = $funcionario->empresa_id;
            
            $funcionario->moverParaEmpresa($request->nova_empresa_id, $request->motivo);

            Log::criarLog(
                'update',
                "Funcionário {$funcionario->nome} movido da empresa {$empresaAntiga} para {$request->nova_empresa_id}",
                'funcionarios',
                $funcionario->id,
                ['empresa_id' => $empresaAntiga],
                ['empresa_id' => $request->nova_empresa_id],
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Funcionário movido com sucesso',
                'data' => $funcionario
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao mover funcionário',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function publicDocumentos(Request $request, string $cpf)
    {
        $validator = Validator::make($request->all(), [
            'data_nascimento' => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'A data de nascimento é obrigatória para consulta pública.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $funcionario = Funcionario::where('cpf', $cpf)
                ->where('data_nascimento', $request->data_nascimento)
                ->with(['empresa:id,razao_social,nome_fantasia', 'documentos' => function($query) {
                    $query->where('status', 'ativo')->select('id', 'funcionario_id', 'tipo', 'nome', 'competencia', 'data_vencimento');
                }])
                ->first();

            if (!$funcionario) {
                return response()->json([
                    'success' => false,
                    'message' => 'Funcionário não encontrado ou dados inválidos.'
                ], 404);
            }

            // Retorna apenas dados necessários para visualização pública
            return response()->json([
                'success' => true,
                'data' => [
                    'nome' => $funcionario->nome,
                    'cargo' => $funcionario->cargo,
                    'empresa' => $funcionario->empresa,
                    'documentos' => $funcionario->documentos
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao buscar documentos',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
