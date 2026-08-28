<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Cliente extends Authenticatable
{
    protected $fillable = [
        'nombre', 'apellido', 'tipo', 'nit', 'telefono',
        'email', 'password', 'direccion', 'ciudad', 'departamento', 'activo',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'activo' => 'boolean',
        'password' => 'hashed',
    ];

    public function contratos(): HasMany
    {
        return $this->hasMany(Contrato::class);
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->nombre} {$this->apellido}");
    }

    public function getTipoLabelAttribute(): string
    {
        return [
            'persona_natural' => 'Persona natural',
            'empresa'         => 'Empresa',
            'institucion'     => 'Institución pública',
            'ong'             => 'ONG',
            'cooperativa'     => 'Cooperativa',
        ][$this->tipo] ?? $this->tipo;
    }
}
