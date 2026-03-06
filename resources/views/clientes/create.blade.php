@extends('layouts.app')
@section('content')
    <h1>Formulario de creación</h1>

    <!-- formulario de creacion -->
     <form action="/clientes" method="POST">
        @csrf
        <!-- campos del formulario -->
         <div class="mb-3">
            <label for="nombre" class="form-label">Nombres</label>
            <input type="text" class="form-control" id="nombres" name="nombres" required>
        </div>
        <div class="mb-3">
            <label for="nombre" class="form-label">Apellidos</label>
            <input type="text" class="form-control" id="apellidos" name="apellidos" required>
        </div>
        <div class="mb-3">
            <label for="tipo_identificacion" class="form-label">Tipo de identificacion</label>
            <select class="form-select" id="tipo_identificacion" name="tipo_identificacion" required>
                <option value="">Seleccione un tipo de identificacion</option>
                <option value="Cedula">Cedula de ciudadania</option>
                <option value="Tarjeta de identidad">Tarjeta de identidad</option>
                <option value="Pasaporte">Pasaporte</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="numero_identificacion" class="form-label">Numero de identificacion</label>
            <input type="text" class="form-control" id="numero_identificacion" name="numero_identificacion" required>
        </div>
        <div class="mb-3">
            <label for="telefono" class="form-label">Telefono</label>
            <input type="text" class="form-control" id="telefono" name="telefono" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
        </div>
        <div class="mb-3">
            <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
            <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>
        </div>
      
        <div class="mb-3">
            <label for="genero" class="form-label">Genero</label>
            <select class="form-select" id="genero" name="genero" required>
                <option value="">Seleccione un genero</option>
                <option value="Masculino">Masculino</option>
                <option value="Femenino">Femenino</option>
                <option value="Otro">Otro</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="plan_id" class="form-label">Plan</label>
            <select class="form-select" id="plan_id" name="plan_id" required>
                <option value="">Seleccione un plan</option>
                @foreach($planes as $plan)
                    <option value="{{ $plan->id }}">{{ $plan->tipo_de_plan }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" id="crear" class="btn btn-primary">Crear Cliente</button>

     </form>
@endsection