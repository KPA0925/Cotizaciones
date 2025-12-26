<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ProductoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $productos = Producto::with([
            'categorias',
            'opcionesCategoria.categoria',
        ])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return Inertia::render('admin/productos/Index', [
            'productos' => $productos,
            'breadcrumbs' => [
                ['label' => 'Admin', 'url' => route('admin.dashboard')],
                ['label' => 'Productos', 'url' => null],
            ],
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorias = Categoria::with('opciones')
            ->where('activo', true)
            ->get();

        return Inertia::render('admin/productos/Create', [
            'categorias' => $categorias,
            'breadcrumbs' => [
                ['label' => 'Admin', 'url' => route('admin.dashboard')],
                ['label' => 'Productos', 'url' => route('admin.productos.index')],
                ['label' => 'Crear', 'url' => null],
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'activo' => 'boolean',

            // Categorías del producto
            'categorias' => 'nullable|array',
            'categorias.*.id' => 'required|exists:categorias,id',
            'categorias.*.orden' => 'integer|min:0',
            'categorias.*.es_requerida' => 'boolean',

            // Opciones permitidas por producto
            'opciones' => 'nullable|array',
            'opciones.*.categoria_id' => 'required|exists:categorias,id',
            'opciones.*.opcion_categoria_id' => 'required|exists:opciones_categorias,id',
        ]);

        /* ================= IMAGEN ================= */
        $imagePath = null;
        if ($request->hasFile('imagen')) {
            $imagePath = $request->file('imagen')->store('productos', 'public');
        }

        /* ================= PRODUCTO ================= */
        $producto = Producto::create([
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'] ?? null,
            'imagen' => $imagePath,
            'activo' => $validated['activo'] ?? true,
        ]);

        /* ================= CATEGORÍAS ================= */
        if (!empty($validated['categorias'])) {
            foreach ($validated['categorias'] as $categoria) {
                $producto->categorias()->attach($categoria['id'], [
                    'orden' => $categoria['orden'] ?? 0,
                    'es_requerida' => $categoria['es_requerida'] ?? false,
                ]);
            }
        }

        /* ================= OPCIONES PERMITIDAS ================= */
        if (!empty($validated['opciones'])) {
            foreach ($validated['opciones'] as $opcion) {
                $producto->opcionesCategoria()->attach(
                    $opcion['opcion_categoria_id'],
                    ['categoria_id' => $opcion['categoria_id']]
                );
            }
        }

        return redirect()
            ->route('admin.productos.index')
            ->with('success', 'Producto creado exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Producto $producto)
    {
        $producto->load([
            'categorias' => function ($q) {
                $q->withPivot('orden', 'es_requerida');
            },
            'opcionesCategoria',
        ]);

        // Agrupar opciones seleccionadas por categoría
        $opcionesPorCategoria = $producto->opcionesCategoria
            ->groupBy('pivot.categoria_id');

        // Inyectar opciones dentro de cada categoría del producto
        $producto->categorias->transform(function ($categoria) use ($opcionesPorCategoria) {
            $categoria->opciones = $opcionesPorCategoria->get($categoria->id, collect());
            return $categoria;
        });

        $categorias = Categoria::with('opciones')
            ->where('activo', true)
            ->get();

        return Inertia::render('admin/productos/Edit', [
            'producto' => $producto,
            'categorias' => $categorias,
            'breadcrumbs' => [
                ['label' => 'Admin', 'url' => route('admin.dashboard')],
                ['label' => 'Productos', 'url' => route('admin.productos.index')],
                ['label' => 'Editar', 'url' => null],
            ],
        ]);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Producto $producto)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'activo' => 'boolean',

            'categorias' => 'nullable|array',
            'categorias.*.id' => 'required|exists:categorias,id',
            'categorias.*.orden' => 'integer|min:0',
            'categorias.*.es_requerida' => 'boolean',

            'opciones' => 'nullable|array',
            'opciones.*.categoria_id' => 'required|exists:categorias,id',
            'opciones.*.opcion_categoria_id' => 'required|exists:opciones_categorias,id',
        ]);

        /* ================= IMAGEN ================= */
        if ($request->hasFile('imagen')) {
            if ($producto->imagen) {
                Storage::disk('public')->delete($producto->imagen);
            }
            $validated['imagen'] = $request->file('imagen')->store('productos', 'public');
        }

        /* ================= PRODUCTO ================= */
        $producto->update([
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'] ?? null,
            'imagen' => $validated['imagen'] ?? $producto->imagen,
            'activo' => $validated['activo'] ?? $producto->activo,
        ]);

        /* ================= CATEGORÍAS ================= */
        if (!empty($validated['categorias'])) {
            $sync = [];
            foreach ($validated['categorias'] as $categoria) {
                $sync[$categoria['id']] = [
                    'orden' => $categoria['orden'] ?? 0,
                    'es_requerida' => $categoria['es_requerida'] ?? false,
                ];
            }
            $producto->categorias()->sync($sync);
        } else {
            $producto->categorias()->detach();
        }

        /* ================= OPCIONES ================= */
        $producto->opcionesCategoria()->detach();

        if (!empty($validated['opciones'])) {
            foreach ($validated['opciones'] as $opcion) {
                $producto->opcionesCategoria()->attach(
                    $opcion['opcion_categoria_id'],
                    ['categoria_id' => $opcion['categoria_id']]
                );
            }
        }

        return redirect()
            ->route('admin.productos.index')
            ->with('success', 'Producto actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Producto $producto)
    {
        if ($producto->imagen) {
            Storage::disk('public')->delete($producto->imagen);
        }

        $producto->delete();

        return redirect()
            ->route('admin.productos.index')
            ->with('success', 'Producto eliminado exitosamente.');
    }
}
