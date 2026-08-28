<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContratoItem extends Model
{
    protected $fillable = [
        'contrato_id', 'producto_id', 'nombre', 'codigo',
        'cantidad', 'precio_unit', 'subtotal',
    ];

    protected $casts = [
        'cantidad'    => 'integer',
        'precio_unit' => 'decimal:2',
        'subtotal'    => 'decimal:2',
    ];

    public function contrato(): BelongsTo
    {
        return $this->belongsTo(Contrato::class);
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }
}
