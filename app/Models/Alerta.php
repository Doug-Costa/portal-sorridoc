<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alerta extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'descricao',
        'tipo',
        'prioridade',
        'data_alerta',
        'data_limite',
        'status',
        'funcionario_id',
        'empresa_id',
        'documento_id',
        'admin_responsavel_id',
        'observacoes',
        'data_resolucao',
    ];

    protected $casts = [
        'data_alerta' => 'date',
        'data_limite' => 'date',
        'data_resolucao' => 'datetime',
        'tipo' => 'string',
        'prioridade' => 'string',
        'status' => 'string',
    ];

    public function funcionario()
    {
        return $this->belongsTo(Funcionario::class);
    }

    public function empresa()
    {
        return $this->belongsTo(Empresa::class);
    }

    public function documento()
    {
        return $this->belongsTo(Documento::class);
    }

    public function adminResponsavel()
    {
        return $this->belongsTo(Admin::class, 'admin_responsavel_id');
    }

    public function getTipoLabelAttribute()
    {
        return match($this->tipo) {
            'documento_vencendo' => 'Documento Vencendo',
            'certificado_expirando' => 'Certificado Expirando',
            'exame_pendente' => 'Exame Pendente',
            'contato_empresa' => 'Contato Empresa',
            'outro' => 'Outro',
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

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pendente' => 'Pendente',
            'em_andamento' => 'Em Andamento',
            'resolvido' => 'Resolvido',
            'ignorado' => 'Ignorado',
            default => 'Desconhecido',
        };
    }

    public function scopePendente($query)
    {
        return $query->where('status', 'pendente');
    }

    public function scopeUrgente($query)
    {
        return $query->where('prioridade', 'urgente');
    }

    public function resolver($adminId = null)
    {
        $this->update([
            'status' => 'resolvido',
            'data_resolucao' => now(),
            'admin_responsavel_id' => $adminId ?: $this->admin_responsavel_id
        ]);
    }
}
