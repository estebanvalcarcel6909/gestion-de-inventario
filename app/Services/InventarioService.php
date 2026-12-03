<?php

namespace App\Services;

use App\Models\Movimiento;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventarioService
{
    /**
     * Registra una entrada o salida y actualiza el stock de forma atómica.
     * El bloqueo de fila evita que dos salidas simultáneas dejen el stock negativo.
     */
    public function registrar(Producto $producto, string $tipo, int $cantidad, User $user, ?string $nota = null): Movimiento
    {
        return DB::transaction(function () use ($producto, $tipo, $cantidad, $user, $nota) {
            $producto = Producto::whereKey($producto->getKey())->lockForUpdate()->firstOrFail();

            $nuevoStock = $tipo === Movimiento::ENTRADA
                ? $producto->stock + $cantidad
                : $producto->stock - $cantidad;

            if ($nuevoStock < 0) {
                throw ValidationException::withMessages([
                    'cantidad' => "Stock insuficiente. Disponible: {$producto->stock}.",
                ]);
            }

            $producto->stock = $nuevoStock;
            $producto->save();

            return $producto->movimientos()->create([
                'user_id' => $user->id,
                'tipo' => $tipo,
                'cantidad' => $cantidad,
                'stock_resultante' => $nuevoStock,
                'nota' => $nota,
            ]);
        });
    }
}
