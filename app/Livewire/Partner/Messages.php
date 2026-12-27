<?php

namespace App\Livewire\Partner;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Messages extends Component
{
    public $conversations = [];

    public $selectedConversation = null;

    public $messages = [];

    public $newMessage = '';

    public $search = '';

    public function mount()
    {
        $this->loadConversations();
    }

    public function loadConversations()
    {
        $query = Conversation::where('partner_id', Auth::id())
            ->with(['student', 'lastMessage'])
            ->orderBy('last_message_at', 'desc');

        if ($this->search) {
            $query->whereHas('student', function ($q) {
                $q->where('name', 'like', '%'.$this->search.'%');
            });
        }

        $this->conversations = $query->get();
    }

    public function selectConversation($conversationId)
    {
        $this->selectedConversation = Conversation::with(['student', 'messages.sender'])
            ->find($conversationId);

        if ($this->selectedConversation) {
            $this->messages = $this->selectedConversation->messages;

            // Mark messages as read
            $this->selectedConversation->markAsRead(Auth::id());

            // Reload conversations to update unread count
            $this->loadConversations();
        }
    }

    public function sendMessage()
    {
        $this->validate([
            'newMessage' => 'required|string|max:5000',
        ]);

        if (! $this->selectedConversation) {
            return;
        }

        // Create the message
        $message = Message::create([
            'conversation_id' => $this->selectedConversation->id,
            'sender_id' => Auth::id(),
            'message' => $this->newMessage,
        ]);

        // Update conversation's last message
        $this->selectedConversation->update([
            'last_message_at' => now(),
            'last_message_id' => $message->id,
        ]);

        // Reload messages
        $this->messages = $this->selectedConversation->messages()->with('sender')->get();

        // Clear input
        $this->newMessage = '';

        // Reload conversations list
        $this->loadConversations();

        // Dispatch event to scroll to bottom
        $this->dispatch('message-sent');
    }

    public function updatedSearch()
    {
        $this->loadConversations();
    }

    public function render()
    {
        return view('livewire.partner.messages');
    }
}
