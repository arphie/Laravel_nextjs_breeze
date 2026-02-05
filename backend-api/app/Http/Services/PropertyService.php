<?php

namespace App\Http\Services;
use Illuminate\Http\Response;

class PropertyService 
{
    public function __construct()
    {
        //
    }

    public function get_properties($request) {
        return $request->user()->properties;
    }
    
    public function save_property_data($property_data)
    {
        $validated = $property_data->validate([
            'address' => 'required|string|max:255',
            'asset_type' => 'required|string|max:255',
            'condition' => 'required|string|max:255',
            'features' => 'nullable|array',
            'financials' => 'nullable|array',
        ]);

        $property = $property_data->user()->properties()->create($validated);

        return response()->json($property, Response::HTTP_CREATED);
    }

    public function update_property_data($property, $property_data)
    {
        $validated = $property_data->validate([
            'address' => 'sometimes|required|string|max:255',
            'asset_type' => 'sometimes|required|string|max:255',
            'condition' => 'sometimes|required|string|max:255',
            'features' => 'nullable|array',
            'financials' => 'nullable|array',
        ]);

        $property->update($validated);

        return response()->json($property);
    }
    
    public function delete_property_data($property)
    {
        $property->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}