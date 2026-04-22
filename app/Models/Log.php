<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Log extends Model
{
    use HasFactory;

    protected $fillable = [
        'acao',
        'descricao',
        'tabela',
        'registro_id',
        'dados_antigos',
        'dados_novos',
        'ip_address',
        'user_agent',
        'admin_id',
        'empresa_id',
    ];

    protected $casts = [
        'dados_antigos' => 'array',
        'dados_novos' => 'array',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }

    public function empresa()
    {
        return $this->belongsTo(Empresa::class);
    }

    public function scopeDaTabela($query, $tabela)
    {
        return $query->where('tabela', $tabela);
    }

    public function scopeDoAdmin($query, $adminId)
    {
        return $query->where('admin_id', $adminId);
    }

    public function scopeDaEmpresa($query, $empresaId)
    {
        return $query->where('empresa_id', $empresaId);
    }

    public static function criarLog($acao, $descricao = null, $tabela = null, $registroId = null, $dadosAntigos = null, $dadosNovos = null, $adminId = null, $empresaId = null)
    {
        return static::create([
            'acao' => $acao,
            'descricao' => $descricao,
            'tabela' => $tabela,
            'registro_id' => $registroId,
            'dados_antigos' => $dadosAntigos,
            'dados_novos' => $dadosNovos,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'admin_id' => $adminId,
            'empresa_id' => $empresaId,
        ]);
    }
}
