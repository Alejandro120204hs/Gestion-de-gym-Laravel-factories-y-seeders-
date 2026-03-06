@extends('layouts.app')
@section('content')
    <h1>Detalles del plan</h1>
    <div class="row">
        <div class="col-md-6">
            <img src="https://cdn-icons-png.flaticon.com/512/912/912265.png" alt="">
        </div>
        <div class="col-md-6">
            <p><strong>Tipo de plan:</strong> {{ $plan->tipo_de_plan }}</p>
            <p><strong>Precio:</strong> {{ $plan->precio }}</p>
            <p><strong>Descripción:</strong> {{ $plan->descripcion }}</p>
    </div>
@endsection