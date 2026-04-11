export function useFormatters() {
    const formatCurrency = (value: number, currency = 'LKR') => {
        return new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency,
        }).format(value);
    };

    const formatDate = (date: string, options?: Intl.DateTimeFormatOptions) => {
        return new Date(date).toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric',
            year: 'numeric',
            ...options,
        });
    };

    const formatPercentage = (value: number, decimals = 1) => {
        return `${value >= 0 ? '+' : ''}${value.toFixed(decimals)}%`;
    };

    const formatNumber = (value: number, decimals = 2) => {
        return value.toFixed(decimals);
    };

    return {
        formatCurrency,
        formatDate,
        formatPercentage,
        formatNumber,
    };
}
