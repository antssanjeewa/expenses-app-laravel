<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Account;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class ExpenseService
{
    public function __construct(
        private DateRangeService $dateRangeService
    ) {}

    /**
     * Get expenses with filters applied
     */
    public function getFilteredExpenses(array $filters, ?int $limit = null): Collection
    {
        $query = Expense::query()
            ->with(['accountRelation', 'categoryRelation']);

        $this->applyFilters($query, $filters);

        if ($limit) {
            $query->limit($limit);
        }

        return $query->orderByDesc('date')->get();
    }

    /**
     * Get expenses for pagination
     */
    public function getPaginatedExpenses(array $filters, int $perPage = 10)
    {
        $query = Expense::query()
            ->with(['accountRelation', 'categoryRelation']);

        $this->applyFilters($query, $filters);

        $expenses = $query->orderByDesc('date')->paginate($perPage)->withQueryString();

        // Transform for frontend compatibility
        $expenses->getCollection()->transform(function ($expense) {
            return array_merge($expense->toArray(), [
                'account' => $expense->accountRelation?->name,
                'category' => $expense->categoryRelation?->name,
            ]);
        });

        return $expenses;
    }

    /**
     * Apply filters to expense query
     */
    private function applyFilters($query, array $filters): void
    {
        if (!empty($filters['start_date']) && !empty($filters['end_date'])) {
            $query->whereBetween('date', [$filters['start_date'], $filters['end_date']]);
        }

        if (!empty($filters['category'])) {
            $query->whereHas('categoryRelation', function ($q) use ($filters) {
                $q->where('name', $filters['category']);
            });
        }

        if (!empty($filters['account'])) {
            $query->whereHas('accountRelation', function ($q) use ($filters) {
                $q->where('name', $filters['account']);
            });
        }

        if (!empty($filters['search'])) {
            $query->where('note', 'like', '%' . $filters['search'] . '%');
        }

        if (!empty($filters['type'])) {
            $query->where('type', $filters['type']);
        }
    }

    /**
     * Get dashboard statistics
     */
    public function getDashboardStats(string $period, ?Carbon $anchorDate = null): array
    {
        $currentRange = $this->dateRangeService->getDateRange($period, $anchorDate);
        $previousRange = $this->dateRangeService->getPreviousPeriod($period, $anchorDate ?: Carbon::now());

        // Current period stats
        $currentStats = $this->getPeriodStats($currentRange['start'], $currentRange['end']);
        $previousStats = $this->getPeriodStats($previousRange['start'], $previousRange['end']);

        return [
            'totalSpent' => round($currentStats['expense'], 2),
            'totalIncome' => round($currentStats['income'], 2),
            'totalBalance' => round($currentStats['income'] - $currentStats['expense'], 2),
            'cashBalance' => $this->getCashBalance(),
            'avgDailySpent' => $this->calculateAvgDailySpent($currentRange['start'], $currentRange['end']),
            'highestExpense' => $this->getHighestExpense($currentRange['start'], $currentRange['end']),
            'comparisons' => [
                'spentDiff' => $previousStats['expense'] > 0
                    ? round((($currentStats['expense'] - $previousStats['expense']) / $previousStats['expense']) * 100, 1)
                    : 0,
                'incomeDiff' => $previousStats['income'] > 0
                    ? round((($currentStats['income'] - $previousStats['income']) / $previousStats['income']) * 100, 1)
                    : 0,
            ],
            'categoryBreakdown' => $this->getCategoryBreakdown($currentRange['start'], $currentRange['end']),
            'accountMetrics' => $this->getAccountMetrics($currentRange['start'], $currentRange['end']),
            'dailyTrends' => $this->getDailyTrends($currentRange['start'], $currentRange['end']),
            'expenses' => $this->getFilteredExpenses([
                'start_date' => $currentRange['start'],
                'end_date' => $currentRange['end'],
            ], 10),
        ];
    }

    /**
     * Get period statistics
     */
    private function getPeriodStats(Carbon $start, Carbon $end): array
    {
        return [
            'income' => Expense::whereBetween('date', [$start, $end])
                ->where('type', 'Income')
                ->sum('amount'),
            'expense' => Expense::whereBetween('date', [$start, $end])
                ->where('type', 'Expense')
                ->sum('amount'),
        ];
    }

    /**
     * Get cash balance
     */
    private function getCashBalance(): float
    {
        return Account::where('type', 'Cash')->sum('balance');
    }

    /**
     * Calculate average daily spending
     */
    private function calculateAvgDailySpent(Carbon $start, Carbon $end): float
    {
        $days = $start->diffInDays($end) + 1;
        $totalSpent = Expense::whereBetween('date', [$start, $end])
            ->where('type', 'Expense')
            ->sum('amount');

        return $days > 0 ? round($totalSpent / $days, 2) : 0;
    }

    /**
     * Get highest expense in period
     */
    private function getHighestExpense(Carbon $start, Carbon $end): float
    {
        return Expense::whereBetween('date', [$start, $end])
            ->where('type', 'Expense')
            ->max('amount') ?? 0;
    }

    /**
     * Get category breakdown
     */
    private function getCategoryBreakdown(Carbon $start, Carbon $end): Collection
    {
        return Expense::whereBetween('date', [$start, $end])
            ->where('expenses.type', 'Expense')
            ->join('categories', 'expenses.category_id', '=', 'categories.id')
            ->select('categories.name', 'categories.color', DB::raw('SUM(amount) as total'))
            ->groupBy('categories.name', 'categories.color')
            ->orderByDesc('total')
            ->get();
    }

    /**
     * Get account metrics
     */
    private function getAccountMetrics(Carbon $start, Carbon $end): SupportCollection
    {
        return Account::with(['expenses' => function ($query) use ($start, $end) {
            $query->whereBetween('date', [$start, $end]);
        }])->get()->map(function ($account) {
            $income = $account->expenses->where('type', 'Income')->sum('amount');
            $expense = $account->expenses->where('type', 'Expense')->sum('amount');

            return [
                'name' => $account->name,
                'type' => $account->type,
                'income' => round($income, 2),
                'expense' => round($expense, 2),
                'net' => round($income - $expense, 2),
            ];
        });
    }

    /**
     * Get daily trends
     */
    private function getDailyTrends(Carbon $start, Carbon $end): Collection
    {
        return Expense::whereBetween('date', [$start, $end])
            ->select(
                DB::raw('DATE(date) as date'),
                DB::raw('SUM(CASE WHEN type = "Income" THEN amount ELSE 0 END) as income'),
                DB::raw('SUM(CASE WHEN type = "Expense" THEN amount ELSE 0 END) as expense')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->map(function ($item) {
                return [
                    'date' => $item->date,
                    'income' => round($item->income, 2),
                    'expense' => round($item->expense, 2),
                    'net' => round($item->income - $item->expense, 2),
                ];
            });
    }

    /**
     * Get analysis data for reports
     */
    public function getAnalysisData(?Carbon $anchorDate = null): array
    {
        $now = $anchorDate ?: Carbon::now();
        $monthlyRange = $this->dateRangeService->getMonthlyTrendsRange($now);

        // Monthly Trends
        $monthlyTrends = Expense::select(
            DB::raw("strftime('%Y-%m', date) as month"),
            DB::raw('SUM(CASE WHEN type = "Income" THEN amount ELSE 0 END) as income'),
            DB::raw('SUM(CASE WHEN type = "Expense" THEN amount ELSE 0 END) as expense'),
            DB::raw('COUNT(*) as transactions')
        )
            ->whereBetween('date', [$monthlyRange['start'], $monthlyRange['end']])
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                $date = Carbon::createFromFormat('Y-m', $item->month);
                return [
                    'month' => $date->format('M Y'),
                    'short' => $date->format('M'),
                    'income' => round($item->income, 2),
                    'expense' => round($item->expense, 2),
                    'net' => round($item->income - $item->expense, 2),
                    'transactions' => $item->transactions,
                ];
            });

        $currentRange = $this->dateRangeService->getDateRange('month', $now);

        // Category Breakdown
        $categoryBreakdown = $this->getCategoryBreakdown($currentRange['start'], $currentRange['end'])
            ->map(function ($item) use ($currentRange) {
                return [
                    'category' => $item->name,
                    'color' => $item->color,
                    'total' => round($item->total, 2),
                    'count' => Expense::whereBetween('date', [$currentRange['start'], $currentRange['end']])
                        ->where('type', 'Expense')
                        ->whereHas('categoryRelation', fn($q) => $q->where('name', $item->name))
                        ->count(),
                ];
            });

        // Day of Week Pattern
        $dayOfWeekPattern = Expense::whereBetween('date', [$now->copy()->subMonths(3), $now])
            ->where('type', 'Expense')
            ->select(
                DB::raw("CAST(strftime('%w', date) AS INTEGER) as day_num"),
                DB::raw('AVG(amount) as avg_amount'),
                DB::raw('SUM(amount) as total_amount'),
                DB::raw('COUNT(*) as count')
            )
            ->groupBy('day_num')
            ->orderBy('day_num')
            ->get()
            ->map(function ($item) {
                $days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
                return [
                    'day' => $days[$item->day_num] ?? 'Unknown',
                    'avg_amount' => round($item->avg_amount, 2),
                    'total_amount' => round($item->total_amount, 2),
                    'count' => $item->count,
                ];
            });

        // Top Expenses
        $topExpenses = $this->getFilteredExpenses([
            'start_date' => $now->copy()->startOfYear(),
            'end_date' => $now,
            'type' => 'Expense',
        ], 5)->map(function ($expense) {
            return [
                'note' => $expense->note,
                'amount' => round($expense->amount, 2),
                'date' => $expense->date->format('M d, Y'),
                'category' => $expense->categoryRelation?->name ?? 'Unknown',
                'account' => $expense->accountRelation?->name ?? 'Unknown',
            ];
        });

        // Account Summary
        $accountSummary = $this->getAccountMetrics($now->copy()->startOfYear(), $now);

        // Category Growth
        $categoryGrowth = Category::where('type', 'Expense')->get()->map(function ($cat) use ($now) {
            $current = Expense::where('category_id', $cat->id)
                ->where('type', 'Expense')
                ->whereBetween('date', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()])
                ->sum('amount');
            $previous = Expense::where('category_id', $cat->id)
                ->where('type', 'Expense')
                ->whereBetween('date', [$now->copy()->subMonth()->startOfMonth(), $now->copy()->subMonth()->endOfMonth()])
                ->sum('amount');

            return [
                'name' => $cat->name,
                'color' => $cat->color,
                'current' => round($current, 2),
                'previous' => round($previous, 2),
                'change' => $previous > 0 ? round((($current - $previous) / $previous) * 100, 1) : ($current > 0 ? 100 : 0),
            ];
        })->filter(fn($item) => $item['current'] > 0 || $item['previous'] > 0)->values();

        // Summary calculations
        $currentMonthStats = $this->getPeriodStats($currentRange['start'], $currentRange['end']);
        $prevMonthStats = $this->getPeriodStats(
            $now->copy()->subMonth()->startOfMonth(),
            $now->copy()->subMonth()->endOfMonth()
        );

        $savingsRate = $currentMonthStats['income'] > 0
            ? round((($currentMonthStats['income'] - $currentMonthStats['expense']) / $currentMonthStats['income']) * 100, 1)
            : 0;

        return [
            'monthlyTrends' => $monthlyTrends,
            'categoryBreakdown' => $categoryBreakdown,
            'dayOfWeekPattern' => $dayOfWeekPattern,
            'topExpenses' => $topExpenses,
            'accountSummary' => $accountSummary,
            'categoryGrowth' => $categoryGrowth,
            'summary' => [
                'currentMonthExpense' => round($currentMonthStats['expense'], 2),
                'prevMonthExpense' => round($prevMonthStats['expense'], 2),
                'monthOverMonthChange' => $prevMonthStats['expense'] > 0
                    ? round((($currentMonthStats['expense'] - $prevMonthStats['expense']) / $prevMonthStats['expense']) * 100, 1)
                    : 0,
                'currentMonthIncome' => round($currentMonthStats['income'], 2),
                'savingsRate' => $savingsRate,
                'currentMonth' => $now->format('F Y'),
                'prevMonth' => $now->copy()->subMonth()->format('F Y'),
                'anchorDate' => $now->toDateString(),
            ],
        ];
    }
}