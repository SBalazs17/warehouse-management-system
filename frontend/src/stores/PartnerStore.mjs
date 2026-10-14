import { defineStore } from "pinia";
import { api } from "@utils/http.mjs";
import { reactive } from "vue";

export const usePartnerStore = defineStore('partner', () => {
    const partners = reactive([])

    const pagination = reactive({
        current_page: 1,
        last_page: 1,
        per_page: 20,
        total: 0
    })

    const stats = reactive({
        total_partners: 0,
        total_customers: 0,
        total_suppliers: 0,
    })

    const lastParams = reactive({});

    async function getPartners(params = {}) {
        Object.assign(lastParams, params)
        const response = await api.get('partners', { params })
        partners.splice(0, partners.length)
        Object.assign(partners, response.data.data)

        if (response.data.meta) {
            Object.assign(pagination, {
                current_page: response.data.meta.current_page,
                last_page: response.data.meta.last_page,
                per_page: response.data.meta.per_page,
                total: response.data.meta.total
            })

            if (response.data.meta.stats) {
                Object.assign(stats, response.data.meta.stats)
            }
        }
    }

    async function refresh() {
        await getPartners({ ...lastParams })
    }
    async function getPartner(id) {
        const response = await api.get(`partners/${id}`)
        return response.data.data
    }

    async function createPartner(data) {
        await api.post('partners', data)
        await refresh()
    }

    async function updatePartner(id, data) {
        await api.put(`partners/${id}`, data)
        await refresh()
    }

    async function deletePartner(data) {
        if (confirm(`Are you sure you want to delete "${data.name}"?`)) {
            await api.delete(`partners/${data.id}`)

            if (partners.length === 1 && pagination.current_page > 1) {
                lastParams.page = pagination.current_page - 1
            }

            await refresh()
        }
    }

    async function getCountries() {
        const response = await api.get('partners/countries')
        return response.data.data
    }

    async function exportPartners(params = {}) {
        const response = await api.get('partners', {
            params: { ...params, export: true }
        })
        return response.data.data
    }

    return {
        partners,
        pagination,
        stats,
        getPartners,
        getPartner,
        createPartner,
        updatePartner,
        deletePartner,
        getCountries,
        exportPartners
    }
})