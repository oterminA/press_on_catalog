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
                        <h1 class="display-5 fw-bold mb-3">  <span>Hola, {{ Auth::user()->name }}!</span></h1>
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


                <p><a href="{{ route('create.disenio') }}"
                        class="theme-primary underline-offset-2 underline-opacity-20 hover:underline-opacity-100">Agregar
                        set</a></p>
                <p><a href="{{ route('create.categoria') }}"
                        class="theme-primary underline-offset-2 underline-opacity-20 hover:underline-opacity-100">Agregar
                        categoria</a></p>


                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Descripcion</th>
                                        <th>Precio base</th>
                                        <th>Imagen</th>
                                        <th>Tipo producto</th>
                                        <th>Categoria</th>
                                        <th>Stock</th>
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
                                                    <img src="{{ asset($disenio->imagen) }}" alt="{{ $disenio->nombre }}"
                                                        class="rounded"
                                                        style="width: 55px; height: 55px; object-fit: cover;">
                                                @else
                                                    <span class="text-muted small">Sin imagen</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($disenio->es_stock)
                                                    <span class="badge bg-success">En stock</span>
                                                @else
                                                    <span class="badge bg-primary">Personalizada</span>
                                                @endif
                                            </td>
                                            <td>
                                                @forelse ($disenio->categorias as $categoria)
                                                    <span>{{ $categoria->nombre }}</span>
                                                @empty
                                                    -
                                                @endforelse
                                            </td>
                                            <td>
                                                @if (!$disenio->es_stock || is_null($disenio->stock_disponible))
                                                    <span class="text-muted">-</span>
                                                @elseif ($disenio->stock_disponible < 5)
                                                    <span class="text-danger">{{ $disenio->stock_disponible }}</span>
                                                @else
                                                    <span>{{ $disenio->stock_disponible }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $disenio->largo?->centimetros ?? '-' }}</td>
                                            <td>{{ $disenio->forma?->nombre ?? '-' }}</td>
                                            <td>{{ $disenio->talle?->nombre ?? '-' }}</td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('edit.disenio', $disenio->id) }}"
                                                        class="btn btn-sm btn-outline-secondary">Editar</a>

                                                    @if ($disenio->trashed())
                                                        <form action="{{ route('activate.disenio', $disenio->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit"
                                                                class="btn btn-sm btn-outline-success">Activar</button>
                                                        </form>
                                                    @else
                                                        <form action="{{ route('delete.disenio', $disenio->id) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('¿Desactivar este set?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit"
                                                                class="btn btn-sm btn-outline-danger">Desactivar</button>
                                                        </form>
                                                    @endif



                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="12" class="text-center text-muted py-4">
                                                Todavía no hay sets cargados en el catálogo.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
