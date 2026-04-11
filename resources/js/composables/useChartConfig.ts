import { computed } from 'vue';

export function useChartConfig() {
    const baseChartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom' as const,
                labels: {
                    usePointStyle: true,
                    padding: 20,
                    color: '#94a3b8',
                },
            },
        },
    };

    const barOptions = computed(() => ({
        ...baseChartOptions,
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(148, 163, 184, 0.1)' },
                ticks: { color: '#94a3b8' },
            },
            x: {
                grid: { display: false },
                ticks: { color: '#94a3b8' },
            },
        },
    }));

    const lineOptions = computed(() => ({
        ...baseChartOptions,
        scales: {
            y: {
                beginAtZero: true,
                grid: { color: 'rgba(148, 163, 184, 0.1)' },
                ticks: { color: '#94a3b8' },
            },
            x: {
                grid: { display: false },
                ticks: { color: '#94a3b8' },
            },
        },
    }));

    const pieOptions = computed(() => ({
        ...baseChartOptions,
        plugins: {
            ...baseChartOptions.plugins,
            legend: {
                ...baseChartOptions.plugins.legend,
                position: 'right' as const,
            },
        },
    }));

    return {
        baseChartOptions,
        barOptions,
        lineOptions,
        pieOptions,
    };
}
