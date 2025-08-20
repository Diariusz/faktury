<x-app-layout>
    <x-slot name="header">Edytuj kontrahenta</x-slot>
    <x-container>
        <x-panel>
            {{-- EDYCJA --}}
            <form method="POST" action="{{ route('clients.update', $client) }}" class="max-w-md">
                @csrf
                @method('PUT')

                @include('clients._form', ['client' => $client])

                <div class="mt-6">
                    <x-primary-button type="submit">Zapisz zmiany</x-primary-button>
                </div>
            </form>

            {{-- USUWANIE (osobny formularz, NIE wewnątrz powyższego) --}}
            <form method="POST" action="{{ route('clients.destroy', $client) }}" class="max-w-md mt-4"
                onsubmit="return confirm('Na pewno usunąć kontrahenta?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 rounded bg-red-600 text-white">Usuń</button>
            </form>
        </x-panel>  
    </x-container>
</x-app-layout>