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
    /**
     * función que ve el admin
     */
    public function index()
    {
        $disenios = Disenio::withTrashed()
            ->with(['largo', 'forma', 'talle', 'categorias'])
            ->get();

        return view('privada.admin.dashboardAdmin', compact('disenios'));
    }

    /**
     * función que ve el usuario no autenticado
     */
    public function catalogo()
    {
        $disenios = Disenio::with(['largo', 'forma', 'talle', 'categorias'])->get();

        return view('publica.catalogo', compact('disenios'));
    }

    /**
     * función que ve el usuario no autenticado
     */
    public function panel()
    {
        return view('privada.cliente.panelCliente');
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
        $datos = $request->validate([
            'nombre'           => 'required|string|max:100',
            'descripcion'      => 'required|string|max:500',
            'categoria_id'     => 'required|exists:categorias,id',
            'imagen'           => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'precioBase'       => 'required|numeric|min:0.01|max:999999.99|decimal:0,2',
            'es_stock'     => 'required|boolean',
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

        if (!$datos['es_stock']) {
            $datos['stock_disponible'] = null;
            $datos['forma_id'] = null;
            $datos['largo_id'] = null;
            $datos['talle_id'] = null;
        }

        $datos['imagen'] = $rutaImagen;

        try {
            $disenio = Disenio::create($datos);
            $disenio->categorias()->attach($datos['categoria_id']); // tabla pivote
        } catch (\Throwable $e) {
            if ($rutaImagen) {
                File::delete(public_path($rutaImagen));
            }
            throw $e;
        }

        return redirect()->route('dashboard.admin')
            ->with('success', 'Diseño agregado correctamente.');
    }

    public function update(Request $request, $id)
    {
        $disenio = Disenio::withTrashed()->findOrFail($id);

        $datos = $request->validate([
            'nombre'           => 'required|string|max:100',
            'descripcion'      => 'required|string|max:500',
            'categoria_id'     => 'required|exists:categorias,id',
            'imagen'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'precioBase'       => 'required|numeric|min:0.01|max:999999.99|decimal:0,2',
            'es_stock'         => 'required|boolean',
            'stock_disponible' => 'nullable|integer|min:1',
            'forma_id'         => 'nullable|exists:formas,id',
            'largo_id'         => 'nullable|exists:largos,id',
            'talle_id'         => 'nullable|exists:talles,id',
        ]);

        $duplicado = Disenio::withTrashed()
            ->where('nombre', $datos['nombre'])
            ->where('id', '!=', $disenio->id)
            ->first();

        if ($duplicado) {
            if ($duplicado->trashed()) {
                return redirect()->back()
                    ->withInput()
                    ->with('warning', 'Ya existe otro diseño con ese nombre pero está inactivo. Podés reactivarlo desde el listado.');
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Ya existe otro diseño con ese nombre.');
        }

        $rutaAnterior = $disenio->imagen;
        $rutaNueva = null;

        if ($request->hasFile('imagen')) {
            File::ensureDirectoryExists(public_path('imagenes'));
            $archivo = $request->file('imagen');
            $nombre = Str::uuid() . '.' . $archivo->extension();
            $archivo->move(public_path('imagenes'), $nombre);
            $rutaNueva = 'imagenes/' . $nombre;
            $datos['imagen'] = $rutaNueva;
        }

        if (!$datos['es_stock']) {
            $datos['stock_disponible'] = null;
            $datos['forma_id'] = null;
            $datos['largo_id'] = null;
            $datos['talle_id'] = null;
        }

        try {
            $disenio->update($datos);
            $disenio->categorias()->sync([$datos['categoria_id']]);
        } catch (\Throwable $e) {
            if ($rutaNueva) {
                File::delete(public_path($rutaNueva));
            }
            throw $e;
        }

        if ($rutaNueva && $rutaAnterior && str_starts_with($rutaAnterior, 'imagenes/')) {
            File::delete(public_path($rutaAnterior));
        }

        return redirect()->route('dashboard.admin')
            ->with('success', 'Diseño modificado correctamente.');
    }


    public function edit($id)
    {
        $disenio = Disenio::withTrashed()
            ->with(['categorias'])
            ->findOrFail($id);
        $categorias = Categoria::select('id', 'nombre')->orderBy('nombre')->get();
        $talles = Talle::select('id', 'nombre')->orderBy('nombre')->get();
        $formas = Forma::select('id', 'nombre')->orderBy('nombre')->get();
        $largos = Largo::select('id', 'centimetros')->orderBy('centimetros')->get();

        return view('privada.admin.disenio.edit', compact('disenio', 'categorias', 'talles', 'formas', 'largos'));
    }


    public function delete($id)
    {
        $especialidad = Disenio::findOrFail($id);
        // realiza el borrado logico
        $especialidad->delete();
        // Log::info('Admin desactivo especialidad', ['admin_id' => auth()->id(), 'especialidad_id' => $especialidad->id]);

        return redirect()->route('dashboard.admin')
            ->with('success', 'Diseño desactivado correctamente.');
    }

    public function activate($id)
    {
        $elemento = Disenio::withTrashed()->find($id);

        if ($elemento) {
            $elemento->restore();
        }
        return redirect()->route('dashboard.admin')
            ->with('success', 'Diseño activado correctamente.');
    }
}
