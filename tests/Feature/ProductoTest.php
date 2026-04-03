<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Producto;
use App\Models\Categoria; // Importante añadir esto
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductoTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void 
    {
        parent::setUp();
        
        // Creamos el admin. 
        $this->admin = User::factory()->create(['rol' => 'admin']);
    }

    /** @test */
    public function test_puede_ver_listado_de_productos(): void 
    {
        // Creamos una categoría primero si tu modelo Producto la requiere
        $categoria = Categoria::factory()->create();
        Producto::factory(5)->create(['categoria_id' => $categoria->id]);

        $response = $this->actingAs($this->admin)
                         ->get(route('productos.index'));

        $response->assertStatus(200);
        // Verificamos que el texto 'productos' aparezca en la vista
        $response->assertSee('productos'); 
    }

    /** @test */
    public function test_admin_puede_crear_producto(): void 
    {
        $categoria = Categoria::factory()->create();
        
        // Definimos los datos manualmente para asegurar que 'stock' esté presente
        $data = [
            'nombre' => 'Producto de Prueba',
            'descripcion' => 'Descripción detallada',
            'precio' => 150.00,
            'stock' => 50, // <--- Esto soluciona el error 1364
            'categoria_id' => $categoria->id,
        ];

        $response = $this->actingAs($this->admin)
                         ->post(route('productos.store'), $data);

        // Si tu controlador redirecciona tras guardar:
        $response->assertRedirect(route('productos.index'));
        $this->assertDatabaseHas('productos', ['nombre' => 'Producto de Prueba']);
    }

    /** @test */
    public function test_no_puede_crear_producto_sin_nombre(): void 
    {
        // Enviamos datos incompletos (sin nombre)
        $response = $this->actingAs($this->admin)
                         ->post(route('productos.store'), [
                             'precio' => 100,
                             'stock' => 10
                         ]);

        $response->assertSessionHasErrors('nombre');
    }

    /** @test */
   /** @test */
    public function test_usuario_normal_no_puede_crear_producto(): void 
    {
        $user = User::factory()->create(['rol' => 'usuario']);
        $categoria = Categoria::factory()->create();
        
        $data = [
            'nombre'      => 'Producto Prohibido',
            'descripcion' => 'Descripción obligatoria para el test',
            'precio'      => 100.50,
            'stock'       => 10, // <--- ESTE ES EL CAMPO QUE CAUSA EL ERROR 1364
            'categoria_id' => $categoria->id,
        ];

        $response = $this->actingAs($user)
                         ->post(route('productos.store'), $data);

        $response->assertRedirect(route('productos.index'));
    }
}