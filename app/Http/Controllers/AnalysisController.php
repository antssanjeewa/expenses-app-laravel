<?php

namespace App\Http\Controllers;

use App\Services\ExpenseService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AnalysisController extends Controller
{
    public function __construct(
        private ExpenseService $expenseService
    ) {}

    public function index(Request $request): Response
    {
        $anchorDate = $request->filled('date') ? Carbon::parse($request->date) : Carbon::now();

        $analysisData = $this->expenseService->getAnalysisData($anchorDate);

        return Inertia::render('Analysis', $analysisData);
    }
    public function report(Request $request): Response
    {
        $anchorDate = $request->filled('date') ? Carbon::parse($request->date) : Carbon::now();

        $analysisData = $this->expenseService->getAnalysisData($anchorDate);

        return Inertia::render('Reports', $analysisData);
    }

    public function pdf(Request $request)
    {
        $anchorDate = $request->filled('date') ? Carbon::parse($request->date) : Carbon::now();

        $analysisData = $this->expenseService->getAnalysisData($anchorDate);

        // Generate PDF using the same data
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf', $analysisData);

        return $pdf->download('financial-analysis-' . $anchorDate->format('Y-m') . '.pdf');
    }
}
