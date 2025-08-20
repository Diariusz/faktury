<x-app-layout>
    <x-slot name="header">Lista kontrahentów</x-slot>
        <x-container>
            <a href="{{ route('clients.create') }}" class="btn bg-blue-500 text-white px-4 py-2 rounded">+ Dodaj kontrahenta</a>
            <x-panel class="mt-6">
                <table class="table-auto w-full mt-6 border">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="px-2 py-1 border">Nazwa</th>
                            <th class="px-2 py-1 border">Adres</th>
                            <th class="px-2 py-1 border">NIP</th>
                            <th class="px-2 py-1 border">email</th>
                            <th class="px-2 py-1 border">telefon</th>
                            <th class="px-2 py-1 border">Akcje</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($clients as $c)
                            <tr>
                                <td class="border px-2 py-1">{{ $c->name }}</td>
                                <td class="border px-2 py-1">{{ $c->address }}</td>
                                <td class="border px-2 py-1">{{ $c->nip }}</td>
                                <td class="border px-2 py-1">{{ $c->email }}</td>
                                <td class="border px-2 py-1">{{ $c->phone }}</td>
                                <td class="border px-2 py-1">
                                    <a href="{{ route('clients.edit', $c) }}" class="text-blue-600 underline">Edytuj</a>

                                    <form action="{{ route('clients.destroy', $c) }}" method="POST"
                                        class="inline ml-3"
                                        onsubmit="return confirm('Usunąć tego kontrahenta?');">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 underline">Usuń</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $clients->links() }}
            </x-panel>
        </x-container>
</x-app-layout>
