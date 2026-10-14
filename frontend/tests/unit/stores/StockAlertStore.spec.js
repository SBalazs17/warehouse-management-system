import { describe, it, expect, beforeEach, vi } from 'vitest'
import { createPinia, setActivePinia } from 'pinia'
import { useStockAlertStore } from '@/stores/StockAlertStore.mjs'
import { api } from '@utils/http.mjs'

vi.mock('@utils/http.mjs', () => ({
  api: {
    get: vi.fn(),
    post: vi.fn(),
    put: vi.fn(),
    delete: vi.fn(),
  },
}))

describe('StockAlertStore', () => {
  let store

  beforeEach(() => {
    setActivePinia(createPinia())
    store = useStockAlertStore()
    vi.clearAllMocks()
  })

  it('gets stock alerts', async () => {
    const alerts = [
      {
        id: 1,
        name: 'Low monitor stock',
      },
    ]

    api.get.mockResolvedValue({
      data: {
        data: alerts,
      },
    })

    await store.stock_alertsget()

    expect(api.get).toHaveBeenCalledWith('stock_alerts')
    expect(store.stock_alerts).toEqual(alerts)
  })

  it('gets one stock alert', async () => {
    const alert = {
      id: 1,
      name: 'Low monitor stock',
    }

    api.get.mockResolvedValue({
      data: {
        data: alert,
      },
    })

    const result = await store.stock_alertget(1)

    expect(api.get).toHaveBeenCalledWith('stock_alerts/1')
    expect(result).toEqual(alert)
  })

  it('creates a stock alert', async () => {
    const alert = {
      id: 1,
      name: 'Low monitor stock',
    }

    api.post.mockResolvedValue({
      data: {
        data: alert,
      },
    })

    await store.stock_alertpost({
      name: 'Low monitor stock',
    })

    expect(api.post).toHaveBeenCalledWith(
      'stock_alerts',
      {
        name: 'Low monitor stock',
      }
    )

    expect(store.stock_alerts).toContainEqual(alert)
  })

  it('updates a stock alert', async () => {
    store.stock_alerts.push({
      id: 1,
      name: 'Old alert',
    })

    const updatedAlert = {
      id: 1,
      name: 'New alert',
    }

    api.put.mockResolvedValue({
      data: {
        data: updatedAlert,
      },
    })

    await store.stock_alertput(1, {
      name: 'New alert',
    })

    expect(store.stock_alerts[0]).toEqual(updatedAlert)
  })

  it('deletes a stock alert', async () => {
    store.stock_alerts.push({
      id: 1,
      name: 'Low stock',
    })

    api.delete.mockResolvedValue({
      data: {
        message: 'Deleted successfully',
      },
    })

    const result = await store.stock_alertdelete(1)

    expect(api.delete).toHaveBeenCalledWith('stock_alerts/1')
    expect(result).toBe('Deleted successfully')
    expect(store.stock_alerts).toHaveLength(0)
  })
})