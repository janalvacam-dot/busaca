<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mantenimiento;
use App\Models\Inventario;
use App\Models\Cliente; 
use App\Models\User; 

class MantenimientoController extends Controller
{
    /**
     * Obetner todos los datsos del inventario
     */
    public function index()
    {
       
        $mantenimientos = Mantenimiento::all();
         //retornar la vista con los datos del mantenimiento.index es el nombre de la vista, compact es para enviar los datos a la vista
        return view('mantenimientos.index', compact('mantenimientos'));
    }
    
   public function historial()
    {
        // 1. El cadenero nivel Dios (sin usar la clase Auth arriba)
        if (auth()->check() && trim(strtolower(auth()->user()->rol)) === 'administrador') {
            
           $mantenimientos = Mantenimiento::onlyTrashed()->get();
            
            return view('mantenimientos.historial', compact('mantenimientos'));
        }
        
        // 3. Si es técnico o un intruso, lo pateamos de regreso al index
        return redirect()->route('mantenimientos.index')->with('error', 'Acceso no autorizado');
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //Retornar la vista de mantenimiento.create para que el usuario pueda agregar otra maquina
        $clientes = Cliente::all();
        $inventarios = Inventario::all();
        $usuarios = User::all();
        return view('mantenimientos.create', compact('clientes', 'inventarios', 'usuarios'));

    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
    {
        //validar el formulario 
        
    /**
*id_mantenimiento
*id_maquinas
*id_cliente
*fecha_mantenimiento
*observaciones
*comentario
*deleted_at
*id_usuario_elimino
*id_usuario_modifico
*created_at
*updated_at
 */
        $request->validate([
            'id_maquinas' => 'required|exists:inventario,id_maquinas',
            'fecha_mantenimiento' => 'required|date',
            'id_cliente' => 'required|exists:clientes,id_cliente',
            'observaciones' => 'required',      
            'comentario' => 'required',
        ]);

        $input = $request->all();

        /**
     * Aquí es donde se crea un nuevo registro para Mantenimiento
     */
        Mantenimiento::create($input);
        //redireccionar a la vista de mantenimientos con un mensaje de éxito
        return redirect()->route('mantenimientos.index')->with('success', 'Mantenimiento creado exitosamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id_mantenimiento)
    {
        //Retornonar la vista de la maquina en especifico, se obtiene el id de la maquina que se va a mostrar
        $mantenimientos = Mantenimiento::findOrFail($id_mantenimiento); 
        return view('mantenimientos.show', compact('mantenimientos'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id_mantenimiento)
    {
        //
        //Vista solo para una maquina en especifico que se va a editar, se obtiene el id de la maquina que se va a editar
           
        $clientes = Cliente::all();
        $inventarios= Inventario::all();
        // Aquí mantenemos el findOrFail porque en la firma pusiste string $id
        $mantenimientos = Mantenimiento::findOrFail($id_mantenimiento);
        return view('mantenimientos.edit', compact('mantenimientos', 'clientes', 'inventarios'));
    }






    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id_mantenimiento)
    {
        //Validar el formulario de edición y productos que se van a modificar
        $request->validate([  
           'id_maquinas' => 'required|exists:inventario,id_maquinas',
            'fecha_mantenimiento' => 'required|date',
            'id_cliente' => 'required|exists:clientes,id_cliente',
            'observaciones' => 'required',
            'comentario' => 'required',
        ]);
        $input = $request->all();
        //Actualizar el registro de mantenimiento con los nuevos datos
        $mantenimientos = Mantenimiento::findOrFail($id_mantenimiento);
        $mantenimientos->update($input);
        return redirect()->route('mantenimientos.index')->with('success', 'Mantenimiento actualizado exitosamente');
    }






    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id_mantenimiento)
    {
        //Eliinar el registro 
        $mantenimientos = Mantenimiento::findOrFail($id_mantenimiento);
        $mantenimientos->delete();
        //Redirigiar a la lista de registro de mantenimiento con el mensaje exitoso de eliminación
          return redirect()->route('mantenimientos.index')->with('success', 'Mantenimiento eliminado exitosamente');
    }
}
