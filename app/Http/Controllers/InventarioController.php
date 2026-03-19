<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventario;
use App\Models\Cliente;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str; //  VITAL PARA INVENTAR LETRAS AL AZAR

class InventarioController extends Controller
{
    /**
     * Muestra el inventario según el rol del usuario.
     * Los administradores ven el inventario activo en una vista.
     * Los técnicos ven el inventario activo en otra vista.
     */
    public function index()
    {
        //mandamos a traer todos los datos guardados en la tabla de inventarios para mostrarlos en la vista de inventarios.index
    $inventarios = Inventario::all(); 
    
  
    return view('inventarios.index', compact('inventarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //Retornar la vista de inventarios.create para que el usuario pueda agregar otra maquina
        $inventarios = Inventario::all();
        $clientes = Cliente::all();
        $usuarios = User::all();
   
       return view('inventarios.create', compact('inventarios', 'clientes', 'usuarios'));
      
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validar los datos
        $datosValidados = $request->validate([
            'maquina' => 'required|string',
            'nombre' => 'required|string',
            'serie' => 'required|string',
            'marca' => 'required|string',
            'imagen_referencia' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'id_cliente' => 'required|exists:clientes,id_cliente', 
        ]);

        // 2. Generar el código QR
        $datosValidados['codigqr'] = 'INV-' . strtoupper(Str::random(6));

        // 3. Subir imagen correctamente usando Storage (Disco Público)
        if ($request->hasFile('imagen_referencia')) {
            $datosValidados['imagen_referencia'] = $request->file('imagen_referencia')->store('imagenes', 'public');
        }

        // 4. Crear el registro UNA SOLA VEZ
        $nuevaMaquina = Inventario::create($datosValidados);

        // Redireccionamos al DETALLE (show) con una bandera para abrir la previsualización automáticamente
        return redirect()->route('inventarios.show', $nuevaMaquina->id_maquinas)
            ->with('success', 'Máquina creada exitosamente')
            ->with('show_preview', true);
    }

    /**
     * Display the specified resource.
     */
    public function show(Inventario $inventario) 
{
    $role = auth()->user()->rol; 

    
        return view('inventarios.show', compact('inventario'));
   
}

    /**
     * Show the form for editing the specified resource.
     */
   public function edit(string $id_maquinas)
    {
        $inventario = Inventario::findOrFail($id_maquinas);
        $clientes = Cliente::all();
       
        $rolOriginal = auth()->user()->rol;
        $rolLimpio = str_replace('é', 'e', mb_strtolower(trim($rolOriginal))); 

        $horasPasadas = $inventario->updated_at ? $inventario->updated_at->diffInHours(now()) : 0;

        if ($rolLimpio === 'tecnico' && $horasPasadas > 1) {
            return redirect()->route('inventarios.index')->with('error', 'El tiempo de 1 hora para editar este inventario ha expirado.');
        }

        return view('inventarios.edit', compact('inventario', 'clientes'));
    }
    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Inventario $inventario)
    {
        //Validar el formulario de edición y productos que se van a modificar
        $datosValidados = $request->validate([
            'codigqr' => 'nullable|string',
            'maquina' => 'required|string',
            'nombre' => 'required|string',
            'serie' => 'required|string',
            'marca' => 'required|string',
            'imagen_referencia' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'id_cliente' => 'required|exists:clientes,id_cliente',
        ]);

        if ($request->hasFile('imagen_referencia')) {
            $datosValidados['imagen_referencia'] = $request->file('imagen_referencia')->store('imagenes', 'public');
        } else {
            unset($datosValidados['imagen_referencia']);
        }

        //Actualizar el registro de la maquina en especifico, se obtiene el id de la maquina
        $inventario->update($datosValidados);
        //Redireccionar a la vista de inventarios con un mensaje de éxito
        return redirect()->route('inventarios.index')->with('success', 'Maquina actualizada exitosamente');
    }

     public function destroy(Request $request, Inventario $inventario)
    {
          $inventario->delete();
          return redirect()->route('inventarios.index')->with('success', 'Maquina eliminada exitosamente');
    }
    
    public function escanear($codigo)
    {
        $maquina = \App\Models\Inventario::where('codigqr', $codigo)->first();
        if (!$maquina) {
            return redirect()->route('inventarios.index')
                ->with('error', ' Código QR no reconocido en el sistema.');
        }
        return redirect()->route('inventarios.show', $maquina->id_maquinas);
    }
    // Función que recibe el escopetazo de la pistola lectora
    public function buscarPorQr(Request $request)
    {
        // 1. Agarramos lo que escribió la pistola (ej. "http://192.168.../INV-X8P2A" o solo "INV-X8P2A")
        $textoEscaneado = $request->codigo_escaneado;

        // 2. ✂️ MAGIA: Recortamos la URL para quedarnos SOLO con el código
        // Si escanean la URL completa, esto la corta. Si escriben el código a mano, lo deja igual. ¡Ganas doble!
        $codigoLimpio = basename($textoEscaneado);

        // 3. Buscamos la máquina en la BD
        $maquina = \App\Models\Inventario::where('codigqr', $codigoLimpio)->first();

        // 4. Si el técnico escaneó algo que no existe
        if (!$maquina) {
            return redirect()->back()->with('error', '⚠️ Máquina no encontrada con el código: ' . $codigoLimpio);
        }

        // 5. Si la encuentra, ¡pum! Lo mandamos a la pantalla de detalles o mantenimiento
        return redirect()->route('inventarios.show', $maquina->id_maquinas);
    }
}
