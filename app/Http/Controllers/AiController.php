<?php

namespace App\Http\Controllers;

use App\Models\AiConversation;
use App\Services\AiHealthService;
use Illuminate\Http\Request;

class AiController extends Controller
{
    public function __construct(private AiHealthService $aiService) {}

    public function chat()
    {
        $history = AiConversation::where('user_id', auth()->id())
            ->latest()
            ->limit(20)
            ->get()
            ->reverse()
            ->values();

        return view('health-ai.chat', compact('history'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|min:2|max:1000',
        ]);

        $result = $this->aiService->chat($request->message, auth()->id());

        return response()->json([
            'response'     => $result['response'],
            'is_emergency' => $result['is_emergency'],
        ]);
    }

    public function history()
    {
        $conversations = AiConversation::where('user_id', auth()->id())
            ->latest()
            ->paginate(20);

        return response()->json($conversations);
    }
}
