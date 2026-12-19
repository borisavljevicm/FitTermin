<?php

namespace App\Http\Requests;

/**
 * Ista pravila kao pri kreiranju, osim što termin pri izmeni ne mora biti u budućnosti
 * (npr. trener ispravlja salu za termin koji je već počeo).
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
}
