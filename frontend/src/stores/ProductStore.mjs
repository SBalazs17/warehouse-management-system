import { api } from '@utils/http.mjs'
import { defineStore } from 'pinia'
import { ref, reactive, computed } from 'vue'

export const useProductStore = defineStore('ProductStore', () => {
  const rawProducts = reactive([])

  const products = computed(() => rawProducts)
  
    async function productsget(params = {}) {
        const response = await api.get("products", { params })
        rawProducts.splice(0, rawProducts.length)
        Object.assign(rawProducts, response.data.data)
    }

    async function productget(id) {
        const response = await api.get(`products/${id}`)
        return response.data.data
    }

    async function productpost(data)
    {
        const response = await api.post('products', data);
        rawProducts.push(response.data.data)
    }

    async function productput(id, data)
    {
        const response = await api.put(`products/${id}`, data)
        const index = rawProducts.findIndex(a=>a.id === id)
        rawProducts.splice(index,1,response.data.data)
    }
    async function productdelete(id)
    {
        const response = await api.delete(`products/${id}`);
        const index = rawProducts.findIndex(a=>a.id === id)
        rawProducts.splice(index,1)
        return response.data.message
    }

  return { rawProducts, products, productsget, productget, productpost, productput, productdelete}
})
