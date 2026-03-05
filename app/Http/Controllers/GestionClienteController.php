<?php

namespace App\Http\Controllers;

use App\Models\GestionCliente;
use App\Models\Plan;
use Illuminate\Http\Request;

class GestionClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    // funcion para mostrar la lista de los planes
    public function planes()
    {
        // Obtenemos todos los planes
        $planes = Plan::all();  
        return view('planes.index', compact('planes'));
    }
    
    // Funcion para mostrar la lista de los clientes
    public function index()
    {
        // Obtenemos todos los clientes con su plan asociado
        $clientes = GestionCliente::with('plan')->get();

        // Retornamos la vista con los clientes
        return view('clientes.index', compact('clientes'));
    }

    

    /**
     * Show the form for creating a new resource.
     */
    // Funcion para mostrar el formulario de creacion de un nuevo cliente
    public function create()
    {
        // Obtenemos todos los planes para mostrarlos en el formulario de creacion
        $planes = Plan::all();
        // Retornamos la vista del formulario de creacion de un nuevo cliente con los planes
        return view('clientes.create', compact('planes'));
        // Retornamos la visat del formulario de creacion de un nuevo cliente
        return view('clientes.create');

        

    }

    /**
     * Store a newly created resource in storage.
     */
    // Funcion para guardar el nuevo cliente en la base de datos
    public function store(Request $request)
    {
        // Validamos los datos del formulario
        $request->validate([
            'nombres' => 'required',
            'apellidos' => 'required',
            'tipo_identificacion' => 'required',
            'numero_identificacion' => 'required|unique:gestion_clientes',
            'telefono' => 'required',
            'email' => 'required|email|unique:gestion_clientes',
            'fecha_nacimiento' => 'required|date',
            'genero' => 'required',
            'plan_id' => 'required|exists:planes,id',
        ]);

        // Insert conn eloquent
        GestionCliente::create($request->all());
        // Redireccionamos a la lista de clientes con un mensaje de exito
        return redirect('clientes')->with('success', 'Cliente creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    // Funcion para mostrar los detalles de un cliente especifico
    public function show(GestionCliente $cliente)
    {
        // Retornamos la vista con los detalles del cliente
        return view('clientes.show', compact('cliente'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    // Funcion para mostrar el formulari de editar un cliente
    public function edit(GestionCliente $gestionCliente)
    {
        // Traemos los planes
        $planes = Plan::all();
        // Traemos el cliente por id y mostramos la vista con los datos del client6e para editarlo
        return view('clientes.edit', compact('gestionCliente', 'planes'));
    }

    /**
     * Update the specified resource in storage.
     */
    // Funcion para acgtualizar un cliente
    public function update(Request $request, GestionCliente $gestionCliente)
    {
        // Validamos los datos del formulario
        $data = $request->validate([
            'nombres' => 'required',
            'apellidos' => 'required',
            'tipo_identificacion' => 'required',
            'numero_identificacion' => 'required|unique:gestion_clientes,numero_identificacion,' . $gestionCliente->id,
            'telefono' => 'required',
            'email' => 'required|email|unique:gestion_clientes,email,' . $gestionCliente->id,
            'fecha_nacimiento' => 'required|date',
            'genero' => 'required',
            'plan_id' => 'required|exists:planes,id',
        ]);

        // Actualizamos el cliente con los datos del formulario
        $gestionCliente->update($data);
        // Redireccionamos a la lista de clientes con un mensaje de exito
        return redirect('/clientes')->with('success', 'Cliente actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    // Funcion para eliminar un cliente
    public function destroy(GestionCliente $gestionCliente)
    {
        // Eliminamos el cliente
        $gestionCliente->delete();
        // Redireccionamos a la lista de clientes con un mensaje de exito
        return redirect('/clientes')->with('success', 'Cliente eliminado exitosamente.');
    }
}
