<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMovimientoRequest;
use App\Models\Movimiento;
use App\Models\Producto;
use App\Services\InventarioService;
use Illuminate\Http\Request;

class MovimientoController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Producto::class);

        $tipo = (string) $request->query('tipo', '');
        $q = trim((string) $request->query('q', ''));

        $movimientos = Movimiento::query()
            ->with(['producto', 'user'])
            ->when(in_array($tipo, Movimiento::TIPOS, true), fn ($query) => $query->where('tipo', $tipo))
            ->when($q !== '', function ($query) use ($q) {
                $query->whereHas('producto', function ($sub) use ($q) {
                    $sub->where('nombre', 'like', "%{$q}%")
                        ->orWhere('sku', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('movimientos.index', compact('movimientos', 'tipo', 'q'));
    }

    public function create(Request $request)
    {
        $tipo = $request->query('tipo') === Movimiento::SALIDA ? Movimiento::SALIDA : Movimiento::ENTRADA;
        $this->authorize($this->abilityFor($tipo));

        $productos = Producto::orderBy('nombre')->get(['id', 'nombre', 'sku', 'stock']);
        $productoId = (int) $request->query('producto');

        return view('movimientos.create', compact('productos', 'tipo', 'productoId'));
    }

    public function store(StoreMovimientoRequest $request, InventarioService $inventario)
    {
        $data = $request->validated();
        $this->authorize($this->abilityFor($data['tipo']));

        $producto = Producto::findOrFail($data['producto_id']);
        $inventario->registrar(
            $producto,
            $data['tipo'],
            (int) $data['cantidad'],
            $request->user(),
            $data['nota'] ?? null,
        );

        $verbo = $data['tipo'] === Movimiento::ENTRADA ? 'Entrada' : 'Salida';

        return redirect()
            ->route('productos.show', $producto)
            ->with('ok', "{$verbo} registrada correctamente.");
    }

    private function abilityFor(string $tipo): string
    {
        return $tipo === Movimiento::SALIDA ? 'registrar-salida' : 'registrar-entrada';
    }
}
