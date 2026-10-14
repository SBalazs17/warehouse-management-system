import { describe, it, expect, beforeEach, vi } from 'vitest'
import { createPinia, setActivePinia } from 'pinia'
import { useInventoryStore } from '@/stores/InventoryStore.mjs'
import { api } from '@utils/http.mjs'

vi.mock('@utils/http.mjs', () => ({
  api: {
    get: vi.fn(),
    post: vi.fn(),
    put: vi.fn(),
    delete: vi.fn(),
  },
}))

describe('InventoryStore', () => {
  let store

  beforeEach(() => {
    setActivePinia(createPinia())
    store = useInventoryStore()
    vi.clearAllMocks()
  })

  it('gets inventories', async () => {
    const inventories = [
      {
        id: 1,
        product_id: 10,
        warehouse_id: 2,
        location_id: 5,
        quantity: 20,
      },
    ]

    api.get.mockResolvedValue({
      data: {
        data: inventories,
      },
    })

    await store.inventoriesget()

    expect(api.get).toHaveBeenCalledWith('inventories')
    expect(store.inventories).toEqual(inventories)
  })

  it('gets one inventory', async () => {
    const inventory = {
      id: 1,
      quantity: 20,
    }

    api.get.mockResolvedValue({
      data: {
        data: inventory,
      },
    })

    const result = await store.inventoryget(1)

    expect(api.get).toHaveBeenCalledWith('inventories/1')
    expect(result).toEqual(inventory)
  })

  it('creates an inventory', async () => {
    const inventory = {
      id: 1,
      quantity: 20,
    }

    api.post.mockResolvedValue({
      data: {
        data: inventory,
      },
    })

    const result = await store.inventorypost({
      product_id: 10,
      warehouse_id: 2,
      location_id: 5,
      quantity: 20,
    })

    expect(api.post).toHaveBeenCalledWith(
      'inventories',
      {
        product_id: 10,
        warehouse_id: 2,
        location_id: 5,
        quantity: 20,
      }
    )

    expect(result).toEqual(inventory)
    expect(store.inventories).toContainEqual(inventory)
  })

  it('updates an inventory', async () => {
    store.inventories.push({
      id: 1,
      quantity: 20,
    })

    const updatedInventory = {
      id: 1,
      quantity: 50,
    }

    api.put.mockResolvedValue({
      data: {
        data: updatedInventory,
      },
    })

    await store.inventoryput(1, {
      quantity: 50,
    })

    expect(store.inventories[0]).toEqual(updatedInventory)
  })

  it('deletes an inventory', async () => {
    store.inventories.push({
      id: 1,
      quantity: 20,
    })

    api.delete.mockResolvedValue({
      data: {
        message: 'Deleted successfully',
      },
    })

    const result = await store.inventorydelete(1)

    expect(api.delete).toHaveBeenCalledWith('inventories/1')
    expect(result).toBe('Deleted successfully')
    expect(store.inventories).toHaveLength(0)
  })
})