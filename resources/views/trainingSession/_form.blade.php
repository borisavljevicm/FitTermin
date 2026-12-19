{{-- Zajednička forma za kreiranje i izmenu termina. $trainingSession je null pri kreiranju. --}}
@php
    $value = fn (string $field, $default = null) => old($field, $trainingSession?->{$field} ?? $default);
    $dateValue = fn (string $field) => old($field, $trainingSession?->{$field}?->format('Y-m-d\TH:i'));
    $selectClass = 'mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm';
@endphp

@csrf

<div>
    <x-input-label for="training_type_id" value="Tip treninga" />
    <select id="training_type_id" name="training_type_id" class="{{ $selectClass }}" required>
        <option value="">— izaberite —</option>
        @foreach ($trainingTypes as $type)
            <option value="{{ $type->id }}" @selected($value('training_type_id') == $type->id)>{{ $type->name }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('training_type_id')" class="mt-2" />
</div>

<div>
    <x-input-label for="room_id" value="Sala" />
    <select id="room_id" name="room_id" class="{{ $selectClass }}" required>
        <option value="">— izaberite —</option>
        @foreach ($rooms as $room)
            <option value="{{ $room->id }}" @selected($value('room_id') == $room->id)>{{ $room->name }} (kapacitet {{ $room->capacity }})</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('room_id')" class="mt-2" />
</div>

<div>
    <x-input-label for="trainer_id" value="Trener" />
    <select id="trainer_id" name="trainer_id" class="{{ $selectClass }}" required>
        <option value="">— izaberite —</option>
        @foreach ($trainers as $trainer)
            <option value="{{ $trainer->id }}" @selected($value('trainer_id', Auth::id()) == $trainer->id)>{{ $trainer->name }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('trainer_id')" class="mt-2" />
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <div>
        <x-input-label for="starts_at" value="Početak" />
        <x-text-input id="starts_at" name="starts_at" type="datetime-local" class="mt-1 block w-full" :value="$dateValue('starts_at')" required />
        <x-input-error :messages="$errors->get('starts_at')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="ends_at" value="Kraj" />
        <x-text-input id="ends_at" name="ends_at" type="datetime-local" class="mt-1 block w-full" :value="$dateValue('ends_at')" required />
        <x-input-error :messages="$errors->get('ends_at')" class="mt-2" />
    </div>
</div>

<div>
    <x-input-label for="capacity" value="Kapacitet (broj mesta)" />
    <x-text-input id="capacity" name="capacity" type="number" min="1" class="mt-1 block w-full" :value="$value('capacity')" required />
    <x-input-error :messages="$errors->get('capacity')" class="mt-2" />
</div>
