import { computed } from 'vue'

const chartColors = [
    '#028090',
    '#708D81',
    '#DBD3AD',
    '#FAE3E3',
    '#F9DC5C',
    '#89D2DC',
    '#4CB944',
    '#36827F',
]

const borderColors = [
    '#028090',
    '#708D81',
    '#DBD3AD',
    '#FAE3E3',
    '#F9DC5C',
    '#89D2DC',
    '#4CB944',
    '#36827F',
]

function getColors(length) {
    return Array.from({ length }, (_, index) => chartColors[index % chartColors.length])
}

function getBorderColors(length) {
    return Array.from({ length }, (_, index) => borderColors[index % borderColors.length])
}

const baseLegend = {
    position: 'bottom',
    align: 'center',
    labels: {
        color: '#374151',
        usePointStyle: true,
        boxWidth: 8,
        boxHeight: 8,
        padding: 10,
        font: {
            size: 10,
            weight: '500',
        },
    },
}

export function useDashboardCharts(page) {
    const chartOptions = {
        responsive: true,
        maintainAspectRatio: false,
        interaction: {
            mode: 'index',
            intersect: false,
        },
        plugins: {
            legend: baseLegend,
            tooltip: {
                enabled: true,
                backgroundColor: '#111827',
                titleColor: '#ffffff',
                bodyColor: '#f9fafb',
                borderColor: '#374151',
                borderWidth: 1,
                padding: 12,
                cornerRadius: 8,
                displayColors: true,
            },
        },
        scales: {
            x: {
                ticks: {
                    color: '#4b5563',
                    font: {
                        size: 11,
                    },
                },
                grid: {
                    display: false,
                },
                border: {
                    color: '#e5e7eb',
                },
            },
            y: {
                beginAtZero: true,
                ticks: {
                    color: '#4b5563',
                    font: {
                        size: 11,
                    },
                },
                grid: {
                    color: '#f3f4f6',
                },
                border: {
                    color: '#e5e7eb',
                },
            },
        },
    }

    const noLegendOptions = {
        ...chartOptions,
        plugins: {
            ...chartOptions.plugins,
            legend: {
                display: false,
            },
        },
    }

    const doughnutOptions = {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '65%',
        plugins: {
            legend: baseLegend,
            tooltip: chartOptions.plugins.tooltip,
        },
    }

    const doughnutNoLegendOptions = {
        ...doughnutOptions,
        plugins: {
            ...doughnutOptions.plugins,
            legend: {
                display: false,
            },
        },
    }

    const stockMovementChart = computed(() => ({
        labels: ['Stock In', 'Stock Out'],
        datasets: [
            {
                label: 'Quantity',
                data: [
                    Number(page.props.stockMovementChart?.stockIn ?? 0),
                    Number(page.props.stockMovementChart?.stockOut ?? 0),
                ],
                backgroundColor: ['#0E9594', '#F2542D'],
                borderColor: ['#0E9594', '#F2542D'],
                borderWidth: 1,
                borderRadius: 8,
                hoverBackgroundColor: ['#0E9594', '#F2542D'],
            },
        ],
    }))

    const inventoryValueByCategory = computed(() => {
        const items = page.props.inventoryValueByCategory ?? []

        return {
            labels: items.map(item => item.name),
            datasets: [
                {
                    label: 'Inventory Value',
                    data: items.map(item => Number(item.value)),
                    backgroundColor: '#0A2342',
                    borderColor: '#0A2342',
                    borderWidth: 1,
                    borderRadius: 8,
                    hoverBackgroundColor: '#0A2342',
                },
            ],
        }
    })

    const productsByCategory = computed(() => {
        const items = page.props.productsByCategory ?? []

        return {
            labels: items.map(item => item.name),
            datasets: [
                {
                    label: 'Products',
                    data: items.map(item => Number(item.count)),
                    backgroundColor: getColors(items.length),
                    borderColor: getBorderColors(items.length),
                    borderWidth: 1,
                    hoverOffset: 10,
                },
            ],
        }
    })

    const productsBySupplier = computed(() => {
        const items = page.props.productsBySupplier ?? []

        return {
            labels: items.map(item => item.name),
            datasets: [
                {
                    label: 'Products',
                    data: items.map(item => Number(item.count)),
                    backgroundColor: getColors(items.length),
                    borderColor: getBorderColors(items.length),
                    borderWidth: 1,
                    hoverOffset: 10,
                },
            ],
        }
    })

    const lowStockProducts = computed(() => {
        const items = page.props.lowStockProducts ?? []

        return {
            labels: items.map(item => item.name),
            datasets: [
                {
                    label: 'Current Stock',
                    data: items.map(item => Number(item.stock)),
                    backgroundColor: '#A5668B',
                    borderColor: '#A5668B',
                    borderWidth: 1,
                    borderRadius: 8,
                    hoverBackgroundColor: '#A5668B',
                },
            ],
        }
    })

    return {
        chartOptions,
        noLegendOptions,
        doughnutOptions,
        doughnutNoLegendOptions,
        stockMovementChart,
        inventoryValueByCategory,
        productsByCategory,
        productsBySupplier,
        lowStockProducts,
    }
}