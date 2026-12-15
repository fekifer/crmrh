<?php

namespace App\Http\Controllers\Seguridad;

use App\Http\Controllers\Controller;
use App\Models\Seguridad\Permisos;
use App\Models\Seguridad\TiposSesion;
use Illuminate\Http\Request;

class PermisosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $permisos = Permisos::all();
        $tipoSesiones = TiposSesion::all();
        return view('seguridad.permisos.index', compact('permisos','tipoSesiones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tipoSesiones = TiposSesion::all();
        return view('seguridad.permisos.create',compact('tipoSesiones'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Permisos::create($request->all());

        return redirect()->route('seguridad.permisos.index')->with('success', 'El permiso se registró correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Permisos $permiso)
    {
        return view('seguridad.permisos.show', ['permiso' => $permiso]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $permiso)
    {
        $permisos = Permisos::find($permiso);
        $tipoSesiones = TiposSesion::all();
        return view('seguridad.permisos.edit', compact('permisos','tipoSesiones'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,Permisos $permiso)
    {
        $permiso->update(
            $request->only([
                'name',
                'guard_name'
            ])
        );

        return redirect()
            ->route('seguridad.permisos.index')
            ->with('success', 'Rol actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permisos $permiso)
    {
        $permiso->delete();

        return redirect()
            ->route('seguridad.permisos.index')
            ->with('success', 'El permiso se eliminó correctamente.');
    }
}