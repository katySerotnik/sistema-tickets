<?php

namespace App\Livewire\Admin;

use App\Models\Ticket;
use Livewire\Component;

class AdminTicketList extends Component
{
    public function closeTicket($ticketId)
    {
        $ticket = Ticket::findOrFail($ticketId);
        $ticket->update(['status' => 'closed']);
    }

    public function openTicket($ticketId)
    {
        $ticket = Ticket::findOrFail($ticketId);
        $ticket->update(['status' => 'open']);
    }

    public function render()
    {
        $tickets = Ticket::with('user')->latest()->get();

        return view('livewire.admin.admin-ticket-list', compact('tickets'));
    }
}
