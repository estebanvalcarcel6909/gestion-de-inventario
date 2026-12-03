<?php

namespace Tests\Feature;

use App\Models\Movimiento;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventarioTest extends TestCase
{
    use RefreshDatabase;

    private function usuario(string $rol): User
    {
        return User::factory()->create(['role' => $rol]);
    }

    private function producto(int $stock = 0): Producto
    {
        $producto = Producto::create([
            'nombre' => 'Producto de prueba',
            'sku' => 'TEST-'.uniqid(),
            'precio' => 1000,
            'stock_minimo' => 5,
        ]);
        $producto->stock = $stock;
        $producto->save();

        return $producto;
    }

    public function test_empleado_puede_agregar_producto_con_stock_inicial(): void
    {
        $empleado = $this->usuario(User::ROLE_EMPLEADO);

        $this->actingAs($empleado)->post('/productos', [
            'nombre' => 'Arroz',
            'sku' => 'ARR-1',
            'precio' => 3000,
            'stock_minimo' => 5,
            'stock_inicial' => 20,
        ])->assertRedirect();

        $this->assertDatabaseHas('productos', ['sku' => 'ARR-1', 'stock' => 20]);
        $this->assertDatabaseHas('movimientos', ['tipo' => 'entrada', 'cantidad' => 20, 'stock_resultante' => 20]);
    }

    public function test_empleado_registra_entrada_y_sube_el_stock(): void
    {
        $empleado = $this->usuario(User::ROLE_EMPLEADO);
        $producto = $this->producto(10);

        $this->actingAs($empleado)->post('/movimientos', [
            'producto_id' => $producto->id,
            'tipo' => Movimiento::ENTRADA,
            'cantidad' => 5,
        ])->assertRedirect();

        $this->assertSame(15, $producto->fresh()->stock);
    }

    public function test_empleado_no_puede_registrar_salida_ni_editar_producto(): void
    {
        $empleado = $this->usuario(User::ROLE_EMPLEADO);
        $producto = $this->producto(10);

        $this->actingAs($empleado)->post('/movimientos', [
            'producto_id' => $producto->id,
            'tipo' => Movimiento::SALIDA,
            'cantidad' => 1,
        ])->assertForbidden();

        $this->actingAs($empleado)->get("/productos/{$producto->id}/edit")->assertForbidden();

        $this->assertSame(10, $producto->fresh()->stock);
    }

    public function test_jefe_registra_salida_y_no_puede_dejar_stock_negativo(): void
    {
        $jefe = $this->usuario(User::ROLE_JEFE);
        $producto = $this->producto(3);

        $this->actingAs($jefe)->post('/movimientos', [
            'producto_id' => $producto->id,
            'tipo' => Movimiento::SALIDA,
            'cantidad' => 2,
        ])->assertRedirect();
        $this->assertSame(1, $producto->fresh()->stock);

        $this->actingAs($jefe)->post('/movimientos', [
            'producto_id' => $producto->id,
            'tipo' => Movimiento::SALIDA,
            'cantidad' => 5,
        ])->assertSessionHasErrors('cantidad');
        $this->assertSame(1, $producto->fresh()->stock);
    }

    public function test_empleado_no_accede_a_la_administracion_de_cuentas(): void
    {
        $this->actingAs($this->usuario(User::ROLE_EMPLEADO))->get('/usuarios')->assertForbidden();
    }

    public function test_jefe_administra_empleados_pero_no_crea_jefes_ni_admins(): void
    {
        $jefe = $this->usuario(User::ROLE_JEFE);

        $this->actingAs($jefe)->post('/usuarios', [
            'name' => 'Nuevo Empleado',
            'email' => 'nuevo@tienda.test',
            'role' => User::ROLE_EMPLEADO,
            'password' => 'password123',
        ])->assertRedirect('/usuarios');
        $this->assertDatabaseHas('users', ['email' => 'nuevo@tienda.test', 'role' => 'empleado']);

        foreach ([User::ROLE_JEFE, User::ROLE_ADMIN] as $rolProhibido) {
            $this->actingAs($jefe)->post('/usuarios', [
                'name' => 'Intruso',
                'email' => "{$rolProhibido}@tienda.test",
                'role' => $rolProhibido,
                'password' => 'password123',
            ])->assertSessionHasErrors('role');
        }
    }

    public function test_jefe_no_puede_editar_la_cuenta_de_otro_jefe(): void
    {
        $jefe = $this->usuario(User::ROLE_JEFE);
        $otroJefe = $this->usuario(User::ROLE_JEFE);

        $this->actingAs($jefe)->get("/usuarios/{$otroJefe->id}/edit")->assertForbidden();
        $this->actingAs($jefe)->delete("/usuarios/{$otroJefe->id}")->assertForbidden();
    }

    public function test_administrador_gestiona_jefes_y_empleados(): void
    {
        $admin = $this->usuario(User::ROLE_ADMIN);

        $this->actingAs($admin)->post('/usuarios', [
            'name' => 'Nuevo Jefe',
            'email' => 'nuevojefe@tienda.test',
            'role' => User::ROLE_JEFE,
            'password' => 'password123',
        ])->assertRedirect('/usuarios');
        $this->assertDatabaseHas('users', ['email' => 'nuevojefe@tienda.test', 'role' => 'jefe']);

        $jefe = User::where('email', 'nuevojefe@tienda.test')->first();
        $this->actingAs($admin)->delete("/usuarios/{$jefe->id}")->assertRedirect('/usuarios');
        $this->assertDatabaseMissing('users', ['id' => $jefe->id]);
    }

    public function test_el_historial_se_conserva_si_se_elimina_al_usuario(): void
    {
        $admin = $this->usuario(User::ROLE_ADMIN);
        $empleado = $this->usuario(User::ROLE_EMPLEADO);
        $producto = $this->producto(0);

        $this->actingAs($empleado)->post('/movimientos', [
            'producto_id' => $producto->id,
            'tipo' => Movimiento::ENTRADA,
            'cantidad' => 4,
        ]);

        $this->actingAs($admin)->delete("/usuarios/{$empleado->id}")->assertRedirect('/usuarios');

        $this->assertDatabaseHas('movimientos', ['producto_id' => $producto->id, 'user_id' => null]);
    }
}
