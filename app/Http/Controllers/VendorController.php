<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Prescription;
use App\Models\User;
use App\Services\EmailService;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function __construct(private EmailService $emailService) {}

    public function pendingPrescriptions()
    {
        $prescriptions = Prescription::with('user')
            ->where('status', 'pendiente')
            ->latest()
            ->paginate(15);

        return view('vendor.prescriptions', compact('prescriptions'));
    }

    public function validatePrescription(Request $request, Prescription $prescription)
    {
        $request->validate([
            'status'           => 'required|in:validada,rechazada',
            'validation_notes' => 'nullable|string|max:500',
        ]);

        $prescription->update([
            'status'           => $request->status,
            'validation_notes' => $request->validation_notes,
            'validated_by'     => auth()->id(),
            'validated_at'     => now(),
        ]);

        AuditLog::record('prescription_validated', 'prescriptions', $prescription->id,
            ['status' => 'pendiente'],
            ['status' => $request->status]
        );

        $this->emailService->sendPrescriptionResult($prescription->fresh('user'));

        $action = $request->status === 'validada' ? 'aprobada' : 'rechazada';

        return back()->with('success', "Receta {$action} exitosamente.");
    }

    public function pendingDeliveries()
    {
        $deliveries = Delivery::with('order.user')
            ->where('status', 'pendiente')
            ->latest()
            ->get();

        $repartidores = User::where('role', 'repartidor')
            ->where('status', 'activo')
            ->get();

        return view('vendor.deliveries', compact('deliveries', 'repartidores'));
    }

    public function assignDelivery(Request $request)
    {
        $request->validate([
            'delivery_id'   => 'required|exists:deliveries,id',
            'repartidor_id' => 'required|exists:users,id',
        ]);

        $delivery = Delivery::findOrFail($request->delivery_id);
        $delivery->update([
            'repartidor_id' => $request->repartidor_id,
            'status'        => 'asignado',
            'assigned_at'   => now(),
        ]);

        $delivery->order->update(['status' => 'despachado']);

        AuditLog::record('delivery_assigned', 'deliveries', $delivery->id, null, [
            'repartidor_id' => $request->repartidor_id,
        ]);

        return back()->with('success', 'Repartidor asignado exitosamente.');
    }
}
