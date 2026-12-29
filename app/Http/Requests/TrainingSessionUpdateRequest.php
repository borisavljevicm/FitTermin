<?php

namespace App\Http\Requests;

use Illuminate\Validation\Validator;

/**
 * Ista pravila kao pri kreiranju, osim što termin pri izmeni ne mora biti u budućnosti
 * (npr. trener ispravlja salu za termin koji je već počeo).
 * Dodatno, kapacitet ne sme biti manji od broja već zauzetih mesta.
 */
class TrainingSessionUpdateRequest extends TrainingSessionStoreRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['starts_at'] = ['required', 'date'];

        return $rules;
    }

    /**
     * R6 iz roditeljske klase + kapacitet ≥ broj zauzetih mesta (R1).
     */
    public function after(): array
    {
        return [
            ...parent::after(),
            function (Validator $validator) {
                if ($validator->errors()->has('capacity')) {
                    return;
                }

                $bookedCount = $this->route('training_session')->bookedCount();

                if ((int) $this->input('capacity') < $bookedCount) {
                    $validator->errors()->add(
                        'capacity',
                        "Kapacitet termina ne može biti manji od broja zauzetih mesta ({$bookedCount})."
                    );
                }
            },
        ];
    }
}
