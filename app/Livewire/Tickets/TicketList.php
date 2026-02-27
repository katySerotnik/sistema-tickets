<?php

namespace App\Livewire\Tickets;

use Livewire\Component;

class TicketList extends Component
{
    public function render()
    {
        $tickets = auth()->user()->tickets()->latest()->get();

        return view('livewire.tickets.ticket-list', compact('tickets'));
    }
}