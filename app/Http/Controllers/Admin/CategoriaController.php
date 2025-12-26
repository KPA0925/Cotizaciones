<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\OpcionCategoria;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoriaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categorias = Categoria::with('opciones')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return Inertia::render('admin/categorias/Index', [
            'categorias' => $categorias,
            'breadcrumbs' => [
                ['label' => 'Admin', 'url' => route('admin.dashboard')],
                ['label' => 'Categorías', 'url' => null],
            ]
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('admin/categorias/Create', [
            'breadcrumbs' => [
                ['label' => 'Admin', 'url' => route('admin.dashboard')],
                ['label' => 'Categorías', 'url' => route('admin.categorias.index')],
                ['label' => 'Crear', 'url' => null],
            ]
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
            'tipo' => 'required|in:simple,multiple',
            'activo' => 'boolean',
            'opciones' => 'nullable|array',
            'opciones.*.nombre' => 'required|string|max:255',
            'opciones.*.orden' => 'required|integer|min:0',
            'opciones.*.activo' => 'boolean',
        ]);

        // Crear la categoría
        $categoria = Categoria::create([
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'] ?? null,
            'tipo' => $validated['tipo'],
            'activo' => $validated['activo'] ?? true,
        ]);

        // Crear las opciones de la categoría
        if (isset($validated['opciones'])) {
            foreach ($validated['opciones'] as $opcion) {
                OpcionCategoria::create([
                    'categoria_id' => $categoria->id,
                    'nombre' => $opcion['nombre'],
                    'orden' => $opcion['orden'],
                    'activo' => $opcion['activo'] ?? true,
                ]);
            }
        }

        return redirect()->route('admin.categorias.index')
            ->with('success', 'Categoría creada exitosamente.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categoria $categoria)
    {
        $categoria->load('opciones');

        return Inertia::render('admin/categorias/Edit', [
            'categoria' => $categoria,
            'breadcrumbs' => [
                ['label' => 'Admin', 'url' => route('admin.dashboard')],
                ['label' => 'Categorías', 'url' => route('admin.categorias.index')],
                ['label' => 'Editar', 'url' => null],
            ]
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categoria $categoria)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'tipo' => 'required|in:simple,multiple',
            'activo' => 'boolean',
            'opciones' => 'nullable|array',
            'opciones.*.id' => 'nullable|exists:opciones_categorias,id',
            'opciones.*.nombre' => 'required|string|max:255',
            'opciones.*.orden' => 'required|integer|min:0',
            'opciones.*.activo' => 'boolean',
        ]);

        // Actualizar la categoría
        $categoria->update([
            'nombre' => $validated['nombre'],
            'descripcion' => $validated['descripcion'] ?? null,
            'tipo' => $validated['tipo'],
            'activo' => $validated['activo'] ?? $categoria->activo,
        ]);

        // Manejar las opciones
        if (isset($validated['opciones'])) {
            $opcionesIds = [];
            
            foreach ($validated['opciones'] as $opcionData) {
                if (isset($opcionData['id'])) {
                    // Actualizar opción existente
                    $opcion = OpcionCategoria::find($opcionData['id']);
                    if ($opcion && $opcion->categoria_id === $categoria->id) {
                        $opcion->update([
                            'nombre' => $opcionData['nombre'],
                            'orden' => $opcionData['orden'],
                            'activo' => $opcionData['activo'] ?? true,
                        ]);
                        $opcionesIds[] = $opcion->id;
                    }
                } else {
                    // Crear nueva opción
                    $nuevaOpcion = OpcionCategoria::create([
                        'categoria_id' => $categoria->id,
                        'nombre' => $opcionData['nombre'],
                        'orden' => $opcionData['orden'],
                        'activo' => $opcionData['activo'] ?? true,
                    ]);
                    $opcionesIds[] = $nuevaOpcion->id;
                }
            }

            // Eliminar opciones que no están en la lista
            OpcionCategoria::where('categoria_id', $categoria->id)
                ->whereNotIn('id', $opcionesIds)
                ->delete();
        }

        return redirect()->route('admin.categorias.index')
            ->with('success', 'Categoría actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categoria $categoria)
    {
        $categoria->delete();

        return redirect()->route('admin.categorias.index')
            ->with('success', 'Categoría eliminada exitosamente.');
    }
}