<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'status' => 'activo', 'phone' => '987654321']);
        $response = $this->actingAs($admin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
    }

    public function test_cliente_cannot_access_admin_dashboard(): void
    {
        $cliente = User::factory()->create(['role' => 'cliente', 'status' => 'activo', 'phone' => '987654321']);
        $response = $this->actingAs($cliente)->get(route('admin.dashboard'));
        $response->assertStatus(403);
    }

    public function test_vendedor_can_access_prescriptions(): void
    {
        $vendedor = User::factory()->create(['role' => 'vendedor', 'status' => 'activo', 'phone' => '987654321']);
        $response = $this->actingAs($vendedor)->get(route('vendor.prescriptions'));
        $response->assertStatus(200);
    }

    public function test_repartidor_can_access_deliveries(): void
    {
        $repartidor = User::factory()->create(['role' => 'repartidor', 'status' => 'activo', 'phone' => '987654321']);
        $response = $this->actingAs($repartidor)->get(route('deliveries.today'));
        $response->assertStatus(200);
    }

    public function test_cliente_cannot_access_vendor_section(): void
    {
        $cliente = User::factory()->create(['role' => 'cliente', 'status' => 'activo', 'phone' => '987654321']);
        $response = $this->actingAs($cliente)->get(route('vendor.prescriptions'));
        $response->assertStatus(403);
    }
}
