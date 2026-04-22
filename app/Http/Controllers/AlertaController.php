<?php

namespace App\Http\Controllers;

use App\Models\Alerta;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AlertaController extends Controller
{
    public function index()
    {
        try {
            $query = Alerta::with(['funcionario', 'empresa', 'documento', 'admin']);
            
            if (request()->has('funcionario_id')) {
                $query->where('funcionario_id', request('funcionario_id'));
            }
            
            if (request()->has('empresa_id')) {
                $query->where('empresa_id', request('empresa_id'));
            }
            
            if (request()->has('status')) {
                $query->where('status', request('status'));
            }
            
            if (request()->has('prioridade')) {
                $query->where('prioridade', request('prioridade'));
            }
            
            $alertas = $query->latest()->paginate(20);
            
            return response()->json([
                'success' => true,
                'data' => $alertas
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar alertas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:255',
            'descricao' => 'required|string',
            'tipo' => 'required|in:vencimento_documento,novo_funcionario,desligamento,outro',
            'prioridade' => 'required|in:baixa,media,alta,urgente',
            'funcionario_id' => 'nullable|exists:funcionarios,id',
            'empresa_id' => 'nullable|exists:empresas,id',
            'documento_id' => 'nullable|exists:documentos,id',
            'data_alerta' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $alerta = Alerta::create([
                'titulo' => $request->titulo,
                'descricao' => $request->descricao,
                'tipo' => $request->tipo,
                'prioridade' => $request->prioridade,
                'funcionario_id' => $request->funcionario_id,
                'empresa_id' => $request->empresa_id,
                'documento_id' => $request->documento_id,
                'data_alerta' => $request->data_alerta ?? now(),
                'status' => 'pendente',
                'admin_id' => auth()->id(),
            ]);

            Log::criarLog(
                'create',
                "Alerta {$alerta->titulo} criado",
                'alertas',
                $alerta->id,
                null,
                $alerta->toArray(),
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Alerta criado com sucesso',
                'data' => $alerta
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar alerta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(string $id)
    {
        try {
            $alerta = Alerta::with(['funcionario', 'empresa', 'documento', 'admin'])->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => $alerta
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Alerta não encontrado',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'titulo' => 'string|max:255',
            'descricao' => 'string',
            'tipo' => 'in:vencimento_documento,novo_funcionario,desligamento,outro',
            'prioridade' => 'in:baixa,media,alta,urgente',
            'status' => 'in:pendente,em_andamento,resolvido',
            'data_alerta' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $alerta = Alerta::findOrFail($id);
            $dadosAntigos = $alerta->toArray();
            
            $alerta->update($request->all());

            Log::criarLog(
                'update',
                "Alerta {$alerta->titulo} atualizado",
                'alertas',
                $alerta->id,
                $dadosAntigos,
                $alerta->toArray(),
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Alerta atualizado com sucesso',
                'data' => $alerta
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar alerta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(string $id)
    {
        try {
            $alerta = Alerta::findOrFail($id);
            $tituloAlerta = $alerta->titulo;
            
            $alerta->delete();

            Log::criarLog(
                'delete',
                "Alerta {$tituloAlerta} excluído",
                'alertas',
                $id,
                $alerta->toArray(),
                null,
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Alerta excluído com sucesso'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao excluir alerta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function resolver(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'resolucao' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $alerta = Alerta::findOrFail($id);
            
            $alerta->update([
                'status' => 'resolvido',
                'resolucao' => $request->resolucao,
                'resolvido_em' => now(),
            ]);

            Log::criarLog(
                'update',
                "Alerta {$alerta->titulo} resolvido",
                'alertas',
                $alerta->id,
                null,
                ['resolucao' => $request->resolucao],
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Alerta resolvido com sucesso',
                'data' => $alerta
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao resolver alerta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function pendentes()
    {
        try {
            $alertas = Alerta::pendente()
                ->with(['funcionario', 'empresa', 'documento'])
                ->latest()
                ->paginate(20);
            
            return response()->json([
                'success' => true,
                'data' => $alertas
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar alertas pendentes',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function urgentes()
    {
        try {
            $alertas = Alerta::urgente()
                ->pendente()
                ->with(['funcionario', 'empresa', 'documento'])
                ->latest()
                ->paginate(20);
            
            return response()->json([
                'success' => true,
                'data' => $alertas
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar alertas urgentes',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
