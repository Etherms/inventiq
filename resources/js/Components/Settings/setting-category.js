export const settingsCategory = [
    {
        id: 'account',
        label: 'Account',
        description: 'Manage your profile, security, and connections.',
    },
    {
        id: 'notification',
        label: 'Notification',
        description: 'Control how and when Inventiq notifies you.',
    },
    {
        id: 'sharing',
        label: 'Sharing',
        description: 'Manage workspace and inventory sharing preferences.',
    },
    {
        id: 'update-schedule',
        label: 'Update Schedule',
        description: 'Configure inventory update and synchronization schedules.',
    },
    {
        id: 'billing',
        label: 'Billing',
        description: 'Manage your subscription and billing information.',
    },
    {
        id: 'questions',
        label: 'Questions',
        description: 'Get help and review frequently asked questions.',
    },
]

export function getSettingsCategory(categoryId) {
    return settingsCategory.find((category) => category.id === categoryId)
}