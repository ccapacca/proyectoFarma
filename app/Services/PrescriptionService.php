<?php

namespace App\Services;

use App\Enums\SalesAnalysisStatus;
use App\Jobs\AnalyzeUploadedFileJob;
use App\Models\Prescription;
use App\Models\SalesAnalysis;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PrescriptionService
{
    public function store(array $data, UploadedFile $file, int $userId): Prescription
    {
        $path = $file->store('prescriptions/' . $userId, 'public');

        $prescription = Prescription::create([
            'user_id'                  => $userId,
            'doctor_name'              => $data['doctor_name'],
            'doctor_license'           => $data['doctor_license'] ?? null,
            'prescription_date'        => $data['prescription_date'],
            'medications'              => $data['medications'],
            'dosage'                   => $data['dosage'] ?? null,
            'prescription_image_url'   => Storage::url($path),
            'status'                   => 'pendiente',
        ]);

        // Si es PDF, dispara análisis IA real con el contenido del archivo
        if ($file->getMimeType() === 'application/pdf' || strtolower($file->getClientOriginalExtension()) === 'pdf') {
            $this->dispatchPrescriptionAnalysis($file, $prescription->id);
        }

        return $prescription;
    }

    private function dispatchPrescriptionAnalysis(UploadedFile $file, int $prescriptionId): void
    {
        try {
            $analysisPath = 'analyses/' . Str::uuid() . '.pdf';
            Storage::put($analysisPath, $file->get());

            $analysis = SalesAnalysis::create([
                'source'            => 'prescription',
                'original_filename' => $file->getClientOriginalName(),
                'file_path'         => $analysisPath,
                'status'            => SalesAnalysisStatus::Pending->value,
                'resultado_json'    => ['prescription_id' => $prescriptionId],
            ]);

            AnalyzeUploadedFileJob::dispatch($analysis);
        } catch (\Throwable $e) {
            // No romper el flujo de receta si el análisis IA falla al despachar
        }
    }

    public function validate(Prescription $prescription, array $data, int $validatorId): Prescription
    {
        $prescription->update([
            'status'           => $data['status'],
            'validation_notes' => $data['validation_notes'] ?? null,
            'validated_by'     => $validatorId,
            'validated_at'     => now(),
        ]);

        return $prescription->fresh();
    }

    public function validateDoctorLicense(string $license): bool
    {
        // In production: call DIGEMID API
        // For now, validate format (CMP-XXXXX)
        return preg_match('/^(CMP|CMO)-\d{4,6}$/', strtoupper($license)) === 1;
    }

    public function isPrescriptionDateValid(\DateTime|string $date): bool
    {
        $prescriptionDate = is_string($date) ? new \DateTime($date) : $date;
        $diffDays = (new \DateTime())->diff($prescriptionDate)->days;
        return $diffDays <= 30;
    }

    public function extractDataFromImage(string $imagePath): array
    {
        // Placeholder for OCR integration (Google Cloud Vision, Tesseract)
        // Returns structured data from the prescription image
        return [
            'doctor_name'       => null,
            'doctor_license'    => null,
            'prescription_date' => null,
            'medications'       => null,
        ];
    }
}
