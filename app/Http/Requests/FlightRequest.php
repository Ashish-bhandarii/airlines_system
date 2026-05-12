<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FlightRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'airline_id'        => ['required', 'exists:airlines,id'],
            'plane_id'        => ['required', 'exists:planes,id'],
            'origin_id'        => ['required', 'exists:airports,id'],
            'destination_id'        => ['required', 'exists:airports,id'],
            'departure'        => ['required', 'date', 'after_or_equal:today'],
            'arrival'        => ['required', 'date', 'after:departure'],
            'price'        => ['required', 'numeric', 'min:0', 'between:0,9999999999.99']
        ];
    }

    public function messages()
    {
        return [
            'departure.after_or_equal' => 'The departure date must be today or a future date.',
            'arrival.after' => 'The arrival date must be after the departure date.',
        ];
    }
}
