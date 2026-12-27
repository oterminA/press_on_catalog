<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class MedidaController extends Controller
{

    public function index() {}
    public function show()
    {
        $user = auth()->user();
        $manos = $user->medidasManos;
        $pies = $user->medidasPies;

        return view('privada.cliente.medidas.show', compact('manos', 'pies'));
    }
    public function create()
    {
        return view('privada.cliente.medidas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo'        => ['required', 'in:manos,pies'],
            'izq_pulgar'  => ['nullable', 'numeric',  'max:35'],
            'izq_indice'  => ['nullable', 'numeric',  'max:35'],
            'izq_corazon' => ['nullable', 'numeric',  'max:35'],
            'izq_anular'  => ['nullable', 'numeric',  'max:35'],
            'izq_menique' => ['nullable', 'numeric', 'max:35'],
            'der_pulgar'  => ['nullable', 'numeric', 'max:35'],
            'der_indice'  => ['nullable', 'numeric', 'max:35'],
            'der_corazon' => ['nullable', 'numeric', 'max:35'],
            'der_anular'  => ['nullable', 'numeric', 'max:35'],
            'der_menique' => ['nullable', 'numeric', 'max:35'],
        ]);

        auth()->user()->medidas()->updateOrCreate(
            ['user_id' => auth()->id(), 'tipo' => $validated['tipo']],
            $validated
        );

        return redirect()->route('panel.cliente')
            ->with('success', 'Tus medidas de ' . $validated['tipo'] . ' se guardaron correctamente.');
    }


    public function edit(Request $request)
    {
        $user = auth()->user();
        $manos = $user->medidasManos;
        $pies = $user->medidasPies;

        return view('medidas.edit', compact('manos', 'pies'));
    }

    public function update() {}
    public function delete() {}
}
