<?php

namespace App\Http\Controllers;

use App\Models\Disenio;
use App\Models\Categoria;
use App\Models\Forma;
use App\Models\Largo;
use App\Models\Talle;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class DisenioController extends Controller
{
public function index()
{
    $disenios = Disenio::with(['largo', 'forma', 'talle', 'categorias'])->get();

    return view('privada.admin.dashboardAdmin', compact('disenios'));
}

public function catalogo()
{
    $disenios = Disenio::with(['largo', 'forma', 'talle', 'categorias'])->get();

    return view('publica.catalogo', compact('disenios')); 
}


    /**
     * funcion para retornar al formulacion de creacion del disenio
     */
    public function create()
    {
        $categorias = Categoria::select('id', 'nombre')->orderBy('nombre')->get();
        $talles = Talle::select('id', 'nombre')->orderBy('nombre')->get();
        $formas = Forma::select('id', 'nombre')->orderBy('nombre')->get();
        $largos = Largo::select('id', 'centimetros')->orderBy('centimetros')->get();

        return view('privada.admin.disenio.create', compact('categorias', 'talles', 'formas', 'largos'));
    }

    /**
     * funcion para validar y guardar los datos de nuevas disenios
     */
    public function store(Request $request)
    {
        $esStock = $request->boolean('esStock');

        $datos = $request->validate([
            'nombre'           => 'required|string|max:100',
            'descripcion'      => 'required|string|max:500',
            'categoria'      => 'required|string|max:500',
            'imagen'           => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'precioBase'       => 'required|numeric|min:0.01|max:999999.99|decimal:0,2',
            'stock_disponible' => 'nullable|integer|min:1',
            'forma_id'         => 'nullable|exists:formas,id',
            'largo_id'         => 'nullable|exists:largos,id',
            'talle_id'         => 'nullable|exists:talles,id',
        ]);

        $disenio = Disenio::withTrashed()
            ->where('nombre', $datos['nombre'])
            ->first();

        if ($disenio) {
            if ($disenio->trashed()) {
                return redirect()->back()
                    ->withInput()
                    ->with('warning', 'Este diseño ya existe pero está inactivo. Podés reactivarlo desde el listado.');
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Ya existe un diseño con ese nombre.');
        }

        $rutaImagen = null;
        if ($request->hasFile('imagen')) {
            File::ensureDirectoryExists(public_path('imagenes'));
            $archivo = $request->file('imagen');
            $nombre = Str::uuid() . '.' . $archivo->extension();
            $archivo->move(public_path('imagenes'), $nombre);
            $rutaImagen = 'imagenes/' . $nombre;
        }

        $datos['esStock'] = $esStock;
        unset($datos['esStock']);
        if (!$esStock) {
            $datos['stock_disponible'] = null;
            $datos['forma_id'] = null;
            $datos['largo_id'] = null;
            $datos['talle_id'] = null;
        }

        $datos['imagen'] = $rutaImagen;

        try {
            $disenio = Disenio::create($datos);
        } catch (\Throwable $e) {
            if ($rutaImagen) {
                File::delete(public_path($rutaImagen));
            }
            throw $e;
        }

        return redirect()->route('dashboard.admin')
            ->with('success', 'Diseño agregado correctamente.');
    }

    public function update() {}
    public function edit() {}
    public function delete() {}
    public function show() {}
}
