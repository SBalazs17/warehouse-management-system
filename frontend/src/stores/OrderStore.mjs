import { defineStore } from "pinia";
import { api } from "@utils/http.mjs";
import { reactive } from 'vue'

export const useOrderStore = defineStore('order', () => {
    const orders = reactive([])

    async function getOrders(params = {}) {
        const response = await api.get('orders', { params })
        orders.splice(0, orders.length)
        Object.assign(orders, response.data.data)
    }

    async function getOrderPartners(params = {}) {
        const response = await api.get('partners', { params: { type: 'customer' } })
        return response.data.data
    }

    async function getOrder(id) {
        const response = await api.get(`orders/${id}`)
        return response.data.data
    }

    async function createOrder(data) {
        const response = await api.post('orders', data)
        orders.push(response.data.data)
        return response.data.data
    }

    async function updateOrder(id, data) {
        const response = await api.put(`orders/${id}`, data)
        const index = orders.findIndex(order => order.id === Number(id))
        if (index !== -1) {
            orders.splice(index, 1, response.data.data)
        }
        return response.data.data
    }

    async function deleteOrder(id) {
        await api.delete(`orders/${id}`)
        const index = orders.findIndex(order => order.id === Number(id))
        if (index !== -1) {
            orders.splice(index, 1)
        }
    }

    async function getShippingDetails(orderId) {
        const response = await api.get(`orders/${orderId}/shipping-details`)
        return response.data.data
    }

    async function createShippingDetails(orderId, data) {
        const response = await api.post(`orders/${orderId}/shipping-details`, data)
        return response.data.data
    }

    async function updateShippingDetails(orderId, data) {
        const response = await api.put(`orders/${orderId}/shipping-details`, data)
        return response.data.data
    }

    async function deleteShippingDetails(orderId) {
        await api.delete(`orders/${orderId}/shipping-details`)
    }
    return {
        orders,
        getOrders,
        getOrderPartners,
        getOrder,
        createOrder,
        updateOrder,
        deleteOrder,
        getShippingDetails,
        createShippingDetails,
        updateShippingDetails,
        deleteShippingDetails
    }
})