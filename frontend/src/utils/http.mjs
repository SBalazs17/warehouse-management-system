import axios from 'axios'
import { useErrorStore } from "@stores/ErrorStore.mjs";

export const api = axios.create({
    baseURL: import.meta.env.VITE_BACKEND_URL,
    headers:{
        "Accept": "application/json",
        "Content-Type": "application/json" 
    }
})

api.interceptors.request.use((config) => {
    const token = localStorage.getItem('token') || sessionStorage.getItem('token')

    if (token) {
        config.headers.Authorization = `Bearer ${token}`
    }

    return config
})

api.interceptors.response.use(
    (response) => {
        const errorStore = useErrorStore()

        errorStore.clearError()

        return response
    },

    (error) => {
        const errorStore = useErrorStore()

        const status = error.response?.status

        if (status === 422) {
            errorStore.setValidationErrors(
                error.response?.data?.errors ?? {}
            )
        } else {
            errorStore.setError(
                error.response?.data?.message ||
                'Váratlan hiba történt.'
            )
        }

        return Promise.reject(error)
    }
)

export async function loadAll(endpoint, params = {}) {
    const rows = []
    let page = 1
    let lastPage = 1

    do {
        const response = await api.get(endpoint, { params: { ...params, page } })
        const data = response.data

        rows.push(...(data.data ?? data))
        lastPage = data.meta?.last_page ?? data.last_page ?? 1
        page++
    } while (page <= lastPage)

    return rows
}