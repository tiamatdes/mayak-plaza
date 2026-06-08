<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Property::query();

        if ($floor = $request->get('floor')) {
            $query->where('floor', $floor);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($minArea = $request->get('min_area')) {
            $query->where('area', '>=', $minArea);
        }

        if ($maxArea = $request->get('max_area')) {
            $query->where('area', '<=', $maxArea);
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('number', 'like', "%{$search}%");
            });
        }

        $properties = $query->orderBy('floor')->orderBy('number')
            ->paginate($request->get('per_page', 10));

        return response()->json($properties);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateProperty($request);
        $validated = $this->handlePhoto($request, $validated);

        $property = Property::create($validated);

        return response()->json($property, 201);
    }

    public function show(Property $property): JsonResponse
    {
        $property->load(['contracts.tenant', 'bookings.tenant']);

        return response()->json($property);
    }

    public function update(Request $request, Property $property): JsonResponse
    {
        $validated = $this->validateProperty($request, $property->id);
        $validated = $this->handlePhoto($request, $validated, $property);

        $property->update($validated);

        return response()->json($property);
    }

    public function destroy(Property $property): JsonResponse
    {
        if ($property->photo) {
            Storage::disk('public')->delete($property->photo);
        }

        $property->delete();

        return response()->json(['message' => 'Помещение удалено']);
    }

    private function validateProperty(Request $request, ?int $id = null): array
    {
        $uniqueRule = $id ? "unique:properties,number,{$id}" : 'unique:properties,number';

        return $request->validate([
            'name' => 'required|string|max:255',
            'number' => "required|string|max:50|{$uniqueRule}",
            'floor' => 'required|integer|min:1|max:50',
            'area' => 'required|numeric|min:1',
            'price_per_day' => 'required|numeric|min:0',
            'status' => 'required|in:available,occupied,maintenance,reserved',
            'description' => 'nullable|string',
            'amenities' => 'nullable|array',
            'photo' => 'nullable|image|max:2048',
        ]);
    }

    private function handlePhoto(Request $request, array $validated, ?Property $property = null): array
    {
        if ($request->hasFile('photo')) {
            if ($property?->photo) {
                Storage::disk('public')->delete($property->photo);
            }
            $validated['photo'] = $request->file('photo')->store('properties', 'public');
        }

        unset($validated['photo_file']);

        return $validated;
    }
}
