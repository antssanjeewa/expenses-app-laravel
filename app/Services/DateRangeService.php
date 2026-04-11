<?php

namespace App\Services;

use Carbon\Carbon;

class DateRangeService
{
    /**
     * Get date range for a given period and anchor date
     */
    public function getDateRange(string $period, ?Carbon $anchorDate = null): array
    {
        $anchorDate = $anchorDate ?: Carbon::now();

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

        return [
            'start' => $startDate,
            'end' => $endDate,
            'period' => $period,
            'anchor' => $anchorDate,
        ];
    }

    /**
     * Get previous period date range
     */
    public function getPreviousPeriod(string $period, Carbon $anchorDate): array
    {
        switch ($period) {
            case 'week':
                $prevAnchor = $anchorDate->copy()->subWeek();
                break;
            case 'year':
                $prevAnchor = $anchorDate->copy()->subYear();
                break;
            case 'month':
            default:
                $prevAnchor = $anchorDate->copy()->subMonth();
                break;
        }

        return $this->getDateRange($period, $prevAnchor);
    }

    /**
     * Get display label for the period
     */
    public function getDisplayLabel(string $period, Carbon $startDate): string
    {
        return match ($period) {
            'week' => 'Week of ' . $startDate->format('M d'),
            'year' => $startDate->format('Y'),
            'month' => $startDate->format('F Y'),
            default => $startDate->format('F Y'),
        };
    }

    /**
     * Get multiple months range for trends
     */
    public function getMonthlyTrendsRange(Carbon $endDate, int $months = 6): array
    {
        $startDate = $endDate->copy()->subMonths($months - 1)->startOfMonth();

        return [
            'start' => $startDate,
            'end' => $endDate->copy()->endOfMonth(),
        ];
    }
}