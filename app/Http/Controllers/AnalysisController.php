<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Category;
use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class AnalysisController extends Controller
{
    public function index(Request $request): Response
    {
        $now = $request->filled('date') ? Carbon::parse($request->date) : Carbon::now();

        // 1. Monthly Trends (last 6 months) — income vs expense per month
        $monthlyTrends = Expense::select(
            DB::raw("strftime('%Y-%m', date) as month"),
            DB::raw('SUM(CASE WHEN type = "Income" THEN amount ELSE 0 END) as income'),
            DB::raw('SUM(CASE WHEN type = "Expense" THEN amount ELSE 0 END) as expense'),
            DB::raw('COUNT(*) as transactions')
        )
            ->where('date', '>=', $now->copy()->subMonths(5)->startOfMonth())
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

        // 2. Category Breakdown (current month)
        $categoryBreakdown = Expense::where('expenses.type', 'Expense')
            ->where('expenses.date', '>=', $now->copy()->startOfMonth())
            ->where('expenses.date', '<=', $now->copy()->endOfMonth())
            ->join('categories', 'expenses.category_id', '=', 'categories.id')
            ->select('categories.name as category', 'categories.color', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as count'))
            ->groupBy('categories.name', 'categories.color')
            ->orderByDesc('total')
            ->get();

        // 3. Day of Week Spending Pattern
        $dayOfWeekPattern = Expense::where('type', 'Expense')
            ->where('date', '>=', $now->copy()->subMonths(3))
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

        // 4. Top Expenses (largest single transactions)
        $topExpenses = Expense::where('type', 'Expense')
            ->with(['accountRelation', 'categoryRelation'])
            ->orderByDesc('amount')
            ->limit(5)
            ->get()
            ->map(function ($expense) {
                return [
                    'note' => $expense->note,
                    'amount' => $expense->amount,
                    'date' => $expense->date->format('M d, Y'),
                    'category' => $expense->categoryRelation?->name ?? 'Unknown',
                    'account' => $expense->accountRelation?->name ?? 'Unknown',
                ];
            });

        // 5. Account Balances Summary
        $accountSummary = Account::all()->map(function ($account) {
            $income = Expense::where('account_id', $account->id)->where('type', 'Income')->sum('amount');
            $expense = Expense::where('account_id', $account->id)->where('type', 'Expense')->sum('amount');

            return [
                'name' => $account->name,
                'type' => $account->type,
                'income' => round($income, 2),
                'expense' => round($expense, 2),
                'net' => round($income - $expense, 2),
            ];
        });

        // 6. Current vs Previous Month comparison
        $currentMonthTotal = Expense::where('type', 'Expense')
            ->whereBetween('date', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()])
            ->sum('amount');
        $prevMonthTotal = Expense::where('type', 'Expense')
            ->whereBetween('date', [$now->copy()->subMonth()->startOfMonth(), $now->copy()->subMonth()->endOfMonth()])
            ->sum('amount');

        $currentMonthIncome = Expense::where('type', 'Income')
            ->whereBetween('date', [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()])
            ->sum('amount');
        $prevMonthIncome = Expense::where('type', 'Income')
            ->whereBetween('date', [$now->copy()->subMonth()->startOfMonth(), $now->copy()->subMonth()->endOfMonth()])
            ->sum('amount');

        $savingsRate = $currentMonthIncome > 0 ? round((($currentMonthIncome - $currentMonthTotal) / $currentMonthIncome) * 100, 1) : 0;

        // 7. Category growth (current vs previous month per category)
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
        })->filter(fn ($item) => $item['current'] > 0 || $item['previous'] > 0)->values();

        return Inertia::render('Analysis', [
            'monthlyTrends' => $monthlyTrends,
            'categoryBreakdown' => $categoryBreakdown,
            'dayOfWeekPattern' => $dayOfWeekPattern,
            'topExpenses' => $topExpenses,
            'accountSummary' => $accountSummary,
            'categoryGrowth' => $categoryGrowth,
            'summary' => [
                'currentMonthExpense' => round($currentMonthTotal, 2),
                'prevMonthExpense' => round($prevMonthTotal, 2),
                'monthOverMonthChange' => $prevMonthTotal > 0 ? round((($currentMonthTotal - $prevMonthTotal) / $prevMonthTotal) * 100, 1) : 0,
                'currentMonthIncome' => round($currentMonthIncome, 2),
                'savingsRate' => $savingsRate,
                'currentMonth' => $now->format('F Y'),
                'prevMonth' => $now->copy()->subMonth()->format('F Y'),
                'anchorDate' => $now->toDateString(),
            ],
        ]);
    }
}
