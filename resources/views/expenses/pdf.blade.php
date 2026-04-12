<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction History - {{ $filters['display_label'] }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; color: #222; }
        h1, h2, h3 { margin: 0; }
        h1 { font-size: 24px; margin-bottom: 8px; }
        h2 { font-size: 18px; margin-top: 24px; margin-bottom: 10px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; }
        .header-left { max-width: 60%; }
        .tag { display: inline-block; background: #eef2ff; color: #3730a3; padding: 6px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; margin-top: 8px; }
        .summary { margin-top: 20px; }
        .summary-table { width: 100%; border-collapse: collapse; }
        .summary-table th, .summary-table td { border: 1px solid #e5e7eb; padding: 12px 14px; text-align: center; background: #f9fafb; }
        .summary-table th { background: #f3f4f6; font-size: 12px; color: #6b7280; font-weight: 700; }
        .summary-table .value { font-size: 18px; font-weight: 700; color: #111827; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #e5e7eb; padding: 10px; font-size: 12px; }
        th { background: #f3f4f6; text-align: left; }
        .text-right { text-align: right; }
        .text-green { color: #15803d; }
        .text-red { color: #b91c1c; }
        .small { font-size: 11px; color: #6b7280; }
        .section-group { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .inline-table { width: 100%; margin-top: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-left">
            <h1>Transaction History</h1>
            <p class="small">Selected period: {{ $filters['display_label'] }}</p>
            @if($filters['category'] ?? false)
                <p class="small">Category: {{ $filters['category'] }}</p>
            @endif
            @if($filters['account'] ?? false)
                <p class="small">Account: {{ $filters['account'] }}</p>
            @endif
            @if($filters['search'] ?? false)
                <p class="small">Search: {{ $filters['search'] }}</p>
            @endif
        </div>
        <div>
            <span class="tag">{{ ucfirst($filters['period'] ?? 'month') }}</span>
        </div>
    </div>

    <div class="summary">
        <table class="summary-table">
            <thead>
                <tr>
                    <th>Total Transactions</th>
                    <th>Total Income</th>
                    <th>Total Expenses</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="value">{{ $expenses->count() }}</span></td>
                    <td><span class="value text-green">${{ number_format($totals['income'], 2) }}</span></td>
                    <td><span class="value text-red">${{ number_format($totals['expense'], 2) }}</span></td>
                </tr>
            </tbody>
        </table>
    </div>

    <h2>Transactions</h2>
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Account</th>
                <th>Category</th>
                <th>Description</th>
                <th class="text-right">Amount</th>
                <th class="text-right">Type</th>
            </tr>
        </thead>
        <tbody>
            @forelse($expenses as $expense)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($expense['date'])->format('M d, Y') }}</td>
                    <td>{{ $expense['account'] ?? '—' }}</td>
                    <td>{{ $expense['category'] ?? '—' }}</td>
                    <td>{{ $expense['note'] ?? '—' }}</td>
                    <td class="text-right {{ $expense['type'] === 'Income' ? 'text-green' : 'text-red' }}">
                        {{ $expense['type'] === 'Expense' ? '-' : '+' }}${{ number_format($expense['amount'], 2) }}</td>
                    <td class="text-right">{{ $expense['type'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center small">No transactions found for this selected period.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
