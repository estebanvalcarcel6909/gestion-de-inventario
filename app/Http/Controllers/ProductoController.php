<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductoRequest;
use App\Models\Movimiento;
use App\Models\Producto;
use App\Services\InventarioService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductoController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Producto::class);

        $q = trim((string) $request->query('q', ''));
        $bajo = $request->boolean('bajo');

        $productos = Producto::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nombre', 'like', "%{$q}%")
                        ->orWhere('sku', 'like', "%{$q}%");
                });
            })
            ->when($bajo, fn ($query) => $query->whereColumn('stock', '<=', 'stock_minimo'))
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('productos.index', compact('productos', 'q', 'bajo'));
    }

    public function create()
    {
        $this->authorize('create', Producto::class);

        return view('productos.create', ['producto' => new Producto(['stock_minimo' => 5])]);
    }

    public function store(StoreProductoRequest $request, InventarioService $inventario)
    {
        $this->authorize('create', Producto::class);

        $data = $request->validated();
        $stockInicial = (int) ($data['stock_inicial'] ?? 0);
        unset($data['stock_inicial']);

        $producto = DB::transaction(function () use ($data, $stockInicial, $inventario, $request) {
            $producto = Producto::create($data);

            if ($stockInicial > 0) {
                $inventario->registrar($producto, Movimiento::ENTRADA, $stockInicial, $request->user(), 'Stock inicial');
            }

            return $producto;
        });

        return redirect()
            ->route('productos.show', $producto)
            ->with('ok', 'Producto creado correctamente.');
    }

    public function show(Producto $producto)
    {
        $this->authorize('view', $producto);

        $movimientos = $producto->movimientos()
            ->with('user')
            ->latest()
            ->paginate(10);

        return view('productos.show', compact('producto', 'movimientos'));
    }

    public function edit(Producto $producto)
    {
        $this->authorize('update', $producto);

        return view('productos.edit', compact('producto'));
    }

    public function update(StoreProductoRequest $request, Producto $producto)
    {
        $this->authorize('update', $producto);

        $producto->update($request->validated());

        return redirect()
            ->route('productos.show', $producto)
            ->with('ok', 'Producto actualizado correctamente.');
    }
}
