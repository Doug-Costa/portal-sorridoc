<?php

namespace App\Http\Controllers;

use App\Models\Documento;
use App\Models\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class DocumentoController extends Controller
{
    public function index()
    {
        try {
            $documentos = Documento::with(['funcionario', 'empresa'])
                ->latest()
                ->paginate(20);
            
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

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'categoria' => 'required|in:exame,certificado,atestado,contrato,outro',
            'data_emissao' => 'nullable|date',
            'data_validade' => 'nullable|date',
            'funcionario_id' => 'required|exists:funcionarios,id',
            'empresa_id' => 'nullable|exists:empresas,id',
            'arquivo' => 'required|file|max:102400', // 100MB max
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $file = $request->file('arquivo');
            $path = $file->store('documentos', 'public');
            
            $documento = Documento::create([
                'titulo' => $request->titulo,
                'descricao' => $request->descricao,
                'categoria' => $request->categoria,
                'arquivo_path' => $path,
                'arquivo_nome' => $file->getClientOriginalName(),
                'arquivo_tipo' => $file->getMimeType(),
                'arquivo_tamanho' => $file->getSize(),
                'data_emissao' => $request->data_emissao,
                'data_validade' => $request->data_validade,
                'funcionario_id' => $request->funcionario_id,
                'empresa_id' => $request->empresa_id,
                'admin_id' => auth()->id(),
            ]);

            Log::criarLog(
                'create',
                "Documento {$documento->titulo} criado",
                'documentos',
                $documento->id,
                null,
                $documento->toArray(),
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Documento criado com sucesso',
                'data' => $documento
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar documento',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(string $id)
    {
        try {
            $documento = Documento::with(['funcionario', 'empresa', 'admin'])->findOrFail($id);
            
            return response()->json([
                'success' => true,
                'data' => $documento
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Documento não encontrado',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'titulo' => 'string|max:255',
            'descricao' => 'nullable|string',
            'categoria' => 'in:exame,certificado,atestado,contrato,outro',
            'data_emissao' => 'nullable|date',
            'data_validade' => 'nullable|date',
            'arquivo' => 'nullable|file|max:102400',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $documento = Documento::findOrFail($id);
            $dadosAntigos = $documento->toArray();
            
            $updateData = $request->only(['titulo', 'descricao', 'categoria', 'data_emissao', 'data_validade']);
            
            if ($request->hasFile('arquivo')) {
                $file = $request->file('arquivo');
                $path = $file->store('documentos', 'public');
                
                // Remove old file
                if ($documento->arquivo_path) {
                    Storage::disk('public')->delete($documento->arquivo_path);
                }
                
                $updateData = array_merge($updateData, [
                    'arquivo_path' => $path,
                    'arquivo_nome' => $file->getClientOriginalName(),
                    'arquivo_tipo' => $file->getMimeType(),
                    'arquivo_tamanho' => $file->getSize(),
                ]);
            }
            
            $documento->update($updateData);

            Log::criarLog(
                'update',
                "Documento {$documento->titulo} atualizado",
                'documentos',
                $documento->id,
                $dadosAntigos,
                $documento->toArray(),
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Documento atualizado com sucesso',
                'data' => $documento
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar documento',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy(string $id)
    {
        try {
            $documento = Documento::findOrFail($id);
            $nomeDocumento = $documento->titulo;
            
            // Remove file from storage
            if ($documento->arquivo_path) {
                Storage::disk('public')->delete($documento->arquivo_path);
            }
            
            $documento->delete();

            Log::criarLog(
                'delete',
                "Documento {$nomeDocumento} excluído",
                'documentos',
                $id,
                $documento->toArray(),
                null,
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Documento excluído com sucesso'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao excluir documento',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function upload(Request $request)
    {
        return $this->store($request);
    }

    public function download(string $id)
    {
        try {
            $documento = Documento::findOrFail($id);
            
            if (!Storage::disk('public')->exists($documento->arquivo_path)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Arquivo não encontrado'
                ], 404);
            }
            
            Log::criarLog(
                'download',
                "Documento {$documento->titulo} baixado",
                'documentos',
                $documento->id,
                null,
                null,
                auth()->id()
            );
            
            return Storage::disk('public')->download($documento->arquivo_path, $documento->arquivo_nome);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao baixar documento',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function publicDownload(string $id)
    {
        try {
            $documento = Documento::findOrFail($id);
            
            if (!Storage::disk('public')->exists($documento->arquivo_path)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Arquivo não encontrado'
                ], 404);
            }
            
            return Storage::disk('public')->download($documento->arquivo_path, $documento->arquivo_nome);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao baixar documento',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function vencendo()
    {
        try {
            $documentos = Documento::vencendo(30)
                ->with(['funcionario', 'empresa'])
                ->latest()
                ->paginate(20);
            
            return response()->json([
                'success' => true,
                'data' => $documentos
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar documentos vencendo',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function vencidos()
    {
        try {
            $documentos = Documento::vencido()
                ->with(['funcionario', 'empresa'])
                ->latest()
                ->paginate(20);
            
            return response()->json([
                'success' => true,
                'data' => $documentos
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao listar documentos vencidos',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
