<?php

namespace App\Http\Controllers;

use App\Models\Chamado;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ChamadoController extends Controller
{
    public function index()
    {
        try {
            $query = Chamado::with(['empresa', 'funcionario', 'admin']);
            
            if (request()->has('empresa_id')) {
                $query->where('empresa_id', request('empresa_id'));
            }
            
            if (request()->has('status')) {
                $query->where('status', request('status'));
            }
            
            if (request()->has('prioridade')) {
                $query->where('prioridade', request('prioridade'));
            }
            
            $chamados = $query->latest()->paginate(20);
            
            return response()->json([
                'success' => true,
                'data' => $chamados
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar chamados',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'assunto' => 'required|string|max:255',
            'descricao' => 'required|string',
            'tipo' => 'required|in:solicitacao_documento,duvida,problema_tecnico,outro',
            'prioridade' => 'required|in:baixa,media,alta,urgente',
            'empresa_id' => 'nullable|exists:empresas,id',
            'funcionario_id' => 'nullable|exists:funcionarios,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $chamado = Chamado::create([
                'assunto' => $request->assunto,
                'descricao' => $request->descricao,
                'tipo' => $request->tipo,
                'prioridade' => $request->prioridade,
                'empresa_id' => $request->empresa_id,
                'funcionario_id' => $request->funcionario_id,
                'status' => 'aberto',
                'protocolo' => 'CHM' . date('YmdHis') . rand(100, 999),
                'admin_id' => auth()->id(),
            ]);

            Log::criarLog(
                'create',
                "Chamado {$chamado->protocolo} criado",
                'chamados',
                $chamado->id,
                null,
                $chamado->toArray(),
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Chamado criado com sucesso',
                'data' => $chamado
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar chamado',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(string $id)
    {
        try {
            $chamado = Chamado::with(['empresa', 'funcionario', 'admin', 'respostas'])->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => $chamado
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Chamado não encontrado',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'assunto' => 'string|max:255',
            'descricao' => 'string',
            'tipo' => 'in:solicitacao_documento,duvida,problema_tecnico,outro',
            'prioridade' => 'in:baixa,media,alta,urgente',
            'status' => 'in:aberto,em_andamento,resolvido,fechado',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $chamado = Chamado::findOrFail($id);
            $dadosAntigos = $chamado->toArray();
            
            $chamado->update($request->all());

            Log::criarLog(
                'update',
                "Chamado {$chamado->protocolo} atualizado",
                'chamados',
                $chamado->id,
                $dadosAntigos,
                $chamado->toArray(),
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Chamado atualizado com sucesso',
                'data' => $chamado
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar chamado',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(string $id)
    {
        try {
            $chamado = Chamado::findOrFail($id);
            $protocolo = $chamado->protocolo;
            
            $chamado->delete();

            Log::criarLog(
                'delete',
                "Chamado {$protocolo} excluído",
                'chamados',
                $id,
                $chamado->toArray(),
                null,
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Chamado excluído com sucesso'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao excluir chamado',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function responder(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'resposta' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $chamado = Chamado::findOrFail($id);
            
            // Add response to the ticket (this would typically be a separate table)
            $respostas = $chamado->respostas ?? [];
            $respostas[] = [
                'resposta' => $request->resposta,
                'admin_id' => auth()->id(),
                'created_at' => now()->toDateTimeString(),
            ];
            
            $chamado->update([
                'respostas' => $respostas,
                'status' => 'em_andamento',
                'respondido_em' => now(),
            ]);

            Log::criarLog(
                'update',
                "Chamado {$chamado->protocolo} respondido",
                'chamados',
                $chamado->id,
                null,
                ['resposta' => $request->resposta],
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Chamado respondido com sucesso',
                'data' => $chamado
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao responder chamado',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function fechar(Request $request, string $id)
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
            $chamado = Chamado::findOrFail($id);
            
            $chamado->update([
                'status' => 'fechado',
                'resolucao' => $request->resolucao,
                'fechado_em' => now(),
            ]);

            Log::criarLog(
                'update',
                "Chamado {$chamado->protocolo} fechado",
                'chamados',
                $chamado->id,
                null,
                ['resolucao' => $request->resolucao],
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Chamado fechado com sucesso',
                'data' => $chamado
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao fechar chamado',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function abertos()
    {
        try {
            $chamados = Chamado::aberto()
                ->with(['empresa', 'funcionario'])
                ->latest()
                ->paginate(20);
            
            return response()->json([
                'success' => true,
                'data' => $chamados
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar chamados abertos',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
