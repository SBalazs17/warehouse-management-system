import { describe, it, expect, beforeEach, vi } from 'vitest'
import { createPinia, setActivePinia } from 'pinia'
import { useProductStore } from '@/stores/ProductStore.mjs'
import { api } from '@utils/http.mjs'

vi.mock('@utils/http.mjs', () => ({
  api: {
    get: vi.fn(),
    post: vi.fn(),
    put: vi.fn(),
    delete: vi.fn(),
  },
}))

describe('ProductStore', () => {
  let store

  beforeEach(() => {
    setActivePinia(createPinia())
    store = useProductStore()
    vi.clearAllMocks()
  })

  it('gets products', async () => {
    const products = [
      {
        id: 1,
        name: 'Lenovo V14',
      },
      {
        id: 2,
        name: 'Samsung Monitor',
      },
    ]

    api.get.mockResolvedValue({
      data: {
        data: products,
      },
    })

    await store.productsget()

    expect(api.get).toHaveBeenCalledWith(
      'products',
      {
        params: {},
      }
    )

    expect(store.products).toEqual(products)
  })

  it('gets products with filters', async () => {
    const products = [
      {
        id: 1,
        name: 'Lenovo V14',
      },
    ]

    const params = {
      name: 'Lenovo V14',
      unit: 'pcs',
    }

    api.get.mockResolvedValue({
      data: {
        data: products,
      },
    })

    await store.productsget(params)

    expect(api.get).toHaveBeenCalledWith(
      'products',
      {
        params,
      }
    )

    expect(store.products).toEqual(products)
  })

  it('gets one product', async () => {
    const product = {
      id: 1,
      name: 'Lenovo V14',
    }

    api.get.mockResolvedValue({
      data: {
        data: product,
      },
    })

    const result = await store.productget(1)

    expect(api.get).toHaveBeenCalledWith('products/1')
    expect(result).toEqual(product)
  })

  it('creates a product', async () => {
    const product = {
      id: 1,
      name: 'Lenovo V14',
    }

    api.post.mockResolvedValue({
      data: {
        data: product,
      },
    })

    await store.productpost({
      name: 'Lenovo V14',
    })

    expect(api.post).toHaveBeenCalledWith(
      'products',
      {
        name: 'Lenovo V14',
      }
    )

    expect(store.products).toContainEqual(product)
  })

  it('updates a product', async () => {
    store.rawProducts.push({
      id: 1,
      name: 'Old product',
    })

    const updatedProduct = {
      id: 1,
      name: 'New product',
    }

    api.put.mockResolvedValue({
      data: {
        data: updatedProduct,
      },
    })

    await store.productput(1, {
      name: 'New product',
    })

    expect(store.products[0]).toEqual(updatedProduct)
  })

  it('deletes a product', async () => {
    store.rawProducts.push({
      id: 1,
      name: 'Lenovo V14',
    })

    api.delete.mockResolvedValue({
      data: {
        message: 'Deleted successfully',
      },
    })

    const result = await store.productdelete(1)

    expect(api.delete).toHaveBeenCalledWith('products/1')
    expect(result).toBe('Deleted successfully')
    expect(store.products).toHaveLength(0)
  })
})