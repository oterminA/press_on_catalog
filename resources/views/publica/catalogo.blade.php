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
                    <h1 class="display-5 fw-bold mb-3">Bienvenidos a {{ config('app.name') }}</h1>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="container">
            <h3>Diseños</h3>
            <!-- acá tiene que haber un foreach que loopee sobre los diseños cargados en la bd -->
                    @forelse ($disenios as $disenio)

            <div class="card" style="width: 18rem;">
                <div class="card-body">

                    @if ($disenio->imagen)
                    <img src="{{ asset($disenio->imagen) }}" alt="{{ $disenio->nombre }}" class="rounded" style="width: 55px; height: 55px; object-fit: cover;">
                    @else
                    <span class="text-muted small">Sin imagen</span>
                    @endif
                    <h5 class="mt-2 mb-0">{{ $disenio->nombre }}</h5>
                    <p class="card-text fg-2">{{ $disenio->descripcion }}</p>
                    <p class=".fs-lg">${{ $disenio->precioBase }}</p>
                    <span class="chip">{{ $disenio->categoria }}</span>


                </div>
            </div>
                    @endforeach

        </div>
    </section>

</div>
@endsection