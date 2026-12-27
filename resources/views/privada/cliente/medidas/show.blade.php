@extends('layout.app')

@section('content')
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Mis medidas</h1>
                <p class="text-muted mb-0">Valores registrados en milímetros (mm).</p>
            </div>
            <a href="{{ route('create.medidas') }}" class="btn btn-dark">
                Cargar / Actualizar medidas
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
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

        <div class="row g-4">
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-3">Manos</h2>

                        @if ($manos)
                            <div class="table-responsive">
                                <table class="table table-sm table-striped align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Dedo</th>
                                            <th class="text-center">Derecha</th>
                                            <th class="text-center">Izquierda</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($dedos as $campo => $label)
                                            <tr>
                                                <td class="fw-medium">{{ $label }}</td>
                                                <td class="text-center">
                                                    {{ $manos->{'der_' . $campo} !== null ? $manos->{'der_' . $campo} . ' mm' : '-' }}
                                                </td>
                                                <td class="text-center">
                                                    {{ $manos->{'izq_' . $campo} !== null ? $manos->{'izq_' . $campo} . ' mm' : '-' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted mb-0">Todavía no cargaste las medidas de tus manos.</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4">
                        <h2 class="h5 fw-bold mb-3">Pies</h2>

                        @if ($pies)
                            <div class="table-responsive">
                                <table class="table table-sm table-striped align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Dedo</th>
                                            <th class="text-center">Derecho</th>
                                            <th class="text-center">Izquierdo</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($dedos as $campo => $label)
                                            <tr>
                                                <td class="fw-medium">{{ $label }}</td>
                                                <td class="text-center">
                                                    {{ $pies->{'der_' . $campo} !== null ? $pies->{'der_' . $campo} . ' mm' : '-' }}
                                                </td>
                                                <td class="text-center">
                                                    {{ $pies->{'izq_' . $campo} !== null ? $pies->{'izq_' . $campo} . ' mm' : '-' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted mb-0">Todavía no cargaste las medidas de tus pies.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
