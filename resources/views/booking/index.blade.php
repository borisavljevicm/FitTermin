<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ Auth::user()->isTrainer() ? 'Sve rezervacije' : 'Moje rezervacije' }}
        </h2>
    </x-slot>

    @php
        $badge = [
            'active' => 'bg-blue-100 text-blue-700',
            'cancelled' => 'bg-gray-100 text-gray-600',
            'attended' => 'bg-green-100 text-green-700',
            'no_show' => 'bg-red-100 text-red-700',
        ];
    @endphp

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
            @forelse ($bookings as $booking)
                @php($session = $booking->trainingSession)
                <div class="bg-white rounded-lg shadow-sm p-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <a href="{{ route('bookings.show', $booking) }}" class="text-lg font-semibold text-gray-900 hover:underline">
                            {{ $session->trainingType->name }}
                        </a>
                        <p class="text-sm text-gray-600">
                            {{ $session->starts_at->format('d.m.Y. H:i') }} · {{ $session->room->name }}
                        </p>
                        @if (Auth::user()->isTrainer())
                            <p class="text-sm text-gray-500">Član: {{ $booking->user->name }}</p>
                        @endif
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $badge[$booking->status] ?? '' }}">
                            {{ $booking->statusLabel() }}
                        </span>

                        {{-- Dugme "Otkaži" se prikazuje samo kada pravilo R4 dozvoljava otkazivanje --}}
                        @if (Auth::user()->isMember() && \App\Services\BookingRules::canBeCancelled($booking->status, $session->starts_at, $now))
                            <form method="POST" action="{{ route('bookings.cancel', $booking) }}"
                                  onsubmit="return confirm('Da li sigurno želite da otkažete rezervaciju?');">
                                @csrf
                                @method('PATCH')
                                <x-danger-button>Otkaži</x-danger-button>
                            </form>
                        @elseif (Auth::user()->isMember() && $booking->isActive())
                            <span class="text-xs text-gray-500">Rok za otkazivanje je istekao</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-lg shadow-sm p-6 text-center text-gray-500">
                    Nema rezervacija.
                    <a href="{{ route('training-sessions.index') }}" class="text-indigo-600 hover:underline">Pogledaj raspored</a>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
