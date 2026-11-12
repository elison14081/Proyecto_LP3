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
        // Ejecuta el seeder para tener usuarios de prueba en cada test
        $this->seed();
    }

    // Verifica que la pagina de bienvenida cargue para invitados
    public function test_pagina_bienvenida_accesible_para_invitados(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Marketplace de Productos Artesanales');
    }

    // Verifica que un invitado que intenta acceder a ruta protegida sea redirigido al login
    public function test_invitado_es_redirigido_al_login_en_ruta_privada(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');

        $responseArtesano = $this->get('/artesano/productos');
        $responseArtesano->assertRedirect('/login');

        $responseCliente = $this->get('/cliente/pedidos');
        $responseCliente->assertRedirect('/login');
    }

    // Verifica que el administrador pueda acceder a sus vistas
    public function test_administrador_accede_a_sus_vistas(): void
    {
        $admin = User::where('role', 'admin')->first();

        $this->actingAs($admin)->get('/admin/dashboard')->assertStatus(200)->assertSee('Panel de Administracion');
        $this->actingAs($admin)->get('/admin/usuarios')->assertStatus(200)->assertSee('Gestion de Usuarios Registrados');
        $this->actingAs($admin)->get('/admin/categorias/crear')->assertStatus(200)->assertSee('Registrar Nueva Categoria Artesanal');
    }

    // Verifica que el artesano pueda acceder a sus vistas
    public function test_artesano_accede_a_sus_vistas(): void
    {
        $artesano = User::where('role', 'artesano')->first();

        $this->actingAs($artesano)->get('/artesano/dashboard')->assertStatus(200)->assertSee('Panel del Artesano');
        $this->actingAs($artesano)->get('/artesano/productos')->assertStatus(200)->assertSee('Catalogo de Productos Artesanales');
        $this->actingAs($artesano)->get('/artesano/productos/crear')->assertStatus(200)->assertSee('Publicar Nuevo Producto Artesanal');
    }

    // Verifica que el cliente pueda acceder a sus vistas
    public function test_cliente_accede_a_sus_vistas(): void
    {
        $cliente = User::where('role', 'cliente')->first();

        $this->actingAs($cliente)->get('/cliente/dashboard')->assertStatus(200)->assertSee('Panel del Comprador');
        $this->actingAs($cliente)->get('/cliente/pedidos')->assertStatus(200)->assertSee('Mis Pedidos de Artesanias');
        $this->actingAs($cliente)->get('/cliente/pedidos/crear')->assertStatus(200)->assertSee('Realizar Pedido Personalizado');
    }

    // Verifica que un cliente no pueda acceder a vistas de administrador (recibe 403)
    public function test_cliente_no_puede_acceder_a_rutas_de_administrador(): void
    {
        $cliente = User::where('role', 'cliente')->first();

        $response = $this->actingAs($cliente)->get('/admin/dashboard');
        $response->assertStatus(403);
    }

    // Verifica que un artesano no pueda acceder a vistas de administrador (recibe 403)
    public function test_artesano_no_puede_acceder_a_rutas_de_administrador(): void
    {
        $artesano = User::where('role', 'artesano')->first();

        $response = $this->actingAs($artesano)->get('/admin/usuarios');
        $response->assertStatus(403);
    }

    // Verifica que un formulario muestre errores de validacion si faltan campos
    public function test_validacion_de_formulario_categoria_admin(): void
    {
        $admin = User::where('role', 'admin')->first();

        $response = $this->actingAs($admin)->post('/admin/categorias', []);
        $response->assertSessionHasErrors(['nombre_categoria', 'codigo', 'descripcion', 'estado']);
    }

    // Verifica que el formulario de producto de artesano valide campos requeridos
    public function test_validacion_de_formulario_producto_artesano(): void
    {
        $artesano = User::where('role', 'artesano')->first();

        $response = $this->actingAs($artesano)->post('/artesano/productos', []);
        $response->assertSessionHasErrors(['nombre', 'categoria', 'region', 'precio', 'stock', 'descripcion']);
    }
}

