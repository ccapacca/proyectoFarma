<?php

namespace Tests\Feature;

use App\Enums\PrescriptionStatus;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PrescriptionTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->user = User::factory()->create(['status' => 'activo', 'role' => 'cliente']);
    }

    // ─── Autenticación ────────────────────────────────────────────────────────

    public function test_guest_is_redirected_from_prescriptions(): void
    {
        $this->get(route('prescriptions.index'))->assertRedirect(route('login'));
    }

    public function test_guest_cannot_access_upload_form(): void
    {
        $this->get(route('prescriptions.upload'))->assertRedirect(route('login'));
    }

    // ─── Listado ─────────────────────────────────────────────────────────────

    public function test_user_can_view_prescriptions_list(): void
    {
        $response = $this->actingAs($this->user)->get(route('prescriptions.index'));
        $response->assertStatus(200);
    }

    public function test_user_can_access_upload_form(): void
    {
        $response = $this->actingAs($this->user)->get(route('prescriptions.upload'));
        $response->assertStatus(200);
    }

    // ─── Upload ──────────────────────────────────────────────────────────────

    public function test_user_can_upload_prescription(): void
    {
        $file = UploadedFile::fake()->create('receta.pdf', 200, 'application/pdf');

        $response = $this->actingAs($this->user)->post(route('prescriptions.store'), [
            'doctor_name'        => 'Dr. Juan Pérez',
            'doctor_license'     => 'CMP-12345',
            'prescription_date'  => now()->subDays(5)->toDateString(),
            'medications'        => 'Paracetamol 500mg, Ibuprofeno 400mg',
            'prescription_image' => $file,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('prescriptions', [
            'user_id'     => $this->user->id,
            'doctor_name' => 'Dr. Juan Pérez',
            'status'      => PrescriptionStatus::Pendiente->value,
        ]);
    }

    public function test_prescription_upload_requires_image(): void
    {
        $response = $this->actingAs($this->user)->post(route('prescriptions.store'), [
            'doctor_name'       => 'Dr. Juan Pérez',
            'prescription_date' => now()->subDays(5)->toDateString(),
            'medications'       => 'Paracetamol 500mg',
            // prescription_image omitida
        ]);

        $response->assertSessionHasErrors('prescription_image');
    }

    public function test_prescription_upload_requires_doctor_name(): void
    {
        $file = UploadedFile::fake()->create('receta.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($this->user)->post(route('prescriptions.store'), [
            'prescription_date'  => now()->subDays(5)->toDateString(),
            'medications'        => 'Paracetamol',
            'prescription_image' => $file,
            // doctor_name omitido
        ]);

        $response->assertSessionHasErrors('doctor_name');
    }

    public function test_expired_prescription_is_rejected(): void
    {
        $file = UploadedFile::fake()->create('receta.pdf', 200, 'application/pdf');

        $response = $this->actingAs($this->user)->post(route('prescriptions.store'), [
            'doctor_name'        => 'Dr. Pérez',
            'prescription_date'  => now()->subDays(45)->toDateString(), // más de 30 días
            'medications'        => 'Paracetamol',
            'prescription_image' => $file,
        ]);

        // El controlador redirige con error de sesión (no es un error de validación 422)
        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('prescriptions', ['user_id' => $this->user->id]);
    }

    public function test_file_larger_than_5mb_is_rejected(): void
    {
        $file = UploadedFile::fake()->create('receta.pdf', 6000, 'application/pdf'); // 6MB

        $response = $this->actingAs($this->user)->post(route('prescriptions.store'), [
            'doctor_name'        => 'Dr. Pérez',
            'prescription_date'  => now()->subDays(5)->toDateString(),
            'medications'        => 'Paracetamol',
            'prescription_image' => $file,
        ]);

        $response->assertSessionHasErrors('prescription_image');
    }

    // ─── Detalle ─────────────────────────────────────────────────────────────

    public function test_user_can_view_own_prescription(): void
    {
        $prescription = Prescription::create([
            'user_id'           => $this->user->id,
            'doctor_name'       => 'Dr. Test',
            'prescription_date' => now()->subDays(3)->toDateString(),
            'medications'       => 'Paracetamol',
            'status'            => PrescriptionStatus::Pendiente->value,
        ]);

        $response = $this->actingAs($this->user)->get(route('prescriptions.show', $prescription));
        $response->assertStatus(200);
    }

    public function test_user_cannot_view_other_users_prescription(): void
    {
        $otherUser    = User::factory()->create();
        $prescription = Prescription::create([
            'user_id'           => $otherUser->id,
            'doctor_name'       => 'Dr. Test',
            'prescription_date' => now()->subDays(3)->toDateString(),
            'medications'       => 'Paracetamol',
            'status'            => PrescriptionStatus::Pendiente->value,
        ]);

        $response = $this->actingAs($this->user)->get(route('prescriptions.show', $prescription));
        $response->assertStatus(403);
    }

    // ─── Modelo ──────────────────────────────────────────────────────────────

    public function test_prescription_model_status_helpers_work(): void
    {
        $prescription = new Prescription(['status' => PrescriptionStatus::Pendiente->value]);
        $this->assertTrue($prescription->isPending());
        $this->assertFalse($prescription->isValid());
        $this->assertFalse($prescription->isRejected());

        $prescription->status = PrescriptionStatus::Validada->value;
        $this->assertTrue($prescription->isValid());

        $prescription->status = PrescriptionStatus::Rechazada->value;
        $this->assertTrue($prescription->isRejected());
    }
}
