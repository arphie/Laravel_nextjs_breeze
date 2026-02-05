<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Http\Services\PropertyService;

class PropertyController extends Controller
{
    public function index(Request $request, PropertyService $propertyService)
    {
        return $propertyService->get_properties($request);
    }

    /**
     * calls to save properties
     */
    public function store(Request $request, PropertyService $propertyService)
    {
        $property = $propertyService->save_property_data($request);
        return $property;
    }

    /**
     * calls to update properties
     */
    public function update(Request $request, Property $property, PropertyService $propertyService)
    {   
        $property = $propertyService->update_property_data($property, $request);

        return $property;
    }

    /**
     * calls to delete properties
     */
    public function destroy(Request $request, Property $property, PropertyService $propertyService)
    {
        $deleted_property = $propertyService->delete_property_data($property);

        return $deleted_property;
    }
}
