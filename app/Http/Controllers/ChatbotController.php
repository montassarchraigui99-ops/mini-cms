<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChatMessageRequest;
use App\Services\ChatbotService;
use Illuminate\Http\JsonResponse;

class ChatbotController extends Controller
{
    public function __construct(private readonly ChatbotService $chatbot) {}

    public function message(ChatMessageRequest $request): JsonResponse
    {
        /** @var string $message */
        $message = $request->validated('message');

        return response()->json($this->chatbot->answer($message, $request->user()));
    }
}
