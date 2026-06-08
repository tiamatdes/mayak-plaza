<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contract;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Payment::with(['contract', 'tenant']);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($method = $request->get('method')) {
            $query->where('method', $method);
        }

        if ($contractId = $request->get('contract_id')) {
            $query->where('contract_id', $contractId);
        }

        if ($tenantId = $request->get('tenant_id')) {
            $query->where('tenant_id', $tenantId);
        }

        if ($from = $request->get('from')) {
            $query->where('paid_at', '>=', $from);
        }

        if ($to = $request->get('to')) {
            $query->where('paid_at', '<=', $to);
        }

        $payments = $query->latest('paid_at')->paginate($request->get('per_page', 10));

        return response()->json($payments);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'contract_id' => 'required|exists:contracts,id',
            'amount' => 'required|numeric|min:0.01',
            'method' => 'required|in:cash,card,bank_transfer,online',
            'paid_at' => 'required|date',
            'status' => 'required|in:pending,completed,failed,refunded',
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $contract = Contract::findOrFail($validated['contract_id']);
        $validated['tenant_id'] = $contract->tenant_id;

        $payment = Payment::create($validated);

        return response()->json($payment->load(['contract', 'tenant']), 201);
    }

    public function show(Payment $payment): JsonResponse
    {
        $payment->load(['contract.property', 'tenant']);

        return response()->json($payment);
    }

    public function update(Request $request, Payment $payment): JsonResponse
    {
        $validated = $request->validate([
            'amount' => 'sometimes|required|numeric|min:0.01',
            'method' => 'sometimes|required|in:cash,card,bank_transfer,online',
            'paid_at' => 'sometimes|required|date',
            'status' => 'sometimes|required|in:pending,completed,failed,refunded',
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        $payment->update($validated);

        return response()->json($payment->load(['contract', 'tenant']));
    }

    public function destroy(Payment $payment): JsonResponse
    {
        $payment->delete();

        return response()->json(['message' => 'Платёж удалён']);
    }

    public function reports(Request $request): JsonResponse
    {
        $month = $request->get('month', now()->format('Y-m'));
        [$year, $monthNum] = explode('-', $month);

        $monthlyIncome = Payment::where('status', 'completed')
            ->whereYear('paid_at', $year)
            ->whereMonth('paid_at', $monthNum)
            ->sum('amount');

        $byContract = Payment::where('status', 'completed')
            ->whereYear('paid_at', $year)
            ->whereMonth('paid_at', $monthNum)
            ->select('contract_id', DB::raw('SUM(amount) as total'))
            ->groupBy('contract_id')
            ->with('contract:id,number')
            ->get();

        $last6Months = collect(range(5, 0))->map(function ($i) {
            $date = now()->subMonths($i);

            return [
                'month' => $date->format('Y-m'),
                'label' => $date->translatedFormat('M Y'),
                'total' => (float) Payment::where('status', 'completed')
                    ->whereYear('paid_at', $date->year)
                    ->whereMonth('paid_at', $date->month)
                    ->sum('amount'),
            ];
        });

        return response()->json([
            'monthly_income' => (float) $monthlyIncome,
            'by_contract' => $byContract,
            'last_6_months' => $last6Months,
        ]);
    }
}
