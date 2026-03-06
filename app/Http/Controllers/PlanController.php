<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // Funcion para mostrar la lista de los planes
    public function index()
    {
        // Obtenemos todos los planes
        $planes = Plan::all();  
        return view('planes.index', compact('planes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    // Funcion para mostrar el formulario de creacion de un nuevo plan
    public function create()
    {
        // Retornamos la vista del formulario de creacion de un nuevo plan
        return view('planes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    // Funcion para guardar el nuevo plan en la base de datos
    public function store(Request $request)
    {
        // Validamos los datos del formulario
        $request->validate([
            'tipo_de_plan' => 'required',
            'precio' => 'required|numeric',
            'descripcion' => 'required',
        ]);

        // Insert con eloquent
        Plan::create($request->all());

        // Redirigimos a la lista de planes con un mensaje de éxito
        return redirect('/planes')->with('success', 'Plan creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    // Funcion para mostrar los detalles de un plan específico
    public function show(Plan $plan)
    {
        // Retornamos la vista con los detalles del plan
        return view('planes.show', compact('plan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    // Funcion para mostrar el formulario de editar un plan
    public function edit(Plan $plan)
    {
        // Retornamos la vista del formulario de editar un plan con los datos del plan
        return view('planes.edit', compact('plan'));
    }

    /**
     * Update the specified resource in storage.
     */
    // Funcion para actualizar los datos de un plan
    public function update(Request $request, Plan $plan)
    {
        // Validamos los datos del formulario
        $request->validate([
            'tipo_de_plan' => 'required',
            'precio' => 'required|numeric',
            'descripcion' => 'required',
        ]);

        // Actualizamos los datos del plan
        $plan->update($request->all());

        // Redirigimos a la lista de planes con un mensaje de éxito
        return redirect('/planes')->with('success', 'Plan actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    // Funcion para eliminar un plan
    public function destroy(Plan $plan)
    {
        // Eliminamos el plan
        $plan->delete();

        // Redirigimos a la lista de planes con un mensaje de éxito
        return redirect('/planes')->with('success', 'Plan eliminado exitosamente.');    
    }
}
