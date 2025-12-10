<?php

namespace Tests\Feature;

use App\Models\Libro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TestCase;

class LibroControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Ensure we have migrations up for libros table
        // Database is refreshed between tests by RefreshDatabase trait
    }

    private function actingAsSanctumUser(): User
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');
        return $user;
    }

    public function test_index_requires_authentication()
    {
        $response = $this->getJson('/api/libros');
        $response->assertStatus(401);
    }

    public function test_can_list_libros_descending_by_id()
    {
        $this->actingAsSanctumUser();

        $first = Libro::factory()->create();
        $second = Libro::factory()->create();
        $third = Libro::factory()->create();

        $response = $this->getJson('/api/libros');

        $response->assertOk()
            ->assertJson(function (AssertableJson $json) use ($third, $second, $first) {
                $json->where('success', true)
                     ->has('data', 3)
                     ->where('data.0.id', $third->id)
                     ->where('data.1.id', $second->id)
                     ->where('data.2.id', $first->id);
            });
    }

    public function test_store_validates_and_creates_libro()
    {
        $this->actingAsSanctumUser();

        $payload = [
            'titulo' => 'Clean Code',
            'autor' => 'Robert C. Martin',
            'editora' => 'Prentice Hall',
            'anio_publicacion' => (int) date('Y'),
            'categoria' => 'Software'
        ];

        $response = $this->postJson('/api/libros', $payload);

        $response->assertStatus(201)
                 ->assertJson(fn (AssertableJson $json) => $json
                    ->where('success', true)
                    ->where('message', 'Libro creado exitosamente')
                    ->where('data.titulo', $payload['titulo'])
                    ->where('data.autor', $payload['autor'])
                    ->where('data.editora', $payload['editora'])
                    ->where('data.anio_publicacion', $payload['anio_publicacion'])
                    ->where('data.categoria', $payload['categoria'])
                    ->etc()
                 );

        $this->assertDatabaseHas('libros', $payload);
    }

    public function test_store_rejects_invalid_payload()
    {
        $this->actingAsSanctumUser();

        $payload = [
            'titulo' => '',
            'autor' => '',
            'editora' => '',
            'anio_publicacion' => 999, // below min 1000
            'categoria' => ''
        ];

        $response = $this->postJson('/api/libros', $payload);

        $response->assertStatus(422)
                 ->assertJson(fn (AssertableJson $json) => $json
                    ->where('success', false)
                    ->has('errors.titulo')
                    ->has('errors.autor')
                    ->has('errors.editora')
                    ->has('errors.anio_publicacion')
                    ->has('errors.categoria')
                 );
    }

    public function test_show_returns_404_when_not_found()
    {
        $this->actingAsSanctumUser();

        $response = $this->getJson('/api/libros/9999');
        $response->assertStatus(404)
                 ->assertJson([
                    'success' => false,
                    'message' => 'Libro no encontrado'
                 ]);
    }

    public function test_show_returns_libro_when_found()
    {
        $this->actingAsSanctumUser();
        $libro = Libro::factory()->create();

        $response = $this->getJson('/api/libros/'.$libro->id);

        $response->assertOk()
                 ->assertJson(fn (AssertableJson $json) => $json
                    ->where('success', true)
                    ->where('data.id', $libro->id)
                    ->where('data.titulo', $libro->titulo)
                    ->etc()
                 );
    }

    public function test_update_validates_and_updates_libro()
    {
        $this->actingAsSanctumUser();
        $libro = Libro::factory()->create();

        $payload = [
            'titulo' => 'Refactoring',
            'autor' => 'Martin Fowler',
            'editora' => 'Addison-Wesley',
            'anio_publicacion' => (int) date('Y'),
            'categoria' => 'Software'
        ];

        $response = $this->putJson('/api/libros/'.$libro->id, $payload);

        $response->assertOk()
                 ->assertJson(fn (AssertableJson $json) => $json
                    ->where('success', true)
                    ->where('message', 'Libro actualizado exitosamente')
                    ->where('data.titulo', $payload['titulo'])
                    ->where('data.autor', $payload['autor'])
                    ->etc()
                 );

        $this->assertDatabaseHas('libros', array_merge(['id' => $libro->id], $payload));
    }

    public function test_update_returns_404_when_not_found()
    {
        $this->actingAsSanctumUser();

        $payload = [
            'titulo' => 'Any',
            'autor' => 'Any',
            'editora' => 'Any',
            'anio_publicacion' => (int) date('Y'),
            'categoria' => 'Any'
        ];

        $response = $this->putJson('/api/libros/9999', $payload);

        $response->assertStatus(404)
                 ->assertJson([
                    'success' => false,
                    'message' => 'Libro no encontrado'
                 ]);
    }

    public function test_destroy_deletes_when_found()
    {
        $this->actingAsSanctumUser();
        $libro = Libro::factory()->create();

        $response = $this->deleteJson('/api/libros/'.$libro->id);

        $response->assertOk()
                 ->assertJson([
                    'success' => true,
                    'message' => 'Libro eliminado exitosamente'
                 ]);

        $this->assertDatabaseMissing('libros', ['id' => $libro->id]);
    }

    public function test_destroy_returns_404_when_not_found()
    {
        $this->actingAsSanctumUser();

        $response = $this->deleteJson('/api/libros/9999');

        $response->assertStatus(404)
                 ->assertJson([
                    'success' => false,
                    'message' => 'Libro no encontrado'
                 ]);
    }
}
