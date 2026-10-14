import { defineStore } from "pinia";
import { api } from "@utils/http.mjs";

export const useOrderItemStore = defineStore('orderItem', () => {
    async function createOrderItem(data) {
        const response = await api.post('order-items', data)
        return response.data.data
    }

    async function updateOrderItem(id, data) {
        const response = await api.put(`order-items/${id}`, data)
        return response.data.data
    }

    async function deleteOrderItem(id) {
        await api.delete(`order-items/${id}`)
    }

    return {
        createOrderItem,
        updateOrderItem,
        deleteOrderItem
    }
})