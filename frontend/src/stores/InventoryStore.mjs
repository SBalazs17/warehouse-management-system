import { api } from '@utils/http.mjs'
import { defineStore } from 'pinia'
import { reactive } from 'vue'

export const useInventoryStore = defineStore('InventoryStore', () => {
  const inventories = reactive([])
  
  async function inventoriesget() {
    const response = await api.get('inventories');
    Object.assign(inventories, response.data.data)
  }
  async function inventoryget(id)
  {
    const response = await api.get(`inventories/${id}`)
    return response.data.data
  }
  async function inventorypost(model)
  {
    const response = await api.post('inventories', model)
    inventories.push(response.data.data)
    return response.data.data
  }
  async function inventoryput(id, model)
  {
    const response = await api.put(`inventories/${id}`, model );
    const index = inventories.findIndex(a => a.id === id)
    inventories.splice(index,1,response.data.data)
  }
  async function inventorydelete(id)
  {
    const response = await api.delete(`inventories/${id}`)
    const index = inventories.findIndex(a => a.id === id)
    if (index !== -1) {
    inventories.splice(index, 1)
    }
    return response.data.message
  }

  return { inventories, inventoriesget, inventoryget, inventorypost, inventoryput, inventorydelete}
})