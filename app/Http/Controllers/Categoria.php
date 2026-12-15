<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class Categoria extends Controller
{
    public function index() {}
    public function create()
    {
        return view('privada.admin.categoria.create');
    }
    public function store(Request $request)
    {
        // $admin = auth()->user()->admin;
        // abort_unless($admin, 403);

        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion'    => 'nullable|text|max:500',
        ]);

        $categoria = Categoria::withTrashed()
            ->where('nombre', $datos['nombre'])
            ->first();

        if ($categoria) {
            if ($categoria->trashed()) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Esta categoria ya existe pero esta inactiva. Podes reactivarla desde el listado.');
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Ya existe una categoria con ese nombre.');
        }

        $nueva = Categoria::create($datos);
        // Log::info('Admin creo especialidad', ['admin_id' => auth()->id(), 'especialidad_id' => $nueva->id]);

        return redirect()->route('admin.dashboardAdmin')
            ->with('success', 'Especialidad agregada correctamente.');
    }

    public function update() {}
    public function edit() {}
    public function delete() {}
    public function show() {}
}
