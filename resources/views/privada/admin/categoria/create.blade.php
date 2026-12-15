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
            <h3>Añadir categoria</h3>
            <!-- acá tiene que haber un foreach que loopee sobre los diseños cargados en la bd -->

            <form action="{{route('store.categoria')}}" method="POST" class="form-control">
                <div>
                    <label class="form-label">Nombre</label>
                    <input type="text" class="form-control form-control-sm" id="nombreCategoria" placeholder="Ejemplo: Francesitas" maxlength="100" required></input>
                </div>
                <div>
                    <label class="form-label">Descripción <small>(opcional)</small></label>
                    <textarea class="form-control" id="descripCategoria" placeholder="Ejemplo: uñas con borde de color distinto al base" maxlength="200"></textarea>
                </div>

              <button type="submit" class="btn-outline theme-success">Agregar</button>

            </form>

        </div>
    </section>

</div>
@endsection