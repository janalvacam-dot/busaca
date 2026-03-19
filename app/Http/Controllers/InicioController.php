<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; 
use App\Models\Inventario;
use App\Models\Cliente;
use App\Models\Mantenimiento;

class InicioController extends Controller
{
    public function index()
    {
        $usuarios = User::all();
        $inventarios = Inventario::all();
        $clientes = Cliente::all();
        $mantenimientos = Mantenimiento::all(); 
        return view('Inicio.index', compact('usuarios', 'inventarios', 'clientes', 'mantenimientos'));
    }
}