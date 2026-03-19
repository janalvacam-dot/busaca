<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsuarioController extends Controller
{
  
    public function showLoginForm()
    {
        return view('auth.login'); 
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Laravel automáticamente compara la contraseña gracias a tu modelo User
        if (Auth::attempt(['correo' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();
            return redirect()->route('Inicio.index')->with('success', '¡Bienvenido, jefe!');
        }

        return back()->withErrors([
            'email' => 'El correo o la contraseña son incorrectos.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/')->with('success', 'Sesión cerrada correctamente');
    }


    public function index()
    {
        $usuarios = User::all();
        return view('usuarios.index', compact('usuarios'));
    }



    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'usuario' => 'required|unique:usuarios,usuario',
            'correo' => 'required|email|unique:usuarios,correo',
            'contrasena' => 'required',
            'rol' => 'required',
        ]);

        $input = $request->all();
        $input['contrasena'] = Hash::make($request->contrasena);

        User::create($input);
        return redirect()->route('usuarios.index')->with('success', 'Usuario creado correctamente');
    }

    public function show($id_usuario)
    {
        $usuario = User::findOrFail($id_usuario);
        return view('usuarios.show', compact('usuario'));
    }

    public function edit($id_usuario)
    {
        $usuario = User::findOrFail($id_usuario);
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, $id_usuario)
    {
        $usuario = User::findOrFail($id_usuario);
        
        $request->validate([
            'nombre' => 'required',
            'correo' => 'required|email|unique:usuarios,correo,'.$id_usuario.',id_usuario',
            'rol' => 'required',
        ]);

        $usuario->update($request->except(['contrasena'])); 
        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente');
    }

    public function destroy($id_usuario)
    {
        $usuario = User::findOrFail($id_usuario);
        $usuario->delete(); 
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado correctamente');
    }
}





//-->en el registro de una nueva maquina, despues de guardar al momento de pulsar el boton guardar,
// debe de aparecer una previsualización de la trajeta impresa que contenga los datos de la maquina en cuestión y el qr en imagen 
// en detalles 
//debe de aparecer un boton de pre-visualizar la tarjeta de la maquina, despues de escanear el codigo, 
