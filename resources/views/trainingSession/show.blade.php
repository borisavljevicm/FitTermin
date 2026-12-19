<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Detalji termina</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            {{-- Osnovni podaci o terminu --}}
            <div class="bg-white rounded-lg shadow-sm p-6 space-y-4">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ $trainingSession->trainingType->name }}</h3>
                        <p class="text-gray-600">
                            {{ $trainingSession->starts_at->translatedFormat('l') }},
                            {{ $trainingSession->starts_at->format('d.m.Y. H:i') }}–{{ $trainingSession->ends_at->format('H:i') }}
                        </p>
                    </div>
                    @if ($trainingSession->isFull())
                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">Popunjeno</span>
                    @endif
                </div>

                <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Sala</dt>
                        <dd class="font-medium text-gray-900">{{ $trainingSession->room->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Trener</dt>
                        <dd class="font-medium text-gray-900">{{ $trainingSession->trainer->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Slobodna mesta</dt>
                        <dd class="font-medium text-gray-900">{{ $trainingSession->availableSpots() }} od {{ $trainingSession->capacity }}</dd>
                    </div>
                </dl>

                @if ($trainingSession->trainingType->description)
                    <p class="text-gray-700">{{ $trainingSession->trainingType->description }}</p>
                @endif

                {{-- Član: dugme "Rezerviši" ili objašnjenje zašto rezervacija nije moguća --}}
                @if (Auth::user()->isMember())
                    <div class="pt-2 border-t">
                        @if ($bookingBlockedReason === null)
                            <a href="{{ route('bookings.create', ['training_session' => $trainingSession->id]) }}">
                                <x-primary-button type="button" class="w-full sm:w-auto justify-center">Rezerviši</x-primary-button>
                            </a>
                        @else
                            <p class="text-sm text-gray-600">{{ $bookingBlockedReason }}</p>
                            @if ($myBooking)
                                <a href="{{ route('bookings.index') }}" class="text-sm text-indigo-600 hover:underline">Pogledaj moje rezervacije</a>
                            @endif
                        @endif
                    </div>
                @endif

                {{-- Trener: izmena i brisanje termina --}}
                @if (Auth::user()->isTrainer())
                    <div class="pt-2 border-t flex flex-wrap gap-3">
                        <a href="{{ route('training-sessions.edit', $trainingSession) }}">
                            <x-secondary-button type="button">Izmeni termin</x-secondary-button>
                        </a>
                        <form method="POST" action="{{ route('training-sessions.destroy', $trainingSession) }}"
                              onsubmit="return confirm('Obrisati termin i sve njegove rezervacije?');">
                            @csrf
                            @method('DELETE')
                            <x-danger-button>Obriši termin</x-danger-button>
                        </form>
                    </div>
                @endif
            </div>

            {{-- Trener: lista rezervacija i evidentiranje prisustva (UC3) --}}
            @if (Auth::user()->isTrainer())
                <div class="bg-white rounded-lg shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-1">Rezervacije</h3>
                    @unless ($canRecordAttendance)
                        <p class="text-sm text-gray-500 mb-4">Prisustvo se može evidentirati kada termin počne.</p>
                    @endunless

                    <ul class="divide-y">
                        @forelse ($trainingSession->bookings as $booking)
                            <li class="py-3 flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $booking->user->name }}</p>
                                    <p class="text-sm text-gray-500">{{ $booking->statusLabel() }}</p>
                                </div>

                                @if ($canRecordAttendance && $booking->isActive())
                                    <div class="flex gap-2">
                                        <form method="POST" action="{{ route('bookings.update', $booking) }}">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="attended">
                                            <x-primary-button>Prisustvovao</x-primary-button>
                                        </form>
                                        <form method="POST" action="{{ route('bookings.update', $booking) }}">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="no_show">
                                            <x-secondary-button type="submit">Nije došao</x-secondary-button>
                                        </form>
                                    </div>
                                @endif
                            </li>
                        @empty
                            <li class="py-3 text-sm text-gray-500">Nema rezervacija za ovaj termin.</li>
                        @endforelse
                    </ul>
                </div>
            @endif

            <a href="{{ route('training-sessions.index') }}" class="inline-block text-sm text-indigo-600 hover:underline">&larr; Nazad na raspored</a>
        </div>
    </div>
</x-app-layout>
