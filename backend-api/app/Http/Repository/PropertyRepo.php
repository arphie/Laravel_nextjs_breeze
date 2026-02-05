<?php

namespace App\Http\Repository;


use App\Models\Property;

class PropertyRepo {
    public function __construct(
        Property $property
    )
    {
        $this->property = $property;
    }

    public function get_properties($request) {
        return $request->user()->properties;
    }
}