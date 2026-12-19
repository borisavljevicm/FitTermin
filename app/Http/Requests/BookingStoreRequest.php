<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookingStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Član bira samo termin; korisnik i status se postavljaju u kontroleru.
     */
    public function rules(): array
    {
        return [
            'training_session_id' => ['required', 'integer', 'exists:training_sessions,id'],
        ];
    }
}
