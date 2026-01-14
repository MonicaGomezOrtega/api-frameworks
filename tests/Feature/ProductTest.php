<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    // 1. Crear producto (Ya lo tenías, está perfecto)
    #[Test]
    public function it_create_a_new_product()
    {
        $category = Category::factory()->create();
        $data = [
            'name' => 'Producto de prueba',
            'description' => 'Descripción de prueba',
            'price' => 100,
            'category_id' => $category->id
        ];

        $response = $this->postJson('/api/v1/products', $data);

        $response->assertStatus(201)
                 ->assertJsonFragment(['name' => 'Producto de prueba']);

        $this->assertDatabaseHas('products', $data);
    }

    // 2. Listar productos
    #[Test]
    public function it_can_list_all_products()
    {
        $category = Category::factory()->create();
        // Creamos 3 productos usando la factory
        Product::factory()->count(3)->create(['category_id' => $category->id]);

        $response = $this->getJson('/api/v1/products');

        $response->assertStatus(200)
                 ->assertJsonCount(3); // Valida que vengan 3 productos
    }

    // 3. Validar campos obligatorios
    #[Test]
    public function it_validates_required_fields()
    {
        // Enviamos un arreglo vacío para forzar errores de validación
        $response = $this->postJson('/api/v1/products', []);

        $response->assertStatus(422)
        
                 ->assertJsonValidationErrors(['name', 'price', 'category_id']);
    }

    // 4. Actualizar un producto
    #[Test]
    public function it_can_update_a_product()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $data = [
            'name' => 'Producto Actualizado',
            'price' => 500,
            'category_id' => $category->id
        ];

        $response = $this->putJson("/api/v1/products/{$product->id}", $data);

        $response->assertStatus(200);
        $this->assertDatabaseHas('products', ['name' => 'Producto Actualizado', 'price' => 500]);
    }

    // 5. Eliminar un producto
    #[Test]
    public function it_can_delete_a_product()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $response = $this->deleteJson("/api/v1/products/{$product->id}");

        // Nota: Si tu controlador devuelve 200 cambia a assertStatus(200)
        $response->assertStatus(204);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}
