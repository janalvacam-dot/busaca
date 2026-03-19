<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;
use App\Models\User; // (Asegúrate de que sea tu modelo correcto, ej. App\Models\Usuario)

class AutenticacionTest extends TestCase
{
    // ¡Nuestro escudo protector de siempre!
    use DatabaseTransactions;

    public function test_la_pantalla_de_login_se_renderiza_correctamente()
    { 
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

public function test_los_usuarios_pueden_iniciar_sesion()
    {
        $user = User::create([
            'nombre' => 'Login Test',
            'usuario' => 'logintest',
            'correo' => 'test@correo.com',
            'contrasena' => bcrypt('password123'),
            'rol' => 'administrador'
        ]);

        // 👇 AQUÍ ES EL CAMBIO (de 'correo' a 'email') 👇
        $response = $this->post('/login', [
            'email' => 'test@correo.com', 
            'password' => 'password123',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect('/inventarios'); 
        $this->assertAuthenticated();
    }

    public function test_los_usuarios_no_pueden_entrar_con_contrasena_incorrecta()
    {
        $user = User::create([
            'nombre' => 'Hacker Test',
            'usuario' => 'hacker01',
            'correo' => 'hacker@correo.com',
            'contrasena' => bcrypt('password123'),
            'rol' => 'tecnico'
        ]);

        // 👇 AQUÍ TAMBIÉN APLICAMOS EL CAMBIO 👇
        $response = $this->post('/login', [
            'email' => 'hacker@correo.com',
            'password' => 'contrasena-equivocada',
        ]);

        $this->assertGuest();
    }

    public function test_los_usuarios_pueden_cerrar_sesion()
    {
        $user = User::create([
            'nombre' => 'Logout Test',
            'usuario' => 'logouttest',
            'correo' => 'logout@correo.com',
            'contrasena' => bcrypt('password123'),
            'rol' => 'administrador'
        ]);

        $response = $this->actingAs($user)->post('/logout');

        // ⚠️ OJO: Ajusta '/' si tu logout te manda de regreso a '/login'
        $response->assertRedirect('/'); 
        $this->assertGuest();
    }
}