import { describe, it, expect, beforeEach } from 'vitest'
import { setActivePinia, createPinia } from 'pinia'
import { useMenu, findMenuKey } from '@utils/menu.mjs'
import { useAuthStore } from '@stores/AuthStore.mjs'

describe('findMenuKey', () => {
  it('finds the menu of an exact path', () => {
    expect(findMenuKey('/products')).toBe('warehouse')
    expect(findMenuKey('/orders')).toBe('orders')
  })

  it('finds the menu of a detail page', () => {
    expect(findMenuKey('/tasks/picking/12')).toBe('tasks')
    expect(findMenuKey('/locations/5')).toBe('warehouse')
  })

  it('returns null for an unknown path', () => {
    expect(findMenuKey('/dashboard')).toBeNull()
    expect(findMenuKey('/me')).toBeNull()
  })

  it('does not match a path that only starts with the same letters', () => {
    expect(findMenuKey('/productsomething')).toBeNull()
  })
})

describe('useMenu', () => {
  beforeEach(() => {
    setActivePinia(createPinia())
  })

  it('returns nothing when nobody is logged in', () => {
    const { visibleMenus } = useMenu()

    expect(visibleMenus.value).toHaveLength(0)
  })

  it('hides the activity log from a worker', () => {
    const authStore = useAuthStore()
    authStore.user = { id: 1, name: 'Worker', role: 'worker' }

    const { visibleMenus } = useMenu()
    const keys = visibleMenus.value.map((item) => item.key)

    expect(keys).toContain('tasks')
    expect(keys).not.toContain('activity')
  })

  it('shows every menu to an admin', () => {
    const authStore = useAuthStore()
    authStore.user = { id: 1, name: 'Admin', role: 'admin' }

    const { visibleMenus } = useMenu()
    const keys = visibleMenus.value.map((item) => item.key)

    expect(keys).toContain('warehouse')
    expect(keys).toContain('tasks')
    expect(keys).toContain('orders')
    expect(keys).toContain('partners')
    expect(keys).toContain('activity')
  })

  it('drops the menu items the role cannot reach', () => {
    const authStore = useAuthStore()
    authStore.user = { id: 1, name: 'Worker', role: 'worker' }

    const { visibleMenus } = useMenu()
    const warehouse = visibleMenus.value.find((item) => item.key === 'warehouse')
    const labels = warehouse.groups.flatMap((group) => group.children.map((child) => child.label))

    expect(labels).toContain('Product List')
    expect(labels).not.toContain('Stock Alerts')
  })

  it('keeps only the groups that still have children', () => {
    const authStore = useAuthStore()
    authStore.user = { id: 1, name: 'Manager', role: 'manager' }

    const { visibleMenus } = useMenu()

    for (const item of visibleMenus.value) {
      for (const group of item.groups) {
        expect(group.children.length).toBeGreaterThan(0)
      }
    }
  })
})