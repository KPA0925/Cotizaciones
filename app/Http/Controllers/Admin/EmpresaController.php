<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Empresa;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;

class EmpresaController extends Controller
{
    public function index()
    {
        $empresas = Empresa::latest()->paginate(10);

        return Inertia::render('admin/empresas/Index', [
            'empresas' => $empresas,
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['label' => 'Empresas', 'url' => null],
            ]
        ]);
    }

    public function create()
    {
        return Inertia::render('admin/empresas/Create', [
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['label' => 'Empresas', 'url' => route('admin.empresas.index')],
                ['label' => 'Crear', 'url' => null],
            ]
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo_principal' => 'nullable|string|max:255',
            'titulo_principal2' => 'nullable|string|max:255',
            'titulo_principal3' => 'nullable|string|max:255',
            'titulo_principal4' => 'nullable|string|max:255',
            'titulo_principal5' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string|max:255',
            'descripcion2' => 'nullable|string|max:255',
            'descripcion3' => 'nullable|string|max:255',
            'descripcion4' => 'nullable|string|max:255',
            'descripcion5' => 'nullable|string|max:255',
            'nit_empresa' => 'nullable|string|max:255',
            'numero_empresa' => 'nullable|string|max:255',
            'correo_empresa' => 'nullable|email|max:255',
            'logo_empresa' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'pagina_web' => 'nullable|url|max:255',
            'instagram_empresa' => 'nullable|string|max:255',
            'facebook_empresa' => 'nullable|string|max:255',
            'tiktok_empresa' => 'nullable|string|max:255',
            'representante_1' => 'nullable|string|max:255',
            'representante_2' => 'nullable|string|max:255',
            'representante_3' => 'nullable|string|max:255',
            'representante_4' => 'nullable|string|max:255',
            'representante_5' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('logo_empresa')) {
            $validated['logo_empresa'] = $request->file('logo_empresa')->store('logos', 'public');
        }

        Empresa::create($validated);

        return redirect()->route('admin.empresas.index')
            ->with('success', 'Empresa creada exitosamente');
    }

    public function edit(Empresa $empresa)
    {
        return Inertia::render('admin/empresas/Edit', [
            'empresa' => $empresa,
            'breadcrumbs' => [
                ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
                ['label' => 'Empresas', 'url' => route('admin.empresas.index')],
                ['label' => 'Editar', 'url' => null],
            ]
        ]);
    }

    public function update(Request $request, Empresa $empresa)
    {
        $request->validate([
            'titulo_principal'   => 'nullable|string|max:255',
            'titulo_principal2'  => 'nullable|string|max:255',
            'titulo_principal3'  => 'nullable|string|max:255',
            'titulo_principal4'  => 'nullable|string|max:255',
            'titulo_principal5'  => 'nullable|string|max:255',

            'descripcion'        => 'nullable|string',
            'descripcion2'       => 'nullable|string',
            'descripcion3'       => 'nullable|string',
            'descripcion4'       => 'nullable|string',
            'descripcion5'       => 'nullable|string',

            'nit_empresa'        => 'nullable|string|max:255',
            'numero_empresa'     => 'nullable|string|max:255',
            'correo_empresa'     => 'nullable|email|max:255',

            'logo_empresa'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',

            'pagina_web'         => 'nullable|url|max:255',
            'instagram_empresa'  => 'nullable|string|max:255',
            'facebook_empresa'   => 'nullable|string|max:255',
            'tiktok_empresa'     => 'nullable|string|max:255',

            'representante_1'    => 'nullable|string|max:255',
            'representante_2'    => 'nullable|string|max:255',
            'representante_3'    => 'nullable|string|max:255',
            'representante_4'    => 'nullable|string|max:255',
            'representante_5'    => 'nullable|string|max:255',
        ]);

        /* ============================
     * ACTUALIZAR TEXTO
     * ============================ */
        $empresa->update(
            $request->except('logo_empresa')
        );

        /* ============================
     * LOGO
     * ============================ */
        if ($request->hasFile('logo_empresa')) {
            if ($empresa->logo_empresa) {
                Storage::disk('public')->delete($empresa->logo_empresa);
            }

            $empresa->update([
                'logo_empresa' => $request->file('logo_empresa')
                    ->store('logos', 'public'),
            ]);
        }

        return redirect()->route('admin.empresas.index')
            ->with('success', 'Empresa actualizada exitosamente.');
    }


    public function destroy(Empresa $empresa)
    {
        // Eliminar el logo si existe
        if ($empresa->logo_empresa) {
            Storage::disk('public')->delete($empresa->logo_empresa);
        }

        $empresa->delete();

        return redirect()->route('admin.empresas.index')
            ->with('success', 'Empresa eliminada exitosamente');
    }
}
