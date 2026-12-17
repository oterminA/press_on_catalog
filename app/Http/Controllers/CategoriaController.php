<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index() {}

    /**
     * funcion para retornar al formulacion de creacion de la categoria
     */
    public function create()
    {
        return view('privada.admin.categoria.create');
    }

    /**
     * funcion para validar y guardar los datos de nuevas categorias
     */
    public function store(Request $request)
    {
        // $admin = auth()->user()->admin;
        // abort_unless($admin, 403);

        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion'    => 'nullable|string|max:500',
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

        Categoria::create($datos);
        // Log::info('Admin creo especialidad', ['admin_id' => auth()->id(), 'especialidad_id' => $nueva->id]);

        return redirect()->route('dashboard.admin')
            ->with('success', 'Categoría agregada correctamente.');
    }

    public function update() {}
    public function edit() {}
    public function delete() {}
    public function show() {}
}
