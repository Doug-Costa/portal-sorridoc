<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Empresa extends Authenticatable implements JWTSubject
{
    use HasFactory;

    protected $fillable = [
        'razao_social',
        'nome_fantasia',
        'cnpj',
        'inscricao_estadual',
        'telefone',
        'email',
        'endereco',
        'numero',
        'complemento',
        'bairro',
        'cidade',
        'estado',
        'cep',
        'password',
        'status',
        'observacoes',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'status' => 'string',
        'password' => 'hashed',
    ];

    /**
     * Get the identifier that will be stored in the subject claim of the JWT.
     *
     * @return mixed
     */
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Return a key value array, containing any custom claims to be added to the JWT.
     *
     * @return array
     */
    public function getJWTCustomClaims()
    {
        return [];
    }

    public function funcionarios()
    {
        return $this->hasMany(Funcionario::class);
    }

    public function funcionariosAtivos()
    {
        return $this->hasMany(Funcionario::class)->where('status', 'ativo');
    }

    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }

    public function chamados()
    {
        return $this->hasMany(Chamado::class);
    }

    public function alertas()
    {
        return $this->hasMany(Alerta::class);
    }

    public function logs()
    {
        return $this->hasMany(Log::class);
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'ativa' => 'Ativa',
            'inativa' => 'Inativa',
            'suspensa' => 'Suspensa',
            default => 'Desconhecido',
        };
    }

    public function getTotalFuncionariosAttribute()
    {
        return $this->funcionarios()->count();
    }

    public function getFuncionariosAtivosCountAttribute()
    {
        return $this->funcionariosAtivos()->count();
    }

    public function scopeAtiva($query)
    {
        return $query->where('status', 'ativa');
    }

    public function scopeInativa($query)
    {
        return $query->where('status', 'inativa');
    }
}
