@extends('layouts.app')
@section('content')
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

    <div class="container py-4">
        <h1>Lista de Planes</h1>
        <a href="/planes/create" id="btn-crear" class="btn btn-primary my-4">Crear Plan</a>
    </div>

    <table class="table table-bordered">
        <thead class="table-primary">
            <tr>
                <th>Tipo de plan</th>
                <th>Precio</th>
                <th>Descripcion</th>
                <th>Acciones</th>

            </tr>
        </thead>
        <tbody>
            @foreach($planes as $plan)
            <tr>
                <td>{{$plan->tipo_de_plan}}</td>
                <td>{{$plan->precio}}</td>
                <td>{{$plan->descripcion}}</td>
                <td>
                    <a href="/planes/show/{{$plan->id}}">Ver</a>
                    <a href="/planes/edit/{{$plan->id}}">Editar</a>
                    <form action="/planes/delete/{{$plan->id}}" method="POST">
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