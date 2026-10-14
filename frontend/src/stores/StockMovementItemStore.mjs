import { defineStore } from "pinia";
import { api } from "@utils/http.mjs";
import { reactive } from 'vue';

export const useStockMovementItemStore = defineStore('stock_movement_item', () => {
    const movementItems = reactive([])

    async function getStockMovementsItems() {
        const response = await api.get('stock-movement-items')
        Object.assign(movementItems, response.data.data)
    }

    async function getStockMovementsItem(id) {
        const response = await api.get(`stock-movement-items/${id}`)
        return response.data.data
    }

    async function createStockMovementsItem(data) {
        const response = await api.post('stock-movement-items', data)
        movementItems.push(response.data.data)
        return response.data.data
    }

    async function updateStockMovementsItem(id, data) {
        const response = await api.put(`stock-movement-items/${id}`, data)
        const index = movementItems.findIndex(movement => movement.id === id)
        movementItems.splice(index, 1, response.data.data)
        return response.data.data
    }

    async function deleteStockMovementsItem(id) {
        await api.delete(`stock-movement-items/${id}`)
        // const index = movementItems.findIndex(movement => movement.id === id)
        // movementItems.splice(index, 1)
        // return response.data.data
    }
    return {
        movementItems,
        getStockMovementsItems,
        getStockMovementsItem,
        createStockMovementsItem,
        updateStockMovementsItem,
        deleteStockMovementsItem,
    }
})
