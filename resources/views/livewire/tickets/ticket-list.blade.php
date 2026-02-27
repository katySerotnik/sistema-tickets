<div class="max-w-xl mx-auto p-6 mt-8">
    <h2 class="text-xl font-bold mb-4">Meus Tickets</h2>

    @forelse($tickets as $ticket)
        <div class="border rounded p-4 mb-3 bg-white shadow-sm">
            <div class="flex justify-between items-center">
                <span class="font-semibold">{{ $ticket->title }}</span>
                <span class="text-xs px-2 py-1 rounded
                    {{ $ticket->status === 'open' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                    {{ $ticket->status === 'open' ? 'Aberto' : 'Fechado' }}
                </span>
            </div>
            <p class="text-gray-500 text-sm mt-1">{{ $ticket->message }}</p>
            <span class="text-xs text-gray-400">Prioridade: {{ ucfirst($ticket->priority) }}</span>
        </div>
    @empty
        <p class="text-gray-500">Nenhum ticket aberto ainda.</p>
    @endforelse
</div>