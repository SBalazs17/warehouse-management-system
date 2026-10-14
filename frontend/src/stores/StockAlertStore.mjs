import { api } from '@utils/http.mjs'
import { defineStore } from 'pinia'
import { reactive } from 'vue'

export const useStockAlertStore = defineStore('StockAlertStore', () => {
  const stock_alerts = reactive([])
  
  async function stock_alertsget() {
    const response = await api.get('stock_alerts');
    Object.assign(stock_alerts, response.data.data)
  }
  async function stock_alertget(id)
  {
    const response = await api.get(`stock_alerts/${id}`)
    return response.data.data
  }
  async function stock_alertpost(data)
  {
    const response = await api.post('stock_alerts', data)
    stock_alerts.push(response.data.data)
  }
  async function stock_alertput(id, data)
  {
    const response = await api.put(`stock_alerts/${id}`, data );
    const index = stock_alerts.findIndex(a => a.id === id)
    stock_alerts.splice(index,1,response.data.data)
  }
  async function stock_alertdelete(id)
  {
    const response = await api.delete(`stock_alerts/${id}`)
    const index = stock_alerts.findIndex(a => a.id === id)
    if (index !== -1) {
    stock_alerts.splice(index, 1)
    }
    return response.data.message
  }

  return { stock_alerts, stock_alertsget, stock_alertget, stock_alertpost, stock_alertput, stock_alertdelete}
})