<x-app-layout>
    <x-slot name="header">Faktury</x-slot>
    <x-container>
        <x-panel>
    
            <a href="{{ route('invoices.create') }}" 
            class="btn bg-blue-600 text-white px-4 py-2 rounded">+ Nowa faktura</a>

            <table class="table-auto w-full mt-6 border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-2 py-1">Numer</th>
                        <th class="border px-2 py-1">Kontrahent</th>
                        <th class="border px-2 py-1">Data</th>
                        <th class="border px-2 py-1">Brutto</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoices as $inv)
                        <tr>
                            <td class="border px-2 py-1">
                                <a class="text-blue-700 underline" 
                                href="{{ route('invoices.show',$inv) }}">{{ $inv->number }}</a>
                            </td>
                            <td class="border px-2 py-1">{{ $inv->client->name }}</td>
                            <td class="border px-2 py-1">{{ $inv->issue_date }}</td>
                            <td class="border px-2 py-1">{{ number_format($inv->total_brutto,2,',',' ') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $invoices->links() }}
        </x-panel>
    </x-container>
</x-app-layout>
