<x-app-layout>
    <x-slot name="header">Dodaj kontrahenta</x-slot>
    <x-container>
        <x-panel>
            <form method="POST" action="{{ route('clients.store') }}" class="max-w-md">
                @csrf   {{-- ⬅⬅⬅ TO MUSI BYĆ --}}

                @include('clients._form') {{-- w partialu NIE dawaj już @csrf, żeby nie dublować --}}

                <div class="mt-6">
                    <x-primary-button>Zapisz</x-primary-button>
                </div>
            </form>
        </x-panel>
    </x-container>            
</x-app-layout>
