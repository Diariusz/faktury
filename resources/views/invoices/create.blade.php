<x-app-layout>
    <x-slot name="header">Nowa faktura</x-slot>
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
    
    <x-container>
        <x-panel>
        
        <form method="POST" action="{{ route('invoices.store') }}" id="invoice-form" class="space-y-4">
            @csrf

            <div>
                <x-input-label for="client_id" value="Kontrahent" />
                <select id="client_id" name="client_id" class="mt-1 block w-full">
                    @foreach($clients as $cl)
                        <option value="{{ $cl->id }}">{{ $cl->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('client_id')" class="mt-2" />
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div>
                    <x-input-label for="issue_date" value="Data wystawienia" />
                    <x-text-input id="issue_date" type="date" name="issue_date" class="mt-1 block w-full" value="{{ now()->toDateString() }}" required />
                    <x-input-error :messages="$errors->get('issue_date')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="sale_date" value="Data sprzedaży" />
                    <x-text-input id="sale_date" type="date" name="sale_date" class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->get('sale_date')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="payment_date" value="Termin płatności" />
                    <x-text-input id="payment_date" type="date" name="payment_date" class="mt-1 block w-full" />
                    <x-input-error :messages="$errors->get('payment_date')" class="mt-2" />
                </div>
            </div>

            <div>
                <x-input-label for="payment_method" value="Metoda płatności" />
                <x-text-input id="payment_method" name="payment_method" class="mt-1 block w-full" value="przelew" required />
                <x-input-error :messages="$errors->get('payment_method')" class="mt-2" />
            </div>

            <h3 class="text-lg font-semibold mt-6">Pozycje</h3>
            <table id="items" class="table-auto w-full border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-2 py-1">Nazwa</th>
                        <th class="border px-2 py-1">Ilość</th>
                        <th class="border px-2 py-1">Jm</th>
                        <th class="border px-2 py-1">Cena netto</th>
                        <th class="border px-2 py-1">VAT %</th>
                        <th class="border px-2 py-1"></th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
            <button type="button" id="add" class="mt-2 px-3 py-1 bg-gray-200 rounded">+ Dodaj pozycję</button>

            <div class="mt-6">
                <x-primary-button type="submit">Zapisz fakturę</x-primary-button>
            </div>
        </form>
    
        </x-panel>
    </x-container>

    </div>
    <script>
    const tbody = document.querySelector('#items tbody');
    const addBtn = document.getElementById('add');
    function addRow() {
        const i = tbody.children.length;
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="border px-2 py-1"><input name="items[${i}][name]" class="w-full" required></td>
            <td class="border px-2 py-1"><input type="number" step="0.001" name="items[${i}][quantity]" value="1" class="w-full" required></td>
            <td class="border px-2 py-1"><input name="items[${i}][unit]" value="szt." class="w-full"></td>
            <td class="border px-2 py-1"><input type="number" step="0.01" name="items[${i}][unit_price_netto]" value="0.00" class="w-full" required></td>
            <td class="border px-2 py-1"><input type="number" step="0.01" name="items[${i}][vat_rate]" value="23" class="w-full" required></td>
            <td class="border px-2 py-1"><button type="button" onclick="this.closest('tr').remove()">Usuń</button></td>
        `;
        tbody.appendChild(tr);
    }
    addBtn.addEventListener('click', addRow);
    // Dodaj pierwszą pustą pozycję na starcie:
    addRow();
    </script>
</x-app-layout>
