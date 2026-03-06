@extends('layouts.app')
@section('content')
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

    <div class="container py-4">
        <h1>Lista de Clientes</h1>
        <a href="/clientes/create" id="btn-crear" class="btn btn-primary my-4">Crear Cliente</a>
    </div>

    <table class="table table-bordered">
        <thead class="table-primary">
            <tr>
                <th>Nombres</th>
                <th>Apellidos</th>
                <th>Tipo de identificacion</th>
                <th>Documento</th>
                <th>Telefono</th>
                <th>Email</th>
                <th>Genero</th>
                <th>Plan</th>
                <th>Acciones</th>

            </tr>
        </thead>
        <tbody>
            @foreach($clientes as $cliente)
            <tr>
                <td>{{$cliente->nombres}}</td>
                <td>{{$cliente->apellidos}}</td>
                <td>{{$cliente->tipo_identificacion}}</td>
                <td>{{$cliente->numero_identificacion}}</td>
                <td>{{$cliente->telefono}}</td>
                <td>{{$cliente->email}}</td>
                <td>{{$cliente->genero}}</td>
                <td>{{$cliente->plan->tipo_de_plan}}</td>
                <td>
                    <a href="/clientes/show/{{$cliente->id}}">Ver</a>
                    <a href="/clientes/edit/{{$cliente->id}}">Editar</a>
                    <form action="/clientes/delete/{{$cliente->id}}" method="POST">
                        @csrf
                        <!-- Metodo delete para eliminar empleado -->
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection    
    