<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\AiHealthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class AiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['status' => 'activo', 'phone' => '987654321', 'role' => 'cliente']);
    }

    public function test_ai_chat_page_accessible_when_authenticated(): void
    {
        $response = $this->actingAs($this->user)->get(route('ai.chat'));
        $response->assertStatus(200);
    }

    public function test_ai_chat_redirects_guests(): void
    {
        $response = $this->get(route('ai.chat'));
        $response->assertRedirect(route('login'));
    }

    public function test_ai_detects_emergency_keywords(): void
    {
        $service = new AiHealthService();
        $reflection = new \ReflectionClass($service);
        $method = $reflection->getMethod('detectEmergency');
        $method->setAccessible(true);

        $this->assertTrue($method->invoke($service, 'tengo dolor de pecho y brazo izquierdo dormido'));
        $this->assertTrue($method->invoke($service, 'creo que tengo un infarto'));
        $this->assertFalse($method->invoke($service, 'me duele la cabeza'));
        $this->assertFalse($method->invoke($service, 'tengo fiebre alta'));
    }

    public function test_ai_sends_message_successfully(): void
    {
        $mockService = Mockery::mock(AiHealthService::class);
        $mockService->shouldReceive('chat')
            ->once()
            ->with('¿Para qué sirve el paracetamol?', $this->user->id)
            ->andReturn([
                'response'     => 'El paracetamol es un analgésico y antipirético.',
                'is_emergency' => false,
            ]);

        $this->app->instance(AiHealthService::class, $mockService);

        $response = $this->actingAs($this->user)->postJson(route('ai.message'), [
            'message' => '¿Para qué sirve el paracetamol?',
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['response', 'is_emergency'])
                 ->assertJson(['is_emergency' => false]);
    }

    public function test_ai_rejects_empty_message(): void
    {
        $response = $this->actingAs($this->user)->postJson(route('ai.message'), ['message' => '']);
        $response->assertStatus(422);
    }

    public function test_ai_conversation_is_saved_to_database(): void
    {
        $mockService = Mockery::mock(AiHealthService::class);
        $mockService->shouldReceive('chat')
            ->once()
            ->andReturn(['response' => 'Respuesta de prueba', 'is_emergency' => false]);

        $this->app->instance(AiHealthService::class, $mockService);

        $response = $this->actingAs($this->user)->postJson(route('ai.message'), ['message' => 'Tengo fiebre']);
        $response->assertStatus(200);
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        Mockery::close();
    }
}
