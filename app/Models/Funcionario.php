<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Funcionario extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'cpf',
        'rg',
        'data_nascimento',
        'telefone',
        'email',
        'endereco',
        'numero',
        'complemento',
        'bairro',
        'cidade',
        'estado',
        'cep',
        'classificacao',
        'status',
        'empresa_id',
        'data_admissao',
        'data_desligamento',
        'cargo',
        'observacoes',
        'password',
    ];

    protected $casts = [
        'data_nascimento' => 'date',
        'data_admissao' => 'date',
        'data_desligamento' => 'date',
        'classificacao' => 'string',
        'status' => 'string',
        'password' => 'hashed',
    ];

    protected $hidden = [
        'password',
    ];

    public function empresa()
    {
        return $this->belongsTo(Empresa::class);
    }

    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }

    public function documentosAtivos()
    {
        return $this->hasMany(Documento::class)->where('status', 'ativo');
    }

    public function chamados()
    {
        return $this->hasMany(Chamado::class);
    }

    public function alertas()
    {
        return $this->hasMany(Alerta::class);
    }

    public function getClassificacaoLabelAttribute()
    {
        return match($this->classificacao) {
            'avulso' => 'Avulso',
            'autonomo' => 'Autônomo',
            'clt' => 'CLT',
            default => 'Desconhecido',
        };
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'ativo' => 'Ativo',
            'inativo' => 'Inativo',
            'desligado' => 'Desligado',
            default => 'Desconhecido',
        };
    }

    public function getIdadeAttribute()
    {
        return $this->data_nascimento->age;
    }

    public function getTempoEmpresaAttribute()
    {
        if (!$this->data_admissao) {
            return null;
        }
        
        $fim = $this->data_desligamento ?: now();
        return $this->data_admissao->diffInDays($fim);
    }

    public function scopeAtivo($query)
    {
        return $query->where('status', 'ativo');
    }

    public function scopeDaEmpresa($query, $empresaId)
    {
        return $query->where('empresa_id', $empresaId);
    }

    public function scopeAvulso($query)
    {
        return $query->where('classificacao', 'avulso');
    }

    public function moverParaEmpresa($novaEmpresaId, $adminId = null)
    {
        $empresaAnterior = $this->empresa_id;
        
        // Criar log da mudança
        Log::create([
            'acao' => 'mudanca_empresa',
            'descricao' => "Funcionário {$this->nome} movido da empresa {$empresaAnterior} para {$novaEmpresaId}",
            'tabela' => 'funcionarios',
            'registro_id' => $this->id,
            'dados_antigos' => ['empresa_id' => $empresaAnterior],
            'dados_novos' => ['empresa_id' => $novaEmpresaId],
            'admin_id' => $adminId,
        ]);
        
        $this->update(['empresa_id' => $novaEmpresaId]);
    }
}
