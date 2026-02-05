<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Property;
use Illuminate\Support\Str;

class WebHookController extends Controller
{
    public function handle(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'asset_type' => 'required|string|max:255',
            'condition' => 'required|string|max:255',
            'features' => 'sometimes|nullable|array',
            'financial_data' => 'sometimes|nullable|array',
            'user_id' => 'required|integer|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validated = $validator->validated();

        /**
         * Duplication check
         * 
         * check if the property this the same address is already present in the system.
         * there should not be possible that two different properties has the same exact address.
         */
        $existingProperty = Property::where('user_id', $validated['user_id'])
            ->where('address', $validated['address'])
            ->first();

        if ($existingProperty) {
            return response()->json([
                'message' => 'A similar property already exists.',
                'property_id' => $existingProperty->id,
            ], 409); // 409 Conflict
        }

        /**
         * insert the property into the database
         */
        $property = Property::create([
            'id' => Str::uuid(),
            'address' => $validated['address'],
            'asset_type' => $validated['asset_type'],
            'condition' => $validated['condition'],
            'features' => $validated['features'] ?? null,
            'financial_data' => $validated['financial_data'] ?? null,
            'user_id' => $validated['user_id'],
        ]);

        return response()->json($property, 201);
    }
}
