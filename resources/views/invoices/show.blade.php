<x-app-layout>
    <x-slot name="header">Faktura {{ $invoice->number }}</x-slot>

    <x-container>
        <x-panel>
        <div class="mt-2 text-sm text-gray-600">
            Wystawiona: {{ $invoice->issue_date }} • Termin: {{ $invoice->payment_date ?? '—' }} • Status: {{ $invoice->status }}
        </div>

        <div class="mt-4 grid grid-cols-2 gap-6">
            <div>
                <h3 class="font-semibold">Sprzedawca</h3>
                <p>{{ $invoice->user->company_name }}<br>
                {{ $invoice->user->company_address }}<br>
                NIP: {{ $invoice->user->company_nip }}</p>
            </div>
            <div>
                <h3 class="font-semibold">Nabywca</h3>
                <p>{{ $invoice->client->name }}<br>
                {{ $invoice->client->address }}<br>
                NIP: {{ $invoice->client->nip }}</p>
            </div>
        </div>

        <table class="table-auto w-full mt-6 border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-2 py-1">Nazwa</th>
                    <th class="border px-2 py-1">Ilość</th>
                    <th class="border px-2 py-1">Jm</th>
                    <th class="border px-2 py-1">Netto</th>
                    <th class="border px-2 py-1">VAT</th>
                    <th class="border px-2 py-1">Brutto</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $it)
                <tr>
                    <td class="border px-2 py-1">{{ $it->name }}</td>
                    <td class="border px-2 py-1">{{ $it->quantity }}</td>
                    <td class="border px-2 py-1">{{ $it->unit }}</td>
                    <td class="border px-2 py-1">{{ number_format($it->value_netto,2,',',' ') }}</td>
                    <td class="border px-2 py-1">{{ number_format($it->value_vat,2,',',' ') }}</td>
                    <td class="border px-2 py-1">{{ number_format($it->value_brutto,2,',',' ') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-right border px-2 py-1">Razem</th>
                    <th class="border px-2 py-1">{{ number_format($invoice->total_netto,2,',',' ') }}</th>
                    <th class="border px-2 py-1">{{ number_format($invoice->total_vat,2,',',' ') }}</th>
                    <th class="border px-2 py-1">{{ number_format($invoice->total_brutto,2,',',' ') }}</th>
                </tr>
            </tfoot>
        </table>
    </x-panel>
    </x-container>    
</x-app-layout>
