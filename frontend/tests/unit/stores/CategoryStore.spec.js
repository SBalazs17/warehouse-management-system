import { describe, it, expect, beforeEach, vi } from 'vitest'
import { createPinia, setActivePinia } from 'pinia'
import { useCategoryStore } from '@/stores/CategoryStore.mjs'
import { api } from '@utils/http.mjs'

vi.mock('@utils/http.mjs', () => ({
  api: {
    get: vi.fn(),
    post: vi.fn(),
    put: vi.fn(),
    delete: vi.fn(),
  },
}))

describe('CategoryStore', () => {
  let store

  beforeEach(() => {
    setActivePinia(createPinia())
    store = useCategoryStore()

    vi.clearAllMocks()
  })

  it('gets categories', async () => {
    const categories = [
      { id: 1, name: 'IT' },
      { id: 2, name: 'Office' },
    ]

    api.get.mockResolvedValue({
      data: {
        data: categories,
      },
    })

    await store.categoriesget()

    expect(api.get).toHaveBeenCalledWith('categories')
    expect(store.categories).toEqual(categories)
  })

  it('gets one category', async () => {
    const category = {
      id: 1,
      name: 'IT',
    }

    api.get.mockResolvedValue({
      data: {
        data: category,
      },
    })

    const result = await store.categoryget(1)

    expect(api.get).toHaveBeenCalledWith('categories/1')
    expect(result).toEqual(category)
  })

  it('creates a category', async () => {
    const category = {
      id: 1,
      name: 'IT',
    }

    api.post.mockResolvedValue({
      data: {
        data: category,
      },
    })

    const result = await store.categorypost({
      name: 'IT',
    })

    expect(api.post).toHaveBeenCalledWith('categories', {
      name: 'IT',
    })

    expect(result).toEqual(category)
    expect(store.categories).toContainEqual(category)
  })

  it('updates a category', async () => {
    store.categories.push({
      id: 1,
      name: 'Old name',
    })

    const updatedCategory = {
      id: 1,
      name: 'New name',
    }

    api.put.mockResolvedValue({
      data: {
        data: updatedCategory,
      },
    })

    await store.categoryput(1, {
      name: 'New name',
    })

    expect(api.put).toHaveBeenCalledWith(
      'categories/1',
      {
        name: 'New name',
      }
    )

    expect(store.categories[0]).toEqual(updatedCategory)
  })

  it('deletes a category', async () => {
    store.categories.push({
      id: 1,
      name: 'IT',
    })

    api.delete.mockResolvedValue({
      data: {
        message: 'Deleted successfully',
      },
    })

    const result = await store.categorydelete(1)

    expect(api.delete).toHaveBeenCalledWith('categories/1')
    expect(result).toBe('Deleted successfully')
    expect(store.categories).toHaveLength(0)
  })
})