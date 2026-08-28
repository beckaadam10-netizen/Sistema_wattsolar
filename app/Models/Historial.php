<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Historial extends Model
{
    protected $table = 'historial';

    protected $fillable = [
        'tipo', 'usuario_id', 'descripcion', 'estado_de', 'estado_a',
        'contrato_id', 'cliente_id', 'ingeniero_id',
    ];

    public function contrato(): BelongsTo { return $this->belongsTo(Contrato::class); }
    public function cliente(): BelongsTo  { return $this->belongsTo(Cliente::class); }
    public function ingeniero(): BelongsTo { return $this->belongsTo(Ingeniero::class); }
    public function usuario(): BelongsTo  { return $this->belongsTo(User::class); }

    public function getTipoColorAttribute(): string
    {
        return [
            'contrato_creado'   => '#047857',
            'contrato_editado'  => '#b45309',
            'contrato_estado'   => '#1d4ed8',
            'contrato_eliminado'=> '#dc2626',
            'cliente_creado'    => '#059669',
            'ingeniero_creado'  => '#0891b2',
            'documento_subido'  => '#6d28d9',
            'contrato_pago'     => '#0f766e',
        ][$this->tipo] ?? '#6b7280';
    }

    public function getIconBadgeAttribute(): string
    {
        return [
            'contrato_creado'   => 'green',
            'contrato_editado'  => 'yellow',
            'contrato_estado'   => 'blue',
            'contrato_eliminado'=> 'red',
            'cliente_creado'    => 'green',
            'ingeniero_creado'  => 'cyan',
            'documento_subido'  => 'purple',
            'contrato_pago'     => 'cyan',
        ][$this->tipo] ?? 'gray';
    }

    public function getIconAttribute(): string
    {
        return [
            'contrato_creado'   => 'file',
            'contrato_editado'  => 'edit',
            'contrato_estado'   => 'refresh',
            'contrato_eliminado'=> 'trash',
            'cliente_creado'    => 'user',
            'ingeniero_creado'  => 'user',
            'documento_subido'  => 'clip',
            'contrato_pago'     => 'money',
        ][$this->tipo] ?? 'dot';
    }
}
