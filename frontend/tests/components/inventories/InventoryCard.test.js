import { describe, it, expect, vi, beforeEach } from 'vitest'
import { mount } from '@vue/test-utils'
import InventoryCard from '@/components/inventories/InventoryCard.vue'

const mockRoute = {
  name: 'inventories.index',
}

vi.mock('vue-router', () => ({
  useRoute: () => mockRoute,
}))

describe('InventoryCard', () => {
  const inventory = {
    id: 1,
    quantity: 100,
    reserved_quantity: 20,
    product: {
      id: 10,
      name: 'Lenovo V14',
    },
    warehouse: {
      id: 2,
      name: 'Central Warehouse',
    },
    location: {
      id: 5,
      code: 'A-01-01',
    },
  }

  beforeEach(() => {
    mockRoute.name = 'inventories.index'
  })

  function mountComponent(overrides = {}) {
    return mount(InventoryCard, {
      props: {
        inventory,
        user1: Boolean,
        user2: Boolean,
        deleteInvetory: vi.fn(),
        ...overrides,
      },
      global: {
        stubs: {
          RouterLink: {
            template: '<a><slot /></a>',
          },
        },
      },
    })
  }

  it('renders inventory quantity', () => {
    const wrapper = mountComponent()

    expect(wrapper.text()).toContain('100')
  })

  it('renders reserved quantity', () => {
    const wrapper = mountComponent()

    expect(wrapper.text()).toContain('20')
  })

  it('renders product name', () => {
    const wrapper = mountComponent()

    expect(wrapper.text()).toContain('Lenovo V14')
  })

  it('renders warehouse name', () => {
    const wrapper = mountComponent()

    expect(wrapper.text()).toContain(
      'Central Warehouse'
    )
  })

  it('renders location code', () => {
    const wrapper = mountComponent()

    expect(wrapper.text()).toContain('A-01-01')
  })

  it('shows delete button for authorized user', () => {
    const wrapper = mountComponent({
      user1: { id: 1 },
    })

    expect(
      wrapper.find('button[title="Delete"]').exists()
    ).toBe(true)
  })

  it('hides delete button for unauthorized user', () => {
    const wrapper = mountComponent({
      user1: null,
    })

    expect(
      wrapper.find('button[title="Delete"]').exists()
    ).toBe(false)
  })

  it('calls deleteInvetory with inventory', async () => {
    const deleteInvetory = vi.fn()

    const wrapper = mountComponent({
      user1: { id: 1 },
      deleteInvetory,
    })

    await wrapper
      .find('button[title="Delete"]')
      .trigger('click')

    expect(deleteInvetory).toHaveBeenCalledWith(
      inventory
    )
  })

  it('shows edit link for user2', () => {
    const wrapper = mountComponent({
      user2: { id: 2 },
    })

    expect(
      wrapper.find('a[title="Edit"]').exists()
    ).toBe(true)
  })
})