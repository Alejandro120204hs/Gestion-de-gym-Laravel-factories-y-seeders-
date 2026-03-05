@extends('layouts.app')
@section('content')
    <h1>Detalles del cliente</h1>
    <div class="row">
        <div class="col-md-6">
            <img src="https://cdn-icons-png.flaticon.com/512/912/912265.png" alt="">
        </div>
        <div class="col-md-6">
            <p><strong>Nombres:</strong> {{ $cliente->nombres }}</p>
            <p><strong>Apellidos:</strong> {{ $cliente->apellidos }}</p>
            <p><strong>Tipo de identificacion:</strong> {{ $cliente->tipo_identificacion }}</p>
            <p><strong>Numero de identificacion:</strong> {{ $cliente->numero_identificacion }}</p>
            <p><strong>Telefono:</strong> {{ $cliente->telefono }}</p>
            <p><strong>Email:</strong> {{ $cliente->email }}</p>
            <p><strong>Fecha de nacimiento:</strong> {{ $cliente->fecha_nacimiento }}</p>
            <p><strong>Genero:</strong> {{ $cliente->genero }}</p>
            <p><strong>Plan:</strong> {{ $cliente->plan->tipo_de_plan }}</p>
        </div>
    </div>
@endsection