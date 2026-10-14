import { defineStore } from "pinia";
import { api } from "@utils/http.mjs";
import { reactive } from 'vue';

export const useStockMovementStore = defineStore('stock_movement', () => {
    const stockMovements = reactive([])

    async function getStockMovements(params = {}) {
        const response = await api.get('stock-movements', { params })
        stockMovements.splice(0, stockMovements.length, ...response.data.data)
    }


    async function getStockMovement(id) {
        const response = await api.get(`stock-movements/${id}`)
        return response.data.data
    }

    async function createStockMovement(data) {
        const response = await api.post('stock-movements', data)
        stockMovements.push(response.data.data)
        return response.data.data
    }

    async function updateStockMovement(id, data) {
        const response = await api.put(`stock-movements/${id}`, data)
        const index = stockMovements.findIndex(movement => movement.id === id)
        stockMovements.splice(index, 1, response.data.data)
        return response.data.data
    }

    async function deleteStockMovement(id) {
        await api.delete(`stock-movements/${id}`)
        const index = stockMovements.findIndex(movement => movement.id === id)
        stockMovements.splice(index, 1)
    }
    return {
        stockMovements,
        getStockMovements,
        getStockMovement,
        createStockMovement,
        updateStockMovement,
        deleteStockMovement
    }
})
