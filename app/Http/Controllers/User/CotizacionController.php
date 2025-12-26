<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cotizacion;
use App\Models\DetalleCotizacion;
use App\Models\Producto;
use App\Models\Foto;
use App\Models\OpcionCategoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class CotizacionController extends Controller
{
    /* ======================================================
     * INDEX
     * ====================================================== */
    public function index(Request $request)
    {
        $query = Cotizacion::query()
            ->where('usuario_id', Auth::id())
            ->with('detalles.producto')
            ->withCount('detalles');

        /* =========================
     * FILTRO: CLIENTE (NOMBRE)
     * ========================= */
        if ($request->filled('cliente')) {
            $query->where('nombre_cliente', 'ILIKE', '%' . $request->cliente . '%');
            // 👉 si usas MySQL cambia ILIKE por LIKE
        }

        /* =========================
     * FILTRO: MES (YYYY-MM)
     * ========================= */
        if ($request->filled('mes')) {
            [$year, $month] = explode('-', $request->mes);

            $query->whereYear('created_at', $year)
                ->whereMonth('created_at', $month);
        }

        /* =========================
     * FILTRO: ESTADO
     * ========================= */
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        /* =========================
     * FILTRO: FECHA INICIO
     * ========================= */
        if ($request->filled('fecha_inicio')) {
            $query->whereDate('created_at', '>=', $request->fecha_inicio);
        }

        /* =========================
     * FILTRO: FECHA FIN
     * ========================= */
        if ($request->filled('fecha_fin')) {
            $query->whereDate('created_at', '<=', $request->fecha_fin);
        }

        $cotizaciones = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('user/cotizaciones/Index', [
            'cotizaciones' => $cotizaciones,
            'filters' => $request->only([
                'cliente',
                'mes',
                'estado',
                'fecha_inicio',
                'fecha_fin',
            ]),
        ]);
    }



    /* ======================================================
     * CREATE
     * ====================================================== */
    public function create()
    {
        $productos = Producto::with([
            'categorias' => fn($q) => $q->orderBy('orden'),
            'opcionesCategoria' => fn($q) => $q->where('activo', true),
            'opcionesCategoria.categoria',
        ])
            ->where('activo', true)
            ->get();

        return Inertia::render('user/cotizaciones/Create', [
            'productos' => $productos,
        ]);
    }

    /* ======================================================
     * STORE
     * ====================================================== */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_cliente' => 'required|string|max:255',
            'telefono_cliente' => 'nullable|string|max:50',
            'correo_cliente' => 'nullable|email|max:255',
            'direccion_cliente' => 'nullable|string|max:500',
            'observaciones_generales' => 'nullable|string',

            'detalles' => 'required|array|min:1',
            'detalles.*.producto_id' => 'required|exists:productos,id',
            'detalles.*.cantidad' => 'required|integer|min:1',
            'detalles.*.medidas' => 'nullable|array',
            'detalles.*.ubicacion' => 'nullable|string|max:255',
            'detalles.*.opciones' => 'nullable|array',
            'detalles.*.observaciones' => 'nullable|string',
            'detalles.*.fotos' => 'nullable|array',
            'detalles.*.fotos.*' => 'image|max:4096',
        ]);

        DB::transaction(function () use ($validated, $request) {

            $cotizacion = Cotizacion::create([
                'usuario_id' => Auth::id(),
                'nombre_cliente' => $validated['nombre_cliente'],
                'telefono_cliente' => $validated['telefono_cliente'] ?? null,
                'correo_cliente' => $validated['correo_cliente'] ?? null,
                'direccion_cliente' => $validated['direccion_cliente'] ?? null,
                'observaciones_generales' => $validated['observaciones_generales'] ?? null,
                'estado' => 'pendiente', // Estado inicial
            ]);

            foreach ($validated['detalles'] as $index => $detalleData) {

                $detalle = DetalleCotizacion::create([
                    'cotizacion_id' => $cotizacion->id,
                    'producto_id' => $detalleData['producto_id'],
                    'cantidad' => $detalleData['cantidad'],
                    'medidas' => $detalleData['medidas'] ?? null,
                    'ubicacion' => $detalleData['ubicacion'] ?? null,
                    'opciones_seleccionadas' => $detalleData['opciones'] ?? null,
                    'observaciones' => $detalleData['observaciones'] ?? null,
                ]);

                // 📸 Guardar fotos en tabla fotos
                if ($request->hasFile("detalles.$index.fotos")) {
                    foreach ($request->file("detalles.$index.fotos") as $foto) {
                        $ruta = $foto->store(
                            "cotizaciones/{$cotizacion->id}",
                            'public'
                        );

                        Foto::create([
                            'detalle_cotizacion_id' => $detalle->id,
                            'cotizacion_id' => $cotizacion->id,
                            'ruta' => $ruta,
                            'tipo' => 'detalle',
                        ]);
                    }
                }
            }
        });

        return redirect()
            ->route('cotizaciones.index')
            ->with('success', 'Cotización creada correctamente.');
    }

    /* ======================================================
     * SHOW
     * ====================================================== */
    public function show($id)
    {
        $cotizacion = Cotizacion::with([
            'detalles.producto',
            'detalles.fotos', // 📸
        ])->findOrFail($id);

        $cotizacion->detalles->transform(function ($detalle) {

            $resultado = [];
            $opcionesGuardadas = $detalle->opciones_seleccionadas;

            if (is_array($opcionesGuardadas)) {
                foreach ($opcionesGuardadas as $categoriaId => $valor) {

                    if (is_array($valor)) {
                        $opciones = OpcionCategoria::whereIn('id', $valor)->get();
                        foreach ($opciones as $op) {
                            $resultado[$op->categoria->nombre][] = $op->nombre;
                        }
                    } elseif ($valor) {
                        $op = OpcionCategoria::find($valor);
                        if ($op) {
                            $resultado[$op->categoria->nombre] = $op->nombre;
                        }
                    }
                }
            }

            foreach ($resultado as $k => $v) {
                if (is_array($v)) {
                    $resultado[$k] = implode(', ', $v);
                }
            }

            $detalle->opciones_seleccionadas = $resultado;

            return $detalle;
        });

        return Inertia::render('user/cotizaciones/Show', [
            'cotizacion' => $cotizacion,
        ]);
    }



    /* ======================================================
     * EDIT
     * ====================================================== */
    public function edit(Cotizacion $cotizacion)
    {
        abort_if($cotizacion->usuario_id !== Auth::id(), 403);

        // 🔧 CARGAR LAS FOTOS DE LA RELACIÓN
        $cotizacion->load([
            'detalles.producto.categorias.opciones',
            'detalles.producto.opcionesCategoria',
            'detalles.fotos' // ← ESTO ES LO QUE FALTABA
        ]);

        // 📸 Transformar detalles para incluir las rutas de las imágenes
        $cotizacion->detalles->transform(function ($detalle) {
            // Convertir la colección de fotos a un array de rutas
            $detalle->imagenes_existentes = $detalle->fotos->map(function ($foto) {
                return $foto->ruta;
            })->toArray();

            return $detalle;
        });

        $productos = Producto::with([
            'categorias' => fn($q) => $q->orderBy('orden'),
            'opcionesCategoria' => fn($q) => $q->where('activo', true),
            'opcionesCategoria.categoria',
        ])
            ->where('activo', true)
            ->get();

        return Inertia::render('user/cotizaciones/Edit', [
            'cotizacion' => $cotizacion,
            'productos' => $productos,
        ]);
    }

    /* ======================================================
     * UPDATE
     * ====================================================== */
    public function update(Request $request, Cotizacion $cotizacion)
    {
        abort_if($cotizacion->usuario_id !== Auth::id(), 403);

        $validated = $request->validate([
            'nombre_cliente' => 'required|string|max:255',
            'telefono_cliente' => 'nullable|string|max:50',
            'correo_cliente' => 'nullable|email|max:255',
            'direccion_cliente' => 'nullable|string|max:500',
            'observaciones_generales' => 'nullable|string',

            'detalles' => 'required|array|min:1',
            'detalles.*.id' => 'nullable|exists:detalles_cotizacion,id',
            'detalles.*.producto_id' => 'required|exists:productos,id',
            'detalles.*.cantidad' => 'required|integer|min:1',
            'detalles.*.medidas' => 'nullable|array',
            'detalles.*.ubicacion' => 'nullable|string|max:255',
            'detalles.*.opciones' => 'nullable|array',
            'detalles.*.observaciones' => 'nullable|string',
            'detalles.*.fotos' => 'nullable|array',
            'detalles.*.fotos.*' => 'image|max:4096',
            'detalles.*.imagenes_existentes' => 'nullable|array',
        ]);

        DB::transaction(function () use ($validated, $request, $cotizacion) {

            // Actualizar cotización
            $cotizacion->update([
                'nombre_cliente' => $validated['nombre_cliente'],
                'telefono_cliente' => $validated['telefono_cliente'] ?? null,
                'correo_cliente' => $validated['correo_cliente'] ?? null,
                'direccion_cliente' => $validated['direccion_cliente'] ?? null,
                'observaciones_generales' => $validated['observaciones_generales'] ?? null,
            ]);

            // IDs de detalles que se mantienen
            $detallesIdsActuales = collect($validated['detalles'])
                ->pluck('id')
                ->filter()
                ->toArray();

            // Eliminar detalles que ya no están
            $detallesAEliminar = $cotizacion->detalles()
                ->whereNotIn('id', $detallesIdsActuales)
                ->get();

            foreach ($detallesAEliminar as $detalle) {
                // 📸 Eliminar fotos de la tabla fotos y del storage
                foreach ($detalle->fotos as $foto) {
                    Storage::disk('public')->delete($foto->ruta);
                    $foto->delete();
                }
                $detalle->delete();
            }

            // Actualizar o crear detalles
            foreach ($validated['detalles'] as $index => $detalleData) {

                if (!empty($detalleData['id'])) {
                    // ACTUALIZAR EXISTENTE
                    $detalle = DetalleCotizacion::findOrFail($detalleData['id']);

                    $detalle->update([
                        'producto_id' => $detalleData['producto_id'],
                        'cantidad' => $detalleData['cantidad'],
                        'medidas' => $detalleData['medidas'] ?? null,
                        'ubicacion' => $detalleData['ubicacion'] ?? null,
                        'opciones_seleccionadas' => $detalleData['opciones'] ?? null,
                        'observaciones' => $detalleData['observaciones'] ?? null,
                    ]);

                    // 📸 MANEJAR FOTOS EXISTENTES
                    $imagenesExistentes = $detalleData['imagenes_existentes'] ?? [];

                    // Obtener todas las fotos actuales del detalle
                    $fotosActuales = $detalle->fotos;

                    // Eliminar fotos que ya no están en imagenes_existentes
                    foreach ($fotosActuales as $foto) {
                        if (!in_array($foto->ruta, $imagenesExistentes)) {
                            Storage::disk('public')->delete($foto->ruta);
                            $foto->delete();
                        }
                    }
                } else {
                    // CREAR NUEVO
                    $detalle = DetalleCotizacion::create([
                        'cotizacion_id' => $cotizacion->id,
                        'producto_id' => $detalleData['producto_id'],
                        'cantidad' => $detalleData['cantidad'],
                        'medidas' => $detalleData['medidas'] ?? null,
                        'ubicacion' => $detalleData['ubicacion'] ?? null,
                        'opciones_seleccionadas' => $detalleData['opciones'] ?? null,
                        'observaciones' => $detalleData['observaciones'] ?? null,
                    ]);
                }

                // 📸 GUARDAR NUEVAS FOTOS
                if ($request->hasFile("detalles.$index.fotos")) {
                    foreach ($request->file("detalles.$index.fotos") as $foto) {
                        $ruta = $foto->store(
                            "cotizaciones/{$cotizacion->id}",
                            'public'
                        );

                        Foto::create([
                            'detalle_cotizacion_id' => $detalle->id,
                            'cotizacion_id' => $cotizacion->id,
                            'ruta' => $ruta,
                            'tipo' => 'detalle',
                        ]);
                    }
                }
            }
        });

        return redirect()
            ->route('cotizaciones.index')
            ->with('success', 'Cotización actualizada correctamente.');
    }

    /* ======================================================
     * CAMBIAR ESTADO
     * ====================================================== */
    public function cambiarEstado(Request $request, Cotizacion $cotizacion)
    {
        abort_if($cotizacion->usuario_id !== Auth::id(), 403);

        $validated = $request->validate([
            'estado' => 'required|in:pendiente,terminada,nunca_se_hizo',
        ]);

        $cotizacion->update(['estado' => $validated['estado']]);

        return redirect()
            ->back()
            ->with('success', 'Estado actualizado correctamente.');
    }

    /* ======================================================
     * DESTROY
     * ====================================================== */
    public function destroy(Cotizacion $cotizacion)
    {
        abort_if($cotizacion->usuario_id !== Auth::id(), 403);

        foreach ($cotizacion->detalles as $detalle) {
            if ($detalle->imagenes) {
                foreach ($detalle->imagenes as $img) {
                    Storage::disk('public')->delete($img);
                }
            }
        }

        $cotizacion->delete();

        return redirect()
            ->route('cotizaciones.index')
            ->with('success', 'Cotización eliminada correctamente.');
    }
}
