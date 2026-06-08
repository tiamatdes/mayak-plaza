<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Contract;
use App\Models\Payment;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $activeContracts = Contract::where('status', 'active')->count();
        $availableProperties = Property::where('status', 'available')->count();
        $totalProperties = Property::count();

        $monthlyIncome = Payment::where('status', 'completed')
            ->whereYear('paid_at', now()->year)
            ->whereMonth('paid_at', now()->month)
            ->sum('amount');

        $avgPayment = Payment::where('status', 'completed')
            ->whereYear('paid_at', now()->year)
            ->whereMonth('paid_at', now()->month)
            ->avg('amount') ?? 0;

        $occupancyRate = $totalProperties > 0
            ? round((($totalProperties - $availableProperties) / $totalProperties) * 100, 1)
            : 0;

        $incomeChart = collect(range(5, 0))->map(function ($i) {
            $date = now()->subMonths($i);

            return [
                'month' => $date->translatedFormat('M'),
                'income' => (float) Payment::where('status', 'completed')
                    ->whereYear('paid_at', $date->year)
                    ->whereMonth('paid_at', $date->month)
                    ->sum('amount'),
            ];
        });

        $occupancyChart = collect(range(5, 0))->map(function ($i) {
            $date = now()->subMonths($i);
            $occupied = Contract::where('status', 'active')
                ->where('start_date', '<=', $date->endOfMonth())
                ->where('end_date', '>=', $date->startOfMonth())
                ->distinct('property_id')
                ->count('property_id');

            return [
                'month' => $date->translatedFormat('M'),
                'occupied' => $occupied,
                'total' => Property::count(),
            ];
        });

        $topProperties = Property::withCount(['contracts' => fn ($q) => $q->where('status', 'active')])
            ->orderByDesc('contracts_count')
            ->limit(5)
            ->get(['id', 'name', 'number']);

        $upcomingBookings = Booking::with(['tenant', 'property'])
            ->where('date', '>=', now()->toDateString())
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('date')
            ->orderBy('start_time')
            ->limit(5)
            ->get();

        return response()->json([
            'stats' => [
                'active_contracts' => $activeContracts,
                'available_properties' => $availableProperties,
                'monthly_income' => (float) $monthlyIncome,
                'avg_payment' => round((float) $avgPayment, 2),
                'occupancy_rate' => $occupancyRate,
            ],
            'income_chart' => $incomeChart,
            'occupancy_chart' => $occupancyChart,
            'top_properties' => $topProperties,
            'upcoming_bookings' => $upcomingBookings,
        ]);
    }
}
