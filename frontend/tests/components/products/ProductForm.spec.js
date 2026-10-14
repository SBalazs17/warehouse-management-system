import { describe, it, expect, vi, beforeEach } from 'vitest'
import { mount } from '@vue/test-utils'
import ProductForm from '@/components/products/ProductForm.vue'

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
      <span class="formkit-label">{{ label }}</span>

      <input
        v-if="type === 'text' || type === 'number' || type === 'textarea'"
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

describe('ProductForm', () => {
  let add
  let errorStore

  const categories = [
    { id: 1, name: 'Electronics' },
    { id: 2, name: 'Furniture' }
  ]

  beforeEach(() => {
    add = vi.fn()

    errorStore = {
      validationErrors: {
        sku: [],
        ean: [],
        name: [],
        category_id: [],
        is_active: [],
        unit_price: [],
        unit: [],
        min_stock: [],
        description: []
      }
    }
  })

  function mountComponent() {
    return mount(ProductForm, {
      props: {
        categories,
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

  it('renders Create Product', () => {
    const wrapper = mountComponent()

    expect(wrapper.text()).toContain('Create Product')
  })

  it('renders all product fields', () => {
    const wrapper = mountComponent()

    expect(
      wrapper.find('input[name="sku"]').exists()
    ).toBe(true)

    expect(
      wrapper.find('input[name="ean"]').exists()
    ).toBe(true)

    expect(
      wrapper.find('input[name="name"]').exists()
    ).toBe(true)

    expect(
      wrapper.find('select[name="category_id"]').exists()
    ).toBe(true)

    expect(
      wrapper.find('select[name="is_active"]').exists()
    ).toBe(true)

    expect(
      wrapper.find('input[name="unit_price"]').exists()
    ).toBe(true)

    expect(
      wrapper.find('input[name="unit"]').exists()
    ).toBe(true)

    expect(
      wrapper.find('input[name="min_stock"]').exists()
    ).toBe(true)

    expect(
      wrapper.find('textarea[name="description"]').exists()
    ).toBe(true)
  })

  it('renders category options', () => {
    const wrapper = mountComponent()

    const options = wrapper.findAll(
      'select[name="category_id"] option'
    )

    expect(options).toHaveLength(2)
    expect(options[0].text()).toBe('Electronics')
    expect(options[1].text()).toBe('Furniture')
  })

  it('renders active and inactive options', () => {
    const wrapper = mountComponent()

    const options = wrapper.findAll(
      'select[name="is_active"] option'
    )

    expect(options).toHaveLength(2)
    expect(options[0].text()).toBe('Aktív')
    expect(options[1].text()).toBe('Inaktív')
  })

  it('uses required validation for SKU', () => {
    const wrapper = mountComponent()

    const field = wrapper
      .findAllComponents(FormKitStub)
      .find(field => field.props('name') === 'sku')

    expect(field.props('validation'))
      .toBe('required|length:8,13')
  })

  it('uses exact 13 character validation for EAN', () => {
    const wrapper = mountComponent()

    const field = wrapper
      .findAllComponents(FormKitStub)
      .find(field => field.props('name') === 'ean')

    expect(field.props('validation'))
      .toBe('required|length:13')
  })

  it('uses price validation', () => {
    const wrapper = mountComponent()

    const field = wrapper
      .findAllComponents(FormKitStub)
      .find(field => field.props('name') === 'unit_price')

    expect(field.props('validation'))
      .toBe('required|between:0,99999999.99')
  })

  it('uses minimum stock validation', () => {
    const wrapper = mountComponent()

    const field = wrapper
      .findAllComponents(FormKitStub)
      .find(field => field.props('name') === 'min_stock')

    expect(field.props('validation'))
      .toBe('required|min:0')
  })

  it('passes backend errors to the corresponding field', () => {
    errorStore.validationErrors.sku = [
      'The SKU field is required.'
    ]

    const wrapper = mountComponent()

    const field = wrapper
      .findAllComponents(FormKitStub)
      .find(field => field.props('name') === 'sku')

    expect(field.props('errors')).toEqual([
      'The SKU field is required.'
    ])
  })

  it('has product-form as form id', () => {
    const wrapper = mountComponent()

    const form = wrapper.findComponent(FormKitStub)

    expect(form.attributes('id')).toBe('product-form')
  })
})