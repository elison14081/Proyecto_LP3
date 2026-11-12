<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Hito1Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    // Verifica que la pagina de bienvenida cargue para invitados
    public function test_pagina_bienvenida_para_invitados(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    // Verifica que un invitado que intenta acceder a ruta privada sea enviado al login
    public function test_invitado_redirigido_al_login_en_ruta_privada(): void
    {
        $response = $this->get('/admin/usuarios');
        $response->assertRedirect('/login');

        $responseCliente = $this->get('/cliente/pedidos');
        $responseCliente->assertRedirect('/login');
    }

    // Verifica acceso del administrador a sus vistas
    public function test_administrador_accede_a_sus_vistas(): void
    {
        $admin = User::where('role', 'admin')->first();

        $this->actingAs($admin)->get('/admin/usuarios')->assertStatus(200)->assertSee('Tabla de Usuarios');
        $this->actingAs($admin)->get('/admin/formulario')->assertStatus(200)->assertSee('Formulario de Categoria');
    }

    // Verifica acceso del cliente a sus vistas
    public function test_cliente_accede_a_sus_vistas(): void
    {
        $cliente = User::where('role', 'cliente')->first();

        $this->actingAs($cliente)->get('/cliente/pedidos')->assertStatus(200)->assertSee('Tabla de Pedidos');
        $this->actingAs($cliente)->get('/cliente/formulario')->assertStatus(200)->assertSee('Formulario de Pedido');
    }

    // Verifica que un cliente no pueda abrir vistas de administrador (error 403)
    public function test_cliente_bloqueado_en_rutas_de_administrador(): void
    {
        $cliente = User::where('role', 'cliente')->first();

        $response = $this->actingAs($cliente)->get('/admin/usuarios');
        $response->assertStatus(403);
    }

    // Verifica que un formulario muestre errores si no se envian datos
    public function test_formulario_muestra_errores_de_validacion(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->post('/admin/guardar', []);
        $response->assertSessionHasErrors(['nombre', 'codigo', 'descripcion']);
    }
}
