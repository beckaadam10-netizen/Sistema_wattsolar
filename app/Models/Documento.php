<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Documento extends Model
{
    protected $fillable = [
        'contrato_id', 'cliente_id', 'tipo', 'nombre',
        'archivo', 'tamanio', 'mime_type', 'ruta',
    ];

    public function contrato(): BelongsTo
    {
        return $this->belongsTo(Contrato::class);
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function getTipoLabelAttribute(): string
    {
        return [
            'contrato_firmado' => 'Contrato firmado',
            'plano_tecnico'    => 'Plano técnico',
            'permiso'          => 'Permiso',
            'factura'          => 'Factura',
            'garantia'         => 'Garantía',
            'foto'             => 'Fotografía',
            'otro'             => 'Otro',
        ][$this->tipo] ?? $this->tipo;
    }

    public function getTipoColorAttribute(): string
    {
        return [
            'contrato_firmado' => '#1d4ed8',
            'plano_tecnico'    => '#7c3aed',
            'permiso'          => '#b45309',
            'factura'          => '#15803d',
            'garantia'         => '#0f766e',
            'foto'             => '#be185d',
            'otro'             => '#374151',
        ][$this->tipo] ?? '#374151';
    }

    public function getTipoBadgeAttribute(): string
    {
        return [
            'contrato_firmado' => 'blue',
            'plano_tecnico'    => 'purple',
            'permiso'          => 'yellow',
            'factura'          => 'green',
            'garantia'         => 'cyan',
            'foto'             => 'pink',
            'otro'             => 'gray',
        ][$this->tipo] ?? 'gray';
    }

    public function getTipoIconAttribute(): string
    {
        return [
            'contrato_firmado' => 'file',
            'plano_tecnico'    => 'clip',
            'permiso'          => 'tag',
            'factura'          => 'file',
            'garantia'         => 'shield',
            'foto'             => 'image',
            'otro'             => 'file',
        ][$this->tipo] ?? 'file';
    }

    public function fmtTamanio(): string
    {
        if (!$this->tamanio) return '—';
        $kb = $this->tamanio / 1024;
        if ($kb < 1024) return round($kb, 1) . ' KB';
        return round($kb / 1024, 2) . ' MB';
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime_type ?? '', 'image/');
    }

    public function isPdf(): bool
    {
        return ($this->mime_type ?? '') === 'application/pdf';
    }

    public function previewKind(): string
    {
        if ($this->isImage()) return 'image';
        if ($this->isPdf()) return 'pdf';
        return 'other';
    }
}
