<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class BebidaTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_ListarTodo(): void
    {
        $response = $this->get('/api/bebidas');
        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => [
                "id",
                "nombre",
                "capacidad",
                "stock",
                "tipo",
                "marca",
                "created_at",
                "updated_at"
            ]
        ]);
    }

    public function test_BuscarUnoQueExista(): void
    {
        $response = $this->get('/api/bebidas/1');
        $response->assertStatus(200);
        $response->assertJsonStructure([      
            "id",
            "nombre",
            "capacidad",
            "stock",
            "tipo",
            "marca",
            "created_at",
            "updated_at"  
        ]);
    }

    public function test_BuscarUnoQueNoExista(): void
    {
        $response = $this->get('/api/bebidas/999999999');
        $response->assertStatus(404);
    }

    public function test_InsertarUno(): void
    {
        $data = [
            "nombre" => "Coca Cola",
            "capacidad" => 500,
            "stock" => 100,
            "tipo" => "Gaseosa",
            "marca" => "Coca Cola"
        ];

        $response = $this->post('/api/bebidas', $data);
        $response->assertStatus(201);
        $response->assertJsonStructure([      
            "id",
            "nombre",
            "capacidad",
            "stock",
            "tipo",
            "marca",
            "created_at",
            "updated_at"  
        ]);
        $this -> assertDatabaseHas('bebidas', $data);
    }

    public function test_EliminarUnoQueExista(): void
    {
        $response = $this->delete('/api/bebidas/1000');
        $response->assertStatus(200);
        $response->assertJson([
            "mensaje" => "Bebida eliminada correctamente",
        ]);

        $this -> assertDatabaseMissing('bebidas', [
            "id" => 1000,
            "deleted_at" => null
        ]);
    }

    public function test_EliminarUnoQueNoExista(): void
    {
        $response = $this->delete('/api/bebidas/999999999');
        $response->assertStatus(404);
    }

    public function test_EditarUnoQueExiste(): void 
    {
        $data = [
            "nombre" => "Pepsi",
            "capacidad" => 600,
            "stock" => 150,
            "tipo" => "Bebida fea",
            "marca" => "PepsiCo"
        ];

        $response = $this->put('/api/bebidas/1001', $data);
        $response->assertStatus(200);
        $response->assertJsonStructure([      
            "id",
            "nombre",
            "capacidad",
            "stock",
            "tipo",
            "marca",
            "created_at",
            "updated_at"  
        ]);
        $this -> assertDatabaseHas('bebidas', array_merge(["id" => 1001], $data));
    }

    public function test_EditarUnoQueNoExiste(): void
    {
        $data = [
            "nombre" => "Pepsi",
            "capacidad" => 600,
            "stock" => 150,
            "tipo" => "Gaseosa",
            "marca" => "PepsiCo"
        ];

        $response = $this->put('/api/bebidas/999999999', $data);
        $response->assertStatus(404);
    }

}
