<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    protected $fillable = [
        'codigo', 'nombre', 'categoria_id', 'precio', 'unidad', 'stock', 'activo', 'descripcion',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'activo' => 'boolean',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function getStockLabelAttribute(): string
    {
        if ($this->stock === null) return 'Sin control';
        if ($this->stock == 0) return 'Agotado';
        if ($this->stock <= 5) return "Stock bajo ({$this->stock})";
        return "Disponible ({$this->stock})";
    }

    public function getStockBadgeAttribute(): string
    {
        if ($this->stock === null) return 'gray';
        if ($this->stock == 0) return 'red';
        if ($this->stock <= 5) return 'yellow';
        return 'green';
    }

    public function getStockEmojiAttribute(): string
    {
        return [
            'gray'   => '⚪',
            'red'    => '🔴',
            'yellow' => '🟡',
            'green'  => '🟢',
        ][$this->stock_badge];
    }

    public function getStockCortoAttribute(): string
    {
        if ($this->stock === null) return 'sin control';
        if ($this->stock == 0) return 'agotado';
        return "{$this->stock} uds";
    }
}
