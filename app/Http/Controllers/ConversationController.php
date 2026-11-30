<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageRequest;
use App\Models\ChatMessage;
use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ConversationController extends Controller
{
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();

        $conversations = Conversation::query()
            ->with([
                'request',
                'client',
                'supplier',
                'latestMessage.sender',
            ])
            ->where(fn ($query) => $query
                ->where('client_id', $user->id)
                ->orWhere('supplier_id', $user->id))
            ->latest()
            ->get();

        return view('conversations.index', ['conversations' => $conversations]);
    }

    public function show(Conversation $conversation): View
    {
        $this->authorize('view', $conversation);

        $conversation->load([
            'request',
            'client',
            'supplier',
            'messages' => fn ($query) => $query->with('sender')->oldest(),
        ]);

        return view('conversations.show', ['conversation' => $conversation]);
    }

    public function store(StoreMessageRequest $messageRequest, Conversation $conversation): RedirectResponse
    {
        $this->authorize('send', $conversation);

        $data = [
            'conversation_id' => $conversation->id,
            'sender_id' => Auth::id(),
            'body' => $messageRequest->validated('body'),
        ];

        if ($messageRequest->hasFile('attachment')) {
            $data['attachment_path'] = $messageRequest->file('attachment')->store('messages', 'public');
        }

        ChatMessage::query()->create($data);

        return redirect()->route('conversations.show', $conversation)
            ->with('success', 'Votre message a été envoyé.');
    }
}
