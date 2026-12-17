@extends('layout.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
@endpush

@section('content')
<div class="landing">
    <section class="landing-hero py-5">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-5">
                    <h1 class="display-5 fw-bold mb-3">Bienvenido ADMIN</h1>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <h3>Dashboard</h3>
            <!-- acá tiene que haber un foreach que loopee sobre los diseños cargados en la bd -->

            <!-- mensajes flash de sesion -->
            @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
            @endif

            @if (session('warning'))
            <div class="alert alert-warning">
                {{ session('warning') }}
            </div>
            @endif

            @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
            @endif


            <p><a href="{{route('create.disenio')}}" class="theme-primary underline-offset-2 underline-opacity-20 hover:underline-opacity-100">Agregar set</a></p>
            <p><a href="{{route('create.categoria')}}" class="theme-primary underline-offset-2 underline-opacity-20 hover:underline-opacity-100">Agregar categoria</a></p>


            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead >
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Descripcion</th>
                                    <th>Precio base</th>
                                    <th>Imagen</th>
                                    <th>Stock</th>
                                    <th>Categoria</th>
                                    <th>Cant. disponible</th>
                                    <th>Largo</th>
                                    <th>Forma</th>
                                    <th>Talle</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($disenios as $disenio)
                                <tr>
                                    <td>{{ $disenio->id }}</td>
                                    <td class="fw-semibold">{{ $disenio->nombre }}</td>
                                    <td>{{ Str::limit($disenio->descripcion, 40) ?? '-' }}</td>
                                    <td>${{ number_format($disenio->precioBase, 2, ',', '.') }}</td>
                                    <td>
                                        @if ($disenio->imagen)
                                        <img src="{{ asset($disenio->imagen) }}" alt="{{ $disenio->nombre }}" class="rounded" style="width: 55px; height: 55px; object-fit: cover;">
                                        @else
                                        <span class="text-muted small">Sin imagen</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($disenio->es_stock)
                                        <span class="badge bg-success">En stock</span>
                                        @else
                                        <span class="badge bg-secondary">Personalizada</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $disenio->categoria ?? '-' }}
                                    </td>
                                    <td>{{ $disenio->es_stock ? $disenio->stock_disponible : '-' }}</td>
                                    <td>{{ $disenio->largo?->centimetros ?? '-' }}</td>
                                    <td>{{ $disenio->forma?->nombre ?? '-' }}</td>
                                    <td>{{ $disenio->talle?->nombre ?? '-' }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="#" class="btn btn-sm btn-outline-primary">Editar</a>
                                            <form action="#" method="POST" onsubmit="return confirm('¿Eliminar este set?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="11" class="text-center text-muted py-4">
                                        Todavía no hay sets cargados en el catálogo.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

    </section>
</div>
@endsection