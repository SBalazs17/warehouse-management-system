import { describe, it, expect, vi, beforeEach } from 'vitest'
import { mount } from '@vue/test-utils'
import InventoryForm from '@/components/inventories/InventoryForm.vue'

const FormKitStub = {
  name: 'FormKit',
  props: [
    'type',
    'name',
    'label',
    'options',
    'validation',
    'errors'
  ],
  template: `
    <div class="formkit-stub">
      <span>{{ label }}</span>

      <input
        v-if="type === 'number' || type === 'text'"
        :name="name"
      />

      <select
        v-if="type === 'select'"
        :name="name"
      >
        <option
          v-for="option in options || []"
          :key="option.value"
          :value="option.value"
        >
          {{ option.label }}
        </option>
      </select>

      <slot />
    </div>
  `
}

describe('InventoryForm', () => {
  let add
  let errorStore

  const products = [
    { id: 1, name: 'Mouse' },
    { id: 2, name: 'Keyboard' }
  ]

  const warehouses = [
    { id: 1, name: 'Central Warehouse' },
    { id: 2, name: 'North Depot' }
  ]

  const locations = [
    { id: 1, code: 'A-01' },
    { id: 2, code: 'B-05' }
  ]

  beforeEach(() => {
    add = vi.fn()

    errorStore = {
      validationErrors: {
        product_id: [],
        warehouse_id: [],
        location_id: [],
        quantity: [],
        reserved_quantity: []
      }
    }
  })

  function mountComponent() {
    return mount(InventoryForm, {
      props: {
        products,
        warehouses,
        locations,
        add,
        errorStore
      },
      global: {
        stubs: {
          FormKit: FormKitStub
        }
      }
    })
  }

  it('renders Manage Stock & Location', () => {
    const wrapper = mountComponent()

    expect(wrapper.text()).toContain(
      'Manage Stock & Location'
    )
  })

  it('renders product field', () => {
    const wrapper = mountComponent()

    expect(
      wrapper.find('select[name="product_id"]').exists()
    ).toBe(true)
  })

  it('renders product options', () => {
    const wrapper = mountComponent()

    const options = wrapper.findAll(
      'select[name="product_id"] option'
    )

    expect(options).toHaveLength(2)
    expect(options[0].text()).toBe('Mouse')
    expect(options[1].text()).toBe('Keyboard')
  })

  it('renders warehouse field', () => {
    const wrapper = mountComponent()

    expect(
      wrapper.find('select[name="warehouse_id"]').exists()
    ).toBe(true)
  })

  it('renders location field', () => {
    const wrapper = mountComponent()

    expect(
      wrapper.find('select[name="location_id"]').exists()
    ).toBe(true)
  })

  it('renders location options', () => {
    const wrapper = mountComponent()

    const options = wrapper.findAll(
      'select[name="location_id"] option'
    )

    expect(options).toHaveLength(2)
    expect(options[0].text()).toBe('A-01')
    expect(options[1].text()).toBe('B-05')
  })

  it('renders quantity fields', () => {
    const wrapper = mountComponent()

    expect(
      wrapper.find('input[name="quantity"]').exists()
    ).toBe(true)

    expect(
      wrapper.find('input[name="reserved_quantity"]').exists()
    ).toBe(true)
  })

  it('uses non-negative validation for quantity', () => {
    const wrapper = mountComponent()

    const field = wrapper
      .findAllComponents(FormKitStub)
      .find(field => field.props('name') === 'quantity')

    expect(field.props('validation'))
      .toBe('required|min:0')
  })

  it('uses non-negative validation for reserved quantity', () => {
    const wrapper = mountComponent()

    const field = wrapper
      .findAllComponents(FormKitStub)
      .find(
        field => field.props('name') === 'reserved_quantity'
      )

    expect(field.props('validation'))
      .toBe('required|min:0')
  })

  it('passes backend errors to the correct field', () => {
    errorStore.validationErrors.quantity = [
      'The quantity field must be at least 0.'
    ]

    const wrapper = mountComponent()

    const field = wrapper
      .findAllComponents(FormKitStub)
      .find(field => field.props('name') === 'quantity')

    expect(field.props('errors')).toEqual([
      'The quantity field must be at least 0.'
    ])
  })

  it('uses stock-form as form id', () => {
    const wrapper = mountComponent()

    const form = wrapper.findComponent(FormKitStub)

    expect(form.attributes('id')).toBe('stock-form')
  })
})