@extends('master')

@section('pestaña')
    <title>cafeteria - presentacion</title>
@endsection

@section('titulo')
    <h1>Cafeteria</h1>
@endsection

@section('contenido')
    <div class="row">
        <div class="col-md-7" >
            <p>Buenas dias</p>
            <p><strong>Horario:</strong>A las ocho todos los dias :)</p>
            <p><strong>Ubicación:</strong>Cetis 107. Culiacán, Sinaloa. México.</p>
        </div>
        <div class="col-md-5">
            <img src="{{ asset('img/taqueromamon.png') }}" class="img-fluid rounded" alt="Tacos">
        </div>
    </div>
@endsection