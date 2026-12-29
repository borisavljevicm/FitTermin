<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class RoomUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', Rule::unique('rooms', 'name')->ignore($this->route('room'))],
            'capacity' => ['required', 'integer', 'min:1', 'max:65535'],
            'description' => ['nullable', 'string'],
        ];
    }

    /**
     * R6: kapacitet sale ne sme biti manji od kapaciteta termina u toj sali.
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->has('capacity')) {
                    return;
                }

                $largestSession = (int) $this->route('room')->trainingSessions()->max('capacity');

                if ((int) $this->input('capacity') < $largestSession) {
                    $validator->errors()->add(
                        'capacity',
                        "Kapacitet sale ne može biti manji od kapaciteta njenih termina (najveći je {$largestSession})."
                    );
                }
            },
        ];
    }
}
