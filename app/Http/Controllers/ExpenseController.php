<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Account;
use App\Models\Category;
use App\Services\DateRangeService;
use App\Services\ExpenseService;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ExpenseController extends Controller
{
    public function __construct(
        private DateRangeService $dateRangeService,
        private ExpenseService $expenseService
    ) {
    }

    public function index(Request $request): Response
    {
        $period = $request->input('period', 'month');
        $anchorDate = $request->filled('date') ? Carbon::parse($request->date) : Carbon::now();

        $dateRange = $this->dateRangeService->getDateRange($period, $anchorDate);

        $filters = [
            'start_date' => $dateRange['start'],
            'end_date' => $dateRange['end'],
            'category' => $request->category,
            'account' => $request->account,
            'search' => $request->search,
        ];

        $expenses = $this->expenseService->getPaginatedExpenses($filters);

        return Inertia::render('Expenses/Index', [
            'expenses' => $expenses,
            'filters' => array_merge($request->only(['category', 'search', 'period', 'date', 'account']), [
                'date' => $anchorDate->toDateString(),
                'display_label' => $this->dateRangeService->getDisplayLabel($period, $dateRange['start']),
            ]),
            'categories' => Category::all(),
            'accounts' => Account::all(),
        ]);
    }

    public function pdf(Request $request)
    {
        $period = $request->input('period', 'month');
        $anchorDate = $request->filled('date') ? Carbon::parse($request->date) : Carbon::now();

        $dateRange = $this->dateRangeService->getDateRange($period, $anchorDate);

        $filters = [
            'start_date' => $dateRange['start'],
            'end_date' => $dateRange['end'],
            'category' => $request->category,
            'account' => $request->account,
            'search' => $request->search,
        ];

        $expenses = $this->expenseService->getFilteredExpenses($filters);

        $filters_display = array_merge($request->only(['category', 'search', 'period', 'date', 'account']), [
            'date' => $anchorDate->toDateString(),
            'display_label' => $this->dateRangeService->getDisplayLabel($period, $dateRange['start']),
        ]);

        $totals = [
            'total' => $expenses->sum('amount'),
            'income' => $expenses->where('type', 'Income')->sum('amount'),
            'expense' => $expenses->where('type', 'Expense')->sum('amount'),
        ];

        $pdf = PDF::loadView('expenses.pdf', compact('expenses', 'filters_display', 'totals'));

        return $pdf->download('transaction-history-' . str_replace(' ', '-', strtolower($filters_display['display_label'])) . '.pdf');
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
