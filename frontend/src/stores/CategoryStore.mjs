import { api } from '@utils/http.mjs'
import { defineStore } from 'pinia'
import { reactive } from 'vue'

export const useCategoryStore = defineStore('CategoryStore', () => {
  const categories = reactive([])
  
  async function categoriesget() {
    const response = await api.get('categories');
    Object.assign(categories, response.data.data)
  }
  async function categoryget(id)
  {
    const response = await api.get(`categories/${id}`)
    return response.data.data
  }
  async function categorypost(model)
  {
    const response = await api.post('categories', model)
    categories.push(response.data.data)
    return response.data.data
  }
  async function categoryput(id, model)
  {
    const response = await api.put(`categories/${id}`, model );
    const index = categories.findIndex(a => a.id === id)
    categories.splice(index,1,response.data.data)
  }
  async function categorydelete(id)
  {
    const response = await api.delete(`categories/${id}`)
    const index = categories.findIndex(a => a.id === id)
    if (index !== -1) {
    categories.splice(index, 1)
    }
    return response.data.message
  }

  return { categories, categoriesget, categoryget, categorypost, categoryput, categorydelete}
})