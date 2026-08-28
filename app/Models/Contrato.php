<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Contrato extends Model
{
    protected $fillable = [
        'numero', 'cliente_id', 'ingeniero_id', 'tipo', 'estado',
        'inicio', 'fin_est', 'fin_real', 'valor', 'pagado',
        'direccion', 'municipio', 'departamento', 'paneles', 'descripcion', 'notas',
    ];

    protected $casts = [
        'inicio'   => 'date',
        'fin_est'  => 'date',
        'fin_real' => 'date',
        'valor'    => 'decimal:2',
        'pagado'   => 'decimal:2',
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function ingeniero(): BelongsTo
    {
        return $this->belongsTo(Ingeniero::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ContratoItem::class);
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(Documento::class);
    }

    public function historial(): HasMany
    {
        return $this->hasMany(Historial::class);
    }

    public function pagos(): HasMany
    {
        return $this->hasMany(Pago::class)->latest();
    }

    public function getTipoLabelAttribute(): string
    {
        return [
            'instalacion_solar' => 'Instalación solar',
            'mantenimiento'     => 'Mantenimiento',
            'revision'          => 'Revisión técnica',
            'ampliacion'        => 'Ampliación',
            'reparacion'        => 'Reparación',
            'consultoria'       => 'Consultoría',
        ][$this->tipo] ?? $this->tipo;
    }

    public function getEstadoLabelAttribute(): string
    {
        return [
            'borrador'     => 'Borrador',
            'activo'       => 'Activo',
            'en_ejecucion' => 'En ejecución',
            'completado'   => 'Completado',
            'cancelado'    => 'Cancelado',
            'suspendido'   => 'Suspendido',
        ][$this->estado] ?? $this->estado;
    }

    public function getEstadoColorAttribute(): string
    {
        return [
            'borrador'     => '#6b7280',
            'activo'       => '#1A4FA3',
            'en_ejecucion' => '#b45309',
            'completado'   => '#059669',
            'cancelado'    => '#dc2626',
            'suspendido'   => '#c2410c',
        ][$this->estado] ?? '#6b7280';
    }

    public function getEstadoBadgeAttribute(): string
    {
        return [
            'borrador'     => 'gray',
            'activo'       => 'blue',
            'en_ejecucion' => 'yellow',
            'completado'   => 'green',
            'cancelado'    => 'red',
            'suspendido'   => 'orange',
        ][$this->estado] ?? 'gray';
    }

    public function getPendienteAttribute(): float
    {
        return max(0, $this->valor - $this->pagado);
    }

    public function getPctCobradoAttribute(): int
    {
        return $this->valor > 0 ? (int) round($this->pagado / $this->valor * 100) : 0;
    }

    public function fmtValor(): string
    {
        return 'Bs ' . number_format($this->valor, 0, ',', '.');
    }

    public function fmtPagado(): string
    {
        return 'Bs ' . number_format($this->pagado, 0, ',', '.');
    }
}
