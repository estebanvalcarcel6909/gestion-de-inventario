<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    protected $table = 'productos';

    // 'stock' NO es asignable en masa: solo cambia mediante movimientos.
    protected $fillable = [
        'nombre',
        'sku',
        'descripcion',
        'precio',
        'stock_minimo',
    ];

    protected function casts(): array
    {
        return [
            'precio' => 'decimal:2',
            'stock' => 'integer',
            'stock_minimo' => 'integer',
        ];
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(Movimiento::class);
    }

    public function stockBajo(): bool
    {
        return $this->stock <= $this->stock_minimo;
    }

    public function precioFormateado(): string
    {
        return '$ '.number_format((float) $this->precio, 2, ',', '.');
    }
}
