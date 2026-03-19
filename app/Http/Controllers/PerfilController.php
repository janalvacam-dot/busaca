<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; 
class PerfilController extends Controller
{
    public function index()
    {
        $usuario = auth()->user(); 
        return view('perfiles.index', compact('usuario'));
    }

    public function update(Request $request, $id_usuario)
    {
        $usuario = User::findOrFail($id_usuario); 
        
        $usuario->correo = $request->correo;
        $usuario->telefono = $request->telefono;
        if ($request->hasFile('foto_perfil')) {
            $image = $request->file('foto_perfil');
            $name = time().'.'.$image->getClientOriginalExtension();
            $image->move(public_path('imagenes'), $name);
            $usuario->foto_perfil = $name; 
        }

        if ($request->hasFile('firma_imagen')) {
            $firma = $request->file('firma_imagen');
            $firmaName = 'firma_' . time() . '.' . $firma->getClientOriginalExtension();
            $firma->move(public_path('imagenes'), $firmaName);
            $usuario->firma_imagen = $firmaName;
        }

        $usuario->save();
        return back()->with('success', '¡Perfil actualizado al puro centavo!');
    }
}