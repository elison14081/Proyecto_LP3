<?php

namespace Tests\Feature;

use App\Models\Pedido;
use App\Models\Producto;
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

    public function test_pagina_bienvenida_para_invitados(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_invitado_redirigido_al_login_en_ruta_privada(): void
    {
        $this->get('/admin/usuarios')->assertRedirect('/login');
        $this->get('/admin/productos')->assertRedirect('/login');
        $this->get('/cliente/pedidos')->assertRedirect('/login');
        $this->get('/cliente/carrito')->assertRedirect('/login');
    }

    public function test_administrador_accede_a_sus_vistas(): void
    {
        $admin = User::where('role', 'admin')->first();

        $this->actingAs($admin)->get('/admin/usuarios')->assertStatus(200)->assertSee('Gestion de Usuarios');
        $this->actingAs($admin)->get('/admin/productos')->assertStatus(200)->assertSee('Gestion de Productos');
        $this->actingAs($admin)->get('/admin/pedidos')->assertStatus(200)->assertSee('Gestion de Pedidos');
        $this->actingAs($admin)->get('/admin/reportes')->assertStatus(200)->assertSee('Reportes de Ventas');
    }

    public function test_cliente_accede_a_sus_vistas(): void
    {
        $cliente = User::where('role', 'cliente')->first();

        $this->actingAs($cliente)->get('/cliente/productos')->assertStatus(200)->assertSee('Catalogo de Artesanias');
        $this->actingAs($cliente)->get('/cliente/carrito')->assertStatus(200)->assertSee('Carrito de Compras');
        $this->actingAs($cliente)->get('/cliente/pedidos')->assertStatus(200)->assertSee('Mis Pedidos');
        $this->actingAs($cliente)->get('/cliente/formulario')->assertStatus(404);
    }

    public function test_cliente_bloqueado_en_rutas_de_administrador(): void
    {
        $cliente = User::where('role', 'cliente')->first();

        $this->actingAs($cliente)->get('/admin/usuarios')->assertStatus(403);
        $this->actingAs($cliente)->get('/admin/productos')->assertStatus(403);
        $this->actingAs($cliente)->get('/admin/reportes')->assertStatus(403);
    }

    public function test_admin_crea_edita_y_elimina_producto(): void
    {
        $admin = User::where('role', 'admin')->first();

        $this->actingAs($admin)->post('/admin/productos', [])
            ->assertSessionHasErrors(['nombre', 'categoria', 'origen', 'precio', 'stock']);

        $this->actingAs($admin)->post('/admin/productos', [
            'nombre' => 'Jarron Incaico',
            'categoria' => 'Ceramica',
            'origen' => 'Cusco',
            'precio' => 65.00,
            'stock' => 12,
            'descripcion' => 'Jarron artesanal pintado a mano.',
        ])->assertRedirect('/admin/productos');

        $producto = Producto::where('nombre', 'Jarron Incaico')->first();
        $this->assertNotNull($producto);

        $this->actingAs($admin)->put('/admin/productos/' . $producto->id, [
            'nombre' => 'Jarron Incaico Especial',
            'categoria' => 'Ceramica',
            'origen' => 'Cusco',
            'precio' => 75.00,
            'stock' => 10,
            'descripcion' => 'Edicion mejorada.',
        ])->assertRedirect('/admin/productos');

        $this->assertDatabaseHas('productos', ['id' => $producto->id, 'nombre' => 'Jarron Incaico Especial', 'stock' => 10]);

        $this->actingAs($admin)->delete('/admin/productos/' . $producto->id)
            ->assertRedirect('/admin/productos');

        $this->assertDatabaseMissing('productos', ['id' => $producto->id]);
    }

    public function test_cliente_agrega_al_carrito_y_confirma_compra(): void
    {
        $cliente = User::where('role', 'cliente')->first();
        $producto = Producto::first();
        $stockInicial = $producto->stock;

        $this->actingAs($cliente)->post('/cliente/carrito/agregar', [
            'producto_id' => $producto->id,
            'cantidad' => 2,
        ])->assertSessionHas('success');

        $this->actingAs($cliente)->post('/cliente/carrito/confirmar', [
            'direccion' => '',
            'metodo_pago' => 'Yape / Plin',
        ])->assertSessionHasErrors(['direccion']);

        $this->actingAs($cliente)->post('/cliente/carrito/confirmar', [
            'direccion' => 'Jr. Huallayco 450, Huanuco',
            'metodo_pago' => 'Yape / Plin',
            'notas' => 'Entrega en la tarde',
        ])->assertRedirect('/cliente/pedidos');

        $this->assertDatabaseHas('pedidos', [
            'user_id' => $cliente->id,
            'producto_id' => $producto->id,
            'cantidad' => 2,
            'metodo_pago' => 'Yape / Plin',
        ]);

        $this->assertEquals($stockInicial - 2, $producto->fresh()->stock);
    }

    public function test_cliente_no_puede_ver_ni_cancelar_pedido_ajeno(): void
    {
        $cliente = User::where('role', 'cliente')->first();
        $otroCliente = User::factory()->create(['role' => 'cliente']);
        $pedido = Pedido::where('user_id', $cliente->id)->where('estado', 'Pendiente')->first();

        $this->actingAs($otroCliente)->get('/cliente/pedidos/' . $pedido->id)->assertStatus(404);
        $this->actingAs($otroCliente)->post('/cliente/pedidos/' . $pedido->id . '/cancelar')->assertStatus(404);
    }

    public function test_cliente_cancela_pedido_y_restaura_stock(): void
    {
        $cliente = User::where('role', 'cliente')->first();
        $pedido = Pedido::where('user_id', $cliente->id)->where('estado', 'Pendiente')->first();
        $stockAntes = $pedido->producto->stock;

        $this->actingAs($cliente)->post('/cliente/pedidos/' . $pedido->id . '/cancelar')
            ->assertRedirect('/cliente/pedidos');

        $this->assertEquals('Cancelado', $pedido->fresh()->estado);
        $this->assertEquals($stockAntes + $pedido->cantidad, $pedido->producto->fresh()->stock);
    }

    public function test_admin_cambia_estado_pedido_y_exporta_csv(): void
    {
        $admin = User::where('role', 'admin')->first();
        $pedido = Pedido::where('estado', 'Pendiente')->first();

        $this->actingAs($admin)->post('/admin/pedidos/' . $pedido->id . '/estado', [
            'estado' => 'En camino',
        ])->assertSessionHas('success');

        $this->assertEquals('En camino', $pedido->fresh()->estado);

        $this->actingAs($admin)->get('/admin/reportes/csv')->assertStatus(200);
    }
}
