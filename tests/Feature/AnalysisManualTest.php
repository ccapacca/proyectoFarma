<?php

namespace Tests\Feature;

use App\Enums\SalesAnalysisStatus;
use App\Jobs\AnalyzeUploadedFileJob;
use App\Models\SalesAnalysis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnalysisManualTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $cliente;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin   = User::factory()->create(['role' => 'admin',   'status' => 'activo']);
        $this->cliente = User::factory()->create(['role' => 'cliente', 'status' => 'activo']);
        Storage::fake('local');
    }

    // ─── Acceso ───────────────────────────────────────────────────────────────

    public function test_index_accessible_by_admin(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.analysis.index'));
        $response->assertStatus(200);
    }

    public function test_index_forbidden_for_cliente(): void
    {
        $response = $this->actingAs($this->cliente)->get(route('admin.analysis.index'));
        $response->assertStatus(403);
    }

    // ─── Upload ───────────────────────────────────────────────────────────────

    public function test_upload_valid_pdf_dispatches_job(): void
    {
        Queue::fake();

        $file = UploadedFile::fake()->create('boleta.pdf', 500, 'application/pdf');

        $response = $this->actingAs($this->admin)->post(route('admin.analysis.upload'), [
            'pdf' => $file,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        Queue::assertPushed(AnalyzeUploadedFileJob::class);
    }

    public function test_upload_creates_pending_analysis_record(): void
    {
        Queue::fake();

        $file = UploadedFile::fake()->create('boleta.pdf', 500, 'application/pdf');

        $this->actingAs($this->admin)->post(route('admin.analysis.upload'), [
            'pdf' => $file,
        ]);

        $this->assertDatabaseHas('sales_analysis', [
            'source'            => 'manual_laravel',
            'status'            => SalesAnalysisStatus::Pending->value,
            'original_filename' => 'boleta.pdf',
        ]);
    }

    public function test_upload_rejects_non_pdf(): void
    {
        Queue::fake();

        $file = UploadedFile::fake()->create('foto.jpg', 500, 'image/jpeg');

        $response = $this->actingAs($this->admin)->post(route('admin.analysis.upload'), [
            'pdf' => $file,
        ]);

        $response->assertSessionHasErrors('pdf');
        Queue::assertNothingPushed();
    }

    public function test_upload_rejects_oversized_file(): void
    {
        Queue::fake();

        // 11 MB — over the 10 MB limit
        $file = UploadedFile::fake()->create('grande.pdf', 11264, 'application/pdf');

        $response = $this->actingAs($this->admin)->post(route('admin.analysis.upload'), [
            'pdf' => $file,
        ]);

        $response->assertSessionHasErrors('pdf');
        Queue::assertNothingPushed();
    }

    public function test_upload_stores_pdf_in_storage(): void
    {
        Queue::fake();

        $file = UploadedFile::fake()->create('boleta.pdf', 200, 'application/pdf');

        $this->actingAs($this->admin)->post(route('admin.analysis.upload'), ['pdf' => $file]);

        $analysis = SalesAnalysis::first();
        $this->assertNotNull($analysis->file_path);
        Storage::assertExists($analysis->file_path);
    }

    // ─── Show (JSON) ─────────────────────────────────────────────────────────

    public function test_show_returns_json_results(): void
    {
        $analysis = SalesAnalysis::create([
            'source'            => 'manual_laravel',
            'original_filename' => 'test.pdf',
            'status'            => SalesAnalysisStatus::Extracted->value,
            'extraccion_json'   => ['medicamentos' => [['nombre' => 'Paracetamol']]],
            'analisis_json'     => ['resumen' => 'Patrón crónico'],
            'insights_json'     => ['recomendaciones' => ['Ofrecer combo']],
        ]);

        $response = $this->actingAs($this->admin)->getJson(route('admin.analysis.show', $analysis));

        $response->assertStatus(200)
            ->assertJsonFragment(['status' => SalesAnalysisStatus::Extracted->value])
            ->assertJsonPath('extraccion.medicamentos.0.nombre', 'Paracetamol');
    }

    public function test_show_forbidden_for_cliente(): void
    {
        $analysis = SalesAnalysis::create([
            'source' => 'manual_laravel',
            'status' => SalesAnalysisStatus::Pending->value,
        ]);

        $response = $this->actingAs($this->cliente)->getJson(route('admin.analysis.show', $analysis));
        $response->assertStatus(403);
    }

    // ─── Download ────────────────────────────────────────────────────────────

    public function test_download_returns_json_file(): void
    {
        $analysis = SalesAnalysis::create([
            'source'            => 'manual_laravel',
            'original_filename' => 'boleta_prueba.pdf',
            'status'            => SalesAnalysisStatus::Extracted->value,
            'extraccion_json'   => ['medicamentos' => []],
            'analisis_json'     => ['resumen' => 'ok'],
            'insights_json'     => ['recomendaciones' => []],
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.analysis.download', $analysis));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/json', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('attachment', $response->headers->get('Content-Disposition'));
        $this->assertStringContainsString('boleta_prueba', $response->headers->get('Content-Disposition'));
    }

    // ─── Job: AnalyzeUploadedFileJob ─────────────────────────────────────────

    public function test_job_updates_status_on_pipeline_error(): void
    {
        $analysis = SalesAnalysis::create([
            'source'            => 'manual_laravel',
            'original_filename' => 'test.pdf',
            'file_path'         => 'analyses/test.pdf',
            'status'            => SalesAnalysisStatus::Pending->value,
        ]);

        // Store a fake file
        Storage::put('analyses/test.pdf', '%PDF fake content');

        // Health check failure → job releases for retry, file is preserved, status stays pending
        \Illuminate\Support\Facades\Http::fake([
            '*/health'           => \Illuminate\Support\Facades\Http::response('ok', 503),
            '*/agentes/analizar' => \Illuminate\Support\Facades\Http::response(['status' => 'error', 'message' => 'fail'], 500),
        ]);

        $job = new AnalyzeUploadedFileJob($analysis);
        $job->handle();

        // File must NOT be deleted on health-check failure (job will retry)
        Storage::assertExists('analyses/test.pdf');
        // Status stays pending (released for retry, not permanently failed)
        $this->assertEquals(SalesAnalysisStatus::Pending->value, $analysis->fresh()->status);
    }

    public function test_job_saves_results_on_success(): void
    {
        $analysis = SalesAnalysis::create([
            'source'            => 'manual_laravel',
            'original_filename' => 'test.pdf',
            'file_path'         => 'analyses/test.pdf',
            'status'            => SalesAnalysisStatus::Pending->value,
        ]);

        Storage::put('analyses/test.pdf', '%PDF fake content');

        \Illuminate\Support\Facades\Http::fake([
            '*/health' => \Illuminate\Support\Facades\Http::response(['status' => 'ok'], 200),
            '*/agentes/analizar' => \Illuminate\Support\Facades\Http::response([
                'status'  => 'success',
                'agentes' => [
                    'extraccion' => ['medicamentos' => [['nombre' => 'Ibuprofeno']]],
                    'analisis'   => ['resumen' => 'Análisis completado'],
                    'insights'   => ['recomendaciones' => ['Stock de ibuprofeno']],
                ],
            ], 200),
        ]);

        $job = new AnalyzeUploadedFileJob($analysis);
        $job->handle();

        $fresh = $analysis->fresh();
        $this->assertEquals(SalesAnalysisStatus::Extracted->value, $fresh->status);
        $this->assertNotNull($fresh->extraccion_json);
        $this->assertNotNull($fresh->analisis_json);
        $this->assertNotNull($fresh->insights_json);
        $this->assertNotNull($fresh->extracted_at);
    }

    public function test_job_failed_marks_error_and_cleans_file(): void
    {
        $analysis = SalesAnalysis::create([
            'source'    => 'manual_laravel',
            'file_path' => 'analyses/test.pdf',
            'status'    => SalesAnalysisStatus::Pending->value,
        ]);

        Storage::put('analyses/test.pdf', '%PDF fake');

        $job = new AnalyzeUploadedFileJob($analysis);
        $job->failed(new \RuntimeException('Connection refused'));

        $fresh = $analysis->fresh();
        $this->assertEquals(SalesAnalysisStatus::Error->value, $fresh->status);
        $this->assertStringContainsString('[AGOTADOS REINTENTOS]', $fresh->error_message);
        Storage::assertMissing('analyses/test.pdf');
    }
}
