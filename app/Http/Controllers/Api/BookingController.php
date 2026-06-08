<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Booking::with(['tenant', 'property', 'contract']);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($propertyId = $request->get('property_id')) {
            $query->where('property_id', $propertyId);
        }

        if ($tenantId = $request->get('tenant_id')) {
            $query->where('tenant_id', $tenantId);
        }

        if ($from = $request->get('from')) {
            $query->where('date', '>=', $from);
        }

        if ($to = $request->get('to')) {
            $query->where('date', '<=', $to);
        }

        if ($request->boolean('upcoming')) {
            $query->where('date', '>=', now()->toDateString())
                ->whereIn('status', ['pending', 'confirmed'])
                ->orderBy('date')
                ->orderBy('start_time');
        } else {
            $query->latest('date');
        }

        $bookings = $query->paginate($request->get('per_page', 15));

        return response()->json($bookings);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'property_id' => 'required|exists:properties,id',
            'contract_id' => 'nullable|exists:contracts,id',
            'date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'status' => 'required|in:pending,confirmed,cancelled,completed',
            'purpose' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $conflict = Booking::where('property_id', $validated['property_id'])
            ->where('date', $validated['date'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function ($q) use ($validated) {
                $q->where('start_time', '<', $validated['end_time'])
                    ->where('end_time', '>', $validated['start_time']);
            })
            ->exists();

        if ($conflict) {
            return response()->json([
                'message' => 'Помещение уже забронировано на это время',
            ], 422);
        }

        $booking = Booking::create($validated);

        return response()->json($booking->load(['tenant', 'property', 'contract']), 201);
    }

    public function show(Booking $booking): JsonResponse
    {
        $booking->load(['tenant', 'property', 'contract']);

        return response()->json($booking);
    }

    public function update(Request $request, Booking $booking): JsonResponse
    {
        $validated = $request->validate([
            'tenant_id' => 'sometimes|required|exists:tenants,id',
            'property_id' => 'sometimes|required|exists:properties,id',
            'contract_id' => 'nullable|exists:contracts,id',
            'date' => 'sometimes|required|date',
            'start_time' => 'sometimes|required|date_format:H:i',
            'end_time' => 'sometimes|required|date_format:H:i|after:start_time',
            'status' => 'sometimes|required|in:pending,confirmed,cancelled,completed',
            'purpose' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $booking->update($validated);

        return response()->json($booking->load(['tenant', 'property', 'contract']));
    }

    public function destroy(Booking $booking): JsonResponse
    {
        $booking->delete();

        return response()->json(['message' => 'Бронирование удалено']);
    }
}
