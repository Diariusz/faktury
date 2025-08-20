<div class="mt-4">
    <x-input-label for="name" value="Nazwa" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
        value="{{ old('name', $client->name ?? '') }}" required />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="address" value="Adres" />
    <x-text-input id="address" name="address" type="text" class="mt-1 block w-full"
        value="{{ old('address', $client->address ?? '') }}" />
    <x-input-error :messages="$errors->get('address')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="nip" value="NIP" />
    <x-text-input id="nip" name="nip" type="text" class="mt-1 block w-full"
        value="{{ old('nip', $client->nip ?? '') }}" />
    <x-input-error :messages="$errors->get('nip')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="email" value="E-mail" />
    <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
        value="{{ old('email', $client->email ?? '') }}" />
    <x-input-error :messages="$errors->get('email')" class="mt-2" />
</div>

<div class="mt-4">
    <x-input-label for="phone" value="Telefon" />
    <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full"
        value="{{ old('phone', $client->phone ?? '') }}" />
    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
</div>
