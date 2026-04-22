<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'cpf',
        'role',
        'permissions',
        'active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'permissions' => 'array',
        'active' => 'boolean',
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function documentos()
    {
        return $this->hasMany(Documento::class);
    }

    public function chamadosResponsavel()
    {
        return $this->hasMany(Chamado::class, 'admin_responsavel_id');
    }

    public function alertasResponsavel()
    {
        return $this->hasMany(Alerta::class, 'admin_responsavel_id');
    }

    public function logs()
    {
        return $this->hasMany(Log::class);
    }

    public function hasPermission($permission)
    {
        if ($this->role === 'super_admin') {
            return true;
        }

        return in_array($permission, $this->permissions ?? []);
    }
}
