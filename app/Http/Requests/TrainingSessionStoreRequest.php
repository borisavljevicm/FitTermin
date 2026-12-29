<?php

namespace App\Http\Requests;

use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class TrainingSessionStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Vreme sa oznakom vremenske zone (npr. "2027-06-10T16:00:00Z" iz API-ja) pretvara se
     * u lokalno vreme aplikacije (Europe/Belgrade), jer se u bazi čuva lokalno vreme.
     * Vreme bez oznake zone (npr. iz web forme) ostaje isto.
     */
    protected function prepareForValidation(): void
    {
        foreach (['starts_at', 'ends_at'] as $field) {
            $timestamp = is_string($this->input($field)) ? strtotime($this->input($field)) : false;

            if ($timestamp !== false) {
                $this->merge([
                    $field => Carbon::createFromTimestamp($timestamp, config('app.timezone'))->format('Y-m-d H:i:s'),
                ]);
            }
        }
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'training_type_id' => ['required', 'integer', 'exists:training_types,id'],
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            // Trener mora postojati i imati ulogu "trainer".
            'trainer_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', User::ROLE_TRAINER)],
            // Novi termin mora početi u budućnosti.
            'starts_at' => ['required', 'date', 'after:now'],
            // R6: kraj mora biti posle početka.
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'capacity' => ['required', 'integer', 'min:1', 'max:65535'],
        ];
    }

    /**
     * R6: kapacitet termina ne sme biti veći od kapaciteta sale.
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                // Ako sala ili kapacitet nisu ispravni, poruka već postoji i R6 se ne proverava.
                if ($validator->errors()->hasAny(['room_id', 'capacity'])) {
                    return;
                }

                $room = Room::find($this->input('room_id'));

                if ($room && (int) $this->input('capacity') > $room->capacity) {
                    $validator->errors()->add(
                        'capacity',
                        "Kapacitet termina ne može biti veći od kapaciteta sale ({$room->capacity})."
                    );
                }
            },
        ];
    }
}
