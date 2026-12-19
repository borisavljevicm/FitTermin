<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class TrainingSessionUpdateRequest extends FormRequest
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
            'training_type_id' => ['required', 'integer', 'exists:training_types,id'],
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'trainer_id' => ['required', 'integer', 'exists:users,id'],
            'starts_at' => ['required'],
            'ends_at' => ['required'],
            'capacity' => ['required', 'integer', 'gt:0'],
        ];
    }
}
