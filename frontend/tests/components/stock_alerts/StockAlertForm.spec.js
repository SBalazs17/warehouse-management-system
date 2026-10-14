import { describe, it, expect, vi, beforeEach } from 'vitest'
import { mount } from '@vue/test-utils'
import StockAlertForm from '@/components/stock_alerts/StockAlertForm.vue'

const mockRoute = vi.hoisted(() => ({
  name: 'stock_alerts.create'
}))

vi.mock('vue-router', () => ({
  useRoute: () => mockRoute
}))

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
        v-if="type === 'text' || type === 'textarea'"
        :name="name"
      />

      <select
        v-if="type === 'select'"
        :name="name"
      >
        <option
          v-for="option in options || []"
          :key="String(option.value)"
          :value="option.value"
        >
          {{ option.label }}
        </option>
      </select>

      <slot />
    </div>
  `
}

describe('StockAlertForm', () => {
  let add
  let errorStore

  const products = [
    { id: 1, name: 'Mouse' },
    { id: 2, name: 'Keyboard' }
  ]

  beforeEach(() => {
    mockRoute.name = 'stock_alerts.create'

    add = vi.fn()

    errorStore = {
      validationErrors: {
        name: [],
        is_resolved: [],
        product_id: [],
        warehouse_id: [],
        message: []
      }
    }
  })

  function mountComponent() {
    return mount(StockAlertForm, {
      props: {
        products,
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

  it('renders Create Alert', () => {
    const wrapper = mountComponent()

    expect(wrapper.text()).toContain('Create Alert')
  })

  it('renders all stock alert fields', () => {
    const wrapper = mountComponent()

    expect(
      wrapper.find('input[name="name"]').exists()
    ).toBe(true)

    expect(
      wrapper.find('select[name="is_resolved"]').exists()
    ).toBe(true)

    expect(
      wrapper.find('select[name="product_id"]').exists()
    ).toBe(true)

    expect(
      wrapper.find('select[name="warehouse_id"]').exists()
    ).toBe(true)

    expect(
      wrapper.find('textarea[name="message"]').exists()
    ).toBe(true)
  })

  it('renders products as options', () => {
    const wrapper = mountComponent()

    const options = wrapper.findAll(
      'select[name="product_id"] option'
    )

    expect(options).toHaveLength(2)
    expect(options[0].text()).toBe('Mouse')
    expect(options[1].text()).toBe('Keyboard')
  })

  it('renders warehouse options', () => {
    const wrapper = mountComponent()

    const options = wrapper.findAll(
      'select[name="warehouse_id"] option'
    )

    expect(options).toHaveLength(2)
    expect(options[0].text()).toBe('Central Warehouse')
    expect(options[1].text()).toBe('North Depot')
  })

  it('does not allow Resolved status when creating', () => {
    const wrapper = mountComponent()

    const field = wrapper
      .findAllComponents(FormKitStub)
      .find(field => field.props('name') === 'is_resolved')

    const options = field.props('options')

    expect(options).toHaveLength(2)
    expect(options[0].label).toBe('Resolved')
    expect(options[0].attrs.disabled).toBe(true)
    expect(options[1].label).toBe('Unresolved')
  })

  it('allows Resolved status when editing', () => {
    mockRoute.name = 'stock_alerts.edit'

    const wrapper = mountComponent()

    const field = wrapper
      .findAllComponents(FormKitStub)
      .find(field => field.props('name') === 'is_resolved')

    const options = field.props('options')

    expect(options).toHaveLength(2)
    expect(options[0]).toEqual({
      label: 'Resolved',
      value: true
    })
    expect(options[1]).toEqual({
      label: 'Unresolved',
      value: false
    })
  })

  it('uses validation for alert name', () => {
    const wrapper = mountComponent()

    const field = wrapper
      .findAllComponents(FormKitStub)
      .find(field => field.props('name') === 'name')

    expect(field.props('validation'))
      .toBe('required|length:4,170')
  })

  it('uses validation for message', () => {
    const wrapper = mountComponent()

    const field = wrapper
      .findAllComponents(FormKitStub)
      .find(field => field.props('name') === 'message')

    expect(field.props('validation'))
      .toBe('required|length:10,5000')
  })

  it('passes backend errors to fields', () => {
    errorStore.validationErrors.message = [
      'The message field is required.'
    ]

    const wrapper = mountComponent()

    const field = wrapper
      .findAllComponents(FormKitStub)
      .find(field => field.props('name') === 'message')

    expect(field.props('errors')).toEqual([
      'The message field is required.'
    ])
  })

  it('uses alert-form as form id', () => {
    const wrapper = mountComponent()

    const form = wrapper.findComponent(FormKitStub)

    expect(form.attributes('id')).toBe('alert-form')
  })
})