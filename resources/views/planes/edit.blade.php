@extends('layouts.app')
@section('content')

    <h1>Formulario de edición de Planes</h1>

    <form action="/planes/update/{{$plan->id}}" method="POST">
        @csrf
        <!-- Metodo put para actualizar Plan -->
        @method('PUT')
        <div class="mb-3">
            <label for="tipo_de_plan" class="form-label">Tipo de Plan</label>
            <input type="text" class="form-control" value="{{$plan->tipo_de_plan}}" id="tipo_de_plan" name="tipo_de_plan" required>
        </div>
        <div class="mb-3">
            <label for="precio" class="form-label">Precio</label>
            <input type="text" class="form-control" value="{{$plan->precio}}" id="precio" name="precio" required>
        </div>
        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <input type="text" class="form-control" value="{{$plan->descripcion}}" id="descripcion" name="descripcion" required>
        </div>
        


        <button type="submit" id="crear" class="btn btn-primary">Actualizar Plan</button>
    </form>
   

@endsection