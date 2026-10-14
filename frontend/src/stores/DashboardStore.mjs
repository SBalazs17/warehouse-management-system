import { defineStore } from "pinia";
import { api } from "@utils/http.mjs";
import { ref } from "vue";

export const useDashboardStore = defineStore('dashboard', () => {
    const dashboard = ref({})

    async function getDashboard() {
        const response = await api.get('dashboard')
        dashboard.value = response.data
    }
    return {
        dashboard,
        getDashboard
    }
})