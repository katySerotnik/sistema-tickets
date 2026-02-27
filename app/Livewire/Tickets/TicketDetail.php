<?php

namespace App\Livewire\Tickets;

use App\Models\Ticket;
use App\Models\TicketReply;
use Livewire\Component;

class TicketDetail extends Component
{
    public Ticket $ticket;
    public string $reply = '';

    public function mount($ticketId)
    {
        $this->ticket = Ticket::with(['user', 'replies.user'])->findOrFail($ticketId);
    }

    protected $rules = [
        'reply' => 'required|min:5',
    ];

    public function submitReply()
    {
        $this->validate();

        TicketReply::create([
            'ticket_id' => $this->ticket->id,
            'user_id'   => auth()->id(),
            'message'   => $this->reply,
        ]);

        $this->ticket = Ticket::with(['user', 'replies.user'])->findOrFail($this->ticket->id);
        $this->reset('reply');
        session()->flash('success', 'Resposta enviada com sucesso!');
    }

    public function render()
    {
        return view('livewire.tickets.ticket-detail');
    }
}
