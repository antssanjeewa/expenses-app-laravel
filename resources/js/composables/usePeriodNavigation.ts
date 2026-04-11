import { router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

export function usePeriodNavigation(
    initialDate?: string,
    initialPeriod = 'month',
) {
    const anchorDate = ref(
        initialDate || new Date().toISOString().split('T')[0],
    );
    const period = ref(initialPeriod);

    const setPeriod = (p: string) => {
        period.value = p;
    };

    const movePeriod = (
        direction: number,
        routeName?: string,
        additionalParams = {},
    ) => {
        const date = new Date(anchorDate.value);

        if (period.value === 'month') {
            date.setMonth(date.getMonth() + direction);
        } else if (period.value === 'week') {
            date.setDate(date.getDate() + direction * 7);
        } else if (period.value === 'year') {
            date.setFullYear(date.getFullYear() + direction);
        }

        anchorDate.value = date.toISOString().split('T')[0];

        if (routeName) {
            router.get(
                route(routeName),
                {
                    date: anchorDate.value,
                    period: period.value,
                    ...additionalParams,
                },
                {
                    preserveState: true,
                    replace: true,
                    preserveScroll: true,
                },
            );
        }
    };

    const displayLabel = computed(() => {
        const date = new Date(anchorDate.value);

        switch (period.value) {
            case 'week':
                const weekStart = new Date(date);
                weekStart.setDate(date.getDate() - date.getDay());

                return `Week of ${weekStart.toLocaleDateString('en-US', { month: 'short', day: 'numeric' })}`;
            case 'year':
                return date.getFullYear().toString();
            case 'month':
            default:
                return date.toLocaleDateString('en-US', {
                    month: 'long',
                    year: 'numeric',
                });
        }
    });

    return {
        anchorDate,
        period,
        setPeriod,
        movePeriod,
        displayLabel,
    };
}
