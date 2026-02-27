<div class="max-w-4xl mx-auto p-6 mt-8">
    <h2 class="text-2xl font-bold mb-6">Painel Admin — Todos os Tickets</h2>

    @forelse($tickets as $ticket)
        <div class="border rounded p-4 mb-4 bg-white shadow-sm">
            <div class="flex justify-between items-center">
                <div>
                    <span class="font-semibold text-lg">{{ $ticket->title }}</span>
                    <span class="ml-2 text-sm text-gray-500">por {{ $ticket->user->name }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs px-2 py-1 rounded
                        {{ $ticket->priority === 'high' ? 'bg-red-100 text-red-700' : 
                          ($ticket->priority === 'medium' ? 'bg-yellow-100 text-yellow-700' : 
                           'bg-blue-100 text-blue-700') }}">
                        {{ ucfirst($ticket->priority) }}
                    </span>
                    <span class="text-xs px-2 py-1 rounded
                        {{ $ticket->status === 'open' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                        {{ $ticket->status === 'open' ? 'Aberto' : 'Fechado' }}
                    </span>
                </div>
            </div>

            <p class="text-gray-600 mt-2">{{ $ticket->message }}</p>

            <div class="mt-3 flex gap-2">
                <a href="{{ route('tickets.show', $ticket->id) }}"
                    class="bg-blue-600 text-white text-sm px-4 py-1 rounded hover:bg-blue-700">
                    Ver Ticket
                </a>

                @if($ticket->status === 'open')
                    <button wire:click="closeTicket({{ $ticket->id }})"
                        class="bg-red-500 text-white text-sm px-4 py-1 rounded hover:bg-red-600">
                        Fechar Ticket
                    </button>
                @else
                    <button wire:click="openTicket({{ $ticket->id }})"
                        class="bg-green-500 text-white text-sm px-4 py-1 rounded hover:bg-green-600">
                        Reabrir Ticket
                    </button>
                @endif
            </div>
        </div>
    @empty
        <p class="text-gray-500">Nenhum ticket encontrado.</p>
    @endforelse
</div>