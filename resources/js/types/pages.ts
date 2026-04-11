export type Category = {
    id: number;
    name: string;
    type: string;
};

export type Account = {
    id: number;
    name: string;
    type: string;
};

export interface TransactionMetrics {
    income: number;
    expense: number;
    net: number;
}

export interface CategoryData {
    name: string;
    total: number;
    color?: string;
    count?: number;
}

export interface AccountMetric extends TransactionMetrics {
    name: string;
    type: string;
}

export interface DailyTrend extends TransactionMetrics {
    date: string;
}

export interface DashboardStats {
    totalBalance: number;
    cashBalance: number;
    totalSpent: number;
    totalIncome: number;
    categoryBreakdown: CategoryData[];
    accountMetrics: AccountMetric[];
    dailyTrends: DailyTrend[];
    comparisons: {
        spentDiff: number;
        incomeDiff: number;
    };
}

export interface Filters {
    date?: string;
    period?: string;
    search?: string;
    category?: string;
    account?: string;
}
