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
                        <h1 class="display-5 fw-bold mb-3"> <span>Hola, {{ Auth::user()->name }}!</span></h1>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="container">
                <h3>Mis diseños</h3>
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

                <div class="row g-4">
                    {{-- @forelse ($disenios as $disenio)
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                            <div class="card h-100 shadow-sm border-0">
                                @if ($disenio->imagen)
                                    <img src="{{ asset($disenio->imagen) }}" alt="{{ $disenio->nombre }}"
                                        class="card-img-top" style="height: 220px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center"
                                        style="height: 220px;">
                                        <span class="text-muted small">Sin imagen</span>
                                    </div>
                                @endif

                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title mb-1">{{ $disenio->nombre }}</h5>
                                    <p class="card-text text-muted small mb-2">{{ Str::limit($disenio->descripcion, 80) }}
                                    </p>

                                    <div class="mb-2">
                                        @foreach ($disenio->categorias as $categoria)
                                            <span class="badge bg-light text-dark border">{{ $categoria->nombre }}</span>
                                        @endforeach
                                    </div>

                                    <div class="mt-auto d-flex justify-content-between align-items-center">
                                        <span
                                            class="fs-5 fw-bold">${{ number_format($disenio->precioBase, 2, ',', '.') }}</span>
                                        @if ($disenio->es_stock)
                                            <span class="badge bg-success">En stock</span>
                                        @else
                                            <span class="badge bg-primary">Personalizadas</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <p class="text-muted text-center py-4">Todavía no hay diseños cargados en el catálogo.</p>
                        </div>
                    @endforelse --}}
                </div>

            </div>
        </section>
    </div>
@endsection
