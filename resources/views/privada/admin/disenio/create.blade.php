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
                <h3>Añadir set</h3>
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

                <form action="{{ route('store.disenio') }}" method="POST" class="form-control"
                    enctype="multipart/form-data">
                    @csrf
                    <div>
                        <label class="form-label">Nombre</label>
                        <input type="text" class="form-control form-control-sm" name="nombre" id="nombre"
                            placeholder="Ejemplo: Francesas con nail art 3D y caviar" maxlength="100"
                            value="{{ old('nombre') }}" required>
                    </div>

                    <div>
                        <label class="form-label">Descripción</label>
                        <textarea class="form-control" name="descripcion" id="descripcion" placeholder="Ejemplo: set de uñas press on"
                            maxlength="200" required>{{ old('descripcion') }}</textarea>
                    </div>

                    <div>
                        <label class="form-label">Precio base</label>
                        <input type="number" name="precioBase" step="0.01" min="0.01" class="form-control"
                            value="{{ old('precioBase') }}" required>
                    </div>

                    <div>
                        <label class="form-label">Categoría</label>
                        <select name="categoria_id" class="form-select">
                            <option value="">Seleccionar...</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id }}"
                                    {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                                    {{ $categoria->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">¿Es set de stock?</label>
                        <input class="form-check-input" type="radio" name="es_stock" id="stockSi" value="1"
                            {{ old('es_stock') == '1' ? 'checked' : '' }}>
                        <label class="form-check-label" for="stockSi">Sí</label>

                        <input class="form-check-input" type="radio" name="es_stock" id="stockNo" value="0"
                            {{ old('es_stock') == '0' ? 'checked' : '' }}>
                        <label class="form-check-label" for="stockNo">No</label>
                    </div>

                    <!-- aparece solo si el set es de stock -->
                    <div id="divStock" style="display: {{ old('radioDefault') === 'Si' ? 'block' : 'none' }};">
                        <label class="form-label">Cantidad de stock disponible</label>
                        <input type="number" class="form-control" name="stock_disponible" id="stock_disponible"
                            value="{{ old('stock_disponible') }}" min="1">
                    </div>

                    <div>
                        <label class="form-label">Talle</label>
                        <select name="talle_id" class="form-select">
                            <option value="">Seleccionar...</option>
                            @foreach ($talles as $talle)
                                <option value="{{ $talle->id }}" {{ old('talle_id') == $talle->id ? 'selected' : '' }}>
                                    {{ $talle->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Forma de uña</label>
                        <select name="forma_id" class="form-select">
                            <option value="">Seleccionar...</option>
                            @foreach ($formas as $forma)
                                <option value="{{ $forma->id }}" {{ old('forma_id') == $forma->id ? 'selected' : '' }}>
                                    {{ $forma->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Largo</label>
                        <select name="largo_id" class="form-select">
                            <option value="">Seleccionar...</option>
                            @foreach ($largos as $largo)
                                <option value="{{ $largo->id }}" {{ old('largo_id') == $largo->id ? 'selected' : '' }}>
                                    {{ $largo->centimetros }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Imagen</label>
                        <input class="form-control" type="file" name="imagen" id="imagen"
                            accept="image/jpeg, image/png, image/webp, .jpg, .jpeg, .png, .webp" required>
                        <small class="text text-warning">Solo se aceptan imagenes de formatos JPEG/PNG/WEBP/JPG. Tamaño
                            máximo 2MB</small>
                    </div>

                    <button type="submit" class="btn-outline theme-success">Agregar</button>
                </form>

                <script>
                    const radioSi = document.querySelector('#stockSi');
                    const radioNo = document.querySelector('#stockNo');
                    const divStock = document.querySelector('#divStock');

                    radioSi.addEventListener('change', () => {
                        divStock.style.display = 'block';
                    });

                    radioNo.addEventListener('change', () => {
                        divStock.style.display = 'none';
                    });
                </script>
            @endsection
