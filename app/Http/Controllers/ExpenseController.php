<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Account;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class ExpenseController extends Controller
{
    public function index(Request $request): Response
    {
        $period = $request->input('period', 'month');
        $anchorDate = $request->filled('date') ? Carbon::parse($request->date) : Carbon::now();

        // 1. Determine Date Range based on Period and Anchor
        switch ($period) {
            case 'week':
                $startDate = $anchorDate->copy()->startOfWeek();
                $endDate = $anchorDate->copy()->endOfWeek();
                $prevStartDate = $startDate->copy()->subWeek();
                $prevEndDate = $endDate->copy()->subWeek();
                break;
            case 'year':
                $startDate = $anchorDate->copy()->startOfYear();
                $endDate = $anchorDate->copy()->endOfYear();
                $prevStartDate = $startDate->copy()->subYear();
                $prevEndDate = $endDate->copy()->subYear();
                break;
            case 'month':
            default:
                $startDate = $anchorDate->copy()->startOfMonth();
                $endDate = $anchorDate->copy()->endOfMonth();
                $prevStartDate = $startDate->copy()->subMonth();
                $prevEndDate = $endDate->copy()->subMonth();
                break;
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
            $filteredQuery->whereHas('categoryRelation', function($q) use ($request) {
                $q->where('name', $request->category);
            });
        }
        if ($request->filled('search')) {
            $filteredQuery->where('note', 'like', '%'.$request->search.'%');
        }

        // 5. Calculate Stats
        $totalSpent = (clone $filteredQuery)->where('type', 'Expense')->sum('amount');
        $totalIncome = (clone $filteredQuery)->where('type', 'Income')->sum('amount');
        $transactionCount = $filteredQuery->count();
        $avgDailySpent = $transactionCount > 0 ? $totalSpent / (max(1, $startDate->diffInDays($endDate))) : 0;
        $highestExpense = (clone $filteredQuery)->where('type', 'Expense')->max('amount') ?? 0;

        // 6. Category Breakdown
        $categoryBreakdown = (clone $periodQuery)
            ->where('expenses.type', 'Expense')
            ->join('categories', 'expenses.category_id', '=', 'categories.id')
            ->select('categories.name as category', DB::raw('SUM(amount) as total'))
            ->groupBy('categories.name')
            ->orderByDesc('total')
            ->get();

        // 7. Daily Trends
        $dailyTrends = (clone $periodQuery)
            ->select(DB::raw('DATE(date) as day'), DB::raw('SUM(CASE WHEN type = "Expense" THEN amount ELSE 0 END) as expense_total'))
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        // 8. Account Metrics (Income vs Expense for Bar Chart)
        $accountMetrics = (clone $periodQuery)
            ->join('accounts', 'expenses.account_id', '=', 'accounts.id')
            ->select('accounts.name as account',
                DB::raw('SUM(CASE WHEN expenses.type = "Income" THEN amount ELSE 0 END) as income'),
                DB::raw('SUM(CASE WHEN expenses.type = "Expense" THEN amount ELSE 0 END) as expense')
            )
            ->groupBy('accounts.name')
            ->get();

        // 9. All-time Balances
        $totalBalance = Expense::sum(DB::raw('CASE WHEN type = "Income" THEN amount ELSE -amount END'));
        $cashBalance = Expense::whereHas('accountRelation', function($q) {
            $q->where('name', 'Cash');
        })->sum(DB::raw('CASE WHEN type = "Income" THEN amount ELSE -amount END'));

        // 10. Dashboard specific: Latest 10
        $latestExpenses = $filteredQuery
            ->with(['accountRelation', 'categoryRelation'])
            ->orderByDesc('date')
            ->limit(10)
            ->get()
            ->map(function($expense) {
                return array_merge($expense->toArray(), [
                    'account' => $expense->accountRelation?->name,
                    'category' => $expense->categoryRelation?->name,
                ]);
            });

        return Inertia::render('Dashboard', [
            'stats' => [
                'totalSpent' => round($totalSpent, 2),
                'totalIncome' => round($totalIncome, 2),
                'transactionCount' => $transactionCount,
                'avgDailySpent' => round($avgDailySpent, 2),
                'highestExpense' => round($highestExpense, 2),
                'totalBalance' => round($totalBalance, 2),
                'cashBalance' => round($cashBalance, 2),
                'comparisons' => [
                    'spentDiff' => $prevTotalSpent > 0 ? round((($totalSpent - $prevTotalSpent) / $prevTotalSpent) * 100, 1) : 0,
                    'incomeDiff' => $prevTotalIncome > 0 ? round((($totalIncome - $prevTotalIncome) / $prevTotalIncome) * 100, 1) : 0,
                ],
            ],
            'categoryBreakdown' => $categoryBreakdown,
            'accountMetrics' => $accountMetrics,
            'dailyTrends' => $dailyTrends,
            'expenses' => $latestExpenses,
            'filters' => array_merge($request->only(['category', 'search', 'period', 'date']), [
                'date' => $anchorDate->toDateString(),
                'display_label' => match ($period) {
                    'week' => 'Week of '.$startDate->format('M d'),
                    'year' => $startDate->format('Y'),
                    'month' => $startDate->format('F Y'),
                    default => $startDate->format('F Y'),
                },
            ]),
            'allCategories' => Category::all(),
            'allAccounts' => Account::all(),
        ]);
    }

    public function history(Request $request): Response
    {
        $period = $request->input('period', 'month');
        $anchorDate = $request->filled('date') ? Carbon::parse($request->date) : Carbon::now();

        // Determine Date Range based on Period
        switch ($period) {
            case 'week':
                $startDate = $anchorDate->copy()->startOfWeek();
                $endDate = $anchorDate->copy()->endOfWeek();
                break;
            case 'year':
                $startDate = $anchorDate->copy()->startOfYear();
                $endDate = $anchorDate->copy()->endOfYear();
                break;
            case 'month':
            default:
                $startDate = $anchorDate->copy()->startOfMonth();
                $endDate = $anchorDate->copy()->endOfMonth();
                break;
        }

        $query = Expense::query()
            ->with(['accountRelation', 'categoryRelation'])
            ->whereBetween('date', [$startDate, $endDate]);

        if ($request->filled('category')) {
            $query->whereHas('categoryRelation', function ($q) use ($request) {
                $q->where('name', $request->category);
            });
        }

        if ($request->filled('account')) {
            $query->whereHas('accountRelation', function ($q) use ($request) {
                $q->where('name', $request->account);
            });
        }

        if ($request->filled('search')) {
            $query->where('note', 'like', '%'.$request->search.'%');
        }

        $expenses = $query->orderByDesc('date')->paginate(20)->withQueryString();

        // Transform results to keep frontend compatible
        $expenses->getCollection()->transform(function ($expense) {
            return array_merge($expense->toArray(), [
                'account' => $expense->accountRelation?->name,
                'category' => $expense->categoryRelation?->name,
            ]);
        });

        return Inertia::render('Expenses/Index', [
            'expenses' => $expenses,
            'filters' => array_merge($request->only(['category', 'search', 'period', 'date', 'account']), [
                'date' => $anchorDate->toDateString(),
                'display_label' => match ($period) {
                    'week' => 'Week of '.$startDate->format('M d'),
                    'year' => $startDate->format('Y'),
                    'month' => $startDate->format('F Y'),
                    default => $startDate->format('F Y'),
                },
            ]),
            'categories' => Category::all(),
            'accounts' => Account::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'category_id' => 'required|exists:categories,id',
            'amount' => 'required|numeric|min:0.01',
            'type' => 'required|in:Expense,Income',
            'note' => 'nullable|string|max:255',
            'date' => 'required|date',
            'payment_type' => 'required|string',
            'currency' => 'nullable|string|max:3',
        ]);

        $validated['currency'] = $validated['currency'] ?? 'LKR';
        $validated['ref_currency_amount'] = $validated['amount'];

        Expense::create($validated);

        return back();
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();

        return back();
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:10240',
        ]);

        $file = $request->file('csv_file');
        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle);

        $count = 0;
        $errors = [];

        while (($row = fgetcsv($handle)) !== false) {
            if (count($header) !== count($row)) {
                continue;
            }

            $data = array_combine($header, $row);

            try {
                $account = Account::firstOrCreate(
                    ['name' => $data['account']],
                    ['type' => 'Cash', 'balance' => 0]
                );

                $category = Category::firstOrCreate(
                    ['name' => $data['category']],
                    ['type' => $data['type'], 'icon' => 'Tag']
                );

                $expense = Expense::updateOrCreate(
                    [
                        'date' => Carbon::parse($data['date']),
                        'note' => $data['note'],
                        'amount' => $data['amount'],
                    ],
                    [
                        'account_id' => $account->id,
                        'category_id' => $category->id,
                        'currency' => $data['currency'],
                        'ref_currency_amount' => $data['ref_currency_amount'],
                        'type' => $data['type'],
                        'payment_type' => $data['payment_type'],
                        'transfer' => filter_var($data['transfer'] ?? false, FILTER_VALIDATE_BOOLEAN),
                        'payee' => $data['payee'] ?? null,
                    ]
                );

                if ($data['labels'] ?? null) {
                    $labelNames = explode(',', $data['labels']);
                    $labelIds = [];
                    foreach ($labelNames as $labelName) {
                        $label = \App\Models\Label::firstOrCreate(['name' => trim($labelName)]);
                        $labelIds[] = $label->id;
                    }
                    $expense->userLabels()->sync($labelIds);
                }

                $count++;
            } catch (\Exception $e) {
                $errors[] = "Row {$count}: {$e->getMessage()}";
            }
        }

        fclose($handle);

        return back()->with('success', "Successfully imported {$count} transactions.");
    }
}
