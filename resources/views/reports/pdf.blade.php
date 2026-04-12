<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Reports - {{ $summary['currentMonth'] }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; border-bottom: 2px solid #333; padding-bottom: 10px; }
        h2 { color: #555; margin-top: 30px; }
        .summary { display: flex; justify-content: space-between; margin: 20px 0; }
        .summary div { flex: 1; text-align: center; padding: 10px; border: 1px solid #ddd; margin: 0 5px; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .text-green { color: green; }
        .text-red { color: red; }
        .top-expenses { margin: 20px 0; }
        .expense-item { border: 1px solid #ddd; padding: 10px; margin: 5px 0; }
    </style>
</head>
<body>
    <h1>Financial Reports - {{ $summary['currentMonth'] }}</h1>

    <div class="summary">
        <div>
            <h3>Current Month Expenses</h3>
            <p>${{ number_format($summary['currentMonthExpense'], 2) }}</p>
            <p class="{{ $summary['monthOverMonthChange'] >= 0 ? 'text-red' : 'text-green' }}">
                {{ abs($summary['monthOverMonthChange']) }}% from {{ $summary['prevMonth'] }}
            </p>
        </div>
        <div>
            <h3>Current Month Income</h3>
            <p>${{ number_format($summary['currentMonthIncome'], 2) }}</p>
        </div>
        <div>
            <h3>Savings Rate</h3>
            <p>{{ $summary['savingsRate'] }}%</p>
        </div>
        <div>
            <h3>Net Income</h3>
            <p>${{ number_format($summary['currentMonthIncome'] - $summary['currentMonthExpense'], 2) }}</p>
        </div>
    </div>

    <h2>Monthly Trends (Last 6 Months)</h2>
    <table>
        <thead>
            <tr>
                <th>Month</th>
                <th class="text-right">Income</th>
                <th class="text-right">Expenses</th>
                <th class="text-right">Net</th>
                <th class="text-right">Transactions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($monthlyTrends as $trend)
            <tr>
                <td>{{ $trend['month'] }}</td>
                <td class="text-right">${{ number_format($trend['income'], 2) }}</td>
                <td class="text-right">${{ number_format($trend['expense'], 2) }}</td>
                <td class="text-right">${{ number_format($trend['net'], 2) }}</td>
                <td class="text-right">{{ $trend['transactions'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Category Breakdown ({{ $summary['currentMonth'] }})</h2>
    <table>
        <thead>
            <tr>
                <th>Category</th>
                <th class="text-right">Total</th>
                <th class="text-right">Count</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categoryBreakdown as $category)
            <tr>
                <td>{{ $category['category'] }}</td>
                <td class="text-right">${{ number_format($category['total'], 2) }}</td>
                <td class="text-right">{{ $category['count'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Spending by Day of Week</h2>
    <table>
        <thead>
            <tr>
                <th>Day</th>
                <th class="text-right">Average Amount</th>
                <th class="text-right">Total Amount</th>
                <th class="text-right">Count</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dayOfWeekPattern as $day)
            <tr>
                <td>{{ $day['day'] }}</td>
                <td class="text-right">${{ number_format($day['avg_amount'], 2) }}</td>
                <td class="text-right">${{ number_format($day['total_amount'], 2) }}</td>
                <td class="text-right">{{ $day['count'] }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Top Expenses</h2>
    <div class="top-expenses">
        @foreach($topExpenses as $expense)
        <div class="expense-item">
            <strong>{{ $expense['note'] }}</strong> - ${{ number_format($expense['amount'], 2) }}<br>
            {{ $expense['category'] }} • {{ $expense['account'] }} • {{ $expense['date'] }}
        </div>
        @endforeach
    </div>

    <h2>Account Summary</h2>
    <table>
        <thead>
            <tr>
                <th>Account</th>
                <th class="text-right">Income</th>
                <th class="text-right">Expense</th>
                <th class="text-right">Net</th>
            </tr>
        </thead>
        <tbody>
            @foreach($accountSummary as $account)
            <tr>
                <td>{{ $account['name'] }} ({{ $account['type'] }})</td>
                <td class="text-right text-green">${{ number_format($account['income'], 2) }}</td>
                <td class="text-right text-red">${{ number_format($account['expense'], 2) }}</td>
                <td class="text-right {{ $account['net'] >= 0 ? 'text-green' : 'text-red' }}">
                    ${{ number_format($account['net'], 2) }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>