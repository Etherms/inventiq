import {
    Package,
    ShoppingCart,
    BadgeDollarSign,
    TriangleAlert,
    CircleOff,
} from 'lucide-vue-next'

export const dashboardStatsConfig = [
    {
        key: 'inventory_value',
        name: 'Inventory Value',
        icon: Package,
        valueType: 'currency',
        currency: 'PHP',
        inverseTrend: false,
    },
    {
        key: 'potential_sales_value',
        name: 'Potential Sales Value',
        icon: ShoppingCart,
        valueType: 'currency',
        currency: 'PHP',
        inverseTrend: false,
    },
    {
        key: 'potential_gross_profit',
        name: 'Potential Gross Profit',
        icon: BadgeDollarSign,
        valueType: 'currency',
        currency: 'PHP',
        inverseTrend: false,
    },
    {
        key: 'low_stock_items',
        name: 'Low Stock Items',
        icon: TriangleAlert,
        valueType: 'number',

        // For this card, going down is good.
        inverseTrend: true,
    },
    {
        key: 'out_of_stock_items',
        name: 'Out of Stock Items',
        icon: CircleOff,
        valueType: 'number',

        // For this card, going down is good.
        inverseTrend: true,
    },
]