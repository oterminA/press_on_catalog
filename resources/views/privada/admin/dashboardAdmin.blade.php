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


            <p><a href="#" class="theme-primary underline-offset-2 underline-opacity-20 hover:underline-opacity-100">Agregar diseño</a></p>
            <p><a href="{{route('create.categoria')}}" class="theme-primary underline-offset-2 underline-opacity-20 hover:underline-opacity-100">Agregar categoria</a></p>


            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead style="background-color: var(--clinic-light);">
                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Descripcion</th>
                                    <th>Precio base</th>
                                    <th>Imagen</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>

                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

    </section>
</div>
@endsection