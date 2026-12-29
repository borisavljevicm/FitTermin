<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\TrainingSessionUpdateRequest as WebTrainingSessionUpdateRequest;

/**
 * API koristi ista pravila validacije kao web forma.
 *
 * PUT šalje sva polja termina, a PATCH samo polja koja se menjaju.
 * Kod PATCH-a se polja koja nisu poslata popunjavaju trenutnim vrednostima termina,
 * pa i dalje važe sva pravila (R6: kapacitet ≤ kapacitet sale, kraj posle početka),
 * a menjaju se samo poslata polja.
 */
class TrainingSessionUpdateRequest extends WebTrainingSessionUpdateRequest
{
    private const FIELDS = ['training_type_id', 'room_id', 'trainer_id', 'starts_at', 'ends_at', 'capacity'];

    protected function prepareForValidation(): void
    {
        // Poslato vreme sa vremenskom zonom pretvara se u lokalno (roditeljska klasa).
        parent::prepareForValidation();

        if (! $this->isMethod('PATCH')) {
            return;
        }

        $trainingSession = $this->route('training_session');

        foreach (self::FIELDS as $field) {
            if (! $this->has($field)) {
                $value = $trainingSession->{$field};

                $this->merge([
                    $field => $value instanceof \DateTimeInterface ? $value->format('Y-m-d H:i:s') : $value,
                ]);
            }
        }
    }
}
