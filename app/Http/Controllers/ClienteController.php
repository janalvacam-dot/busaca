<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use App\Models\User;


class ClienteController extends Controller
{
    /**
     * Obetner todos los datsos del inventario
     */
    public function index()
    {
       
        $clientes = Cliente::all();
         //retornar la vista con los datos del clientes.index es el nombre de la vista, compact es para enviar los datos a la vista
        return view('clientes.index', compact('clientes'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //Retornar la vista de clientes.create para que el usuario pueda agregar otro cliente
        return view('clientes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //validar el formulario 
        $request->validate([
            'razon_social' => 'nullable|string|max:255',
            'nombre_dueno' => 'nullable|string|max:255',
            'direccion' => 'required',
            'telefono' => 'required',
           'correo' => 'nullable|email|unique:clientes,correo', 
        ]);
        /**
     * Aquí es donde se crea un nuevo registro para mantenimiento
     */
        Cliente::create($request->all());
        //redireccionar a la vista de clientes con un mensaje de éxito
        return redirect()->route('clientes.index')->with('success', 'Cliente creado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cliente $cliente)
    {
        return view('clientes.show', compact('cliente'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Cliente $cliente)
    {
        //Validar el formulario de edición y productos que se van a modificar
        $request->validate([
           'razon_social' => 'required',
            'nombre_dueno' => 'required',
            'direccion' => 'required',
            'telefono' => 'required',
           'correo' => 'required|email|unique:clientes,correo',
        ]);
        $cliente->update($request->all());
        //Redireccionar a la vista de clientes con un mensaje de éxito
        return redirect()->route('clientes.index')->with('success', 'Cliente actualizado exitosamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cliente $cliente)
    {
        $cliente->delete();
        return redirect()->route('clientes.index')->with('success', 'Cliente eliminado exitosamente');
    }
}
