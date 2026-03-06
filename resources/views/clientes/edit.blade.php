@extends('layouts.app')
@section('content')

    <h1>Formulario de edición de cliente</h1>

    <form action="/clientes/update/{{$gestionCliente->id}}" method="POST">
        @csrf
        <!-- Metodo put para actualizar empleado -->
        @method('PUT')
        <div class="mb-3">
            <label for="nombres" class="form-label">Nombres</label>
            <input type="text" class="form-control" value="{{$gestionCliente->nombres}}" id="nombres" name="nombres" required>
        </div>
        <div class="mb-3">
            <label for="apellido" class="form-label">Apellidos</label>
            <input type="text" class="form-control" value="{{$gestionCliente->apellidos}}" id="apellidos" name="apellidos" required>
        </div>
        <div class="mb-3">
            <label for="tipo_de_identificacion" class="form-label">Tipo de Identificación</label>
            <input type="text" class="form-control" value="{{$gestionCliente->tipo_identificacion}}" id="tipo_identificacion" name="tipo_identificacion" required>
        </div>
        <div class="mb-3">
            <label for="salario_base" class="form-label">Documento</label>
            <input type="number" class="form-control" value="{{$gestionCliente->numero_identificacion}}" id="numero_identificacion" name="numero_identificacion" required>
        </div>
        <div class="mb-3">
            <label for="fecha_contratacion" class="form-label">Telefono</label>
            <input type="text" class="form-control" value="{{$gestionCliente->telefono}}" id="telefono" name="telefono" required>
        </div>
        <div class="mb-3">
            <label for="tipo_contrato" class="form-label">Email</label>
            <input type="text" class="form-control" value="{{$gestionCliente->email}}" id="email" name="email" required>
        </div>
         <div class="mb-3">
            <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
            <input type="date" class="form-control" value="{{$gestionCliente->fecha_nacimiento}}" id="fecha_nacimiento" name="fecha_nacimiento" required>
        </div>
        
        <div class="mb-3">
            <label for="fecha_nacimiento" class="form-label">Genero</label>
            <select class="form-select" name="genero" aria-label="Default select example">
                <option value="{{$gestionCliente->genero}}">{{$gestionCliente->genero}}</option>
                <option value="Masculino">Masculino</option>
                <option value="Femenino">Femenino</option>
                <option value="Otro">Otro</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="fecha_nacimiento" class="form-label">Plan</label>
            <select class="form-select" name="plan_id">
            @foreach($planes as $plan)
                <option value="{{ $plan->id }}" {{ $gestionCliente->plan_id == $plan->id ? 'selected' : '' }}>
                {{ $plan->tipo_de_plan }}
                </option>
            @endforeach

</select>
        </div>
        <button type="submit" id="crear" class="btn btn-primary">Actualizar Empleado</button>
    </form>
   

@endsection