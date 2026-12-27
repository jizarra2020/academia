<?php

namespace App\Livewire\Account;

use App\Models\Conversation;
use Livewire\Component;

class Messages extends Component
{
    public $activeConversationId;

    public $search = '';

    public $messageText = '';

    protected $queryString = ['activeConversationId' => ['except' => '']];

    public function mount()
    {
        // Auto-select latest conversation if available and none selected
        if (! $this->activeConversationId) {
            $latest = $this->conversations->first();
            if ($latest) {
                $this->selectConversation($latest->id);
            }
        }
    }

    public function getConversationsProperty()
    {
        $userId = auth()->id();

        return Conversation::where('student_id', $userId)
            ->orWhere('partner_id', $userId)
            ->with(['student', 'partner', 'lastMessage'])
            ->orderByDesc('last_message_at')
            ->get()
            ->filter(function ($conversation) use ($userId) {
                $otherUser = $conversation->otherUser($userId);

                return empty($this->search) || stripos($otherUser->name, $this->search) !== false;
            });
    }

    public function getActiveConversationProperty()
    {
        if (! $this->activeConversationId) {
            return null;
        }

        return Conversation::find($this->activeConversationId);
    }

    public function getMessagesProperty()
    {
        if (! $this->activeConversation) {
            return collect();
        }

        return $this->activeConversation->messages()
            ->with('sender')
            ->get();
    }

    public function selectConversation($conversationId)
    {
        $this->activeConversationId = $conversationId;
        $conversation = Conversation::find($conversationId);

        if ($conversation) {
            $conversation->markAsRead(auth()->id());
        }
    }

    public function sendMessage()
    {
        $this->validate([
            'messageText' => 'required|string|max:1000',
        ]);

        if (! $this->activeConversation) {
            return;
        }

        $message = $this->activeConversation->messages()->create([
            'sender_id' => auth()->id(),
            'message' => $this->messageText,
            'is_read' => false,
        ]);

        // Update conversation timestamp
        $this->activeConversation->update([
            'last_message_at' => now(),
            'last_message_id' => $message->id,
        ]);

        $this->messageText = '';

        // In a real app, you might emit an event or broadcast notification here
    }

    public function render()
    {
        return view('livewire.account.messages')
            ->layout('layouts.account');
    }
}
