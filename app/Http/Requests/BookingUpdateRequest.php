<?php

namespace App\Http\Requests;

use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookingUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Trener evidentira prisustvo: dozvoljeni su samo statusi "attended" i "no_show".
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([Booking::STATUS_ATTENDED, Booking::STATUS_NO_SHOW])],
        ];
    }
}
