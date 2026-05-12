<?php

namespace App\Http\Controllers\Admin\Api;

use App\Models\City;
use App\Models\Country;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CityController extends Controller
{
    /**
     * AJAX endpoint for creating a city from the airport form.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id'
        ]);

        $city = City::create([
            'name' => $request->name,
            'country_id' => $request->country_id,
        ]);

        return response()->json(['success' => true, 'city' => $city], 201);
    }
}
