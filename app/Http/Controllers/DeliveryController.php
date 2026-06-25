<?php

namespace App\Http\Controllers;

use App\Models\Delivery;
use App\Models\Order;
use App\Services\EmailService;
use App\Services\StorageService;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    public function __construct(
        private EmailService   $emailService,
        private StorageService $storageService
    ) {}

    public function todayAssignments()
    {
        $deliveries = Delivery::with('order.user', 'order.items.product')
            ->where('repartidor_id', auth()->id())
            ->whereIn('status', ['asignado', 'en_transito'])
            ->latest()
            ->get();

        return view('deliveries.today', compact('deliveries'));
    }

    public function markDelivered(Request $request, Delivery $delivery)
    {
        abort_unless($delivery->repartidor_id === auth()->id(), 403);
        abort_unless(in_array($delivery->status, ['asignado', 'en_transito']), 422);

        $request->validate(['delivery_notes' => 'nullable|string|max:500']);

        $delivery->update([
            'status'        => 'entregado',
            'delivered_at'  => now(),
            'delivery_notes' => $request->delivery_notes,
        ]);

        $delivery->order->update(['status' => 'entregado']);

        $this->emailService->sendDeliveryNotification($delivery->order, 'Entregado');

        return back()->with('success', 'Entrega confirmada exitosamente.');
    }

    public function uploadConfirmationPhoto(Request $request, Delivery $delivery)
    {
        abort_unless($delivery->repartidor_id === auth()->id(), 403);

        $request->validate(['photo' => 'required|image|max:5120']);

        $url = $this->storageService->uploadDeliveryPhoto($request->file('photo'), $delivery->id);

        $delivery->update(['confirmation_photo_url' => $url]);

        return back()->with('success', 'Foto de confirmación subida.');
    }

    public function rate(Request $request, Delivery $delivery)
    {
        abort_unless($delivery->order->user_id === auth()->id(), 403);
        abort_unless($delivery->status === 'entregado', 422);

        $request->validate(['rating' => 'required|integer|min:1|max:5']);

        $delivery->update(['rating' => $request->rating]);

        return back()->with('success', '¡Gracias por calificar el servicio!');
    }

    public function notifyStatusChange(Request $request)
    {
        $delivery = Delivery::find($request->delivery_id);
        if ($delivery && $request->status) {
            $delivery->update(['status' => $request->status]);
        }
        return response()->json(['status' => 'ok']);
    }
}
