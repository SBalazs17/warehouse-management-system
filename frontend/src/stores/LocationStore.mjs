import { api } from '@utils/http.mjs'
import { defineStore } from 'pinia'
import { reactive } from 'vue'

export const useLocationStore = defineStore('LocationStore', () => {
  const locations = reactive([])

  async function locationsGet() {
    const response = await api.get('locations')
    Object.assign(locations, response.data.data)
  }

  async function locationGet(id) {
    const response = await api.get(`locations/${id}`)
    return response.data.data
  }

  async function locationPost(model) {
    const response = await api.post('locations', model)
    locations.push(response.data.data)
    return response.data.data
  }

  async function locationPut(id, model) {
    const response = await api.put(`locations/${id}`, model)
    const index = locations.findIndex((l) => l.id === id)
    locations.splice(index, 1, response.data.data)
  }

  async function locationDelete(id) {
    const response = await api.delete(`locations/${id}`)
    const index = locations.findIndex((l) => l.id === id)
    if (index !== -1) {
      locations.splice(index, 1)
    }
    return response.data.message
  }

  return { locations, locationsGet, locationGet, locationPost, locationPut, locationDelete }
})