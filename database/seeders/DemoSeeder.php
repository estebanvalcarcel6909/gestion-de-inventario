<?php

namespace Database\Seeders;

use App\Models\Movimiento;
use App\Models\Producto;
use App\Models\User;
use App\Services\InventarioService;
use Illuminate\Database\Seeder;

/**
 * Datos de prueba SOLO para desarrollo local.
 */
class DemoSeeder extends Seeder
{
    public function run(InventarioService $inventario): void
    {
        $jefe = User::updateOrCreate(
            ['email' => 'jefe@tienda.test'],
            ['name' => 'Jefe Demo', 'role' => User::ROLE_JEFE, 'password' => 'Jefe#2026'],
        );

        User::updateOrCreate(
            ['email' => 'empleado@tienda.test'],
            ['name' => 'Empleado Demo', 'role' => User::ROLE_EMPLEADO, 'password' => 'Empleado#2026'],
        );

        $productos = [
            ['nombre' => 'Arroz 500 g', 'sku' => 'ARR-500', 'precio' => 3200, 'stock_minimo' => 10, 'stock' => 40],
            ['nombre' => 'Aceite 1 L', 'sku' => 'ACE-1L', 'precio' => 12500, 'stock_minimo' => 8, 'stock' => 6],
            ['nombre' => 'Leche 1 L', 'sku' => 'LEC-1L', 'precio' => 4300, 'stock_minimo' => 12, 'stock' => 24],
        ];

        foreach ($productos as $item) {
            $stock = $item['stock'];
            unset($item['stock']);

            $producto = Producto::firstOrCreate(['sku' => $item['sku']], $item);

            if ($producto->movimientos()->doesntExist() && $stock > 0) {
                $inventario->registrar($producto, Movimiento::ENTRADA, $stock, $jefe, 'Stock inicial');
            }
        }
    }
}
