<div class="max-w-2xl mx-auto p-6 mt-8">

    {{-- Detalhes do Ticket --}}
    <div class="bg-white rounded shadow p-6 mb-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">{{ $ticket->title }}</h2>
            <span class="text-xs px-2 py-1 rounded
                {{ $ticket->status === 'open' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                {{ $ticket->status === 'open' ? 'Aberto' : 'Fechado' }}
            </span>
        </div>
        <p class="text-gray-600">{{ $ticket->message }}</p>
        <span class="text-xs text-gray-400 mt-2 block">Aberto por {{ $ticket->user->name }}</span>
    </div>

    {{-- Respostas --}}
    <div class="mb-6">
        <h3 class="font-semibold text-lg mb-3">Respostas</h3>

        @forelse($ticket->replies as $reply)
            <div class="bg-white border rounded p-4 mb-3 shadow-sm">
                <div class="flex justify-between items-center mb-1">
                    <span class="font-medium text-sm">{{ $reply->user->name }}</span>
                    <span class="text-xs text-gray-400">{{ $reply->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-gray-600 text-sm">{{ $reply->message }}</p>
            </div>
        @empty
            <p class="text-gray-500 text-sm">Nenhuma resposta ainda.</p>
        @endforelse
    </div>

    {{-- Formulário de Resposta --}}
    @if($ticket->status === 'open')
        <div class="bg-white rounded shadow p-6">
            <h3 class="font-semibold mb-3">Adicionar Resposta</h3>

            @if(session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <form wire:submit.prevent="submitReply">
                <textarea wire:model="reply" rows="3"
                    class="w-full border rounded p-2 focus:outline-none focus:ring"
                    placeholder="Digite sua resposta..."></textarea>
                @error('reply') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

                <button type="submit"
                    class="mt-3 bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    Enviar Resposta
                </button>
            </form>
        </div>
    @endif
</div>