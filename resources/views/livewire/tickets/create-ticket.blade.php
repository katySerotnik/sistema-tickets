<div class="max-w-xl mx-auto p-6 bg-white rounded shadow mt-8">
    <h2 class="text-xl font-bold mb-4">Abrir Ticket</h2>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="submit">
        <div class="mb-4">
            <label class="block font-medium mb-1">Título</label>
            <input wire:model="title" type="text"
                class="w-full border rounded p-2 focus:outline-none focus:ring">
            @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block font-medium mb-1">Mensagem</label>
            <textarea wire:model="message" rows="4"
                class="w-full border rounded p-2 focus:outline-none focus:ring"></textarea>
            @error('message') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="block font-medium mb-1">Prioridade</label>
            <select wire:model="priority" class="w-full border rounded p-2">
                <option value="low">Baixa</option>
                <option value="medium">Média</option>
                <option value="high">Alta</option>
            </select>
        </div>

        <button type="submit"
            class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
            Enviar Ticket
        </button>
    </form>
</div>