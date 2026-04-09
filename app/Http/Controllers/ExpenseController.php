<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use Carbon\Carbon;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    public function index(Request $request): Response
    {
        $period = $request->input('period', 'month');
        $now = Carbon::now();

        // 1. Determine Date Range based on Period
        switch ($period) {
            case 'week':
                $startDate = $now->copy()->startOfWeek();
                $endDate = $now->copy()->endOfWeek();
                $prevStartDate = $startDate->copy()->subWeek();
                $prevEndDate = $endDate->copy()->subWeek();
                break;
            case 'year':
                $startDate = $now->copy()->startOfYear();
                $endDate = $now->copy()->endOfYear();
                $prevStartDate = $startDate->copy()->subYear();
                $prevEndDate = $endDate->copy()->subYear();
                break;
            case 'month':
            default:
                $startDate = $now->copy()->startOfMonth();
                $endDate = $now->copy()->endOfMonth();
                $prevStartDate = $startDate->copy()->subMonth();
                $prevEndDate = $endDate->copy()->subMonth();
                break;
        }

        // Allow manual date overrides from user
        if ($request->filled('start_date')) {
            $startDate = Carbon::parse($request->start_date);
        }
        if ($request->filled('end_date')) {
            $endDate = Carbon::parse($request->end_date);
        }

        // 2. Base Query for the Current Period
        $periodQuery = Expense::whereBetween('date', [$startDate, $endDate]);
        
        // 3. Comparisons (Previous Period)
        $prevQuery = Expense::whereBetween('date', [$prevStartDate, $prevEndDate]);
        $prevTotalSpent = (clone $prevQuery)->where('type', 'Expense')->sum('amount');
        $prevTotalIncome = (clone $prevQuery)->where('type', 'Income')->sum('amount');

        // 4. Apply Filters for Stats & Table
        $filteredQuery = clone $periodQuery;
        if ($request->filled('category')) {
            $filteredQuery->where('category', $request->category);
        }
        if ($request->filled('search')) {
            $filteredQuery->where('note', 'like', '%' . $request->search . '%');
        }

        // 5. Calculate Stats
        $totalSpent = (clone $filteredQuery)->where('type', 'Expense')->sum('amount');
        $totalIncome = (clone $filteredQuery)->where('type', 'Income')->sum('amount');
        $transactionCount = $filteredQuery->count();
        $avgDailySpent = $transactionCount > 0 ? $totalSpent / (max(1, $startDate->diffInDays($endDate))) : 0;
        $highestExpense = (clone $filteredQuery)->where('type', 'Expense')->max('amount') ?? 0;

        // 6. Category Breakdown
        $categoryBreakdown = (clone $periodQuery) // Stats like breakdown usually look at the whole period unless specifically filtered
            ->when($request->filled('category'), fn($q) => $q->where('category', $request->category))
            ->where('type', 'Expense')
            ->select('category', DB::raw('SUM(amount) as total'))
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        // 7. Daily Trends
        $dailyTrends = (clone $periodQuery)
            ->select(DB::raw('DATE(date) as day'), DB::raw('SUM(CASE WHEN type = "Expense" THEN amount ELSE 0 END) as expense_total'))
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        // 8. Pagination for Table
        $expenses = $filteredQuery
            ->orderByDesc('date')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Dashboard', [
            'stats' => [
                'totalSpent' => round($totalSpent, 2),
                'totalIncome' => round($totalIncome, 2),
                'transactionCount' => $transactionCount,
                'avgDailySpent' => round($avgDailySpent, 2),
                'highestExpense' => round($highestExpense, 2),
                'comparisons' => [
                    'spentDiff' => $prevTotalSpent > 0 ? round((($totalSpent - $prevTotalSpent) / $prevTotalSpent) * 100, 1) : 0,
                    'incomeDiff' => $prevTotalIncome > 0 ? round((($totalIncome - $prevTotalIncome) / $prevTotalIncome) * 100, 1) : 0,
                ]
            ],
            'categoryBreakdown' => $categoryBreakdown,
            'dailyTrends' => $dailyTrends,
            'expenses' => $expenses,
            'filters' => array_merge($request->only(['start_date', 'end_date', 'category', 'search', 'period']), [
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
            ]),
        ]);
    }
}
