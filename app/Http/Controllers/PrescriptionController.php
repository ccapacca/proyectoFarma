<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePrescriptionRequest;
use App\Models\Prescription;
use App\Services\EmailService;
use App\Services\PrescriptionService;

class PrescriptionController extends Controller
{
    public function __construct(
        private PrescriptionService $prescriptionService,
        private EmailService        $emailService
    ) {}

    public function index()
    {
        $prescriptions = Prescription::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('prescriptions.index', compact('prescriptions'));
    }

    public function upload()
    {
        return view('prescriptions.upload');
    }

    public function store(StorePrescriptionRequest $request)
    {
        if (!$this->prescriptionService->isPrescriptionDateValid($request->prescription_date)) {
            return back()->with('error', 'La receta tiene más de 30 días y no es válida para compras.');
        }

        $prescription = $this->prescriptionService->store(
            $request->all(),
            $request->file('prescription_image'),
            auth()->id()
        );

        return redirect()->route('prescriptions.show', $prescription->id)
            ->with('success', 'Receta subida exitosamente. Será validada en las próximas 24 horas.');
    }

    public function show(Prescription $prescription)
    {
        abort_unless($prescription->user_id === auth()->id(), 403);
        return view('prescriptions.show', compact('prescription'));
    }
}
