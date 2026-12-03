<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Movimiento extends Model
{
    public const ENTRADA = 'entrada';
    public const SALIDA = 'salida';
    public const TIPOS = [self::ENTRADA, self::SALIDA];

    protected $table = 'movimientos';

    protected $fillable = [
        'user_id',
        'tipo',
        'cantidad',
        'stock_resultante',
        'nota',
    ];

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function esEntrada(): bool
    {
        return $this->tipo === self::ENTRADA;
    }
}
