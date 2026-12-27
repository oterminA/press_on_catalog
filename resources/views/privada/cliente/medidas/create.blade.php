@extends('layout.app')

@section('content')
    <div class="container py-5">
        <h1 class="mb-2">Cargar mis medidas</h1>
        <p class="text-muted mb-4">Ingresá el ancho de cada uña en milímetros (mm).</p>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php
            $dedos = [
                'pulgar'  => 'Pulgar',
                'indice'  => 'Índice',
                'corazon' => 'Mayor',
                'anular'  => 'Anular',
                'menique' => 'Meñique',
            ];
        @endphp

        <form action="{{ route('store.medidas') }}" method="POST" class="card p-4 shadow-sm">
            @csrf

            <div class="mb-4">
                <label for="tipo" class="form-label fw-bold">¿Qué medidas vas a cargar?</label>
                <select name="tipo" id="tipo" class="form-select" required>
                    <option value="manos" {{ old('tipo') === 'manos' ? 'selected' : '' }}>Manos</option>
                    <option value="pies" {{ old('tipo') === 'pies' ? 'selected' : '' }}>Pies</option>
                </select>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <h4 class="h6 fw-bold mb-3">Derecha / Derecho</h4>
                    @foreach ($dedos as $campo => $label)
                        <div class="mb-2">
                            <label class="form-label mb-1">{{ $label }} (mm)</label>
                            <input type="number" name="der_{{ $campo }}" step="0.1" min="5" max="35"
                                class="form-control" value="{{ old('der_' . $campo) }}">
                        </div>
                    @endforeach
                </div>

                <div class="col-md-6">
                    <h4 class="h6 fw-bold mb-3">Izquierda / Izquierdo</h4>
                    @foreach ($dedos as $campo => $label)
                        <div class="mb-2">
                            <label class="form-label mb-1">{{ $label }} (mm)</label>
                            <input type="number" name="izq_{{ $campo }}" step="0.1" min="5" max="35"
                                class="form-control" value="{{ old('izq_' . $campo) }}">
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-dark">Guardar medidas</button>
            </div>
        </form>
    </div>
@endsection
