@extends('layouts.app')
@section('content')
    <h1>Formulario de creación</h1>
    <form action="/planes" method="POST">
        @csrf
        <!-- campos del formulario -->
         <div class="mb-3">
            <label for="nombre" class="form-label">Tipo de plan</label>
            <input type="text" class="form-control" id="nombres" name="tipo_de_plan" required>
        </div>

        <div class="mb-3">
            <label for="nombre" class="form-label">Precio</label>
            <input type="number" class="form-control" id="nombres" name="precio" required>
        </div>

        <div class="mb-3">
            <label for="exampleFormControlTextarea1" class="form-label">Descripción</label>
            <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="descripcion"></textarea>
        </div>
        
        <button type="submit" id="crear" class="btn btn-primary">Crear Cliente</button>

     </form>
@endsection