<?php

namespace Tests\Unit;

use App\Enums\DeliveryStatus;
use App\Enums\OrderStatus;
use App\Enums\PrescriptionStatus;
use App\Enums\SalesAnalysisStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use PHPUnit\Framework\TestCase;

class EnumTest extends TestCase
{
    // ─── OrderStatus ──────────────────────────────────────────────────────────

    public function test_order_status_values_match_database_strings(): void
    {
        $this->assertSame('pendiente',  OrderStatus::Pendiente->value);
        $this->assertSame('procesando', OrderStatus::Procesando->value);
        $this->assertSame('despachado', OrderStatus::Despachado->value);
        $this->assertSame('entregado',  OrderStatus::Entregado->value);
        $this->assertSame('cancelado',  OrderStatus::Cancelado->value);
    }

    public function test_order_status_labels_are_not_empty(): void
    {
        foreach (OrderStatus::cases() as $case) {
            $this->assertNotEmpty($case->label(), "Label vacío para {$case->name}");
        }
    }

    public function test_order_status_cancellable_only_for_early_states(): void
    {
        $this->assertTrue(OrderStatus::Pendiente->cancellable());
        $this->assertTrue(OrderStatus::Procesando->cancellable());
        $this->assertFalse(OrderStatus::Despachado->cancellable());
        $this->assertFalse(OrderStatus::Entregado->cancellable());
        $this->assertFalse(OrderStatus::Cancelado->cancellable());
    }

    public function test_order_status_validation_rule_contains_all_values(): void
    {
        $rule = OrderStatus::validationRule();
        $this->assertStringStartsWith('in:', $rule);

        foreach (OrderStatus::cases() as $case) {
            $this->assertStringContainsString($case->value, $rule);
        }
    }

    public function test_order_status_try_from_returns_null_for_invalid(): void
    {
        $this->assertNull(OrderStatus::tryFrom('invalido'));
        $this->assertNull(OrderStatus::tryFrom(''));
    }

    // ─── DeliveryStatus ───────────────────────────────────────────────────────

    public function test_delivery_status_values_match_database_strings(): void
    {
        $this->assertSame('pendiente',   DeliveryStatus::Pendiente->value);
        $this->assertSame('asignado',    DeliveryStatus::Asignado->value);
        $this->assertSame('en_transito', DeliveryStatus::EnTransito->value);
        $this->assertSame('entregado',   DeliveryStatus::Entregado->value);
        $this->assertSame('fallo',       DeliveryStatus::Fallo->value);
    }

    public function test_delivery_status_en_transito_label_has_accent(): void
    {
        $this->assertSame('En Tránsito', DeliveryStatus::EnTransito->label());
    }

    // ─── PrescriptionStatus ───────────────────────────────────────────────────

    public function test_prescription_status_values_are_correct(): void
    {
        $this->assertSame('pendiente', PrescriptionStatus::Pendiente->value);
        $this->assertSame('validada',  PrescriptionStatus::Validada->value);
        $this->assertSame('rechazada', PrescriptionStatus::Rechazada->value);
    }

    // ─── UserRole ────────────────────────────────────────────────────────────

    public function test_user_role_covers_all_system_roles(): void
    {
        $values = array_column(UserRole::cases(), 'value');
        $this->assertContains('cliente',    $values);
        $this->assertContains('vendedor',   $values);
        $this->assertContains('repartidor', $values);
        $this->assertContains('admin',      $values);
    }

    // ─── UserStatus ──────────────────────────────────────────────────────────

    public function test_user_status_active_values_include_activo_and_email_verificado(): void
    {
        $actives = UserStatus::activeValues();
        $this->assertContains('activo',           $actives);
        $this->assertContains('email_verificado', $actives);
        $this->assertNotContains('registrado',    $actives);
        $this->assertNotContains('suspendido',    $actives);
    }

    // ─── SalesAnalysisStatus ─────────────────────────────────────────────────

    public function test_sales_analysis_status_values_are_correct(): void
    {
        $this->assertSame('pending',   SalesAnalysisStatus::Pending->value);
        $this->assertSame('extracted', SalesAnalysisStatus::Extracted->value);
        $this->assertSame('error',     SalesAnalysisStatus::Error->value);
    }

    // ─── Color method ─────────────────────────────────────────────────────────

    public function test_order_status_colors_are_defined_for_all_cases(): void
    {
        foreach (OrderStatus::cases() as $case) {
            $this->assertNotEmpty($case->color(), "Color vacío para {$case->name}");
        }
    }
}
