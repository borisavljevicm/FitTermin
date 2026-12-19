{{-- Zajednička forma za salu. $room je null pri kreiranju. --}}
@csrf

<div>
    <x-input-label for="name" value="Naziv" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $room?->name)" required maxlength="100" />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>

<div>
    <x-input-label for="capacity" value="Kapacitet" />
    <x-text-input id="capacity" name="capacity" type="number" min="1" class="mt-1 block w-full" :value="old('capacity', $room?->capacity)" required />
    <x-input-error :messages="$errors->get('capacity')" class="mt-2" />
</div>

<div>
    <x-input-label for="description" value="Opis" />
    <textarea id="description" name="description" rows="3" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $room?->description) }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>
