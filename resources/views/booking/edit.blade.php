<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Evidentiranje prisustva</h2>
    </x-slot>

    @php($session = $booking->trainingSession)

    <div class="py-6">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-sm p-6 space-y-4">
                <p class="text-gray-700">
                    <span class="font-semibold">{{ $booking->user->name }}</span> –
                    {{ $session->trainingType->name }}, {{ $session->starts_at->format('d.m.Y. H:i') }}, {{ $session->room->name }}
                </p>
                <p class="text-sm text-gray-500">Trenutni status: {{ $booking->statusLabel() }}</p>

                <form method="POST" action="{{ route('bookings.update', $booking) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <fieldset class="space-y-2">
                        <legend class="text-sm font-medium text-gray-700">Prisustvo</legend>
                        <label class="flex items-center gap-2">
                            <input type="radio" name="status" value="attended" @checked(old('status') === 'attended')>
                            Prisustvovao
                        </label>
                        <label class="flex items-center gap-2">
                            <input type="radio" name="status" value="no_show" @checked(old('status') === 'no_show')>
                            Nije došao
                        </label>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </fieldset>

                    <div class="flex items-center gap-4">
                        <x-primary-button>Sačuvaj</x-primary-button>
                        <a href="{{ route('training-sessions.show', $session) }}" class="text-sm text-gray-600 hover:underline">Odustani</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
