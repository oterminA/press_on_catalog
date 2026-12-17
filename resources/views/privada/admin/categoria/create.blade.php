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
            <h3>Añadir categoria</h3>
            <!-- acá tiene que haber un foreach que loopee sobre los diseños cargados en la bd -->

              @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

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

            <form action="{{route('store.categoria')}}" method="POST" class="form-control">
                @csrf
                <div>
                    <label class="form-label">Nombre</label>
                    <input type="text" class="form-control form-control-sm" name="nombre" id="nombre" placeholder="Ejemplo: Francesas" maxlength="100" required></input>
                </div>
                <div>
                    <label class="form-label">Descripción <small>(opcional)</small></label>
                    <textarea class="form-control" name="descripcion" id="descripcion" placeholder="Ejemplo: uñas con borde de color distinto al base" maxlength="200"></textarea>
                </div>

                <button type="submit" class="btn-outline theme-success">Agregar</button>

            </form>

        </div>
    </section>

</div>
@endsection