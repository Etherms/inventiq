const activeModal = computed(() => {
    if (showCreateModal.value) return 'create'
    if (showEditModal.value) return 'edit'
    if (showStockInModal.value) return 'stockIn'
    if (showStockOutModal.value) return 'stockOut'

    return null
})

const activeModalComponent = computed(() => {
    return activeModal.value ? productModals[activeModal.value] : null
})

function closeProductModal() {
    showCreateModal.value = false
    showEditModal.value = false
    showStockInModal.value = false
    showStockOutModal.value = false
}

function handleProductModalSuccess() {
    if (activeModal.value === 'create') {
        handleProductCreated()
    }

    if (activeModal.value === 'edit') {
        handleProductUpdated()
    }

    if (activeModal.value === 'stockIn') {
        handleStockInSaved()
    }

    if (activeModal.value === 'stockOut') {
        handleStockOutSaved()
    }
}