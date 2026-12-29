<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Rezervacija #{{ $booking->id }}</h2>
    </x-slot>

    @php($session = $booking->trainingSession)

    <div class="py-6">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-lg shadow-sm p-6 space-y-4">
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">Član</dt>
                        <dd class="font-medium text-gray-900">{{ $booking->user->name }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">Trening</dt>
                        <dd class="font-medium text-gray-900">
                            <a href="{{ route('training-sessions.show', $session) }}" class="hover:underline">{{ $session->trainingType->name }}</a>
                        </dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">Vreme</dt>
                        <dd class="font-medium text-gray-900">{{ $session->starts_at->format('d.m.Y. H:i') }}–{{ $session->ends_at->format('H:i') }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">Sala</dt>
                        <dd class="font-medium text-gray-900">{{ $session->room->name }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">Trener</dt>
                        <dd class="font-medium text-gray-900">{{ $session->trainer->name }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">Status</dt>
                        <dd class="font-medium text-gray-900">{{ $booking->statusLabel() }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-gray-500">Napravljena</dt>
                        <dd class="font-medium text-gray-900">{{ $booking->created_at->format('d.m.Y. H:i') }}</dd>
                    </div>
                    @if ($booking->cancelled_at)
                        <div class="flex justify-between gap-4">
                            <dt class="text-gray-500">Otkazana</dt>
                            <dd class="font-medium text-gray-900">{{ $booking->cancelled_at->format('d.m.Y. H:i') }}</dd>
                        </div>
                    @endif
                </dl>

                <div class="flex flex-wrap gap-3 pt-2 border-t">
                    @if (Auth::user()->isMember() && \App\Services\BookingRules::canBeCancelled($booking->status, $session->starts_at, $now))
                        <form method="POST" action="{{ route('bookings.cancel', $booking) }}"
                              onsubmit="return confirm('Da li sigurno želite da otkažete rezervaciju?');">
                            @csrf
                            @method('PATCH')
                            <x-danger-button>Otkaži rezervaciju</x-danger-button>
                        </form>
                    @endif

                    @if (Auth::user()->isTrainer())
                        {{-- R5: dugme se prikazuje samo za aktivnu rezervaciju na terminu koji je počeo --}}
                        @if (\App\Services\BookingRules::canRecordAttendance($booking->status, $session->starts_at, $now))
                            <a href="{{ route('bookings.edit', $booking) }}">
                                <x-secondary-button type="button">Evidentiraj prisustvo</x-secondary-button>
                            </a>
                        @endif
                        <form method="POST" action="{{ route('bookings.destroy', $booking) }}"
                              onsubmit="return confirm('Obrisati ovaj zapis o rezervaciji?');">
                            @csrf
                            @method('DELETE')
                            <x-danger-button>Obriši</x-danger-button>
                        </form>
                    @endif
                </div>

                <a href="{{ route('bookings.index') }}" class="inline-block text-sm text-indigo-600 hover:underline">&larr; Nazad na rezervacije</a>
            </div>
        </div>
    </div>
</x-app-layout>
