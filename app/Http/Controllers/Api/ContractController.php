<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContractController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Contract::with(['tenant', 'property']);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($propertyId = $request->get('property_id')) {
            $query->where('property_id', $propertyId);
        }

        if ($tenantId = $request->get('tenant_id')) {
            $query->where('tenant_id', $tenantId);
        }

        if ($search = $request->get('search')) {
            $query->where('number', 'like', "%{$search}%");
        }

        $contracts = $query->latest()->paginate($request->get('per_page', 10));

        return response()->json($contracts);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tenant_id' => 'required|exists:tenants,id',
            'property_id' => 'required|exists:properties,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'amount' => 'required|numeric|min:0',
            'extra_services' => 'nullable|numeric|min:0',
            'extra_services_description' => 'nullable|string',
            'status' => 'required|in:draft,active,expired,terminated',
            'notes' => 'nullable|string',
        ]);

        $validated['number'] = $this->generateNumber();

        $contract = DB::transaction(function () use ($validated) {
            $contract = Contract::create($validated);

            if ($validated['status'] === 'active') {
                Property::where('id', $validated['property_id'])
                    ->update(['status' => 'occupied']);
            }

            return $contract->load(['tenant', 'property']);
        });

        return response()->json($contract, 201);
    }

    public function show(Contract $contract): JsonResponse
    {
        $contract->load(['tenant', 'property', 'payments', 'bookings']);

        return response()->json($contract);
    }

    public function update(Request $request, Contract $contract): JsonResponse
    {
        $validated = $request->validate([
            'tenant_id' => 'sometimes|required|exists:tenants,id',
            'property_id' => 'sometimes|required|exists:properties,id',
            'start_date' => 'sometimes|required|date',
            'end_date' => 'sometimes|required|date|after:start_date',
            'amount' => 'sometimes|required|numeric|min:0',
            'extra_services' => 'nullable|numeric|min:0',
            'extra_services_description' => 'nullable|string',
            'status' => 'sometimes|required|in:draft,active,expired,terminated',
            'notes' => 'nullable|string',
        ]);

        $contract->update($validated);

        if (isset($validated['status'])) {
            $this->syncPropertyStatus($contract);
        }

        return response()->json($contract->load(['tenant', 'property']));
    }

    public function destroy(Contract $contract): JsonResponse
    {
        $propertyId = $contract->property_id;
        $contract->delete();

        $hasActive = Contract::where('property_id', $propertyId)
            ->where('status', 'active')
            ->exists();

        if (! $hasActive) {
            Property::where('id', $propertyId)->update(['status' => 'available']);
        }

        return response()->json(['message' => 'Договор удалён']);
    }

    public function pdf(Contract $contract)
    {
        $contract->load(['tenant', 'property']);

        $html = view('contracts.pdf', compact('contract'))->render();

        return response($html)
            ->header('Content-Type', 'text/html; charset=utf-8')
            ->header('Content-Disposition', 'inline; filename="contract-'.$contract->number.'.html"');
    }

    private function generateNumber(): string
    {
        $year = now()->year;
        $count = Contract::whereYear('created_at', $year)->count() + 1;

        return sprintf('ДГ-%d-%03d', $year, $count);
    }

    private function syncPropertyStatus(Contract $contract): void
    {
        if ($contract->status === 'active') {
            Property::where('id', $contract->property_id)->update(['status' => 'occupied']);
        } elseif (in_array($contract->status, ['expired', 'terminated'])) {
            $hasActive = Contract::where('property_id', $contract->property_id)
                ->where('status', 'active')
                ->where('id', '!=', $contract->id)
                ->exists();

            if (! $hasActive) {
                Property::where('id', $contract->property_id)->update(['status' => 'available']);
            }
        }
    }
}
