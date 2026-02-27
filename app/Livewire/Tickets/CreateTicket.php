<?php

namespace App\Livewire\Tickets;

use App\Models\Ticket;
use Livewire\Component;

class CreateTicket extends Component
{
    public string $title = '';
    public string $message = '';
    public string $priority = 'low';

    protected $rules = [
        'title'    => 'required|min:5',
        'message'  => 'required|min:10',
        'priority' => 'required|in:low,medium,high',
    ];

    public function submit()
    {
        $this->validate();

        Ticket::create([
            'user_id'  => auth()->id(),
            'title'    => $this->title,
            'message'  => $this->message,
            'priority' => $this->priority,
            'status'   => 'open',
        ]);

        $this->reset(['title', 'message', 'priority']);
        session()->flash('success', 'Ticket criado com sucesso!');
    }

    public function render()
    {
        return view('livewire.tickets.create-ticket');
    }
}