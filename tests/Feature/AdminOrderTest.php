<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\SalesAnalysisStatus;
use App\Jobs\AnalyzeSalesWithAgentsJob;
use App\Models\Order;
use App\Models\SalesAnalysis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class AdminOrderTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $cliente;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin   = User::factory()->create(['role' => 'admin',   'status' => 'activo']);
        $this->cliente = User::factory()->create(['role' => 'cliente', 'status' => 'activo']);
    }

    // ─── Control de acceso ────────────────────────────────────────────────────

    public function test_cliente_cannot_access_admin_orders_index(): void
    {
        $response = $this->actingAs($this->cliente)->get(route('admin.orders.index'));
        $response->assertStatus(403);
    }

    public function test_admin_can_view_orders_index(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.orders.index'));
        $response->assertStatus(200);
    }

    // ─── Estado de la orden ───────────────────────────────────────────────────

    public function test_admin_can_update_order_status(): void
    {
        $order = Order::factory()->create(['user_id' => $this->cliente->id]);

        $response = $this->actingAs($this->admin)->patch(route('admin.orders.status', $order), [
            'status' => OrderStatus::Procesando->value,
        ]);

        $response->assertRedirect();
        $this->assertEquals(OrderStatus::Procesando->value, $order->fresh()->status);
    }

    public function test_admin_cannot_set_invalid_order_status(): void
    {
        $order = Order::factory()->create(['user_id' => $this->cliente->id]);

        $response = $this->actingAs($this->admin)->patch(route('admin.orders.status', $order), [
            'status' => 'status_inexistente',
        ]);

        $response->assertSessionHasErrors('status');
    }

    // ─── Status check (AJAX) ──────────────────────────────────────────────────

    public function test_status_check_returns_none_when_no_analysis(): void
    {
        $order = Order::factory()->create(['user_id' => $this->cliente->id]);

        $response = $this->actingAs($this->admin)->getJson(route('admin.orders.status-check', $order));

        $response->assertStatus(200)->assertJson(['status' => 'none']);
    }

    public function test_status_check_returns_analysis_status(): void
    {
        $order    = Order::factory()->create(['user_id' => $this->cliente->id]);
        SalesAnalysis::create([
            'order_id' => $order->id,
            'status'   => SalesAnalysisStatus::Extracted->value,
        ]);

        $response = $this->actingAs($this->admin)->getJson(route('admin.orders.status-check', $order));

        $response->assertStatus(200)->assertJson(['status' => SalesAnalysisStatus::Extracted->value]);
    }

    // ─── Bulk analyze — health check ─────────────────────────────────────────

    public function test_bulk_analyze_fails_gracefully_when_pipeline_is_down(): void
    {
        Queue::fake();
        Http::fake([
            '*/health' => Http::response('Connection refused', 503),
        ]);

        Order::factory()->create(['user_id' => $this->cliente->id]);

        $response = $this->actingAs($this->admin)->post(route('admin.orders.analyze-bulk'));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        Queue::assertNothingPushed();
    }

    public function test_bulk_analyze_dispatches_jobs_when_pipeline_is_up(): void
    {
        Queue::fake();
        Http::fake([
            '*/health' => Http::response(['status' => 'ok'], 200),
        ]);

        Order::factory()->create(['user_id' => $this->cliente->id]);

        $response = $this->actingAs($this->admin)->post(route('admin.orders.analyze-bulk'));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        Queue::assertPushed(AnalyzeSalesWithAgentsJob::class);
    }

    public function test_trigger_analysis_fails_gracefully_when_pipeline_is_down(): void
    {
        Queue::fake();
        Http::fake([
            '*/health' => Http::response('', 503),
        ]);

        $order = Order::factory()->create(['user_id' => $this->cliente->id]);

        $response = $this->actingAs($this->admin)->post(route('admin.orders.analyze', $order));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        Queue::assertNothingPushed();
    }

    // ─── Job failed() + notificación ─────────────────────────────────────────

    public function test_job_failed_method_updates_analysis_status_to_error(): void
    {
        Mail::fake();

        $order = Order::factory()->create(['user_id' => $this->cliente->id]);
        $analysis = SalesAnalysis::create([
            'order_id' => $order->id,
            'status'   => SalesAnalysisStatus::Pending->value,
        ]);

        $job = new AnalyzeSalesWithAgentsJob($order);
        $job->failed(new \RuntimeException('Pipeline timeout'));

        $this->assertEquals(
            SalesAnalysisStatus::Error->value,
            $analysis->fresh()->status
        );
        $this->assertStringContainsString('[AGOTADOS REINTENTOS]', $analysis->fresh()->error_message);
    }

    public function test_job_failed_sends_email_to_admins(): void
    {
        Mail::fake();

        $order = Order::factory()->create(['user_id' => $this->cliente->id]);
        SalesAnalysis::create(['order_id' => $order->id, 'status' => SalesAnalysisStatus::Pending->value]);

        $job = new AnalyzeSalesWithAgentsJob($order);
        $job->failed(new \RuntimeException('Connection refused'));

        Mail::assertSent(\App\Mail\JobFailureAlert::class, function ($mail) {
            return $mail->hasTo($this->admin->email);
        });
    }

    public function test_job_failed_creates_analysis_if_missing(): void
    {
        Mail::fake();

        $order = Order::factory()->create(['user_id' => $this->cliente->id]);
        $this->assertDatabaseMissing('sales_analysis', ['order_id' => $order->id]);

        $job = new AnalyzeSalesWithAgentsJob($order);
        $job->failed(new \RuntimeException('No record'));

        $this->assertDatabaseHas('sales_analysis', [
            'order_id' => $order->id,
            'status'   => SalesAnalysisStatus::Error->value,
        ]);
    }
}
