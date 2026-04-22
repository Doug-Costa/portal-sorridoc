<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Documento extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'descricao',
        'categoria',
        'arquivo_path',
        'arquivo_nome',
        'arquivo_tipo',
        'arquivo_tamanho',
        'data_emissao',
        'data_validade',
        'status',
        'funcionario_id',
        'empresa_id',
        'admin_id',
    ];

    protected $casts = [
        'data_emissao' => 'date',
        'data_validade' => 'date',
        'arquivo_tamanho' => 'integer',
        'categoria' => 'string',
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

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function alertas()
    {
        return $this->hasMany(Alerta::class);
    }

    public function getCategoriaLabelAttribute()
    {
        return match($this->categoria) {
            'exame' => 'Exame',
            'certificado' => 'Certificado',
            'atestado' => 'Atestado',
            'contrato' => 'Contrato',
            'outro' => 'Outro',
            default => 'Desconhecido',
        };
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'ativo' => 'Ativo',
            'expirado' => 'Expirado',
            'pendente' => 'Pendente',
            default => 'Desconhecido',
        };
    }

    public function getTamanhoFormatadoAttribute()
    {
        $bytes = $this->arquivo_tamanho;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function getEstaVencidoAttribute()
    {
        if (!$this->data_validade) {
            return false;
        }
        
        return $this->data_validade->isPast();
    }

    public function getDiasParaVencerAttribute()
    {
        if (!$this->data_validade) {
            return null;
        }
        
        return now()->diffInDays($this->data_validade, false);
    }

    public function getUrlAttribute()
    {
        return Storage::url($this->arquivo_path);
    }

    public function scopeAtivo($query)
    {
        return $query->where('status', 'ativo');
    }

    public function scopeVencendo($query, $dias = 30)
    {
        return $query->whereNotNull('data_validade')
                    ->where('data_validade', '<=', now()->addDays($dias))
                    ->where('data_validade', '>', now());
    }

    public function scopeVencido($query)
    {
        return $query->whereNotNull('data_validade')
                    ->where('data_validade', '<', now());
    }

    public function scopeDaCategoria($query, $categoria)
    {
        return $query->where('categoria', $categoria);
    }

    public function scopeDoFuncionario($query, $funcionarioId)
    {
        return $query->where('funcionario_id', $funcionarioId);
    }

    public function scopeDaEmpresa($query, $empresaId)
    {
        return $query->where('empresa_id', $empresaId);
    }
}
