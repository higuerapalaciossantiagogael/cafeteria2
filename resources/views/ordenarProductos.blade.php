@extends('master')

@section('pestaña')
    <title>Ordenar Productos</title>
@endsection

@section('titulo')
    <h1>Ordenar Productos</h1>
@endsection

@section('contenido')
    @if (session('exito'))
        <div class="alert alert-success">{{ session('exito') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Productos para seleccionar --}}
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Precio</th>
                    <th>Imagen</th>
                    <th>Opciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($productos as $producto)
                    <tr>
                        <td>{{ $producto->id }}</td>
                        <td>{{ $producto->nombre }}</td>
                        <td>${{ $producto->precio }}</td>
                        <td>
                            <img src="{{ asset('img/' . $producto->imagen) }}" width="100" alt="{{ $producto->nombre }}">
                        </td>
                        <td>
                            <a href="{{ url('/agregarProducto') }}/{{ $producto->id }}" class="btn btn-primary btn-sm">Agregar</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Productos solicitados --}}
    <h2 class="mt-5">Productos solicitados</h2>
    @if (count($solicitados) > 0)
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($solicitados as $item)
                        <tr>
                            <td>{{ $item['producto']->nombre }}</td>
                            <td>${{ $item['producto']->precio }}</td>
                            <td>{{ $item['cantidad'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p>Aún no has agregado productos.</p>
    @endif

    {{-- Datos del pedido --}}
    <h2 class="mt-5">Datos del pedido</h2>
    <form action="{{ url('/datosPedido') }}" method="POST" class="mb-5">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="cliente" class="form-label">Cliente</label>
                <input type="text" class="form-control @error('cliente') is-invalid @enderror" id="cliente" name="cliente" value="{{ old('cliente', session('cliente')) }}" maxlength="100">
            </div>
            <div class="col-md-3 mb-3">
                <label for="fecha" class="form-label">Fecha</label>
                <input type="date" class="form-control @error('fecha') is-invalid @enderror" id="fecha" name="fecha" value="{{ old('fecha', session('fecha')) }}">
            </div>
            <div class="col-md-3 mb-3">
                <label for="hora" class="form-label">Hora</label>
                <input type="time" class="form-control @error('hora') is-invalid @enderror" id="hora" name="hora" value="{{ old('hora', session('hora')) }}">
            </div>
        </div>
        <button type="submit" class="btn btn-success">Guardar datos</button>
    </form>
@endsection
