<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chamado extends Model
{
    use HasFactory;

    protected $fillable = [
        'protocolo',
        'assunto',
        'descricao',
        'tipo',
        'status',
        'prioridade',
        'empresa_id',
        'funcionario_id',
        'admin_responsavel_id',
        'resposta',
        'data_resposta',
        'data_fechamento',
    ];

    protected $casts = [
        'data_resposta' => 'datetime',
        'data_fechamento' => 'datetime',
        'tipo' => 'string',
        'status' => 'string',
        'prioridade' => 'string',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($chamado) {
            $chamado->protocolo = 'CHM' . date('Y') . str_pad(static::count() + 1, 6, '0', STR_PAD_LEFT);
        });
    }

    public function empresa()
    {
        return $this->belongsTo(Empresa::class);
    }

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class);
    }

    public function adminResponsavel()
    {
        return $this->belongsTo(Admin::class, 'admin_responsavel_id');
    }

    public function getTipoLabelAttribute()
    {
        return match($this->tipo) {
            'solicitacao_documento' => 'Solicitação de Documento',
            'duvida' => 'Dúvida',
            'problema_tecnico' => 'Problema Técnico',
            'outro' => 'Outro',
            default => 'Desconhecido',
        };
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'aberto' => 'Aberto',
            'em_andamento' => 'Em Andamento',
            'resolvido' => 'Resolvido',
            'fechado' => 'Fechado',
            default => 'Desconhecido',
        };
    }

    public function getPrioridadeLabelAttribute()
    {
        return match($this->prioridade) {
            'baixa' => 'Baixa',
            'media' => 'Média',
            'alta' => 'Alta',
            'urgente' => 'Urgente',
            default => 'Desconhecido',
        };
    }

    public function scopeAberto($query)
    {
        return $query->where('status', 'aberto');
    }

    public function scopeEmAndamento($query)
    {
        return $query->where('status', 'em_andamento');
    }

    public function scopeDaEmpresa($query, $empresaId)
    {
        return $query->where('empresa_id', $empresaId);
    }

    public function responder($resposta, $adminId)
    {
        $this->update([
            'resposta' => $resposta,
            'admin_responsavel_id' => $adminId,
            'data_resposta' => now(),
            'status' => 'resolvido'
        ]);
    }

    public function fechar($adminId = null)
    {
        $this->update([
            'status' => 'fechado',
            'data_fechamento' => now(),
            'admin_responsavel_id' => $adminId ?: $this->admin_responsavel_id
        ]);
    }
}
