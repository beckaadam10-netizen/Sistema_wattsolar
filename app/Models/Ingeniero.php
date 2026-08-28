<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ingeniero extends Model
{
    protected $fillable = [
        'nombre', 'apellido', 'especialidad', 'telefono',
        'email', 'zona', 'activo',
    ];

    protected $casts = ['activo' => 'boolean'];

    public function contratos(): HasMany
    {
        return $this->hasMany(Contrato::class);
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->nombre} {$this->apellido}");
    }

    public function getContratosActivosCountAttribute(): int
    {
        return $this->contratos()->whereIn('estado', ['activo', 'en_ejecucion'])->count();
    }

    public function getInicialesAttribute(): string
    {
        return strtoupper(substr($this->nombre, 0, 1) . substr($this->apellido, 0, 1));
    }
}
