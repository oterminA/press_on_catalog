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
            <div class="card" style="width: 18rem;">
                <div class="card-body">
                    <img src="#" class="card-img" alt="Imagen diseño">
                    <h5 class="mt-2 mb-0">Nombre</h5>
                    <p class="card-text fg-2">Descripcion</p>
                    <p class=".fs-lg">$10.000</p>
                    <span class="chip">Categoria</span>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection