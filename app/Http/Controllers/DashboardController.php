<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Category;
use App\Services\DateRangeService;
use App\Services\ExpenseService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function __construct(
        private DateRangeService $dateRangeService,
        private ExpenseService $expenseService
    ) {
    }

    public function index(Request $request)
    {

        $period = $request->input('period', 'month');
        $anchorDate = $request->filled('date') ? Carbon::parse($request->date) : Carbon::now();

        $dateRange = $this->dateRangeService->getDateRange($period, $anchorDate);

        $stats = $this->expenseService->getDashboardStats($period, $anchorDate);

        return inertia("Dashboard/Index", [
            'stats' => $stats,
            'filters' => array_merge($request->only(['category', 'search', 'period', 'date']), [
                'date' => $anchorDate->toDateString(),
                'display_label' => $this->dateRangeService->getDisplayLabel($period, $dateRange['start']),
            ]),
            'allCategories' => Category::all(),
            'allAccounts' => Account::all(),
        ]);
    }
}