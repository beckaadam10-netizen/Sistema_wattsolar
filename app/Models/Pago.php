<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pago extends Model
{
    protected $fillable = ['contrato_id', 'usuario_id', 'monto', 'metodo', 'nota'];

    protected $casts = [
        'monto' => 'decimal:2',
    ];

    public function contrato(): BelongsTo
    {
        return $this->belongsTo(Contrato::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getMetodoLabelAttribute(): string
    {
        return $this->metodo === 'qr' ? 'QR' : 'Efectivo';
    }

    public function getMetodoBadgeAttribute(): string
    {
        return $this->metodo === 'qr' ? 'purple' : 'green';
    }
}
