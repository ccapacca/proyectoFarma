<?php

namespace App\Services;

use App\Models\AiConversation;
use Illuminate\Support\Facades\Http;

class AiHealthService
{
    private string $apiKey;
    private string $model;
    private string $endpoint;
    private int $maxTokens;
    private float $temperature;

    public function __construct()
    {
        $this->apiKey      = config('services.groq.api_key');
        $this->model       = config('services.groq.model', 'llama3-8b-8192');
        $this->endpoint    = config('services.groq.endpoint', 'https://api.groq.com/openai/v1/chat/completions');
        $this->maxTokens   = (int) config('services.groq.max_tokens', 1000);
        $this->temperature = (float) config('services.groq.temperature', 0.7);
    }

    public function chat(string $userMessage, int $userId): array
    {
        $systemPrompt = "Eres un asistente de salud de la Farmacia Universal ubicada en Lima, Perú. "
            . "ÚNICAMENTE puedes responder preguntas relacionadas a salud, síntomas, medicamentos, enfermedades y bienestar físico. "
            . "Si el usuario pregunta sobre cualquier otro tema (tecnología, deportes, política, entretenimiento, etc.), debes responder: "
            . "'Lo siento, solo puedo ayudarte con consultas de salud, síntomas y medicamentos. Para otros temas, consulta otras fuentes.' "
            . "Responde siempre en español peruano. Sé empático y claro. "
            . "Siempre incluye al final: 'Esta información no reemplaza la consulta con un médico profesional.' "
            . "Si detectas una emergencia médica, indica claramente que llamen al 106 (SAMU) o vayan a urgencias.";

        try {
            $response = Http::timeout(30)->withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type'  => 'application/json',
            ])->post($this->endpoint, [
                'model'       => $this->model,
                'messages'    => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userMessage],
                ],
                'max_tokens'  => $this->maxTokens,
                'temperature' => $this->temperature,
            ]);

            if ($response->failed()) {
                throw new \Exception('Error al conectar con el servicio de IA: ' . $response->status());
            }

            $content     = $response->json('choices.0.message.content', 'No pude procesar tu consulta. Por favor intenta de nuevo.');
            $isEmergency = $this->detectEmergency($userMessage);

            AiConversation::create([
                'user_id'      => $userId,
                'message'      => $userMessage,
                'response'     => $content,
                'is_emergency' => $isEmergency,
            ]);

            return [
                'response'     => $content,
                'is_emergency' => $isEmergency,
            ];
        } catch (\Exception $e) {
            return [
                'response'     => 'Lo siento, el servicio de IA no está disponible en este momento. Por favor, consulta con un farmacéutico.',
                'is_emergency' => false,
                'error'        => $e->getMessage(),
            ];
        }
    }

    private function detectEmergency(string $message): bool
    {
        $keywords = [
            'infarto', 'ataque cardíaco', 'ataque al corazón', 'accidente cerebrovascular',
            'acv', 'derrame cerebral', 'dificultad respiratoria', 'no puedo respirar',
            'asfixia', 'hemorragia', 'sangrado intenso', 'envenenamiento', 'intoxicación grave',
            'pérdida de conciencia', 'desmayo', 'convulsiones', 'epilepsia severa',
            'sobredosis', 'me voy a morir', 'dolor en el pecho', 'brazo izquierdo dormido',
            'parálisis', 'no veo bien', 'visión doble',
        ];

        $lower = strtolower($message);
        foreach ($keywords as $keyword) {
            if (str_contains($lower, $keyword)) {
                return true;
            }
        }

        return false;
    }

    public function suggestMedicines(string $symptoms): array
    {
        $prompt = "Basado en los síntomas: '{$symptoms}', ¿cuáles son los medicamentos de venta libre más comunes que se podrían considerar? Lista hasta 5 medicamentos genéricos con su indicación. Responde en formato JSON con la estructura: [{\"name\": \"\", \"indication\": \"\"}]";

        try {
            $response = Http::timeout(20)->withHeaders([
                'Authorization' => 'Bearer ' . $this->apiKey,
            ])->post($this->endpoint, [
                'model'       => $this->model,
                'messages'    => [
                    ['role' => 'user', 'content' => $prompt],
                ],
                'max_tokens'  => 500,
                'temperature' => 0.3,
            ]);

            $content = $response->json('choices.0.message.content', '[]');
            return json_decode($content, true) ?? [];
        } catch (\Exception $e) {
            return [];
        }
    }
}
